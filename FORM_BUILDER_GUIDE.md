# Form Builder Guide - Database Direct Method

## ⚠️ Form Builder UI Coming Soon!

Currently, forms need to be created directly through the database. A visual drag-and-drop form builder UI will be added in future updates.

---

## 📋 Database Tables Overview

### 1. **forms** - Main Form Definition
- `id` - Primary key
- `form_type` - Type of form (registration, loan_application, etc.)
- `form_name` - Display name
- `description` - Optional description
- `is_multi_step` - TRUE for multi-step forms
- `is_active` - TRUE to enable form

### 2. **form_steps** - Multi-Step Form Steps
- `id` - Primary key
- `form_id` - Foreign key to forms table
- `step_number` - Step order (1, 2, 3...)
- `step_name_en` - Step name in English
- `step_name_ur` - Step name in Urdu
- `description_en` - Optional description (English)
- `description_ur` - Optional description (Urdu)
- `display_order` - Display order

### 3. **form_fields** - Form Fields
- `id` - Primary key
- `form_id` - Foreign key to forms table
- `step_id` - Foreign key to form_steps (NULL for single-step forms)
- `field_name` - Unique field identifier (e.g., 'cnic', 'email')
- `field_type` - Type of field (text, email, cnic, etc.)
- `label_en` - Label in English
- `label_ur` - Label in Urdu
- `placeholder_en` - Placeholder text (English)
- `placeholder_ur` - Placeholder text (Urdu)
- `is_required` - TRUE for required fields
- `validation_rules` - JSON validation rules
- `options` - JSON options (for dropdown, radio, checkbox)
- `display_order` - Display order
- `column_width` - Bootstrap column width (1-12)
- `help_text_en` - Help text (English)
- `help_text_ur` - Help text (Urdu)

---

## 🎯 Supported Field Types

| Field Type | Description | Example Use |
|------------|-------------|-------------|
| `text` | Single line text input | Name, Address |
| `cnic` | CNIC with auto-formatting | 12345-1234567-1 |
| `email` | Email input with validation | user@example.com |
| `phone` | Phone number input | 0300-1234567 |
| `date` | Date picker | Birth date |
| `number` | Numeric input | Amount, Age |
| `textarea` | Multi-line text | Description, Comments |
| `dropdown` | Select dropdown | Categories, Plans |
| `radio` | Radio buttons | Gender, Yes/No |
| `checkbox` | Checkboxes | Terms & Conditions |
| `file` | File upload | Documents, Images |

---

## 📝 How to Create Forms

### Example 1: Simple Registration Form (Single Step)

```sql
-- Step 1: Create the form
INSERT INTO forms (form_type, form_name, description, is_multi_step, is_active)
VALUES (
    'registration',
    'User Registration Form',
    'Basic user registration form',
    FALSE,
    TRUE
);

-- Get the form_id (let's say it's 1)

-- Step 2: Add fields
INSERT INTO form_fields (form_id, step_id, field_name, field_type, label_en, label_ur, placeholder_en, placeholder_ur, is_required, display_order, column_width)
VALUES
-- CNIC Field
(1, NULL, 'cnic', 'cnic', 'CNIC Number', 'شناختی کارڈ نمبر', '12345-1234567-1', '12345-1234567-1', TRUE, 1, 12),

-- Full Name
(1, NULL, 'full_name', 'text', 'Full Name', 'مکمل نام', 'Enter your full name', 'اپنا مکمل نام درج کریں', TRUE, 2, 12),

-- Email
(1, NULL, 'email', 'email', 'Email Address', 'ای میل ایڈریس', 'example@email.com', 'example@email.com', TRUE, 3, 12),

-- Phone
(1, NULL, 'phone', 'phone', 'Phone Number', 'فون نمبر', '0300-1234567', '0300-1234567', TRUE, 4, 12),

-- Password
(1, NULL, 'password', 'text', 'Password', 'پاس ورڈ', 'Enter password', 'پاس ورڈ درج کریں', TRUE, 5, 6),

-- Confirm Password
(1, NULL, 'confirm_password', 'text', 'Confirm Password', 'پاس ورڈ کی تصدیق کریں', 'Re-enter password', 'دوبارہ پاس ورڈ درج کریں', TRUE, 6, 6);
```

---

### Example 2: Multi-Step Loan Application Form

```sql
-- Step 1: Create the form
INSERT INTO forms (form_type, form_name, description, is_multi_step, is_active)
VALUES (
    'loan_application',
    'Loan Application Form',
    'Complete loan application with multiple steps',
    TRUE,
    TRUE
);

-- Get the form_id (let's say it's 2)

-- Step 2: Create form steps
INSERT INTO form_steps (form_id, step_number, step_name_en, step_name_ur, description_en, description_ur, display_order)
VALUES
(2, 1, 'Personal Information', 'ذاتی معلومات', 'Enter your personal details', 'اپنی ذاتی تفصیلات درج کریں', 1),
(2, 2, 'Business Information', 'کاروباری معلومات', 'Enter your business details', 'اپنی کاروباری تفصیلات درج کریں', 2),
(2, 3, 'Financial Information', 'مالی معلومات', 'Enter your financial details', 'اپنی مالی تفصیلات درج کریں', 3),
(2, 4, 'Documents Upload', 'دستاویزات اپ لوڈ', 'Upload required documents', 'مطلوبہ دستاویزات اپ لوڈ کریں', 4);

-- Get step IDs (let's say they are 1, 2, 3, 4)

-- Step 3: Add fields for Step 1 (Personal Information)
INSERT INTO form_fields (form_id, step_id, field_name, field_type, label_en, label_ur, placeholder_en, placeholder_ur, is_required, display_order, column_width)
VALUES
(2, 1, 'applicant_name', 'text', 'Applicant Name', 'درخواست گزار کا نام', 'Full name', 'مکمل نام', TRUE, 1, 6),
(2, 1, 'father_name', 'text', 'Father Name', 'والد کا نام', 'Father name', 'والد کا نام', TRUE, 2, 6),
(2, 1, 'cnic', 'cnic', 'CNIC', 'شناختی کارڈ نمبر', '12345-1234567-1', '12345-1234567-1', TRUE, 3, 6),
(2, 1, 'date_of_birth', 'date', 'Date of Birth', 'تاریخ پیدائش', 'DD/MM/YYYY', 'DD/MM/YYYY', TRUE, 4, 6),
(2, 1, 'gender', 'radio', 'Gender', 'جنس', NULL, NULL, TRUE, 5, 6),
(2, 1, 'marital_status', 'dropdown', 'Marital Status', 'ازدواجی حیثیت', 'Select status', 'حیثیت منتخب کریں', TRUE, 6, 6),
(2, 1, 'address', 'textarea', 'Residential Address', 'رہائشی پتہ', 'Complete address', 'مکمل پتہ', TRUE, 7, 12),
(2, 1, 'phone', 'phone', 'Phone Number', 'فون نمبر', '0300-1234567', '0300-1234567', TRUE, 8, 6),
(2, 1, 'email', 'email', 'Email Address', 'ای میل ایڈریس', 'email@example.com', 'email@example.com', FALSE, 9, 6);

-- Add options for dropdown/radio fields (as JSON)
UPDATE form_fields
SET options = '{"male": "Male / مرد", "female": "Female / عورت", "other": "Other / دیگر"}'
WHERE form_id = 2 AND field_name = 'gender';

UPDATE form_fields
SET options = '{"single": "Single / غیر شادی شدہ", "married": "Married / شادی شدہ", "divorced": "Divorced / طلاق یافتہ", "widowed": "Widowed / بیوہ/بیوہ"}'
WHERE form_id = 2 AND field_name = 'marital_status';

-- Step 4: Add fields for Step 2 (Business Information)
INSERT INTO form_fields (form_id, step_id, field_name, field_type, label_en, label_ur, placeholder_en, placeholder_ur, is_required, display_order, column_width)
VALUES
(2, 2, 'business_name', 'text', 'Business Name', 'کاروبار کا نام', 'Enter business name', 'کاروبار کا نام درج کریں', TRUE, 1, 6),
(2, 2, 'business_type', 'dropdown', 'Business Type', 'کاروبار کی قسم', 'Select type', 'قسم منتخب کریں', TRUE, 2, 6),
(2, 2, 'registration_number', 'text', 'Registration Number', 'رجسٹریشن نمبر', 'Enter registration no.', 'رجسٹریشن نمبر درج کریں', FALSE, 3, 6),
(2, 2, 'years_in_business', 'number', 'Years in Business', 'کاروبار میں سال', 'Years', 'سال', TRUE, 4, 6),
(2, 2, 'business_address', 'textarea', 'Business Address', 'کاروبار کا پتہ', 'Complete business address', 'مکمل کاروباری پتہ', TRUE, 5, 12),
(2, 2, 'number_of_employees', 'number', 'Number of Employees', 'ملازمین کی تعداد', '0', '0', FALSE, 6, 6);

UPDATE form_fields
SET options = '{"sole_proprietorship": "Sole Proprietorship / واحد ملکیت", "partnership": "Partnership / شراکت داری", "private_limited": "Private Limited / پرائیویٹ لمیٹڈ", "public_limited": "Public Limited / پبلک لمیٹڈ"}'
WHERE form_id = 2 AND field_name = 'business_type';

-- Step 5: Add fields for Step 3 (Financial Information)
INSERT INTO form_fields (form_id, step_id, field_name, field_type, label_en, label_ur, placeholder_en, placeholder_ur, is_required, display_order, column_width)
VALUES
(2, 3, 'monthly_income', 'number', 'Monthly Income', 'ماہانہ آمدنی', 'Amount in PKR', 'رقم روپے میں', TRUE, 1, 6),
(2, 3, 'loan_amount_required', 'number', 'Loan Amount Required', 'مطلوبہ قرض کی رقم', 'Amount in PKR', 'رقم روپے میں', TRUE, 2, 6),
(2, 3, 'loan_purpose', 'textarea', 'Purpose of Loan', 'قرض کا مقصد', 'Explain loan purpose', 'قرض کے مقصد کی وضاحت کریں', TRUE, 3, 12),
(2, 3, 'existing_loans', 'radio', 'Existing Loans', 'موجودہ قرضے', NULL, NULL, TRUE, 4, 12);

UPDATE form_fields
SET options = '{"yes": "Yes / ہاں", "no": "No / نہیں"}'
WHERE form_id = 2 AND field_name = 'existing_loans';

-- Step 6: Add fields for Step 4 (Documents)
INSERT INTO form_fields (form_id, step_id, field_name, field_type, label_en, label_ur, placeholder_en, placeholder_ur, is_required, display_order, column_width, help_text_en, help_text_ur)
VALUES
(2, 4, 'cnic_copy', 'file', 'CNIC Copy', 'شناختی کارڈ کی کاپی', NULL, NULL, TRUE, 1, 6, 'Upload front and back (PDF/JPG)', 'سامنے اور پیچھے اپ لوڈ کریں (PDF/JPG)'),
(2, 4, 'business_registration', 'file', 'Business Registration', 'کاروبار کی رجسٹریشن', NULL, NULL, FALSE, 2, 6, 'Business registration certificate', 'کاروبار کی رجسٹریشن سرٹیفکیٹ'),
(2, 4, 'bank_statement', 'file', 'Bank Statement', 'بینک سٹیٹمنٹ', NULL, NULL, TRUE, 3, 6, 'Last 6 months statement', 'پچھلے 6 ماہ کا سٹیٹمنٹ'),
(2, 4, 'tax_returns', 'file', 'Tax Returns', 'ٹیکس ریٹرنز', NULL, NULL, FALSE, 4, 6, 'Last 2 years returns', 'پچھلے 2 سال کے ریٹرنز');
```

---

## 🔧 Validation Rules (JSON Format)

Validation rules are stored as JSON in the `validation_rules` column:

### Common Validation Rules:

```sql
-- Minimum length
UPDATE form_fields
SET validation_rules = '{"minLength": 10}'
WHERE field_name = 'phone';

-- Maximum length
UPDATE form_fields
SET validation_rules = '{"maxLength": 100}'
WHERE field_name = 'full_name';

-- Pattern (regex)
UPDATE form_fields
SET validation_rules = '{"pattern": "^[0-9]{5}-[0-9]{7}-[0-9]{1}$"}'
WHERE field_name = 'cnic';

-- Min/Max value (for numbers)
UPDATE form_fields
SET validation_rules = '{"min": 50000, "max": 10000000}'
WHERE field_name = 'loan_amount_required';

-- Required with specific message
UPDATE form_fields
SET validation_rules = '{"required": true, "message": "This field is mandatory"}'
WHERE field_name = 'email';

-- Multiple rules
UPDATE form_fields
SET validation_rules = '{"minLength": 8, "maxLength": 20, "pattern": "^(?=.*[A-Za-z])(?=.*\\d)[A-Za-z\\d]{8,}$"}'
WHERE field_name = 'password';
```

---

## 📊 Options Format (JSON)

For dropdown, radio, and checkbox fields:

### Simple Options:
```json
{
  "value1": "Label 1",
  "value2": "Label 2",
  "value3": "Label 3"
}
```

### Bilingual Options:
```json
{
  "male": "Male / مرد",
  "female": "Female / عورت",
  "other": "Other / دیگر"
}
```

### Example SQL:
```sql
UPDATE form_fields
SET options = '{
  "retail": "Retail / خوردہ فروشی",
  "wholesale": "Wholesale / تھوک فروشی",
  "manufacturing": "Manufacturing / مینوفیکچرنگ",
  "services": "Services / خدمات",
  "agriculture": "Agriculture / زراعت"
}'
WHERE field_name = 'business_type';
```

---

## 🎨 Column Width Guide

Bootstrap grid system (1-12):

| Width | Description | Example Use |
|-------|-------------|-------------|
| 12 | Full width | Address, Description |
| 6 | Half width | Name, Email |
| 4 | One third | Phone, Date |
| 3 | Quarter | Short fields |

```sql
-- Full width field
UPDATE form_fields SET column_width = 12 WHERE field_name = 'address';

-- Half width fields (2 per row)
UPDATE form_fields SET column_width = 6 WHERE field_name IN ('first_name', 'last_name');

-- One third width (3 per row)
UPDATE form_fields SET column_width = 4 WHERE field_name IN ('phone', 'email', 'cnic');
```

---

## 🚀 Quick Start Examples

### Create User Registration Form:

```sql
-- 1. Create form
INSERT INTO forms (form_type, form_name, is_multi_step, is_active)
VALUES ('registration', 'User Registration', FALSE, TRUE);

-- 2. Add basic fields (assuming form_id = 3)
INSERT INTO form_fields (form_id, field_name, field_type, label_en, label_ur, is_required, display_order, column_width)
VALUES
(3, 'cnic', 'cnic', 'CNIC', 'شناختی کارڈ نمبر', TRUE, 1, 12),
(3, 'email', 'email', 'Email', 'ای میل', TRUE, 2, 12),
(3, 'password', 'text', 'Password', 'پاس ورڈ', TRUE, 3, 6),
(3, 'confirm_password', 'text', 'Confirm Password', 'پاس ورڈ کی تصدیق', TRUE, 4, 6);
```

---

## 📋 View Existing Forms

```sql
-- List all forms
SELECT * FROM forms;

-- View form with all fields
SELECT
    f.form_name,
    ff.field_name,
    ff.field_type,
    ff.label_en,
    ff.is_required,
    ff.display_order
FROM forms f
LEFT JOIN form_fields ff ON f.id = ff.form_id
WHERE f.id = 2
ORDER BY ff.display_order;

-- View multi-step form structure
SELECT
    f.form_name,
    fs.step_name_en,
    ff.field_name,
    ff.label_en
FROM forms f
LEFT JOIN form_steps fs ON f.id = fs.form_id
LEFT JOIN form_fields ff ON fs.id = ff.step_id
WHERE f.id = 2
ORDER BY fs.step_number, ff.display_order;
```

---

## 🔄 Update/Delete Forms

```sql
-- Update form
UPDATE forms
SET form_name = 'Updated Form Name',
    is_active = TRUE
WHERE id = 2;

-- Update field
UPDATE form_fields
SET label_en = 'New Label',
    is_required = TRUE
WHERE id = 5;

-- Delete field
DELETE FROM form_fields WHERE id = 10;

-- Delete form (cascades to fields)
DELETE FROM forms WHERE id = 3;

-- Deactivate form (better than delete)
UPDATE forms SET is_active = FALSE WHERE id = 3;
```

---

## 🎯 Best Practices

1. **Always provide bilingual labels** (English & Urdu)
2. **Use meaningful field_name** (lowercase, underscore separated)
3. **Set appropriate column_width** for better layout
4. **Add help_text** for complex fields
5. **Use validation_rules** for data integrity
6. **Test display_order** to ensure proper field arrangement
7. **Keep step_number** sequential (1, 2, 3...)
8. **Use is_active** instead of deleting forms

---

## 🛠️ Helper Scripts

Create a file: `form-helper.php`

```php
<?php
require 'core/Database.php';

// Function to quickly create a form
function createForm($type, $name, $multiStep = false) {
    $sql = "INSERT INTO forms (form_type, form_name, is_multi_step, is_active)
            VALUES (?, ?, ?, TRUE)";
    Database::query($sql, [$type, $name, $multiStep]);
    return Database::getConnection()->lastInsertId();
}

// Function to add a field
function addField($formId, $stepId, $name, $type, $labelEn, $labelUr, $required = true, $order = 1) {
    $sql = "INSERT INTO form_fields (form_id, step_id, field_name, field_type, label_en, label_ur, is_required, display_order, column_width)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 12)";
    Database::query($sql, [$formId, $stepId, $name, $type, $labelEn, $labelUr, $required, $order]);
}

// Usage:
// $formId = createForm('custom', 'My Custom Form');
// addField($formId, null, 'name', 'text', 'Name', 'نام', true, 1);
```

---

## 🎊 Coming Soon: Visual Form Builder!

The visual drag-and-drop form builder UI is under development and will include:

- ✅ Drag-and-drop field placement
- ✅ Visual field configuration
- ✅ Live preview
- ✅ Field validation builder
- ✅ Conditional logic
- ✅ One-click form duplication
- ✅ Import/Export forms

**For now, use the database method above to create and manage forms!**

---

## 📞 Support

If you need help creating forms:
1. Refer to the examples above
2. Check the validation rules section
3. Test forms before setting is_active = TRUE
4. Use meaningful field names for data retrieval

---

**Last Updated:** December 27, 2025
**Status:** Database method active, UI coming soon
