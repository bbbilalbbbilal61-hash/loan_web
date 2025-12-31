<?php
/**
 * Loan Controller
 * Handles loan application process with multi-step form support
 */

require_once __DIR__ . '/../models/LoanCategory.php';
require_once __DIR__ . '/../models/LoanPlan.php';
require_once __DIR__ . '/../models/Form.php';
require_once __DIR__ . '/../models/FormStep.php';
require_once __DIR__ . '/../models/FormField.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/ApplicationData.php';
require_once __DIR__ . '/../models/Document.php';

class LoanController {
    public function __construct() {
        requireAuth();
    }

    public function categories() {
        $categories = LoanCategory::getAll(true);

        ob_start();
        include __DIR__ . '/../views/public/loan/categories.php';
        $content = ob_get_clean();

        $title = lang() === 'en' ? 'Select Loan Category' : 'قرض کی قسم منتخب کریں';
        include __DIR__ . '/../views/layouts/public.php';
    }

    public function plans($categoryId) {
        $category = LoanCategory::findById($categoryId);

        if (!$category || !$category->is_active) {
            Session::flash('error', lang() === 'en' ? 'Category not found' : 'زمرہ نہیں ملا');
            redirect(baseUrl('loan/categories'));
        }

        $plans = LoanPlan::getByCategory($categoryId, true);

        ob_start();
        include __DIR__ . '/../views/public/loan/plans.php';
        $content = ob_get_clean();

        $title = lang() === 'en' ? 'Select Loan Plan' : 'قرض کا منصوبہ منتخب کریں';
        include __DIR__ . '/../views/layouts/public.php';
    }

    public function startApplication($categoryId, $planId) {
        $category = LoanCategory::findById($categoryId);
        $plan = LoanPlan::findById($planId);

        if (!$category || !$plan) {
            Session::flash('error', lang() === 'en' ? 'Invalid selection' : 'غلط انتخاب');
            redirect(baseUrl('loan/categories'));
        }

        // Get loan application form
        $form = Form::getByType('loan_application', true);
        if (!$form) {
            Session::flash('error', lang() === 'en' ? 'Application form not configured' : 'درخواست فارم ترتیب نہیں دیا گیا');
            redirect(baseUrl('loan/categories'));
        }

        $formStructure = Form::getFullStructure($form->id);

        // Calculate total steps
        $totalSteps = 1;
        if ($formStructure->is_multi_step && !empty($formStructure->steps)) {
            $totalSteps = count($formStructure->steps);
        }

        // Store selection in session
        Session::set('loan_application', [
            'category_id' => $categoryId,
            'plan_id' => $planId,
            'form_id' => $form->id,
            'is_multi_step' => $formStructure->is_multi_step,
            'total_steps' => $totalSteps,
            'current_step' => 1
        ]);

        // Clear any previous application data
        Session::remove('application_data');
        Session::remove('uploaded_files');

        redirect(baseUrl('loan/step/1'));
    }

    public function showStep($stepNumber) {
        $appSession = Session::get('loan_application');

        if (!$appSession) {
            redirect(baseUrl('loan/categories'));
        }

        $stepNumber = (int)$stepNumber;

        // Check if step number is valid
        if ($stepNumber < 1 || $stepNumber > $appSession['total_steps']) {
            redirect(baseUrl('loan/step/1'));
        }

        // If trying to skip steps, redirect to current step
        $currentStep = $appSession['current_step'] ?? 1;
        if ($stepNumber > $currentStep) {
            redirect(baseUrl('loan/step/' . $currentStep));
        }

        // Get form structure
        $formStructure = Form::getFullStructure($appSession['form_id']);

        if (!$formStructure) {
            Session::flash('error', lang() === 'en' ? 'Application form not configured' : 'درخواست فارم ترتیب نہیں دیا گیا');
            redirect(baseUrl('loan/categories'));
        }

        // Get current step data
        $currentStepData = null;
        $stepFields = [];

        if ($formStructure->is_multi_step && !empty($formStructure->steps)) {
            // Multi-step form - get fields for specific step
            $stepIndex = $stepNumber - 1;
            if (isset($formStructure->steps[$stepIndex])) {
                $currentStepData = $formStructure->steps[$stepIndex];
                $stepFields = $currentStepData->fields ?? [];
            }
        } else {
            // Single-step form - get all fields
            $stepFields = $formStructure->fields ?? [];
        }

        // Get category and plan info
        $category = LoanCategory::findById($appSession['category_id']);
        $plan = LoanPlan::findById($appSession['plan_id']);

        // Get saved data from session
        $savedData = Session::get('application_data', []);

        ob_start();
        include __DIR__ . '/../views/public/loan/application.php';
        $content = ob_get_clean();

        $title = lang() === 'en' ? 'Loan Application - Step ' . $stepNumber : 'قرض کی درخواست - مرحلہ ' . $stepNumber;
        include __DIR__ . '/../views/layouts/public.php';
    }

    public function saveStep($stepNumber) {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', lang() === 'en' ? 'Invalid token' : 'غلط ٹوکن');
            redirect(baseUrl('loan/step/' . $stepNumber));
        }

        $appSession = Session::get('loan_application');
        if (!$appSession) {
            redirect(baseUrl('loan/categories'));
        }

        $stepNumber = (int)$stepNumber;

        // Get current saved data and merge with new data
        $currentData = Session::get('application_data', []);

        // Process POST data (exclude csrf_token)
        foreach ($_POST as $key => $value) {
            if ($key !== 'csrf_token') {
                $currentData[$key] = $value;
            }
        }

        Session::set('application_data', $currentData);

        // Handle file uploads
        if (!empty($_FILES)) {
            $this->handleFileUploads($stepNumber);
        }

        // Determine next action
        $totalSteps = $appSession['total_steps'];

        if ($stepNumber >= $totalSteps) {
            // Last step - go to review
            $appSession['current_step'] = $totalSteps + 1; // Mark as completed
            Session::set('loan_application', $appSession);
            redirect(baseUrl('loan/review'));
        } else {
            // Move to next step
            $appSession['current_step'] = $stepNumber + 1;
            Session::set('loan_application', $appSession);
            redirect(baseUrl('loan/step/' . ($stepNumber + 1)));
        }
    }

    public function reviewApplication() {
        $appSession = Session::get('loan_application');
        $savedData = Session::get('application_data', []);

        if (!$appSession || empty($savedData)) {
            redirect(baseUrl('loan/categories'));
        }

        $category = LoanCategory::findById($appSession['category_id']);
        $plan = LoanPlan::findById($appSession['plan_id']);
        $formStructure = Form::getFullStructure($appSession['form_id']);

        ob_start();
        include __DIR__ . '/../views/public/loan/review.php';
        $content = ob_get_clean();

        $title = lang() === 'en' ? 'Review Application' : 'درخواست کا جائزہ';
        include __DIR__ . '/../views/layouts/public.php';
    }

    public function submitApplication() {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', lang() === 'en' ? 'Invalid token' : 'غلط ٹوکن');
            redirect(baseUrl('loan/review'));
        }

        $appSession = Session::get('loan_application');
        $savedData = Session::get('application_data', []);
        $uploadedFiles = Session::get('uploaded_files', []);

        if (!$appSession || empty($savedData)) {
            redirect(baseUrl('loan/categories'));
        }

        try {
            Database::beginTransaction();

            // Get plan to get loan amount
            $plan = LoanPlan::findById($appSession['plan_id']);

            // Create application
            $applicationId = Application::create([
                'user_id' => userId(),
                'category_id' => $appSession['category_id'],
                'plan_id' => $appSession['plan_id'],
                'loan_amount' => $plan->max_amount ?? 0,
                'status' => 'pending',
                'submitted_at' => date('Y-m-d H:i:s')
            ]);

            // Save form data (EAV pattern)
            $fields = Database::fetchAll(
                "SELECT * FROM form_fields WHERE form_id = :form_id",
                [':form_id' => $appSession['form_id']]
            );

            foreach ($fields as $field) {
                if (isset($savedData[$field->field_name])) {
                    $value = $savedData[$field->field_name];
                    // Handle arrays (checkboxes)
                    if (is_array($value)) {
                        $value = json_encode($value);
                    }
                    ApplicationData::save($applicationId, $field->id, $value);
                }
            }

            // Save uploaded documents
            foreach ($uploadedFiles as $fieldName => $fileInfo) {
                if (is_array($fileInfo) && isset($fileInfo['path'])) {
                    Document::create([
                        'application_id' => $applicationId,
                        'field_name' => $fieldName,
                        'file_path' => $fileInfo['path'],
                        'original_name' => $fileInfo['original_name'] ?? basename($fileInfo['path']),
                        'file_type' => $fileInfo['type'] ?? 'application/octet-stream',
                        'file_size' => $fileInfo['size'] ?? 0
                    ]);
                }
            }

            Database::commit();

            // Clear session data
            Session::remove('loan_application');
            Session::remove('application_data');
            Session::remove('uploaded_files');

            // Send notification emails
            try {
                $notification = new NotificationService();
                $user = Database::fetch(
                    "SELECT * FROM users WHERE id = :id",
                    [':id' => userId()]
                );

                $category = LoanCategory::findById($appSession['category_id']);

                $notification->sendApplicationSubmitted([
                    'id' => $applicationId,
                    'category_name' => $category->name_en ?? 'Loan',
                    'plan_name' => $plan->name_en ?? 'Standard',
                    'loan_amount' => $plan->max_amount ?? 0
                ], [
                    'email' => $user->email ?? '',
                    'full_name' => $user->full_name ?? ''
                ]);
            } catch (Exception $e) {
                // Email failure should not affect application submission
                error_log('Email notification failed: ' . $e->getMessage());
            }

            Session::flash('success', lang() === 'en'
                ? 'Application submitted successfully! Application ID: #' . $applicationId
                : 'درخواست کامیابی سے جمع ہو گئی! درخواست نمبر: #' . $applicationId);

            redirect(baseUrl('/'));

        } catch (Exception $e) {
            Database::rollback();
            error_log('Application submission error: ' . $e->getMessage());
            Session::flash('error', lang() === 'en' ? 'Submission failed. Please try again.' : 'جمع کرانا ناکام۔ دوبارہ کوشش کریں۔');
            redirect(baseUrl('loan/review'));
        }
    }

    private function handleFileUploads($stepNumber) {
        foreach ($_FILES as $fieldName => $file) {
            if ($file['error'] === UPLOAD_ERR_OK && $file['size'] > 0) {
                $uploader = new FileUpload();
                $result = $uploader->upload($file, 'documents');

                if ($result && $result['success']) {
                    $files = Session::get('uploaded_files', []);
                    $files[$fieldName] = [
                        'path' => $result['path'],
                        'original_name' => $file['name'],
                        'type' => $file['type'],
                        'size' => $file['size']
                    ];
                    Session::set('uploaded_files', $files);
                }
            }
        }
    }
}
