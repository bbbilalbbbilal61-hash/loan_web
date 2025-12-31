<?php
/**
 * Form Builder Controller - Complete Visual Builder
 * Admin interface for creating dynamic forms with drag-drop
 */

require_once __DIR__ . '/../../models/Form.php';
require_once __DIR__ . '/../../models/FormStep.php';
require_once __DIR__ . '/../../models/FormField.php';

class FormBuilderController {
    public function __construct() {
        Router::requireAdmin();
    }

    /**
     * List all forms
     */
    public function index() {
        $forms = Form::getAll();

        ob_start();
        include __DIR__ . '/../../views/admin/forms/index.php';
        $content = ob_get_clean();

        $title = 'Form Builder - Admin Panel';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Show create form
     */
    public function create() {
        ob_start();
        include __DIR__ . '/../../views/admin/forms/create.php';
        $content = ob_get_clean();

        $title = 'Create Form - Admin Panel';
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Store new form
     */
    public function store() {
        Session::validateCSRFToken($_POST['csrf_token'] ?? '');

        $validator = new Validator($_POST);
        $validator->required('form_name')->required('form_type');

        if ($validator->fails()) {
            Session::flash('error', 'Please fill all required fields');
            redirect(baseUrl('admin/forms/create'));
            return;
        }

        try {
            $formId = Form::create([
                'form_type' => $_POST['form_type'],
                'form_name' => $_POST['form_name'],
                'description' => $_POST['description'] ?? null,
                'is_multi_step' => isset($_POST['is_multi_step']) ? true : false,
                'is_active' => isset($_POST['is_active']) ? true : false
            ]);

            Session::flash('success', 'Form created successfully! Now add fields.');
            redirect(baseUrl('admin/forms/builder/' . $formId));
        } catch (Exception $e) {
            Session::flash('error', 'Failed to create form: ' . $e->getMessage());
            redirect(baseUrl('admin/forms/create'));
        }
    }

    /**
     * Edit form (redirects to visual builder)
     * Route: GET /admin/forms/edit/{id}
     */
    public function edit($id) {
        $form = Form::findById($id);

        if (!$form) {
            Session::flash('error', 'Form not found');
            redirect(baseUrl('admin/forms'));
        }

        // Redirect to visual builder which is the actual form editor
        redirect(baseUrl('admin/forms/builder/' . $id));
    }

    /**
     * Update form (redirects to visual builder)
     * Route: POST /admin/forms/edit/{id}
     */
    public function update($id) {
        if (!Session::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid token');
            redirect(baseUrl('admin/forms'));
        }

        $form = Form::findById($id);

        if (!$form) {
            Session::flash('error', 'Form not found');
            redirect(baseUrl('admin/forms'));
        }

        try {
            Form::update($id, [
                'form_name' => $_POST['form_name'],
                'description' => $_POST['description'] ?? null,
                'is_multi_step' => isset($_POST['is_multi_step']) ? true : false,
                'is_active' => isset($_POST['is_active']) ? true : false
            ]);

            Session::flash('success', 'Form updated successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to update form: ' . $e->getMessage());
        }

        // Redirect to visual builder
        redirect(baseUrl('admin/forms/builder/' . $id));
    }

    /**
     * Visual form builder interface
     */
    public function builder($id) {
        $form = Form::getFullStructure($id);

        if (!$form) {
            Session::flash('error', 'Form not found');
            redirect(baseUrl('admin/forms'));
            return;
        }

        // Get all field types
        $fieldTypes = $this->getFieldTypes();

        ob_start();
        include __DIR__ . '/../../views/admin/forms/builder.php';
        $content = ob_get_clean();

        $title = 'Form Builder: ' . $form->form_name;
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Add field to form (AJAX)
     */
    public function addField($formId) {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            // Validate required fields
            if (empty($data['field_name']) || empty($data['label_en'])) {
                echo json_encode(['success' => false, 'error' => 'Field name and English label are required']);
                exit;
            }

            // Process validation rules - filter out empty values
            $validationRules = null;
            if (!empty($data['validation_rules']) && is_array($data['validation_rules'])) {
                $rules = array_filter($data['validation_rules'], function($v) {
                    return $v !== null && $v !== '';
                });
                $validationRules = !empty($rules) ? json_encode($rules) : null;
            }

            // Process options
            $options = null;
            if (!empty($data['options']) && is_array($data['options'])) {
                $options = json_encode($data['options']);
            }

            $fieldData = [
                'form_id' => $formId,
                'step_id' => !empty($data['step_id']) ? $data['step_id'] : null,
                'field_name' => $data['field_name'],
                'field_type' => $data['field_type'],
                'label_en' => $data['label_en'],
                'label_ur' => !empty($data['label_ur']) ? $data['label_ur'] : $data['label_en'], // Default to English if Urdu empty
                'placeholder_en' => !empty($data['placeholder_en']) ? $data['placeholder_en'] : null,
                'placeholder_ur' => !empty($data['placeholder_ur']) ? $data['placeholder_ur'] : null,
                'is_required' => !empty($data['is_required']) ? true : false,
                'validation_rules' => $validationRules,
                'options' => $options,
                'display_order' => !empty($data['display_order']) ? $data['display_order'] : FormField::getNextOrder($formId),
                'column_width' => !empty($data['column_width']) ? (int)$data['column_width'] : 12,
                'help_text_en' => !empty($data['help_text_en']) ? $data['help_text_en'] : null,
                'help_text_ur' => !empty($data['help_text_ur']) ? $data['help_text_ur'] : null
            ];

            $fieldId = FormField::create($fieldData);

            echo json_encode(['success' => true, 'field_id' => $fieldId]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Update field (AJAX)
     */
    public function updateField($fieldId) {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            // Validate required fields
            if (empty($data['field_name']) || empty($data['label_en'])) {
                echo json_encode(['success' => false, 'error' => 'Field name and English label are required']);
                exit;
            }

            // Process validation rules - filter out empty values
            $validationRules = null;
            if (!empty($data['validation_rules']) && is_array($data['validation_rules'])) {
                $rules = array_filter($data['validation_rules'], function($v) {
                    return $v !== null && $v !== '';
                });
                $validationRules = !empty($rules) ? json_encode($rules) : null;
            }

            // Process options
            $options = null;
            if (!empty($data['options']) && is_array($data['options'])) {
                $options = json_encode($data['options']);
            }

            $fieldData = [
                'field_name' => $data['field_name'],
                'field_type' => $data['field_type'],
                'label_en' => $data['label_en'],
                'label_ur' => !empty($data['label_ur']) ? $data['label_ur'] : $data['label_en'],
                'placeholder_en' => !empty($data['placeholder_en']) ? $data['placeholder_en'] : null,
                'placeholder_ur' => !empty($data['placeholder_ur']) ? $data['placeholder_ur'] : null,
                'is_required' => !empty($data['is_required']) ? true : false,
                'validation_rules' => $validationRules,
                'options' => $options,
                'display_order' => !empty($data['display_order']) ? $data['display_order'] : 1,
                'column_width' => !empty($data['column_width']) ? (int)$data['column_width'] : 12,
                'help_text_en' => !empty($data['help_text_en']) ? $data['help_text_en'] : null,
                'help_text_ur' => !empty($data['help_text_ur']) ? $data['help_text_ur'] : null
            ];

            FormField::update($fieldId, $fieldData);

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Delete field (AJAX)
     */
    public function deleteField($fieldId) {
        header('Content-Type: application/json');

        try {
            FormField::delete($fieldId);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Reorder fields (AJAX)
     */
    public function reorderFields() {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $order = $data['order'] ?? [];

            foreach ($order as $index => $fieldId) {
                FormField::update($fieldId, ['display_order' => $index + 1]);
            }

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Add step to form (AJAX)
     */
    public function addStep($formId) {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $stepData = [
                'form_id' => $formId,
                'step_number' => $data['step_number'],
                'step_name_en' => $data['step_name_en'],
                'step_name_ur' => $data['step_name_ur'],
                'description_en' => $data['description_en'] ?? null,
                'description_ur' => $data['description_ur'] ?? null,
                'display_order' => $data['display_order'] ?? FormStep::getNextOrder($formId)
            ];

            $stepId = FormStep::create($stepData);

            echo json_encode(['success' => true, 'step_id' => $stepId]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Get field types for form builder
     */
    private function getFieldTypes() {
        return [
            ['type' => 'text', 'icon' => 'fa-font', 'label' => 'Text Input'],
            ['type' => 'cnic', 'icon' => 'fa-id-card', 'label' => 'CNIC'],
            ['type' => 'email', 'icon' => 'fa-envelope', 'label' => 'Email'],
            ['type' => 'phone', 'icon' => 'fa-phone', 'label' => 'Phone'],
            ['type' => 'date', 'icon' => 'fa-calendar', 'label' => 'Date'],
            ['type' => 'number', 'icon' => 'fa-hashtag', 'label' => 'Number'],
            ['type' => 'textarea', 'icon' => 'fa-align-left', 'label' => 'Textarea'],
            ['type' => 'dropdown', 'icon' => 'fa-caret-square-down', 'label' => 'Dropdown'],
            ['type' => 'radio', 'icon' => 'fa-dot-circle', 'label' => 'Radio Buttons'],
            ['type' => 'checkbox', 'icon' => 'fa-check-square', 'label' => 'Checkboxes'],
            ['type' => 'file', 'icon' => 'fa-file-upload', 'label' => 'File Upload']
        ];
    }

    /**
     * Update form settings (AJAX)
     */
    public function updateForm($formId) {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $formData = [
                'form_name' => $data['form_name'] ?? null,
                'description' => !empty($data['description']) ? $data['description'] : null,
                'is_multi_step' => !empty($data['is_multi_step']) ? true : false,
                'is_active' => !empty($data['is_active']) ? true : false
            ];

            // Remove null values (only update provided fields)
            $formData = array_filter($formData, function($v) {
                return $v !== null;
            });

            if (!empty($formData)) {
                Form::update($formId, $formData);
            }

            echo json_encode(['success' => true, 'message' => 'Form saved successfully']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Preview form (shows how form will look to users)
     */
    public function preview($formId) {
        $form = Form::getFullStructure($formId);

        if (!$form) {
            Session::flash('error', 'Form not found');
            redirect(baseUrl('admin/forms'));
            return;
        }

        // Get current language
        $currentLang = lang();

        ob_start();
        include __DIR__ . '/../../views/admin/forms/preview.php';
        $content = ob_get_clean();

        $title = 'Preview: ' . $form->form_name;
        include __DIR__ . '/../../views/layouts/admin.php';
    }

    /**
     * Get form data as JSON (for AJAX loading)
     */
    public function getFormData($formId) {
        header('Content-Type: application/json');

        try {
            $form = Form::getFullStructure($formId);

            if (!$form) {
                echo json_encode(['success' => false, 'error' => 'Form not found']);
                exit;
            }

            echo json_encode([
                'success' => true,
                'form' => $form
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Get single field data (for editing)
     */
    public function getField($fieldId) {
        header('Content-Type: application/json');

        try {
            $field = FormField::findById($fieldId);

            if (!$field) {
                echo json_encode(['success' => false, 'error' => 'Field not found']);
                exit;
            }

            // Parse JSON fields
            $field->validation_rules = $field->validation_rules ? json_decode($field->validation_rules, true) : [];
            $field->options = $field->options ? json_decode($field->options, true) : [];

            echo json_encode([
                'success' => true,
                'field' => $field
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Delete form
     */
    public function delete($id) {
        Session::validateCSRFToken($_POST['csrf_token'] ?? '');

        try {
            Form::delete($id);
            Session::flash('success', 'Form deleted successfully');
        } catch (Exception $e) {
            Session::flash('error', 'Failed to delete form');
        }

        redirect(baseUrl('admin/forms'));
    }

    /**
     * Get step data (AJAX)
     */
    public function getStep($stepId) {
        header('Content-Type: application/json');

        try {
            $step = FormStep::findById($stepId);

            if (!$step) {
                echo json_encode(['success' => false, 'error' => 'Step not found']);
                exit;
            }

            echo json_encode([
                'success' => true,
                'step' => $step
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Update step (AJAX)
     */
    public function updateStep($stepId) {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['step_name_en'])) {
                echo json_encode(['success' => false, 'error' => 'Step name is required']);
                exit;
            }

            $stepData = [
                'step_name_en' => $data['step_name_en'],
                'step_name_ur' => $data['step_name_ur'] ?? $data['step_name_en'],
                'description_en' => $data['description_en'] ?? null,
                'description_ur' => $data['description_ur'] ?? null
            ];

            if (isset($data['display_order'])) {
                $stepData['display_order'] = (int)$data['display_order'];
            }

            FormStep::update($stepId, $stepData);

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Delete step (AJAX)
     */
    public function deleteStep($stepId) {
        header('Content-Type: application/json');

        try {
            // Delete all fields in this step first
            $fields = FormField::getByStepId($stepId);
            foreach ($fields as $field) {
                FormField::delete($field->id);
            }

            // Delete the step
            FormStep::delete($stepId);

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Reorder steps (AJAX)
     */
    public function reorderSteps() {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $order = $data['order'] ?? [];

            foreach ($order as $index => $stepId) {
                FormStep::update($stepId, [
                    'display_order' => $index + 1,
                    'step_number' => $index + 1
                ]);
            }

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Get fields for a specific step (AJAX)
     */
    public function getStepFields($stepId) {
        header('Content-Type: application/json');

        try {
            if ($stepId == 0) {
                // Get fields without a step (non-multi-step form)
                $step = FormStep::findById($stepId);
                if ($step) {
                    $fields = FormField::getByFormId($step->form_id);
                } else {
                    $fields = [];
                }
            } else {
                $fields = FormField::getByStepId($stepId);
            }

            // Parse JSON fields
            foreach ($fields as $field) {
                $field->validation_rules = $field->validation_rules ? json_decode($field->validation_rules, true) : [];
                $field->options = $field->options ? json_decode($field->options, true) : [];
            }

            echo json_encode([
                'success' => true,
                'fields' => $fields
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Duplicate field (AJAX)
     */
    public function duplicateField($fieldId) {
        header('Content-Type: application/json');

        try {
            $field = FormField::findById($fieldId);

            if (!$field) {
                echo json_encode(['success' => false, 'error' => 'Field not found']);
                exit;
            }

            // Create duplicate data
            $fieldData = [
                'form_id' => $field->form_id,
                'step_id' => $field->step_id,
                'field_name' => $field->field_name . '_copy_' . time(),
                'field_type' => $field->field_type,
                'label_en' => $field->label_en . ' (Copy)',
                'label_ur' => $field->label_ur ? $field->label_ur . ' (نقل)' : null,
                'placeholder_en' => $field->placeholder_en,
                'placeholder_ur' => $field->placeholder_ur,
                'is_required' => $field->is_required,
                'validation_rules' => $field->validation_rules,
                'options' => $field->options,
                'display_order' => FormField::getNextOrder($field->form_id, $field->step_id),
                'column_width' => $field->column_width,
                'help_text_en' => $field->help_text_en,
                'help_text_ur' => $field->help_text_ur
            ];

            $newFieldId = FormField::create($fieldData);

            // Get the newly created field
            $newField = FormField::findById($newFieldId);
            $newField->validation_rules = $newField->validation_rules ? json_decode($newField->validation_rules, true) : [];
            $newField->options = $newField->options ? json_decode($newField->options, true) : [];

            echo json_encode([
                'success' => true,
                'field_id' => $newFieldId,
                'field' => $newField
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}
