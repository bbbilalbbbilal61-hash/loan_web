<!-- Professional Form Builder -->
<div class="form-builder-container">
    <!-- Top Header Bar -->
    <div class="builder-header">
        <div class="d-flex align-items-center gap-3">
            <a href="<?php echo baseUrl('admin/forms'); ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h4 class="mb-0" id="formNameDisplay"><?php echo e($form->form_name); ?></h4>
                <small class="text-muted"><?php echo e($form->description ?? 'No description'); ?></small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-<?php echo $form->is_active ? 'success' : 'secondary'; ?>" id="formStatusBadge">
                <?php echo $form->is_active ? 'Active' : 'Draft'; ?>
            </span>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="openTemplates()">
                    <i class="fas fa-magic me-1"></i> Templates
                </button>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="openFormSettings()">
                    <i class="fas fa-cog me-1"></i> Settings
                </button>
            </div>
            <button type="button" class="btn btn-outline-info btn-sm" onclick="previewForm()">
                <i class="fas fa-eye me-1"></i> Preview
            </button>
            <button type="button" class="btn btn-primary btn-sm" onclick="saveForm()" id="saveBtn">
                <i class="fas fa-save me-1"></i> Save
            </button>
        </div>
    </div>

    <div class="builder-main">
        <!-- Left Sidebar - Steps -->
        <div class="builder-sidebar-left">
            <div class="sidebar-section">
                <div class="sidebar-header">
                    <h6><i class="fas fa-layer-group me-2"></i>Form Steps</h6>
                    <button type="button" class="btn btn-sm btn-success" onclick="addStep()" title="Add Step" <?php echo !$form->is_multi_step ? 'disabled' : ''; ?>>
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <?php if (!$form->is_multi_step): ?>
                <div class="px-3 py-2">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Enable multi-step in Settings to add steps
                    </small>
                </div>
                <?php endif; ?>
                <div class="steps-list" id="stepsList">
                    <?php if (empty($form->steps)): ?>
                        <!-- Default step for non-multi-step forms -->
                        <div class="step-item active" data-step-id="0" onclick="selectStep(0)">
                            <div class="step-icon">1</div>
                            <div class="step-info">
                                <span class="step-name">Main Form</span>
                                <small class="text-muted"><?php echo count($form->fields ?? []); ?> fields</small>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($form->steps as $index => $step): ?>
                        <div class="step-item <?php echo $index === 0 ? 'active' : ''; ?>"
                             data-step-id="<?php echo $step->id; ?>"
                             onclick="selectStep(<?php echo $step->id; ?>)">
                            <div class="step-drag-handle">
                                <i class="fas fa-grip-vertical"></i>
                            </div>
                            <div class="step-icon"><?php echo $index + 1; ?></div>
                            <div class="step-info">
                                <span class="step-name"><?php echo e($step->step_name_en); ?></span>
                                <small class="text-muted urdu-text"><?php echo e($step->step_name_ur); ?></small>
                                <small class="text-muted d-block"><?php echo count($step->fields ?? []); ?> fields</small>
                            </div>
                            <div class="step-actions">
                                <button type="button" class="btn-icon" onclick="event.stopPropagation(); editStep(<?php echo $step->id; ?>)" title="Edit Step">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-icon text-danger" onclick="event.stopPropagation(); deleteStep(<?php echo $step->id; ?>)" title="Delete Step">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Field Types Palette -->
            <div class="sidebar-section">
                <div class="sidebar-header">
                    <h6><i class="fas fa-th-large me-2"></i>Field Types</h6>
                </div>
                <div class="field-palette" id="fieldPalette">
                    <div class="field-type" draggable="true" data-type="text">
                        <i class="fas fa-font"></i>
                        <span>Text</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="email">
                        <i class="fas fa-envelope"></i>
                        <span>Email</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="phone">
                        <i class="fas fa-phone"></i>
                        <span>Phone</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="cnic">
                        <i class="fas fa-id-card"></i>
                        <span>CNIC</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="number">
                        <i class="fas fa-hashtag"></i>
                        <span>Number</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="date">
                        <i class="fas fa-calendar"></i>
                        <span>Date</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="textarea">
                        <i class="fas fa-align-left"></i>
                        <span>Textarea</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="select">
                        <i class="fas fa-chevron-down"></i>
                        <span>Dropdown</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="radio">
                        <i class="fas fa-dot-circle"></i>
                        <span>Radio</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="checkbox">
                        <i class="fas fa-check-square"></i>
                        <span>Checkbox</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="file">
                        <i class="fas fa-upload"></i>
                        <span>File Upload</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="heading">
                        <i class="fas fa-heading"></i>
                        <span>Heading</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="paragraph">
                        <i class="fas fa-paragraph"></i>
                        <span>Paragraph</span>
                    </div>
                    <div class="field-type" draggable="true" data-type="divider">
                        <i class="fas fa-minus"></i>
                        <span>Divider</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Center - Form Canvas -->
        <div class="builder-canvas">
            <div class="canvas-header">
                <span id="currentStepName">Main Form</span>
                <div class="canvas-actions">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleGrid()">
                        <i class="fas fa-th"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearFields()">
                        <i class="fas fa-trash-alt"></i> Clear All
                    </button>
                </div>
            </div>
            <div class="canvas-body" id="formCanvas">
                <div class="drop-zone" id="dropZone">
                    <?php
                    $fieldsToShow = [];
                    if (!empty($form->steps)) {
                        // Multi-step: show first step fields
                        $firstStep = $form->steps[0] ?? null;
                        if ($firstStep && !empty($firstStep->fields)) {
                            $fieldsToShow = $firstStep->fields;
                        }
                    } else {
                        // Single form: show all fields
                        $fieldsToShow = $form->fields ?? [];
                    }
                    ?>

                    <?php if (empty($fieldsToShow)): ?>
                    <div class="empty-canvas" id="emptyCanvas">
                        <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
                        <h5>Drag & Drop Fields Here</h5>
                        <p class="text-muted">Or click on a field type to add it</p>
                    </div>
                    <?php else: ?>
                        <?php foreach ($fieldsToShow as $field): ?>
                        <div class="field-item" data-field-id="<?php echo $field->id; ?>" data-type="<?php echo $field->field_type; ?>">
                            <div class="field-drag-handle">
                                <i class="fas fa-grip-vertical"></i>
                            </div>
                            <div class="field-content">
                                <div class="field-label">
                                    <?php echo e($field->label_en); ?>
                                    <?php if ($field->is_required): ?>
                                    <span class="required-star">*</span>
                                    <?php endif; ?>
                                </div>
                                <div class="field-preview">
                                    <?php echo renderFieldPreviewSimple($field); ?>
                                </div>
                                <div class="field-meta">
                                    <span class="badge bg-secondary"><?php echo $field->field_type; ?></span>
                                    <span class="text-muted small"><?php echo e($field->label_ur); ?></span>
                                </div>
                            </div>
                            <div class="field-actions">
                                <button type="button" class="btn-icon" onclick="editField(<?php echo $field->id; ?>)" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-icon" onclick="duplicateField(<?php echo $field->id; ?>)" title="Duplicate">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <button type="button" class="btn-icon text-danger" onclick="deleteField(<?php echo $field->id; ?>)" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Sidebar - Field Properties -->
        <div class="builder-sidebar-right" id="propertiesPanel">
            <div class="properties-placeholder">
                <i class="fas fa-hand-pointer fa-2x mb-3"></i>
                <p>Select a field to edit its properties</p>
            </div>

            <!-- Field Properties Form (hidden by default) -->
            <div class="properties-form" id="propertiesForm" style="display: none;">
                <div class="properties-header">
                    <h6><i class="fas fa-sliders-h me-2"></i>Field Properties</h6>
                    <button type="button" class="btn-close-sm" onclick="closeProperties()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="fieldPropertiesForm">
                    <input type="hidden" id="prop_field_id">
                    <input type="hidden" id="prop_field_type">

                    <!-- Tabs -->
                    <ul class="nav nav-tabs nav-tabs-sm" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabGeneral">General</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabValidation">Validation</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAdvanced">Advanced</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- General Tab -->
                        <div class="tab-pane fade show active" id="tabGeneral">
                            <div class="prop-group">
                                <label>Field Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="prop_field_name" placeholder="field_name">
                                <small class="text-muted">Unique identifier (no spaces)</small>
                            </div>

                            <div class="prop-group">
                                <label>Label (English) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="prop_label_en" placeholder="Enter field label">
                            </div>

                            <div class="prop-group">
                                <label>Label (Urdu)</label>
                                <input type="text" class="form-control form-control-sm" id="prop_label_ur" dir="rtl" placeholder="فیلڈ کا لیبل">
                            </div>

                            <div class="prop-group">
                                <label>Placeholder (English)</label>
                                <input type="text" class="form-control form-control-sm" id="prop_placeholder_en">
                            </div>

                            <div class="prop-group">
                                <label>Placeholder (Urdu)</label>
                                <input type="text" class="form-control form-control-sm" id="prop_placeholder_ur" dir="rtl">
                            </div>

                            <div class="prop-group">
                                <label>Help Text (English)</label>
                                <textarea class="form-control form-control-sm" id="prop_help_en" rows="2"></textarea>
                            </div>

                            <div class="prop-group">
                                <label>Help Text (Urdu)</label>
                                <textarea class="form-control form-control-sm" id="prop_help_ur" rows="2" dir="rtl"></textarea>
                            </div>

                            <!-- Options for select/radio/checkbox -->
                            <div class="prop-group" id="optionsGroup" style="display: none;">
                                <label>Options</label>
                                <div id="optionsList">
                                    <!-- Options will be added here -->
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addOption()">
                                    <i class="fas fa-plus me-1"></i> Add Option
                                </button>
                            </div>
                        </div>

                        <!-- Validation Tab -->
                        <div class="tab-pane fade" id="tabValidation">
                            <div class="prop-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="prop_required">
                                    <label class="form-check-label">Required Field</label>
                                </div>
                            </div>

                            <div class="prop-group" id="minLengthGroup">
                                <label>Minimum Length</label>
                                <input type="number" class="form-control form-control-sm" id="prop_min_length" min="0">
                            </div>

                            <div class="prop-group" id="maxLengthGroup">
                                <label>Maximum Length</label>
                                <input type="number" class="form-control form-control-sm" id="prop_max_length" min="0">
                            </div>

                            <div class="prop-group" id="minValueGroup" style="display: none;">
                                <label>Minimum Value</label>
                                <input type="number" class="form-control form-control-sm" id="prop_min_value">
                            </div>

                            <div class="prop-group" id="maxValueGroup" style="display: none;">
                                <label>Maximum Value</label>
                                <input type="number" class="form-control form-control-sm" id="prop_max_value">
                            </div>

                            <div class="prop-group" id="patternGroup" style="display: none;">
                                <label>Regex Pattern</label>
                                <input type="text" class="form-control form-control-sm" id="prop_pattern" placeholder="^[a-zA-Z]+$">
                            </div>

                            <div class="prop-group" id="fileTypesGroup" style="display: none;">
                                <label>Allowed File Types</label>
                                <input type="text" class="form-control form-control-sm" id="prop_file_types" placeholder=".pdf,.jpg,.png">
                            </div>

                            <div class="prop-group" id="maxFileSizeGroup" style="display: none;">
                                <label>Max File Size (MB)</label>
                                <input type="number" class="form-control form-control-sm" id="prop_max_file_size" min="1" value="5">
                            </div>
                        </div>

                        <!-- Advanced Tab -->
                        <div class="tab-pane fade" id="tabAdvanced">
                            <div class="prop-group">
                                <label>Column Width</label>
                                <select class="form-select form-select-sm" id="prop_column_width">
                                    <option value="12">Full Width (100%)</option>
                                    <option value="6">Half Width (50%)</option>
                                    <option value="4">One Third (33%)</option>
                                    <option value="3">Quarter (25%)</option>
                                </select>
                            </div>

                            <div class="prop-group">
                                <label>CSS Classes</label>
                                <input type="text" class="form-control form-control-sm" id="prop_css_class" placeholder="custom-class">
                            </div>

                            <div class="prop-group">
                                <label>Default Value</label>
                                <input type="text" class="form-control form-control-sm" id="prop_default_value">
                            </div>

                            <div class="prop-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="prop_readonly">
                                    <label class="form-check-label">Read Only</label>
                                </div>
                            </div>

                            <div class="prop-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="prop_disabled">
                                    <label class="form-check-label">Disabled</label>
                                </div>
                            </div>

                            <div class="prop-group">
                                <button type="button" class="btn btn-outline-warning btn-sm w-100" onclick="openConditionalLogic(document.getElementById('prop_field_id').value)">
                                    <i class="fas fa-code-branch me-1"></i> Conditional Logic
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="properties-footer">
                        <button type="button" class="btn btn-primary btn-sm w-100" onclick="saveFieldProperties()">
                            <i class="fas fa-check me-1"></i> Apply Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Step Modal -->
<div class="modal fade" id="stepModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stepModalTitle">Add Step</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="stepForm">
                    <input type="hidden" id="step_id">
                    <div class="mb-3">
                        <label class="form-label">Step Name (English) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="step_name_en" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Step Name (Urdu) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="step_name_ur" dir="rtl" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (English)</label>
                        <textarea class="form-control" id="step_desc_en" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Urdu)</label>
                        <textarea class="form-control" id="step_desc_ur" rows="2" dir="rtl"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveStep()">Save Step</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Settings Modal -->
<div class="modal fade" id="formSettingsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formSettingsForm">
                    <div class="mb-3">
                        <label class="form-label">Form Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="settings_form_name" value="<?php echo e($form->form_name); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="settings_description" rows="2"><?php echo e($form->description ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="settings_multi_step" <?php echo $form->is_multi_step ? 'checked' : ''; ?>>
                            <label class="form-check-label">Multi-Step Form</label>
                        </div>
                        <small class="text-muted">Enable to create a wizard-style form with multiple steps</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="settings_active" <?php echo $form->is_active ? 'checked' : ''; ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                        <small class="text-muted">Only active forms can be used</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveFormSettings()">Save Settings</button>
            </div>
        </div>
    </div>
</div>

<!-- Field Templates Modal -->
<div class="modal fade" id="templatesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-magic me-2"></i>Field Templates</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Quickly add common field groups to your form</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="template-card" onclick="applyTemplate('personal_info')">
                            <div class="template-icon"><i class="fas fa-user"></i></div>
                            <div class="template-info">
                                <h6>Personal Information</h6>
                                <small>Name, CNIC, Date of Birth, Gender</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="template-card" onclick="applyTemplate('contact_info')">
                            <div class="template-icon"><i class="fas fa-address-book"></i></div>
                            <div class="template-info">
                                <h6>Contact Details</h6>
                                <small>Phone, Email, Address</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="template-card" onclick="applyTemplate('employment')">
                            <div class="template-icon"><i class="fas fa-briefcase"></i></div>
                            <div class="template-info">
                                <h6>Employment Details</h6>
                                <small>Employer, Job Title, Income, Experience</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="template-card" onclick="applyTemplate('bank_details')">
                            <div class="template-icon"><i class="fas fa-university"></i></div>
                            <div class="template-info">
                                <h6>Bank Account Details</h6>
                                <small>Bank Name, Account Number, IBAN</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="template-card" onclick="applyTemplate('documents')">
                            <div class="template-icon"><i class="fas fa-file-upload"></i></div>
                            <div class="template-info">
                                <h6>Document Upload</h6>
                                <small>CNIC Copy, Photo, Income Proof</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="template-card" onclick="applyTemplate('guarantor')">
                            <div class="template-icon"><i class="fas fa-user-shield"></i></div>
                            <div class="template-info">
                                <h6>Guarantor Information</h6>
                                <small>Name, CNIC, Phone, Relationship</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Conditional Logic Modal -->
<div class="modal fade" id="conditionalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-code-branch me-2"></i>Conditional Logic</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input" id="enable_conditional">
                    <label class="form-check-label">Enable conditional logic for this field</label>
                </div>
                <div id="conditionalRules" style="display: none;">
                    <p class="text-muted small">Show this field when:</p>
                    <div class="condition-builder">
                        <div class="mb-3">
                            <label class="form-label">Target Field</label>
                            <select class="form-select form-select-sm" id="condition_field">
                                <option value="">Select a field...</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Condition</label>
                            <select class="form-select form-select-sm" id="condition_operator">
                                <option value="equals">Equals</option>
                                <option value="not_equals">Not Equals</option>
                                <option value="contains">Contains</option>
                                <option value="not_empty">Is Not Empty</option>
                                <option value="empty">Is Empty</option>
                            </select>
                        </div>
                        <div class="mb-3" id="condition_value_group">
                            <label class="form-label">Value</label>
                            <input type="text" class="form-control form-control-sm" id="condition_value">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveConditionalLogic()">Save Logic</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div id="builderToast" class="toast" role="alert">
        <div class="toast-header">
            <i class="fas fa-check-circle text-success me-2" id="toastIcon"></i>
            <strong class="me-auto" id="toastTitle">Success</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
    </div>
</div>

<!-- Include SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>
/* Form Builder Styles */
.form-builder-container {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 60px);
    background: #f0f2f5;
    margin: -2rem;
}

.builder-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: white;
    border-bottom: 1px solid #e0e0e0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.builder-main {
    display: flex;
    flex: 1;
    overflow: hidden;
}

/* Left Sidebar */
.builder-sidebar-left {
    width: 280px;
    background: white;
    border-right: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}

.sidebar-section {
    border-bottom: 1px solid #e0e0e0;
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
}

.sidebar-header h6 {
    margin: 0;
    font-size: 0.85rem;
    font-weight: 600;
    color: #333;
}

/* Steps List */
.steps-list {
    padding: 0.5rem;
}

.step-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    background: #f8f9fa;
    border: 2px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}

.step-item:hover {
    background: #e8f5e9;
    border-color: #c8e6c9;
}

.step-item.active {
    background: #e8f5e9;
    border-color: #0D6D4E;
}

.step-icon {
    width: 32px;
    height: 32px;
    background: #0D6D4E;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.85rem;
}

.step-info {
    flex: 1;
    min-width: 0;
}

.step-name {
    display: block;
    font-weight: 500;
    font-size: 0.9rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.step-actions {
    display: flex;
    gap: 0.25rem;
    opacity: 0;
    transition: opacity 0.2s;
}

.step-item:hover .step-actions {
    opacity: 1;
}

/* Field Palette */
.field-palette {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
    padding: 0.75rem;
}

.field-type {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 0.5rem;
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    cursor: grab;
    transition: all 0.2s;
    font-size: 0.8rem;
}

.field-type:hover {
    background: #e3f2fd;
    border-color: #90caf9;
    transform: translateY(-2px);
}

.field-type:active {
    cursor: grabbing;
}

.field-type i {
    font-size: 1.25rem;
    color: #0D6D4E;
}

/* Canvas */
.builder-canvas {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.canvas-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
}

.canvas-header span {
    font-weight: 600;
    color: #333;
}

.canvas-body {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
    background: #f0f2f5;
}

.drop-zone {
    min-height: 100%;
    background: white;
    border: 2px dashed #ccc;
    border-radius: 12px;
    padding: 1rem;
    transition: all 0.3s;
}

.drop-zone.drag-over {
    border-color: #0D6D4E;
    background: #e8f5e9;
}

.empty-canvas {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    color: #999;
}

/* Field Items */
.field-item {
    display: flex;
    align-items: stretch;
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 0.75rem;
    transition: all 0.2s;
    overflow: hidden;
}

.field-item:hover {
    border-color: #0D6D4E;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.field-item.selected {
    border-color: #0D6D4E;
    box-shadow: 0 0 0 3px rgba(13, 109, 78, 0.2);
}

.field-drag-handle {
    display: flex;
    align-items: center;
    padding: 0 0.75rem;
    background: #f8f9fa;
    cursor: grab;
    color: #999;
}

.field-drag-handle:active {
    cursor: grabbing;
}

.field-content {
    flex: 1;
    padding: 1rem;
}

.field-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #333;
}

.required-star {
    color: #dc3545;
    margin-left: 2px;
}

.field-preview {
    margin-bottom: 0.5rem;
}

.field-preview input,
.field-preview select,
.field-preview textarea {
    pointer-events: none;
    opacity: 0.7;
}

.field-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.field-actions {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 0 0.5rem;
    background: #f8f9fa;
    opacity: 0;
    transition: opacity 0.2s;
}

.field-item:hover .field-actions {
    opacity: 1;
}

.btn-icon {
    background: none;
    border: none;
    padding: 0.5rem;
    cursor: pointer;
    color: #666;
    border-radius: 4px;
    transition: all 0.2s;
}

.btn-icon:hover {
    background: #e0e0e0;
    color: #333;
}

.btn-icon.text-danger:hover {
    background: #ffebee;
    color: #dc3545;
}

/* Right Sidebar - Properties */
.builder-sidebar-right {
    width: 320px;
    background: white;
    border-left: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}

.properties-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #999;
    text-align: center;
    padding: 2rem;
}

.properties-form {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.properties-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
}

.properties-header h6 {
    margin: 0;
    font-size: 0.9rem;
}

.btn-close-sm {
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.25rem;
    color: #666;
}

.nav-tabs-sm .nav-link {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.tab-content {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
}

.prop-group {
    margin-bottom: 1rem;
}

.prop-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 500;
    margin-bottom: 0.25rem;
    color: #555;
}

.properties-footer {
    padding: 1rem;
    background: #f8f9fa;
    border-top: 1px solid #e0e0e0;
}

/* Options List */
.option-row {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.option-row input {
    flex: 1;
}

/* Sortable Ghost */
.sortable-ghost {
    opacity: 0.4;
}

.sortable-chosen {
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}

/* Grid overlay */
.show-grid .drop-zone {
    background-image:
        linear-gradient(rgba(0,0,0,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,0,0,0.05) 1px, transparent 1px);
    background-size: 20px 20px;
}

/* Urdu Text */
.urdu-text {
    font-family: 'Noto Nastaliq Urdu', serif;
    direction: rtl;
}

/* Step drag handle */
.step-drag-handle {
    padding: 0 0.5rem;
    color: #999;
    cursor: grab;
    display: flex;
    align-items: center;
}

.step-drag-handle:active {
    cursor: grabbing;
}

.step-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Template cards */
.template-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}

.template-card:hover {
    background: #e8f5e9;
    border-color: #0D6D4E;
    transform: translateY(-2px);
}

.template-icon {
    width: 48px;
    height: 48px;
    background: #0D6D4E;
    color: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.template-info h6 {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
}

.template-info small {
    color: #666;
}

/* Conditional logic */
.condition-builder {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
}

/* Loading spinner */
.loading-spinner {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.loading-spinner i {
    font-size: 2rem;
    color: #0D6D4E;
}

/* Field item with conditional indicator */
.field-item.has-condition::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    width: 4px;
    background: #ffc107;
    border-radius: 4px 0 0 4px;
}

.field-item {
    position: relative;
}

/* Step sortable ghost */
.step-sortable-ghost {
    opacity: 0.4;
}

.step-sortable-chosen {
    background: #e8f5e9;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width: 1200px) {
    .builder-sidebar-right {
        width: 280px;
    }
}

@media (max-width: 992px) {
    .builder-sidebar-left {
        width: 240px;
    }
    .field-palette {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Form Builder JavaScript
const formId = <?php echo $form->id; ?>;
let currentStepId = <?php echo !empty($form->steps) ? $form->steps[0]->id : 0; ?>;
let selectedFieldId = null;
let formFields = <?php echo json_encode($form->fields ?? []); ?>;
let isMultiStep = <?php echo $form->is_multi_step ? 'true' : 'false'; ?>;
let stepSortable = null;
let fieldSortable = null; // Store field sortable instance

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initDragDrop();
    initFieldPalette();
    initSortable();
    initStepSortable();
    initConditionalLogic();
});

// Initialize Drag and Drop from palette
function initFieldPalette() {
    const fieldTypes = document.querySelectorAll('.field-type');
    const dropZone = document.getElementById('dropZone');

    fieldTypes.forEach(field => {
        field.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('fieldType', this.dataset.type);
            e.dataTransfer.effectAllowed = 'copy';
        });

        // Click to add
        field.addEventListener('click', function() {
            addNewField(this.dataset.type);
        });
    });

    // Drop zone events
    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
        this.classList.add('drag-over');
    });

    dropZone.addEventListener('dragleave', function() {
        this.classList.remove('drag-over');
    });

    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('drag-over');

        const fieldType = e.dataTransfer.getData('fieldType');
        if (fieldType) {
            addNewField(fieldType);
        }
    });
}

// Initialize Sortable for field reordering
function initSortable() {
    const dropZone = document.getElementById('dropZone');

    // Destroy existing sortable instance if it exists
    if (fieldSortable) {
        fieldSortable.destroy();
        fieldSortable = null;
    }

    // Create new sortable instance
    fieldSortable = new Sortable(dropZone, {
        handle: '.field-drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        onEnd: function() {
            updateFieldOrder();
        }
    });
}

function initDragDrop() {
    // Field item click to select
    document.querySelectorAll('.field-item').forEach(item => {
        item.addEventListener('click', function(e) {
            if (!e.target.closest('.field-actions')) {
                selectField(this.dataset.fieldId);
            }
        });
    });
}

// Add new field
function addNewField(fieldType) {
    const fieldName = fieldType + '_' + Date.now();
    const labelEn = fieldType.charAt(0).toUpperCase() + fieldType.slice(1) + ' Field';

    const fieldData = {
        field_type: fieldType,
        field_name: fieldName,
        label_en: labelEn,
        label_ur: labelEn,
        step_id: currentStepId || null,
        is_required: false,
        column_width: 12
    };

    // Save to server
    fetch('<?php echo baseUrl("admin/forms/field/add/"); ?>' + formId, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(fieldData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Add field to canvas
            addFieldToCanvas(data.field_id, fieldData);
            showToast('Field added successfully', 'success');

            // Select the new field
            selectField(data.field_id);
        } else {
            showToast('Error: ' + data.error, 'error');
        }
    });
}

// Add field element to canvas
function addFieldToCanvas(fieldId, fieldData) {
    const emptyCanvas = document.getElementById('emptyCanvas');
    if (emptyCanvas) {
        emptyCanvas.remove();
    }

    const fieldHtml = `
        <div class="field-item" data-field-id="${fieldId}" data-type="${fieldData.field_type}">
            <div class="field-drag-handle">
                <i class="fas fa-grip-vertical"></i>
            </div>
            <div class="field-content">
                <div class="field-label">
                    ${escapeHtml(fieldData.label_en)}
                    ${fieldData.is_required ? '<span class="required-star">*</span>' : ''}
                </div>
                <div class="field-preview">
                    ${getFieldPreviewHtml(fieldData.field_type)}
                </div>
                <div class="field-meta">
                    <span class="badge bg-secondary">${fieldData.field_type}</span>
                    <span class="text-muted small urdu-text">${escapeHtml(fieldData.label_ur)}</span>
                </div>
            </div>
            <div class="field-actions">
                <button type="button" class="btn-icon" onclick="editField(${fieldId})" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="btn-icon" onclick="duplicateField(${fieldId})" title="Duplicate">
                    <i class="fas fa-copy"></i>
                </button>
                <button type="button" class="btn-icon text-danger" onclick="deleteField(${fieldId})" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;

    document.getElementById('dropZone').insertAdjacentHTML('beforeend', fieldHtml);

    // Add click listener
    const newField = document.querySelector(`[data-field-id="${fieldId}"]`);
    newField.addEventListener('click', function(e) {
        if (!e.target.closest('.field-actions')) {
            selectField(fieldId);
        }
    });
}

// Get field preview HTML
function getFieldPreviewHtml(fieldType) {
    switch(fieldType) {
        case 'text':
        case 'email':
        case 'phone':
        case 'cnic':
            return '<input type="text" class="form-control form-control-sm" placeholder="Enter value...">';
        case 'number':
            return '<input type="number" class="form-control form-control-sm" placeholder="0">';
        case 'date':
            return '<input type="date" class="form-control form-control-sm">';
        case 'textarea':
            return '<textarea class="form-control form-control-sm" rows="2" placeholder="Enter text..."></textarea>';
        case 'select':
            return '<select class="form-select form-select-sm"><option>Select option...</option></select>';
        case 'radio':
            return '<div><div class="form-check"><input type="radio" class="form-check-input"><label class="form-check-label">Option 1</label></div></div>';
        case 'checkbox':
            return '<div class="form-check"><input type="checkbox" class="form-check-input"><label class="form-check-label">Option</label></div>';
        case 'file':
            return '<input type="file" class="form-control form-control-sm">';
        case 'heading':
            return '<h5 class="mb-0">Section Heading</h5>';
        case 'paragraph':
            return '<p class="text-muted mb-0">Paragraph text here...</p>';
        case 'divider':
            return '<hr>';
        default:
            return '<input type="text" class="form-control form-control-sm">';
    }
}

// Select field
function selectField(fieldId) {
    // Remove previous selection
    document.querySelectorAll('.field-item').forEach(f => f.classList.remove('selected'));

    // Add selection
    const fieldEl = document.querySelector(`[data-field-id="${fieldId}"]`);
    if (fieldEl) {
        fieldEl.classList.add('selected');
        selectedFieldId = fieldId;
        loadFieldProperties(fieldId);
    }
}

// Load field properties
function loadFieldProperties(fieldId) {
    fetch('<?php echo baseUrl("admin/forms/field/"); ?>' + fieldId)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showPropertiesPanel(data.field);
        }
    });
}

// Show properties panel
function showPropertiesPanel(field) {
    document.querySelector('.properties-placeholder').style.display = 'none';
    document.getElementById('propertiesForm').style.display = 'flex';

    // Populate form
    document.getElementById('prop_field_id').value = field.id;
    document.getElementById('prop_field_type').value = field.field_type;
    document.getElementById('prop_field_name').value = field.field_name;
    document.getElementById('prop_label_en').value = field.label_en;
    document.getElementById('prop_label_ur').value = field.label_ur || '';
    document.getElementById('prop_placeholder_en').value = field.placeholder_en || '';
    document.getElementById('prop_placeholder_ur').value = field.placeholder_ur || '';
    document.getElementById('prop_help_en').value = field.help_text_en || '';
    document.getElementById('prop_help_ur').value = field.help_text_ur || '';
    document.getElementById('prop_required').checked = field.is_required;
    document.getElementById('prop_column_width').value = field.column_width || 12;

    // Validation rules
    const rules = field.validation_rules || {};
    document.getElementById('prop_min_length').value = rules.minLength || '';
    document.getElementById('prop_max_length').value = rules.maxLength || '';

    // Show/hide options based on field type
    const optionsGroup = document.getElementById('optionsGroup');
    if (['select', 'radio', 'checkbox'].includes(field.field_type)) {
        optionsGroup.style.display = 'block';
        loadOptions(field.options || {});
    } else {
        optionsGroup.style.display = 'none';
    }

    // Show/hide validation fields based on type
    const showNumber = field.field_type === 'number';
    document.getElementById('minValueGroup').style.display = showNumber ? 'block' : 'none';
    document.getElementById('maxValueGroup').style.display = showNumber ? 'block' : 'none';

    const showFile = field.field_type === 'file';
    document.getElementById('fileTypesGroup').style.display = showFile ? 'block' : 'none';
    document.getElementById('maxFileSizeGroup').style.display = showFile ? 'block' : 'none';
}

// Load options
function loadOptions(options) {
    const container = document.getElementById('optionsList');
    container.innerHTML = '';

    Object.entries(options).forEach(([value, label]) => {
        addOptionRow(value, label);
    });

    if (Object.keys(options).length === 0) {
        addOptionRow('', '');
    }
}

// Add option row
function addOption() {
    addOptionRow('', '');
}

function addOptionRow(value, label) {
    const container = document.getElementById('optionsList');
    const html = `
        <div class="option-row">
            <input type="text" class="form-control form-control-sm" placeholder="Value" value="${escapeHtml(value)}">
            <input type="text" class="form-control form-control-sm" placeholder="Label" value="${escapeHtml(label)}">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}

// Close properties panel
function closeProperties() {
    document.querySelector('.properties-placeholder').style.display = 'flex';
    document.getElementById('propertiesForm').style.display = 'none';

    document.querySelectorAll('.field-item').forEach(f => f.classList.remove('selected'));
    selectedFieldId = null;
}

// Save field properties
function saveFieldProperties() {
    const fieldId = document.getElementById('prop_field_id').value;
    const fieldType = document.getElementById('prop_field_type').value;

    // Collect options
    let options = null;
    if (['select', 'radio', 'checkbox'].includes(fieldType)) {
        options = {};
        document.querySelectorAll('#optionsList .option-row').forEach(row => {
            const inputs = row.querySelectorAll('input');
            const value = inputs[0].value.trim();
            const label = inputs[1].value.trim();
            if (value && label) {
                options[value] = label;
            }
        });
    }

    const fieldData = {
        field_name: document.getElementById('prop_field_name').value,
        field_type: fieldType,
        label_en: document.getElementById('prop_label_en').value,
        label_ur: document.getElementById('prop_label_ur').value,
        placeholder_en: document.getElementById('prop_placeholder_en').value,
        placeholder_ur: document.getElementById('prop_placeholder_ur').value,
        help_text_en: document.getElementById('prop_help_en').value,
        help_text_ur: document.getElementById('prop_help_ur').value,
        is_required: document.getElementById('prop_required').checked,
        column_width: parseInt(document.getElementById('prop_column_width').value),
        validation_rules: {
            minLength: document.getElementById('prop_min_length').value || null,
            maxLength: document.getElementById('prop_max_length').value || null
        },
        options: options
    };

    fetch('<?php echo baseUrl("admin/forms/field/update/"); ?>' + fieldId, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(fieldData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Field updated successfully', 'success');
            updateFieldInCanvas(fieldId, fieldData);
        } else {
            showToast('Error: ' + data.error, 'error');
        }
    });
}

// Update field in canvas
function updateFieldInCanvas(fieldId, fieldData) {
    const fieldEl = document.querySelector(`[data-field-id="${fieldId}"]`);
    if (fieldEl) {
        fieldEl.querySelector('.field-label').innerHTML =
            escapeHtml(fieldData.label_en) +
            (fieldData.is_required ? '<span class="required-star">*</span>' : '');

        fieldEl.querySelector('.field-meta .urdu-text').textContent = fieldData.label_ur;
    }
}

// Edit field (opens properties)
function editField(fieldId) {
    selectField(fieldId);
}

// Delete field
function deleteField(fieldId) {
    if (!confirm('Are you sure you want to delete this field?')) return;

    fetch('<?php echo baseUrl("admin/forms/field/delete/"); ?>' + fieldId, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'}
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`[data-field-id="${fieldId}"]`).remove();
            closeProperties();
            showToast('Field deleted', 'success');

            // Show empty canvas if no fields left
            if (document.querySelectorAll('.field-item').length === 0) {
                document.getElementById('dropZone').innerHTML = `
                    <div class="empty-canvas" id="emptyCanvas">
                        <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
                        <h5>Drag & Drop Fields Here</h5>
                        <p class="text-muted">Or click on a field type to add it</p>
                    </div>
                `;
            }
        }
    });
}

// Update field order
function updateFieldOrder() {
    const fields = document.querySelectorAll('.field-item');
    const order = Array.from(fields).map(f => f.dataset.fieldId);

    fetch('<?php echo baseUrl("admin/forms/fields/reorder"); ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({order: order})
    });
}

// Clear all fields
function clearFields() {
    if (!confirm('Are you sure you want to delete ALL fields?')) return;

    document.querySelectorAll('.field-item').forEach(field => {
        fetch('<?php echo baseUrl("admin/forms/field/delete/"); ?>' + field.dataset.fieldId, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'}
        });
    });

    document.getElementById('dropZone').innerHTML = `
        <div class="empty-canvas" id="emptyCanvas">
            <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
            <h5>Drag & Drop Fields Here</h5>
            <p class="text-muted">Or click on a field type to add it</p>
        </div>
    `;
    closeProperties();
    showToast('All fields cleared', 'success');
}

// Toggle grid
function toggleGrid() {
    document.querySelector('.canvas-body').classList.toggle('show-grid');
}

// Step Functions
function selectStep(stepId) {
    currentStepId = stepId;

    document.querySelectorAll('.step-item').forEach(s => s.classList.remove('active'));
    const stepEl = document.querySelector(`[data-step-id="${stepId}"]`);
    if (stepEl) {
        stepEl.classList.add('active');
    }

    // Update header
    const stepName = stepEl ? stepEl.querySelector('.step-name').textContent : 'Main Form';
    document.getElementById('currentStepName').textContent = stepName;

    // Load step fields via AJAX instead of page reload
    loadStepFields(stepId);
}

function loadStepFields(stepId) {
    const dropZone = document.getElementById('dropZone');
    dropZone.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i></div>';

    fetch('<?php echo baseUrl("admin/forms/step/"); ?>' + stepId + '/fields')
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            renderFields(data.fields);
        } else {
            dropZone.innerHTML = `
                <div class="empty-canvas" id="emptyCanvas">
                    <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
                    <h5>Drag & Drop Fields Here</h5>
                    <p class="text-muted">Or click on a field type to add it</p>
                </div>
            `;
        }
    })
    .catch(err => {
        dropZone.innerHTML = `
            <div class="empty-canvas" id="emptyCanvas">
                <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
                <h5>Drag & Drop Fields Here</h5>
                <p class="text-muted">Or click on a field type to add it</p>
            </div>
        `;
    });
}

function renderFields(fields) {
    const dropZone = document.getElementById('dropZone');

    if (!fields || fields.length === 0) {
        dropZone.innerHTML = `
            <div class="empty-canvas" id="emptyCanvas">
                <i class="fas fa-mouse-pointer fa-3x mb-3"></i>
                <h5>Drag & Drop Fields Here</h5>
                <p class="text-muted">Or click on a field type to add it</p>
            </div>
        `;
        return;
    }

    let html = '';
    fields.forEach(field => {
        const hasCondition = field.validation_rules && field.validation_rules.conditional ? 'has-condition' : '';
        html += `
            <div class="field-item ${hasCondition}" data-field-id="${field.id}" data-type="${field.field_type}">
                <div class="field-drag-handle">
                    <i class="fas fa-grip-vertical"></i>
                </div>
                <div class="field-content">
                    <div class="field-label">
                        ${escapeHtml(field.label_en)}
                        ${field.is_required ? '<span class="required-star">*</span>' : ''}
                    </div>
                    <div class="field-preview">
                        ${getFieldPreviewHtml(field.field_type)}
                    </div>
                    <div class="field-meta">
                        <span class="badge bg-secondary">${field.field_type}</span>
                        <span class="text-muted small urdu-text">${escapeHtml(field.label_ur || '')}</span>
                    </div>
                </div>
                <div class="field-actions">
                    <button type="button" class="btn-icon" onclick="editField(${field.id})" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn-icon" onclick="duplicateField(${field.id})" title="Duplicate">
                        <i class="fas fa-copy"></i>
                    </button>
                    <button type="button" class="btn-icon text-danger" onclick="deleteField(${field.id})" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });

    dropZone.innerHTML = html;
    initDragDrop();
    initSortable();
}

function addStep() {
    if (!isMultiStep) {
        showToast('Enable multi-step mode in Settings first', 'error');
        return;
    }

    document.getElementById('stepModalTitle').textContent = 'Add Step';
    document.getElementById('step_id').value = '';
    document.getElementById('step_name_en').value = '';
    document.getElementById('step_name_ur').value = '';
    document.getElementById('step_desc_en').value = '';
    document.getElementById('step_desc_ur').value = '';

    new bootstrap.Modal(document.getElementById('stepModal')).show();
}

function editStep(stepId) {
    document.getElementById('stepModalTitle').textContent = 'Edit Step';
    document.getElementById('step_id').value = stepId;

    // Load step data from server
    fetch('<?php echo baseUrl("admin/forms/step/"); ?>' + stepId)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const step = data.step;
            document.getElementById('step_name_en').value = step.step_name_en || '';
            document.getElementById('step_name_ur').value = step.step_name_ur || '';
            document.getElementById('step_desc_en').value = step.description_en || '';
            document.getElementById('step_desc_ur').value = step.description_ur || '';
            new bootstrap.Modal(document.getElementById('stepModal')).show();
        }
    });
}

function saveStep() {
    const stepId = document.getElementById('step_id').value;
    const stepNameEn = document.getElementById('step_name_en').value;

    if (!stepNameEn.trim()) {
        showToast('Step name is required', 'error');
        return;
    }

    const stepData = {
        step_name_en: stepNameEn,
        step_name_ur: document.getElementById('step_name_ur').value || stepNameEn,
        description_en: document.getElementById('step_desc_en').value,
        description_ur: document.getElementById('step_desc_ur').value,
        step_number: document.querySelectorAll('.step-item').length + 1
    };

    const url = stepId
        ? '<?php echo baseUrl("admin/forms/step/update/"); ?>' + stepId
        : '<?php echo baseUrl("admin/forms/step/add/"); ?>' + formId;

    fetch(url, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(stepData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('stepModal')).hide();
            showToast(stepId ? 'Step updated' : 'Step added', 'success');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast('Error: ' + data.error, 'error');
        }
    });
}

function deleteStep(stepId) {
    if (!confirm('Delete this step and all its fields? This cannot be undone.')) return;

    fetch('<?php echo baseUrl("admin/forms/step/delete/"); ?>' + stepId, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'}
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Step deleted', 'success');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast('Error: ' + data.error, 'error');
        }
    });
}

// Initialize Step Sortable
function initStepSortable() {
    const stepsList = document.getElementById('stepsList');
    if (!stepsList || !isMultiStep) return;

    stepSortable = new Sortable(stepsList, {
        handle: '.step-drag-handle',
        animation: 150,
        ghostClass: 'step-sortable-ghost',
        chosenClass: 'step-sortable-chosen',
        onEnd: function() {
            updateStepOrder();
        }
    });
}

function updateStepOrder() {
    const steps = document.querySelectorAll('.step-item[data-step-id]');
    const order = Array.from(steps).map(s => s.dataset.stepId).filter(id => id !== '0');

    fetch('<?php echo baseUrl("admin/forms/steps/reorder"); ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({order: order})
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Update step numbers
            steps.forEach((step, index) => {
                const icon = step.querySelector('.step-icon');
                if (icon) icon.textContent = index + 1;
            });
            showToast('Step order updated', 'success');
        }
    });
}

// Form Settings
function openFormSettings() {
    new bootstrap.Modal(document.getElementById('formSettingsModal')).show();
}

function saveFormSettings() {
    const newIsMultiStep = document.getElementById('settings_multi_step').checked;
    const newIsActive = document.getElementById('settings_active').checked;

    const formData = {
        form_name: document.getElementById('settings_form_name').value,
        description: document.getElementById('settings_description').value,
        is_multi_step: newIsMultiStep,
        is_active: newIsActive
    };

    fetch('<?php echo baseUrl("admin/forms/update/"); ?>' + formId, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(formData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('formNameDisplay').textContent = formData.form_name;

            // Update status badge
            const badge = document.getElementById('formStatusBadge');
            badge.textContent = newIsActive ? 'Active' : 'Draft';
            badge.className = 'badge bg-' + (newIsActive ? 'success' : 'secondary');

            bootstrap.Modal.getInstance(document.getElementById('formSettingsModal')).hide();
            showToast('Settings saved', 'success');

            // Reload if multi-step setting changed
            if (newIsMultiStep !== isMultiStep) {
                isMultiStep = newIsMultiStep;
                setTimeout(() => location.reload(), 500);
            }
        }
    });
}

function saveForm() {
    showToast('Form saved successfully', 'success');
}

function previewForm() {
    window.open('<?php echo baseUrl("admin/forms/preview/"); ?>' + formId, '_blank');
}

// Toast notification
function showToast(message, type = 'success') {
    const toast = document.getElementById('builderToast');
    const icon = document.getElementById('toastIcon');
    const title = document.getElementById('toastTitle');
    const body = document.getElementById('toastMessage');

    body.textContent = message;

    if (type === 'error') {
        icon.className = 'fas fa-exclamation-circle text-danger me-2';
        title.textContent = 'Error';
    } else {
        icon.className = 'fas fa-check-circle text-success me-2';
        title.textContent = 'Success';
    }

    new bootstrap.Toast(toast).show();
}

// Utility
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text || '';
    return div.innerHTML;
}

// =====================
// TEMPLATE FUNCTIONS
// =====================
function openTemplates() {
    new bootstrap.Modal(document.getElementById('templatesModal')).show();
}

const fieldTemplates = {
    personal_info: [
        { field_type: 'text', field_name: 'full_name', label_en: 'Full Name', label_ur: 'پورا نام', is_required: true },
        { field_type: 'cnic', field_name: 'cnic', label_en: 'CNIC Number', label_ur: 'شناختی کارڈ نمبر', is_required: true },
        { field_type: 'date', field_name: 'date_of_birth', label_en: 'Date of Birth', label_ur: 'تاریخ پیدائش', is_required: true },
        { field_type: 'select', field_name: 'gender', label_en: 'Gender', label_ur: 'جنس', is_required: true, options: { male: 'Male', female: 'Female', other: 'Other' } },
        { field_type: 'text', field_name: 'father_name', label_en: "Father's Name", label_ur: 'والد کا نام', is_required: true }
    ],
    contact_info: [
        { field_type: 'phone', field_name: 'mobile_number', label_en: 'Mobile Number', label_ur: 'موبائل نمبر', is_required: true },
        { field_type: 'phone', field_name: 'alternate_phone', label_en: 'Alternate Phone', label_ur: 'متبادل فون', is_required: false },
        { field_type: 'email', field_name: 'email', label_en: 'Email Address', label_ur: 'ای میل', is_required: false },
        { field_type: 'textarea', field_name: 'current_address', label_en: 'Current Address', label_ur: 'موجودہ پتہ', is_required: true },
        { field_type: 'textarea', field_name: 'permanent_address', label_en: 'Permanent Address', label_ur: 'مستقل پتہ', is_required: true }
    ],
    employment: [
        { field_type: 'select', field_name: 'employment_type', label_en: 'Employment Type', label_ur: 'ملازمت کی قسم', is_required: true, options: { salaried: 'Salaried', self_employed: 'Self Employed', business: 'Business Owner', retired: 'Retired' } },
        { field_type: 'text', field_name: 'employer_name', label_en: 'Employer/Business Name', label_ur: 'آجر/کاروبار کا نام', is_required: true },
        { field_type: 'text', field_name: 'job_title', label_en: 'Job Title/Designation', label_ur: 'عہدہ', is_required: true },
        { field_type: 'number', field_name: 'monthly_income', label_en: 'Monthly Income (PKR)', label_ur: 'ماہانہ آمدنی', is_required: true },
        { field_type: 'number', field_name: 'work_experience', label_en: 'Work Experience (Years)', label_ur: 'کام کا تجربہ', is_required: true }
    ],
    bank_details: [
        { field_type: 'text', field_name: 'bank_name', label_en: 'Bank Name', label_ur: 'بینک کا نام', is_required: true },
        { field_type: 'text', field_name: 'branch_name', label_en: 'Branch Name', label_ur: 'برانچ کا نام', is_required: true },
        { field_type: 'text', field_name: 'account_number', label_en: 'Account Number', label_ur: 'اکاؤنٹ نمبر', is_required: true },
        { field_type: 'text', field_name: 'iban', label_en: 'IBAN', label_ur: 'آئی بی اے این', is_required: false }
    ],
    documents: [
        { field_type: 'file', field_name: 'cnic_front', label_en: 'CNIC Front Copy', label_ur: 'شناختی کارڈ سامنے', is_required: true },
        { field_type: 'file', field_name: 'cnic_back', label_en: 'CNIC Back Copy', label_ur: 'شناختی کارڈ پیچھے', is_required: true },
        { field_type: 'file', field_name: 'photo', label_en: 'Passport Size Photo', label_ur: 'پاسپورٹ سائز تصویر', is_required: true },
        { field_type: 'file', field_name: 'income_proof', label_en: 'Income Proof/Salary Slip', label_ur: 'آمدنی کا ثبوت', is_required: true }
    ],
    guarantor: [
        { field_type: 'text', field_name: 'guarantor_name', label_en: 'Guarantor Name', label_ur: 'ضامن کا نام', is_required: true },
        { field_type: 'cnic', field_name: 'guarantor_cnic', label_en: 'Guarantor CNIC', label_ur: 'ضامن کا شناختی کارڈ', is_required: true },
        { field_type: 'phone', field_name: 'guarantor_phone', label_en: 'Guarantor Phone', label_ur: 'ضامن کا فون', is_required: true },
        { field_type: 'select', field_name: 'guarantor_relation', label_en: 'Relationship', label_ur: 'رشتہ', is_required: true, options: { father: 'Father', brother: 'Brother', relative: 'Relative', friend: 'Friend', colleague: 'Colleague' } },
        { field_type: 'textarea', field_name: 'guarantor_address', label_en: 'Guarantor Address', label_ur: 'ضامن کا پتہ', is_required: true }
    ]
};

async function applyTemplate(templateName) {
    const fields = fieldTemplates[templateName];
    if (!fields) return;

    bootstrap.Modal.getInstance(document.getElementById('templatesModal')).hide();
    showToast('Adding template fields...', 'success');

    for (const field of fields) {
        const fieldData = {
            ...field,
            field_name: field.field_name + '_' + Date.now(),
            step_id: currentStepId || null,
            column_width: 12
        };

        await fetch('<?php echo baseUrl("admin/forms/field/add/"); ?>' + formId, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(fieldData)
        });

        // Small delay to prevent overwhelming the server
        await new Promise(resolve => setTimeout(resolve, 100));
    }

    showToast('Template fields added!', 'success');
    setTimeout(() => location.reload(), 500);
}

// =====================
// CONDITIONAL LOGIC
// =====================
function initConditionalLogic() {
    // Toggle conditional rules visibility
    document.getElementById('enable_conditional')?.addEventListener('change', function() {
        document.getElementById('conditionalRules').style.display = this.checked ? 'block' : 'none';
    });

    // Hide value field for empty/not_empty operators
    document.getElementById('condition_operator')?.addEventListener('change', function() {
        const valueGroup = document.getElementById('condition_value_group');
        if (this.value === 'empty' || this.value === 'not_empty') {
            valueGroup.style.display = 'none';
        } else {
            valueGroup.style.display = 'block';
        }
    });
}

function openConditionalLogic(fieldId) {
    selectedFieldId = fieldId;

    // Populate field dropdown with all fields except the current one
    const fieldSelect = document.getElementById('condition_field');
    fieldSelect.innerHTML = '<option value="">Select a field...</option>';

    document.querySelectorAll('.field-item').forEach(item => {
        const id = item.dataset.fieldId;
        if (id != fieldId) {
            const label = item.querySelector('.field-label').textContent.trim();
            fieldSelect.innerHTML += `<option value="${id}">${label}</option>`;
        }
    });

    // Load existing conditional logic
    fetch('<?php echo baseUrl("admin/forms/field/"); ?>' + fieldId)
    .then(res => res.json())
    .then(data => {
        if (data.success && data.field.validation_rules?.conditional) {
            const cond = data.field.validation_rules.conditional;
            document.getElementById('enable_conditional').checked = true;
            document.getElementById('conditionalRules').style.display = 'block';
            document.getElementById('condition_field').value = cond.field || '';
            document.getElementById('condition_operator').value = cond.operator || 'equals';
            document.getElementById('condition_value').value = cond.value || '';
        } else {
            document.getElementById('enable_conditional').checked = false;
            document.getElementById('conditionalRules').style.display = 'none';
        }

        new bootstrap.Modal(document.getElementById('conditionalModal')).show();
    });
}

function saveConditionalLogic() {
    const enabled = document.getElementById('enable_conditional').checked;
    const conditional = enabled ? {
        field: document.getElementById('condition_field').value,
        operator: document.getElementById('condition_operator').value,
        value: document.getElementById('condition_value').value
    } : null;

    // Get current field data and update validation_rules
    fetch('<?php echo baseUrl("admin/forms/field/"); ?>' + selectedFieldId)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const field = data.field;
            const rules = field.validation_rules || {};
            rules.conditional = conditional;

            return fetch('<?php echo baseUrl("admin/forms/field/update/"); ?>' + selectedFieldId, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    ...field,
                    validation_rules: rules
                })
            });
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('conditionalModal')).hide();
            showToast('Conditional logic saved', 'success');

            // Update field appearance
            const fieldEl = document.querySelector(`[data-field-id="${selectedFieldId}"]`);
            if (fieldEl) {
                if (conditional) {
                    fieldEl.classList.add('has-condition');
                } else {
                    fieldEl.classList.remove('has-condition');
                }
            }
        }
    });
}

// =====================
// IMPROVED DUPLICATE
// =====================
function duplicateField(fieldId) {
    fetch('<?php echo baseUrl("admin/forms/field/duplicate/"); ?>' + fieldId, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'}
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Field duplicated', 'success');
            // Add the new field to canvas
            addFieldToCanvas(data.field_id, data.field);
        } else {
            showToast('Error: ' + data.error, 'error');
        }
    });
}
</script>

<?php
// Helper function for simple field preview
function renderFieldPreviewSimple($field) {
    switch($field->field_type) {
        case 'text':
        case 'email':
        case 'phone':
        case 'cnic':
            return '<input type="text" class="form-control form-control-sm" placeholder="' . e($field->placeholder_en ?? '') . '">';
        case 'number':
            return '<input type="number" class="form-control form-control-sm">';
        case 'date':
            return '<input type="date" class="form-control form-control-sm">';
        case 'textarea':
            return '<textarea class="form-control form-control-sm" rows="2"></textarea>';
        case 'select':
            return '<select class="form-select form-select-sm"><option>Select...</option></select>';
        case 'radio':
            return '<div class="form-check"><input type="radio" class="form-check-input"><label class="form-check-label">Option</label></div>';
        case 'checkbox':
            return '<div class="form-check"><input type="checkbox" class="form-check-input"><label class="form-check-label">Option</label></div>';
        case 'file':
            return '<input type="file" class="form-control form-control-sm">';
        case 'heading':
            return '<h5 class="mb-0">' . e($field->label_en) . '</h5>';
        case 'paragraph':
            return '<p class="text-muted mb-0">' . e($field->placeholder_en ?? 'Paragraph text...') . '</p>';
        case 'divider':
            return '<hr class="my-2">';
        default:
            return '<input type="text" class="form-control form-control-sm">';
    }
}
?>
