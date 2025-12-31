<!-- Form Preview -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><?php echo e($form->form_name); ?></h2>
        <p class="text-muted mb-0">
            <i class="fas fa-eye me-1"></i>
            Form Preview - This is how users will see your form
        </p>
    </div>
    <div>
        <a href="<?php echo baseUrl('admin/forms/builder/' . $form->id); ?>" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i>Back to Builder
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" onclick="switchLanguage('en')" id="btnLangEn">
                English
            </button>
            <button type="button" class="btn btn-outline-primary" onclick="switchLanguage('ur')" id="btnLangUr">
                اردو
            </button>
        </div>
    </div>
</div>

<!-- Preview Container -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0" id="formTitle">
                    <?php echo e($form->form_name); ?>
                </h5>
                <?php if ($form->description): ?>
                <small class="opacity-75"><?php echo e($form->description); ?></small>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <form id="previewForm" onsubmit="return handlePreviewSubmit(event)">

                    <?php if ($form->is_multi_step && !empty($form->steps)): ?>
                        <!-- Multi-Step Form Preview -->
                        <div class="step-indicators mb-4">
                            <div class="d-flex justify-content-between">
                                <?php foreach ($form->steps as $index => $step): ?>
                                <div class="step-indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-step="<?php echo $index; ?>">
                                    <div class="step-number"><?php echo $index + 1; ?></div>
                                    <div class="step-label">
                                        <span class="lang-en"><?php echo e($step->step_name_en); ?></span>
                                        <span class="lang-ur" style="display:none;"><?php echo e($step->step_name_ur); ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php foreach ($form->steps as $stepIndex => $step): ?>
                        <div class="form-step" data-step="<?php echo $stepIndex; ?>" style="<?php echo $stepIndex > 0 ? 'display:none;' : ''; ?>">
                            <h5 class="mb-3 text-primary">
                                <span class="lang-en"><?php echo e($step->step_name_en); ?></span>
                                <span class="lang-ur" style="display:none;"><?php echo e($step->step_name_ur); ?></span>
                            </h5>
                            <?php if ($step->description_en || $step->description_ur): ?>
                            <p class="text-muted mb-4">
                                <span class="lang-en"><?php echo e($step->description_en); ?></span>
                                <span class="lang-ur" style="display:none;"><?php echo e($step->description_ur); ?></span>
                            </p>
                            <?php endif; ?>

                            <div class="row">
                                <?php if (!empty($step->fields)): ?>
                                    <?php foreach ($step->fields as $field): ?>
                                        <?php echo renderPreviewField($field); ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12">
                                        <p class="text-muted text-center py-4">
                                            <i class="fas fa-info-circle me-2"></i>No fields in this step
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Step Navigation -->
                        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                            <button type="button" class="btn btn-secondary" id="prevStepBtn" onclick="prevStep()" style="display:none;">
                                <i class="fas fa-arrow-left me-2"></i>
                                <span class="lang-en">Previous</span>
                                <span class="lang-ur" style="display:none;">پچھلا</span>
                            </button>
                            <button type="button" class="btn btn-primary ms-auto" id="nextStepBtn" onclick="nextStep()">
                                <span class="lang-en">Next</span>
                                <span class="lang-ur" style="display:none;">اگلا</span>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            <button type="submit" class="btn btn-success ms-auto" id="submitBtn" style="display:none;">
                                <i class="fas fa-check me-2"></i>
                                <span class="lang-en">Submit</span>
                                <span class="lang-ur" style="display:none;">جمع کرائیں</span>
                            </button>
                        </div>

                    <?php else: ?>
                        <!-- Single Form Preview -->
                        <div class="row">
                            <?php if (!empty($form->fields)): ?>
                                <?php foreach ($form->fields as $field): ?>
                                    <?php echo renderPreviewField($field); ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No fields added yet. Go back to the builder to add fields.
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($form->fields)): ?>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check me-2"></i>
                                <span class="lang-en">Submit Form</span>
                                <span class="lang-ur" style="display:none;">فارم جمع کرائیں</span>
                            </button>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <!-- Preview Info -->
        <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Preview Mode:</strong> This form will not submit any data. It's only for visual preview purposes.
        </div>
    </div>
</div>

<style>
/* Step Indicators */
.step-indicators {
    position: relative;
}
.step-indicators::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 2px;
    background: #e0e0e0;
    z-index: 0;
}
.step-indicator {
    position: relative;
    z-index: 1;
    text-align: center;
    flex: 1;
}
.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    font-weight: 600;
    transition: all 0.3s;
}
.step-indicator.active .step-number,
.step-indicator.completed .step-number {
    background: #0D6D4E;
    color: white;
}
.step-indicator.completed .step-number::after {
    content: '\f00c';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
}
.step-label {
    font-size: 0.85rem;
    color: #666;
}
.step-indicator.active .step-label {
    color: #0D6D4E;
    font-weight: 600;
}

/* RTL Support */
[dir="rtl"] .step-indicators {
    direction: rtl;
}

/* Form Fields */
.preview-field {
    margin-bottom: 1.5rem;
}
.preview-field label {
    font-weight: 500;
    margin-bottom: 0.5rem;
}
.preview-field .text-danger {
    color: #dc3545;
}
.preview-field .form-text {
    font-size: 0.85rem;
    color: #6c757d;
}

/* Language Buttons */
#btnLangEn.active,
#btnLangUr.active {
    background: #0D6D4E;
    border-color: #0D6D4E;
    color: white;
}
</style>

<script>
let currentStep = 0;
const totalSteps = <?php echo $form->is_multi_step && !empty($form->steps) ? count($form->steps) : 1; ?>;
let currentLang = 'en';

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('btnLangEn').classList.add('active');
    updateStepNavigation();
});

// Switch Language
function switchLanguage(lang) {
    currentLang = lang;

    // Update buttons
    document.getElementById('btnLangEn').classList.toggle('active', lang === 'en');
    document.getElementById('btnLangUr').classList.toggle('active', lang === 'ur');

    // Update all text elements
    document.querySelectorAll('.lang-en').forEach(el => {
        el.style.display = lang === 'en' ? '' : 'none';
    });
    document.querySelectorAll('.lang-ur').forEach(el => {
        el.style.display = lang === 'ur' ? '' : 'none';
    });

    // Update form direction
    const form = document.getElementById('previewForm');
    if (lang === 'ur') {
        form.setAttribute('dir', 'rtl');
        form.classList.add('text-end');
    } else {
        form.removeAttribute('dir');
        form.classList.remove('text-end');
    }
}

// Multi-step Navigation
function nextStep() {
    if (currentStep < totalSteps - 1) {
        // Mark current as completed
        document.querySelectorAll('.step-indicator')[currentStep].classList.add('completed');

        // Hide current step
        document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = 'none';

        // Show next step
        currentStep++;
        document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = '';
        document.querySelectorAll('.step-indicator')[currentStep].classList.add('active');

        updateStepNavigation();
    }
}

function prevStep() {
    if (currentStep > 0) {
        // Hide current step
        document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = 'none';
        document.querySelectorAll('.step-indicator')[currentStep].classList.remove('active');

        // Show previous step
        currentStep--;
        document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = '';
        document.querySelectorAll('.step-indicator')[currentStep].classList.remove('completed');

        updateStepNavigation();
    }
}

function updateStepNavigation() {
    const prevBtn = document.getElementById('prevStepBtn');
    const nextBtn = document.getElementById('nextStepBtn');
    const submitBtn = document.getElementById('submitBtn');

    if (!prevBtn) return; // Single form

    prevBtn.style.display = currentStep > 0 ? '' : 'none';

    if (currentStep === totalSteps - 1) {
        nextBtn.style.display = 'none';
        submitBtn.style.display = '';
    } else {
        nextBtn.style.display = '';
        submitBtn.style.display = 'none';
    }
}

// Handle form submit (preview only)
function handlePreviewSubmit(event) {
    event.preventDefault();

    // Show success message
    Swal.fire({
        icon: 'info',
        title: 'Preview Mode',
        text: 'This is just a preview. In actual use, the form data would be submitted here.',
        confirmButtonColor: '#0D6D4E'
    });

    return false;
}
</script>

<!-- SweetAlert2 for nice alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
/**
 * Render a single preview field
 */
function renderPreviewField($field) {
    $colWidth = $field->column_width ?? 12;
    $required = $field->is_required ? '<span class="text-danger">*</span>' : '';
    $requiredAttr = $field->is_required ? 'required' : '';

    $labelEn = e($field->label_en);
    $labelUr = e($field->label_ur);
    $placeholderEn = e($field->placeholder_en ?? '');
    $placeholderUr = e($field->placeholder_ur ?? '');
    $helpEn = e($field->help_text_en ?? '');
    $helpUr = e($field->help_text_ur ?? '');
    $fieldName = e($field->field_name);

    $html = "<div class=\"col-md-{$colWidth} preview-field\">";
    $html .= "<label class=\"form-label\">";
    $html .= "<span class=\"lang-en\">{$labelEn}</span>";
    $html .= "<span class=\"lang-ur\" style=\"display:none;\">{$labelUr}</span>";
    $html .= " {$required}</label>";

    switch ($field->field_type) {
        case 'text':
        case 'email':
        case 'phone':
            $type = $field->field_type === 'phone' ? 'tel' : $field->field_type;
            $html .= "<input type=\"{$type}\" name=\"{$fieldName}\" class=\"form-control\"
                      placeholder=\"{$placeholderEn}\" data-placeholder-ur=\"{$placeholderUr}\" {$requiredAttr}>";
            break;

        case 'cnic':
            $html .= "<input type=\"text\" name=\"{$fieldName}\" class=\"form-control\"
                      placeholder=\"{$placeholderEn}\" data-placeholder-ur=\"{$placeholderUr}\"
                      pattern=\"[0-9]{5}-[0-9]{7}-[0-9]{1}\" maxlength=\"15\" {$requiredAttr}>";
            $html .= "<div class=\"form-text lang-en\">Format: 00000-0000000-0</div>";
            $html .= "<div class=\"form-text lang-ur\" style=\"display:none;\">فارمیٹ: 00000-0000000-0</div>";
            break;

        case 'number':
            $html .= "<input type=\"number\" name=\"{$fieldName}\" class=\"form-control\"
                      placeholder=\"{$placeholderEn}\" data-placeholder-ur=\"{$placeholderUr}\" {$requiredAttr}>";
            break;

        case 'date':
            $html .= "<input type=\"date\" name=\"{$fieldName}\" class=\"form-control\" {$requiredAttr}>";
            break;

        case 'textarea':
            $html .= "<textarea name=\"{$fieldName}\" class=\"form-control\" rows=\"4\"
                      placeholder=\"{$placeholderEn}\" data-placeholder-ur=\"{$placeholderUr}\" {$requiredAttr}></textarea>";
            break;

        case 'dropdown':
            $options = $field->options ? json_decode($field->options, true) : [];
            $html .= "<select name=\"{$fieldName}\" class=\"form-select\" {$requiredAttr}>";
            $html .= "<option value=\"\">-- Select --</option>";
            foreach ($options as $value => $label) {
                $html .= "<option value=\"{$value}\">{$label}</option>";
            }
            $html .= "</select>";
            break;

        case 'radio':
            $options = $field->options ? json_decode($field->options, true) : [];
            foreach ($options as $value => $label) {
                $html .= "<div class=\"form-check\">";
                $html .= "<input type=\"radio\" name=\"{$fieldName}\" value=\"{$value}\" class=\"form-check-input\" {$requiredAttr}>";
                $html .= "<label class=\"form-check-label\">{$label}</label>";
                $html .= "</div>";
            }
            break;

        case 'checkbox':
            $options = $field->options ? json_decode($field->options, true) : [];
            if (empty($options)) {
                // Single checkbox
                $html .= "<div class=\"form-check\">";
                $html .= "<input type=\"checkbox\" name=\"{$fieldName}\" class=\"form-check-input\" {$requiredAttr}>";
                $html .= "<label class=\"form-check-label\">";
                $html .= "<span class=\"lang-en\">{$labelEn}</span>";
                $html .= "<span class=\"lang-ur\" style=\"display:none;\">{$labelUr}</span>";
                $html .= "</label></div>";
            } else {
                foreach ($options as $value => $label) {
                    $html .= "<div class=\"form-check\">";
                    $html .= "<input type=\"checkbox\" name=\"{$fieldName}[]\" value=\"{$value}\" class=\"form-check-input\">";
                    $html .= "<label class=\"form-check-label\">{$label}</label>";
                    $html .= "</div>";
                }
            }
            break;

        case 'file':
            $html .= "<input type=\"file\" name=\"{$fieldName}\" class=\"form-control\" {$requiredAttr}>";
            break;

        default:
            $html .= "<input type=\"text\" name=\"{$fieldName}\" class=\"form-control\"
                      placeholder=\"{$placeholderEn}\" {$requiredAttr}>";
    }

    // Help text
    if ($helpEn || $helpUr) {
        $html .= "<div class=\"form-text lang-en\">{$helpEn}</div>";
        $html .= "<div class=\"form-text lang-ur\" style=\"display:none;\">{$helpUr}</div>";
    }

    $html .= "</div>";

    return $html;
}
?>
