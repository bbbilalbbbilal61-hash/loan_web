<?php
/**
 * Dynamic Form Renderer Component
 * Renders forms dynamically from database structure
 *
 * Usage:
 * $formId = 1; // or get from database
 * include 'views/components/form-renderer.php';
 */

// Load required models
require_once __DIR__ . '/../../models/Form.php';
require_once __DIR__ . '/../../models/FormStep.php';
require_once __DIR__ . '/../../models/FormField.php';

// Get form structure if not already provided
if (!isset($form) && isset($formId)) {
    $form = Form::getFullStructure($formId);
}

if (!$form) {
    echo '<div class="alert alert-warning">Form not found or inactive</div>';
    return;
}

$currentLang = lang();
$validationErrors = Session::get('validation_errors', []);

/**
 * Render a single field
 */
function renderField($field, $currentLang, $validationErrors, $savedData = []) {
    $fieldName = $field->field_name;
    $fieldValue = $savedData[$fieldName] ?? old($fieldName);
    $hasError = isset($validationErrors[$fieldName]);
    $errorClass = $hasError ? 'is-invalid' : '';

    // Get bilingual labels
    $label = $currentLang === 'en' ? $field->label_en : $field->label_ur;
    $placeholder = $currentLang === 'en' ? $field->placeholder_en : $field->placeholder_ur;
    $helpText = $currentLang === 'en' ? $field->help_text_en : $field->help_text_ur;

    // Parse validation rules and options
    $validationRules = FormField::parseValidationRules($field);
    $options = FormField::parseOptions($field);

    // Column width
    $colClass = 'col-md-' . ($field->column_width ?? 12);

    echo '<div class="' . $colClass . '">';
    echo '<div class="form-group">';

    // Label
    echo '<label class="form-label">';
    echo e($label);
    if ($field->is_required) {
        echo '<span class="required">*</span>';
    }
    echo '</label>';

    // Render field based on type
    switch ($field->field_type) {
        case 'text':
            echo '<input type="text" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'placeholder="' . e($placeholder) . '" ';
            echo 'value="' . e($fieldValue) . '" ';
            if ($field->is_required) echo 'required ';
            if (isset($validationRules['min_length'])) echo 'minlength="' . $validationRules['min_length'] . '" ';
            if (isset($validationRules['max_length'])) echo 'maxlength="' . $validationRules['max_length'] . '" ';
            if (isset($validationRules['pattern'])) echo 'pattern="' . $validationRules['pattern'] . '" ';
            echo '>';
            break;

        case 'cnic':
            echo '<input type="text" name="' . $fieldName . '" class="form-control cnic-input ' . $errorClass . '" ';
            echo 'placeholder="xxxxx-xxxxxxx-x" ';
            echo 'value="' . e($fieldValue) . '" ';
            echo 'pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" ';
            echo 'maxlength="15" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            break;

        case 'email':
            echo '<input type="email" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'placeholder="' . e($placeholder) . '" ';
            echo 'value="' . e($fieldValue) . '" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            break;

        case 'phone':
            echo '<input type="tel" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'placeholder="03001234567" ';
            echo 'value="' . e($fieldValue) . '" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            break;

        case 'date':
            echo '<input type="date" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'value="' . e($fieldValue) . '" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            break;

        case 'textarea':
            echo '<textarea name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'placeholder="' . e($placeholder) . '" ';
            echo 'rows="4" ';
            if ($field->is_required) echo 'required ';
            echo '>' . e($fieldValue) . '</textarea>';
            break;

        case 'number':
            echo '<input type="number" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'placeholder="' . e($placeholder) . '" ';
            echo 'value="' . e($fieldValue) . '" ';
            if (isset($validationRules['min'])) echo 'min="' . $validationRules['min'] . '" ';
            if (isset($validationRules['max'])) echo 'max="' . $validationRules['max'] . '" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            break;

        case 'dropdown':
        case 'select':
            echo '<select name="' . $fieldName . '" class="form-control form-select ' . $errorClass . '" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            echo '<option value="">-- ' . e($currentLang === 'en' ? 'Select' : 'منتخب کریں') . ' --</option>';
            foreach ($options as $option) {
                $optionValue = $option['value'] ?? '';
                $optionLabel = $currentLang === 'en' ? ($option['label_en'] ?? $option['label'] ?? '') : ($option['label_ur'] ?? $option['label'] ?? '');
                $selected = ($fieldValue == $optionValue) ? 'selected' : '';
                echo '<option value="' . e($optionValue) . '" ' . $selected . '>' . e($optionLabel) . '</option>';
            }
            echo '</select>';
            break;

        case 'radio':
            foreach ($options as $index => $option) {
                $optionValue = $option['value'] ?? '';
                $optionLabel = $currentLang === 'en' ? ($option['label_en'] ?? $option['label'] ?? '') : ($option['label_ur'] ?? $option['label'] ?? '');
                $checked = ($fieldValue == $optionValue) ? 'checked' : '';
                $radioId = $fieldName . '_' . $index;

                echo '<div class="form-check">';
                echo '<input type="radio" name="' . $fieldName . '" id="' . $radioId . '" ';
                echo 'class="form-check-input ' . $errorClass . '" ';
                echo 'value="' . e($optionValue) . '" ' . $checked . ' ';
                if ($field->is_required) echo 'required ';
                echo '>';
                echo '<label class="form-check-label" for="' . $radioId . '">' . e($optionLabel) . '</label>';
                echo '</div>';
            }
            break;

        case 'checkbox':
            foreach ($options as $index => $option) {
                $optionValue = $option['value'] ?? '';
                $optionLabel = $currentLang === 'en' ? ($option['label_en'] ?? $option['label'] ?? '') : ($option['label_ur'] ?? $option['label'] ?? '');
                $checkboxId = $fieldName . '_' . $index;
                $checked = is_array($fieldValue) && in_array($optionValue, $fieldValue) ? 'checked' : '';

                echo '<div class="form-check">';
                echo '<input type="checkbox" name="' . $fieldName . '[]" id="' . $checkboxId . '" ';
                echo 'class="form-check-input ' . $errorClass . '" ';
                echo 'value="' . e($optionValue) . '" ' . $checked . '>';
                echo '<label class="form-check-label" for="' . $checkboxId . '">' . e($optionLabel) . '</label>';
                echo '</div>';
            }
            break;

        case 'file':
            echo '<input type="file" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'accept=".jpg,.jpeg,.png,.pdf" ';
            if ($field->is_required) echo 'required ';
            echo '>';
            echo '<small class="help-text">';
            echo $currentLang === 'en' ? 'Allowed: JPG, PNG, PDF (Max 5MB)' : 'اجازت شدہ: JPG, PNG, PDF (زیادہ سے زیادہ 5MB)';
            echo '</small>';
            break;

        default:
            echo '<input type="text" name="' . $fieldName . '" class="form-control ' . $errorClass . '" ';
            echo 'value="' . e($fieldValue) . '">';
    }

    // Help text
    if ($helpText) {
        echo '<small class="help-text">' . e($helpText) . '</small>';
    }

    // Validation error
    if ($hasError) {
        echo '<div class="invalid-feedback">' . e($validationErrors[$fieldName][0]) . '</div>';
    }

    echo '</div>'; // form-group
    echo '</div>'; // col
}

?>

<!-- Render Form -->
<?php if ($form->is_multi_step && isset($form->steps)): ?>
    <!-- Multi-step form -->
    <?php foreach ($form->steps as $stepIndex => $step): ?>
        <div class="form-step" data-step="<?php echo $step->step_number; ?>"
             style="<?php echo $stepIndex > 0 ? 'display: none;' : ''; ?>">

            <h3 class="section-title">
                <?php echo e($currentLang === 'en' ? $step->step_name_en : $step->step_name_ur); ?>
            </h3>

            <?php if ($step->description_en || $step->description_ur): ?>
                <p class="text-gray mb-4">
                    <?php echo e($currentLang === 'en' ? $step->description_en : $step->description_ur); ?>
                </p>
            <?php endif; ?>

            <div class="row">
                <?php foreach ($step->fields as $field): ?>
                    <?php renderField($field, $currentLang, $validationErrors, $savedData ?? []); ?>
                <?php endforeach; ?>
            </div>

            <?php if ($stepIndex < count($form->steps) - 1): ?>
                <hr class="section-divider">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

<?php else: ?>
    <!-- Single-step form -->
    <?php if (isset($form->fields) && !empty($form->fields)): ?>
        <div class="row">
            <?php foreach ($form->fields as $field): ?>
                <?php renderField($field, $currentLang, $validationErrors, $savedData ?? []); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<script>
// CNIC auto-formatting for all CNIC inputs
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
</script>
