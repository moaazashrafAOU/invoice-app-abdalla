// Form Enhancements Component
class FormEnhancements {
    constructor() {
        this.init();
    }

    init() {
        this.initFormValidation();
        this.initAutoSave();
        this.initFieldFormatting();
        this.initDynamicFields();
        this.initFileUploads();
        this.initFormSteps();
        this.initCalculations();
    }

    // Initialize real-time form validation
    initFormValidation() {
        const forms = document.querySelectorAll('form[data-validate]');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                input.addEventListener('blur', () => this.validateField(input));
                input.addEventListener('input', () => this.clearFieldError(input));
            });
            
            form.addEventListener('submit', (event) => {
                if (!this.validateForm(form)) {
                    event.preventDefault();
                }
            });
        });
    }

    validateField(field) {
        const value = field.value.trim();
        const rules = this.getValidationRules(field);
        let isValid = true;
        let errorMessage = '';

        // Required validation
        if (rules.required && !value) {
            isValid = false;
            errorMessage = 'هذا الحقل مطلوب';
        }

        // Email validation
        if (rules.email && value && !this.isValidEmail(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال بريد إلكتروني صحيح';
        }

        // Phone validation
        if (rules.phone && value && !this.isValidPhone(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هاتف صحيح';
        }

        // Number validation
        if (rules.number && value && isNaN(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم صحيح';
        }

        // Min length validation
        if (rules.minLength && value.length < rules.minLength) {
            isValid = false;
            errorMessage = `يجب أن يكون الحد الأدنى ${rules.minLength} أحرف`;
        }

        // Max length validation
        if (rules.maxLength && value.length > rules.maxLength) {
            isValid = false;
            errorMessage = `يجب أن يكون الحد الأقصى ${rules.maxLength} أحرف`;
        }

        this.showFieldValidation(field, isValid, errorMessage);
        return isValid;
    }

    validateForm(form) {
        const inputs = form.querySelectorAll('input, select, textarea');
        let isFormValid = true;

        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isFormValid = false;
            }
        });

        return isFormValid;
    }

    getValidationRules(field) {
        const rules = {};
        
        if (field.hasAttribute('required')) rules.required = true;
        if (field.type === 'email') rules.email = true;
        if (field.type === 'tel') rules.phone = true;
        if (field.type === 'number') rules.number = true;
        if (field.hasAttribute('minlength')) rules.minLength = parseInt(field.getAttribute('minlength'));
        if (field.hasAttribute('maxlength')) rules.maxLength = parseInt(field.getAttribute('maxlength'));
        
        return rules;
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    isValidPhone(phone) {
        const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
        return phoneRegex.test(phone);
    }

    showFieldValidation(field, isValid, message) {
        const errorElement = field.parentNode.querySelector('.field-error');
        
        if (isValid) {
            field.classList.remove('border-error-500');
            field.classList.add('border-secondary-500');
            if (errorElement) errorElement.remove();
        } else {
            field.classList.remove('border-secondary-500');
            field.classList.add('border-error-500');
            
            if (!errorElement) {
                const error = document.createElement('p');
                error.className = 'field-error text-error-500 text-xs mt-1';
                error.textContent = message;
                field.parentNode.appendChild(error);
            } else {
                errorElement.textContent = message;
            }
        }
    }

    clearFieldError(field) {
        field.classList.remove('border-error-500');
        const errorElement = field.parentNode.querySelector('.field-error');
        if (errorElement) errorElement.remove();
    }

    // Initialize auto-save functionality
    initAutoSave() {
        const forms = document.querySelectorAll('form[data-autosave]');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, select, textarea');
            let saveTimeout;
            
            inputs.forEach(input => {
                input.addEventListener('input', () => {
                    clearTimeout(saveTimeout);
                    saveTimeout = setTimeout(() => {
                        this.autoSaveForm(form);
                    }, 2000);
                });
            });
            
            // Load saved data on page load
            this.loadAutoSavedData(form);
        });
    }

    autoSaveForm(form) {
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        
        const formId = form.id || 'form_' + Date.now();
        localStorage.setItem('autosave_' + formId, JSON.stringify(data));
        
        // Show auto-save indicator
        this.showAutoSaveIndicator();
    }

    loadAutoSavedData(form) {
        const formId = form.id || 'form_' + Date.now();
        const savedData = localStorage.getItem('autosave_' + formId);
        
        if (savedData) {
            const data = JSON.parse(savedData);
            
            Object.keys(data).forEach(key => {
                const field = form.querySelector(`[name="${key}"]`);
                if (field) {
                    field.value = data[key];
                }
            });
        }
    }

    showAutoSaveIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'auto-save-indicator fixed bottom-4 right-4 bg-secondary-500 text-white px-3 py-2 rounded-lg text-sm opacity-0 transition-opacity duration-300';
        indicator.textContent = 'تم الحفظ التلقائي';
        
        document.body.appendChild(indicator);
        
        setTimeout(() => indicator.style.opacity = '1', 100);
        setTimeout(() => {
            indicator.style.opacity = '0';
            setTimeout(() => indicator.remove(), 300);
        }, 2000);
    }

    // Initialize field formatting
    initFieldFormatting() {
        // Phone number formatting
        const phoneFields = document.querySelectorAll('input[type="tel"]');
        phoneFields.forEach(field => {
            field.addEventListener('input', this.formatPhoneNumber.bind(this));
        });

        // Currency formatting
        const currencyFields = document.querySelectorAll('input[data-currency]');
        currencyFields.forEach(field => {
            field.addEventListener('input', this.formatCurrency.bind(this));
            field.addEventListener('blur', this.formatCurrencyOnBlur.bind(this));
        });

        // Number formatting
        const numberFields = document.querySelectorAll('input[data-number-format]');
        numberFields.forEach(field => {
            field.addEventListener('input', this.formatNumber.bind(this));
        });
    }

    formatPhoneNumber(event) {
        let value = event.target.value.replace(/\D/g, '');
        if (value.length >= 10) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
        }
        event.target.value = value;
    }

    formatCurrency(event) {
        let value = event.target.value.replace(/[^\d.]/g, '');
        event.target.value = value;
    }

    formatCurrencyOnBlur(event) {
        let value = parseFloat(event.target.value);
        if (!isNaN(value)) {
            event.target.value = value.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    }

    formatNumber(event) {
        let value = event.target.value.replace(/[^\d]/g, '');
        if (value) {
            value = parseInt(value).toLocaleString();
        }
        event.target.value = value;
    }

    // Initialize dynamic fields
    initDynamicFields() {
        const addButtons = document.querySelectorAll('[data-add-field]');
        const removeButtons = document.querySelectorAll('[data-remove-field]');
        
        addButtons.forEach(button => {
            button.addEventListener('click', this.addDynamicField.bind(this));
        });
        
        removeButtons.forEach(button => {
            button.addEventListener('click', this.removeDynamicField.bind(this));
        });
    }

    addDynamicField(event) {
        const button = event.target;
        const templateId = button.getAttribute('data-add-field');
        const template = document.getElementById(templateId);
        const container = button.closest('[data-field-container]');
        
        if (template && container) {
            const clone = template.content.cloneNode(true);
            const index = container.querySelectorAll('[data-field-item]').length;
            
            // Update field names and IDs
            clone.querySelectorAll('input, select, textarea').forEach(field => {
                const name = field.getAttribute('name');
                if (name) {
                    field.setAttribute('name', name.replace('[0]', `[${index}]`));
                }
                
                const id = field.getAttribute('id');
                if (id) {
                    field.setAttribute('id', id.replace('_0', `_${index}`));
                }
            });
            
            container.appendChild(clone);
            
            // Re-initialize components for new fields
            this.initFormValidation();
            this.initFieldFormatting();
        }
    }

    removeDynamicField(event) {
        const button = event.target;
        const fieldItem = button.closest('[data-field-item]');
        
        if (fieldItem) {
            fieldItem.remove();
        }
    }

    // Initialize file uploads
    initFileUploads() {
        const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
        
        fileInputs.forEach(input => {
            input.addEventListener('change', this.handleFilePreview.bind(this));
        });
    }

    handleFilePreview(event) {
        const input = event.target;
        const previewContainer = document.getElementById(input.getAttribute('data-preview'));
        
        if (previewContainer && input.files.length > 0) {
            previewContainer.innerHTML = '';
            
            Array.from(input.files).forEach(file => {
                const preview = document.createElement('div');
                preview.className = 'file-preview p-2 border rounded';
                
                if (file.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.className = 'max-w-32 max-h-32 object-cover rounded';
                    preview.appendChild(img);
                } else {
                    preview.innerHTML = `
                        <div class="flex items-center gap-2">
                            <i class="fas fa-file text-neutral-500"></i>
                            <span class="text-sm">${file.name}</span>
                        </div>
                    `;
                }
                
                previewContainer.appendChild(preview);
            });
        }
    }

    // Initialize form steps
    initFormSteps() {
        const stepForms = document.querySelectorAll('[data-form-steps]');
        
        stepForms.forEach(form => {
            this.setupFormSteps(form);
        });
    }

    setupFormSteps(form) {
        const steps = form.querySelectorAll('[data-step]');
        const nextButtons = form.querySelectorAll('[data-step-next]');
        const prevButtons = form.querySelectorAll('[data-step-prev]');
        let currentStep = 0;
        
        // Show first step
        this.showStep(steps, currentStep);
        
        nextButtons.forEach(button => {
            button.addEventListener('click', () => {
                if (this.validateCurrentStep(steps[currentStep])) {
                    currentStep++;
                    if (currentStep < steps.length) {
                        this.showStep(steps, currentStep);
                    }
                }
            });
        });
        
        prevButtons.forEach(button => {
            button.addEventListener('click', () => {
                currentStep--;
                if (currentStep >= 0) {
                    this.showStep(steps, currentStep);
                }
            });
        });
    }

    showStep(steps, currentIndex) {
        steps.forEach((step, index) => {
            if (index === currentIndex) {
                step.classList.remove('hidden');
                step.classList.add('active');
            } else {
                step.classList.add('hidden');
                step.classList.remove('active');
            }
        });
    }

    validateCurrentStep(step) {
        const inputs = step.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    // Initialize calculations
    initCalculations() {
        const calculationForms = document.querySelectorAll('[data-calculations]');
        
        calculationForms.forEach(form => {
            const inputs = form.querySelectorAll('input[data-calculate]');
            
            inputs.forEach(input => {
                input.addEventListener('input', () => this.performCalculations(form));
            });
            
            // Initial calculation
            this.performCalculations(form);
        });
    }

    performCalculations(form) {
        const calculations = form.getAttribute('data-calculations').split(',');
        
        calculations.forEach(calc => {
            this.executeCalculation(form, calc.trim());
        });
    }

    executeCalculation(form, calculation) {
        // Simple calculation parser
        // Format: "result = field1 + field2 * field3"
        const parts = calculation.split('=');
        if (parts.length !== 2) return;
        
        const resultField = form.querySelector(`[name="${parts[0].trim()}"]`);
        const expression = parts[1].trim();
        
        if (resultField) {
            try {
                // Replace field names with values
                let evaluableExpression = expression;
                const fieldMatches = expression.match(/[a-zA-Z_][a-zA-Z0-9_]*/g);
                
                if (fieldMatches) {
                    fieldMatches.forEach(fieldName => {
                        const field = form.querySelector(`[name="${fieldName}"]`);
                        if (field) {
                            const value = parseFloat(field.value) || 0;
                            evaluableExpression = evaluableExpression.replace(new RegExp(fieldName, 'g'), value);
                        }
                    });
                }
                
                // Evaluate the expression (basic math only)
                const result = this.evaluateExpression(evaluableExpression);
                resultField.value = result.toFixed(2);
                
                // Trigger input event for further calculations
                resultField.dispatchEvent(new Event('input'));
                
            } catch (error) {
                console.error('Calculation error:', error);
            }
        }
    }

    evaluateExpression(expression) {
        // Simple math expression evaluator
        // Only allows numbers, +, -, *, /, (, )
        const sanitized = expression.replace(/[^0-9+\-*/.() ]/g, '');
        return Function(`"use strict"; return (${sanitized})`)();
    }
}

// Initialize form enhancements when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.formEnhancements = new FormEnhancements();
});

export default FormEnhancements;

