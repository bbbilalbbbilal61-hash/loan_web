<?php
$currentLang = lang();
$totalSteps = $appSession['total_steps'] ?? 1;
$isMultiStep = $appSession['is_multi_step'] ?? false;
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Application Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h4 class="mb-1">
                                <i class="fas fa-file-alt text-primary me-2"></i>
                                <?php echo $currentLang === 'en' ? 'Loan Application Form' : 'قرض کی درخواست فارم'; ?>
                            </h4>
                            <p class="text-muted mb-0">
                                <?php echo e($currentLang === 'en' ? ($category->name_en ?? 'Loan') : ($category->name_ur ?? 'قرض')); ?>
                                -
                                <?php echo e($currentLang === 'en' ? ($plan->name_en ?? 'Standard') : ($plan->name_ur ?? 'سٹینڈرڈ')); ?>
                            </p>
                        </div>
                        <a href="<?php echo baseUrl('loan/categories'); ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>
                            <?php echo $currentLang === 'en' ? 'Cancel' : 'منسوخ'; ?>
                        </a>
                    </div>
                </div>
            </div>

            <?php if ($isMultiStep && $totalSteps > 1): ?>
            <!-- Step Progress Bar -->
            <div class="card shadow-sm mb-4">
                <div class="card-body py-4">
                    <div class="step-progress-container">
                        <div class="step-progress">
                            <?php for ($i = 1; $i <= $totalSteps; $i++): ?>
                                <?php
                                $stepClass = '';
                                if ($i < $stepNumber) {
                                    $stepClass = 'completed';
                                } elseif ($i == $stepNumber) {
                                    $stepClass = 'active';
                                }

                                $stepName = '';
                                if (isset($formStructure->steps[$i - 1])) {
                                    $step = $formStructure->steps[$i - 1];
                                    $stepName = $currentLang === 'en' ? $step->step_name_en : $step->step_name_ur;
                                }
                                ?>
                                <div class="step-item <?php echo $stepClass; ?>">
                                    <div class="step-circle">
                                        <?php if ($i < $stepNumber): ?>
                                            <i class="fas fa-check"></i>
                                        <?php else: ?>
                                            <?php echo $i; ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="step-label"><?php echo e($stepName); ?></div>
                                </div>
                                <?php if ($i < $totalSteps): ?>
                                    <div class="step-line <?php echo $i < $stepNumber ? 'completed' : ''; ?>"></div>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Main Form Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <?php if ($isMultiStep && $currentStepData): ?>
                            <span class="badge bg-white text-primary me-2"><?php echo $stepNumber; ?>/<?php echo $totalSteps; ?></span>
                            <?php echo e($currentLang === 'en' ? $currentStepData->step_name_en : $currentStepData->step_name_ur); ?>
                        <?php else: ?>
                            <?php echo $currentLang === 'en' ? 'Application Details' : 'درخواست کی تفصیلات'; ?>
                        <?php endif; ?>
                    </h5>
                </div>

                <div class="card-body p-4">
                    <?php if ($isMultiStep && $currentStepData && ($currentStepData->description_en || $currentStepData->description_ur)): ?>
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            <?php echo e($currentLang === 'en' ? $currentStepData->description_en : $currentStepData->description_ur); ?>
                        </div>
                    <?php endif; ?>

                    <div class="instruction-banner mb-4">
                        <i class="fas fa-exclamation-circle text-warning me-2"></i>
                        <?php echo $currentLang === 'en'
                            ? 'Please fill all required fields marked with (*)'
                            : 'براہ کرم (*) سے نشان زد تمام ضروری فیلڈز پُر کریں'; ?>
                    </div>

                    <form method="POST" action="<?php echo baseUrl('loan/step/' . $stepNumber); ?>" enctype="multipart/form-data" id="stepForm">
                        <?php echo csrfField(); ?>

                        <div class="row g-3">
                            <?php
                            // Render fields for current step
                            $validationErrors = Session::get('validation_errors', []);

                            foreach ($stepFields as $field):
                                $fieldName = $field->field_name;
                                $fieldValue = $savedData[$fieldName] ?? old($fieldName);
                                $hasError = isset($validationErrors[$fieldName]);
                                $errorClass = $hasError ? 'is-invalid' : '';

                                $label = $currentLang === 'en' ? $field->label_en : $field->label_ur;
                                $placeholder = $currentLang === 'en' ? ($field->placeholder_en ?? '') : ($field->placeholder_ur ?? '');
                                $helpText = $currentLang === 'en' ? ($field->help_text_en ?? '') : ($field->help_text_ur ?? '');

                                $options = [];
                                if ($field->options) {
                                    $options = is_string($field->options) ? json_decode($field->options, true) : (array)$field->options;
                                }

                                $colClass = 'col-md-' . ($field->column_width ?? 12);
                            ?>
                                <div class="<?php echo $colClass; ?>">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-medium">
                                            <?php echo e($label); ?>
                                            <?php if ($field->is_required): ?>
                                                <span class="text-danger">*</span>
                                            <?php endif; ?>
                                        </label>

                                        <?php switch ($field->field_type):
                                            case 'text': ?>
                                                <input type="text" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       placeholder="<?php echo e($placeholder); ?>"
                                                       value="<?php echo e($fieldValue); ?>"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <?php break; ?>

                                            <?php case 'cnic': ?>
                                                <input type="text" name="<?php echo $fieldName; ?>"
                                                       class="form-control cnic-input <?php echo $errorClass; ?>"
                                                       placeholder="xxxxx-xxxxxxx-x"
                                                       value="<?php echo e($fieldValue); ?>"
                                                       pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
                                                       maxlength="15"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <?php break; ?>

                                            <?php case 'email': ?>
                                                <input type="email" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       placeholder="<?php echo e($placeholder); ?>"
                                                       value="<?php echo e($fieldValue); ?>"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <?php break; ?>

                                            <?php case 'phone': ?>
                                                <input type="tel" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       placeholder="03001234567"
                                                       value="<?php echo e($fieldValue); ?>"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <?php break; ?>

                                            <?php case 'number': ?>
                                                <input type="number" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       placeholder="<?php echo e($placeholder); ?>"
                                                       value="<?php echo e($fieldValue); ?>"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <?php break; ?>

                                            <?php case 'date': ?>
                                                <input type="date" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       value="<?php echo e($fieldValue); ?>"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <?php break; ?>

                                            <?php case 'textarea': ?>
                                                <textarea name="<?php echo $fieldName; ?>"
                                                          class="form-control <?php echo $errorClass; ?>"
                                                          placeholder="<?php echo e($placeholder); ?>"
                                                          rows="4"
                                                          <?php echo $field->is_required ? 'required' : ''; ?>><?php echo e($fieldValue); ?></textarea>
                                                <?php break; ?>

                                            <?php case 'select':
                                            case 'dropdown': ?>
                                                <select name="<?php echo $fieldName; ?>"
                                                        class="form-select <?php echo $errorClass; ?>"
                                                        <?php echo $field->is_required ? 'required' : ''; ?>>
                                                    <option value="">-- <?php echo $currentLang === 'en' ? 'Select' : 'منتخب کریں'; ?> --</option>
                                                    <?php foreach ($options as $key => $opt):
                                                        $optValue = is_array($opt) ? ($opt['value'] ?? $key) : $key;
                                                        $optLabel = is_array($opt) ? ($currentLang === 'en' ? ($opt['label_en'] ?? $opt['label'] ?? $key) : ($opt['label_ur'] ?? $opt['label'] ?? $key)) : $opt;
                                                        $selected = ($fieldValue == $optValue) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo e($optValue); ?>" <?php echo $selected; ?>><?php echo e($optLabel); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php break; ?>

                                            <?php case 'radio': ?>
                                                <div class="mt-2">
                                                    <?php foreach ($options as $key => $opt):
                                                        $optValue = is_array($opt) ? ($opt['value'] ?? $key) : $key;
                                                        $optLabel = is_array($opt) ? ($currentLang === 'en' ? ($opt['label_en'] ?? $opt['label'] ?? $key) : ($opt['label_ur'] ?? $opt['label'] ?? $key)) : $opt;
                                                        $checked = ($fieldValue == $optValue) ? 'checked' : '';
                                                        $radioId = $fieldName . '_' . $key;
                                                    ?>
                                                        <div class="form-check">
                                                            <input type="radio" name="<?php echo $fieldName; ?>" id="<?php echo $radioId; ?>"
                                                                   class="form-check-input <?php echo $errorClass; ?>"
                                                                   value="<?php echo e($optValue); ?>" <?php echo $checked; ?>
                                                                   <?php echo $field->is_required ? 'required' : ''; ?>>
                                                            <label class="form-check-label" for="<?php echo $radioId; ?>"><?php echo e($optLabel); ?></label>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php break; ?>

                                            <?php case 'checkbox': ?>
                                                <div class="mt-2">
                                                    <?php
                                                    $checkedValues = is_array($fieldValue) ? $fieldValue : [];
                                                    foreach ($options as $key => $opt):
                                                        $optValue = is_array($opt) ? ($opt['value'] ?? $key) : $key;
                                                        $optLabel = is_array($opt) ? ($currentLang === 'en' ? ($opt['label_en'] ?? $opt['label'] ?? $key) : ($opt['label_ur'] ?? $opt['label'] ?? $key)) : $opt;
                                                        $checked = in_array($optValue, $checkedValues) ? 'checked' : '';
                                                        $checkId = $fieldName . '_' . $key;
                                                    ?>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="<?php echo $fieldName; ?>[]" id="<?php echo $checkId; ?>"
                                                                   class="form-check-input <?php echo $errorClass; ?>"
                                                                   value="<?php echo e($optValue); ?>" <?php echo $checked; ?>>
                                                            <label class="form-check-label" for="<?php echo $checkId; ?>"><?php echo e($optLabel); ?></label>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php break; ?>

                                            <?php case 'file': ?>
                                                <input type="file" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       accept=".jpg,.jpeg,.png,.pdf"
                                                       <?php echo $field->is_required ? 'required' : ''; ?>>
                                                <small class="text-muted">
                                                    <?php echo $currentLang === 'en' ? 'Allowed: JPG, PNG, PDF (Max 5MB)' : 'اجازت شدہ: JPG, PNG, PDF (زیادہ سے زیادہ 5MB)'; ?>
                                                </small>
                                                <?php
                                                $uploadedFiles = Session::get('uploaded_files', []);
                                                if (isset($uploadedFiles[$fieldName])):
                                                ?>
                                                    <div class="mt-2">
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i>
                                                            <?php echo e($uploadedFiles[$fieldName]['original_name'] ?? 'File uploaded'); ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                                <?php break; ?>

                                            <?php default: ?>
                                                <input type="text" name="<?php echo $fieldName; ?>"
                                                       class="form-control <?php echo $errorClass; ?>"
                                                       value="<?php echo e($fieldValue); ?>">
                                        <?php endswitch; ?>

                                        <?php if ($helpText): ?>
                                            <small class="form-text text-muted"><?php echo e($helpText); ?></small>
                                        <?php endif; ?>

                                        <?php if ($hasError): ?>
                                            <div class="invalid-feedback"><?php echo e($validationErrors[$fieldName][0] ?? 'Invalid input'); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <div>
                                <?php if ($stepNumber > 1): ?>
                                    <a href="<?php echo baseUrl('loan/step/' . ($stepNumber - 1)); ?>" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>
                                        <?php echo $currentLang === 'en' ? 'Previous' : 'پچھلا'; ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <?php if ($stepNumber >= $totalSteps): ?>
                                        <?php echo $currentLang === 'en' ? 'Review Application' : 'جائزہ لیں'; ?>
                                        <i class="fas fa-check-circle ms-2"></i>
                                    <?php else: ?>
                                        <?php echo $currentLang === 'en' ? 'Next Step' : 'اگلا مرحلہ'; ?>
                                        <i class="fas fa-arrow-right ms-2"></i>
                                    <?php endif; ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Step Progress Styles */
.step-progress-container {
    padding: 0 20px;
}

.step-progress {
    display: flex;
    align-items: center;
    justify-content: center;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 1;
}

.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    border: 3px solid #e9ecef;
    transition: all 0.3s;
}

.step-item.active .step-circle {
    background: #0D6D4E;
    color: white;
    border-color: #0D6D4E;
    box-shadow: 0 0 0 4px rgba(13, 109, 78, 0.2);
}

.step-item.completed .step-circle {
    background: #28a745;
    color: white;
    border-color: #28a745;
}

.step-label {
    margin-top: 8px;
    font-size: 12px;
    color: #6c757d;
    text-align: center;
    max-width: 100px;
}

.step-item.active .step-label {
    color: #0D6D4E;
    font-weight: 600;
}

.step-item.completed .step-label {
    color: #28a745;
}

.step-line {
    flex: 1;
    height: 3px;
    background: #e9ecef;
    margin: 0 10px;
    margin-bottom: 28px;
    min-width: 50px;
    max-width: 150px;
}

.step-line.completed {
    background: #28a745;
}

.instruction-banner {
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 14px;
}

.card-header.bg-primary {
    background: linear-gradient(135deg, #0D6D4E 0%, #0a5c42 100%) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .step-label {
        display: none;
    }

    .step-line {
        min-width: 30px;
        margin-bottom: 0;
    }

    .step-circle {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
}
</style>

<script>
// CNIC auto-formatting
document.querySelectorAll('.cnic-input').forEach(function(input) {
    input.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');

        if (value.length > 5) {
            value = value.substring(0, 5) + '-' + value.substring(5);
        }
        if (value.length > 13) {
            value = value.substring(0, 13) + '-' + value.substring(13);
        }
        if (value.length > 15) {
            value = value.substring(0, 15);
        }

        e.target.value = value;
    });
});

// Form validation before submit
document.getElementById('stepForm').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (!isValid) {
        e.preventDefault();
        alert('<?php echo $currentLang === "en" ? "Please fill all required fields" : "براہ کرم تمام ضروری فیلڈز پُر کریں"; ?>');
    }
});
</script>
