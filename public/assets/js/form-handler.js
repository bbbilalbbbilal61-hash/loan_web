/**
 * Form Handler JavaScript
 * Client-side validation and interactions for dynamic forms
 */

// CNIC formatting
document.addEventListener('DOMContentLoaded', function() {
    // Auto-format CNIC inputs
    const cnicInputs = document.querySelectorAll('.cnic-input, input[name="cnic"]');

    cnicInputs.forEach(function(input) {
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

    // File upload preview
    const fileInputs = document.querySelectorAll('input[type="file"]');

    fileInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];

            if (file) {
                // Check file size (5MB max)
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    alert('File size exceeds 5MB limit');
                    e.target.value = '';
                    return;
                }

                // Check file type
                const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Only JPG, PNG, and PDF files are allowed');
                    e.target.value = '';
                    return;
                }

                // Show file name
                const parent = e.target.closest('.form-group');
                let preview = parent.querySelector('.file-preview');

                if (!preview) {
                    preview = document.createElement('div');
                    preview.className = 'file-preview mt-2';
                    parent.appendChild(preview);
                }

                preview.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-file me-2"></i>
                        ${file.name} (${(file.size / 1024).toFixed(2)} KB)
                    </div>
                `;
            }
        });
    });

    // Form validation
    const forms = document.querySelectorAll('form[data-validate]');

    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;

            // Check required fields
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill all required fields');
            }
        });
    });
});

// Multi-step form navigation
function nextStep(currentStep) {
    const current = document.querySelector(`[data-step="${currentStep}"]`);
    const next = document.querySelector(`[data-step="${currentStep + 1}"]`);

    if (current && next) {
        current.style.display = 'none';
        next.style.display = 'block';
        window.scrollTo(0, 0);
    }
}

function previousStep(currentStep) {
    const current = document.querySelector(`[data-step="${currentStep}"]`);
    const previous = document.querySelector(`[data-step="${currentStep - 1}"]`);

    if (current && previous) {
        current.style.display = 'none';
        previous.style.display = 'block';
        window.scrollTo(0, 0);
    }
}
