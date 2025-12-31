# Database Setup Guide - Supabase PostgreSQL

## Step-by-Step Setup Instructions

### Step 1: Access Supabase Dashboard

1. Go to: https://supabase.com
2. Login to your account
3. Select your project: **bhuckxoaobofurwwqztg**

---

### Step 2: Open SQL Editor

1. From left sidebar, click **SQL Editor**
2. Click **New Query** button

---

### Step 3: Run PostgreSQL Schema

1. Open file: `E:\loan_web_app\database\schema-postgresql.sql`
2. **Copy ALL content** from the file
3. **Paste** into Supabase SQL Editor
4. Click **RUN** button (or press Ctrl+Enter)

**Expected Result:**
```
Success: Created 13 tables
- users
- landing_sections
- forms
- form_steps
- form_fields
- loan_categories
- loan_plans
- applications
- application_data
- documents
- settings
- admin_users
- email_logs
- activity_logs
```

---

### Step 4: Create Default Admin User

1. Click **New Query** again
2. Copy this SQL and paste:

```sql
INSERT INTO admin_users (username, email, password_hash, full_name, role, is_active)
VALUES (
  'admin',
  'admin@spfoundation.org',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'System Administrator',
  'super_admin',
  TRUE
);
```

3. Click **RUN**

**Admin Credentials:**
- Username: `admin`
- Password: `Admin@123`

⚠️ **Change this password after first login!**

---

### Step 5: Insert Sample Landing Page Content

1. Click **New Query**
2. Copy and paste:

```sql
-- Landing Page Sections
INSERT INTO landing_sections (section_key, title_en, title_ur, content_en, content_ur, display_order, is_active) VALUES
('hero', 'Welcome to S.P Foundation', 'ایس پی فاؤنڈیشن میں خوش آمدید', 'Empowering businesses through accessible loan solutions', 'قابل رسائی قرض کے حل کے ذریعے کاروباروں کو بااختیار بنانا', 1, TRUE),
('about', 'About Our Loans', 'ہمارے قرضوں کے بارے میں', 'S.P Foundation provides business-focused loan solutions to help entrepreneurs grow their ventures.', 'ایس پی فاؤنڈیشن کاروباری افراد کو ان کے کاروبار کو بڑھانے میں مدد کے لیے کاروبار پر مبنی قرض کے حل فراہم کرتی ہے۔', 2, TRUE),
('how_it_works', 'How It Works', 'یہ کیسے کام کرتا ہے', 'Simple 3-step process: Register, Apply, Get Approved', 'سادہ 3 قدمی عمل: رجسٹر کریں، درخواست دیں، منظوری حاصل کریں', 3, TRUE),
('eligibility', 'Eligibility Criteria', 'اہلیت کا معیار', 'Check if you qualify for our loan programs', 'چیک کریں کہ آیا آپ ہمارے قرض پروگراموں کے لیے اہل ہیں', 4, TRUE);

-- Settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_name_en', 'S.P Foundation', 'text'),
('site_name_ur', 'ایس پی فاؤنڈیشن', 'text'),
('footer_text_en', '© 2025 S.P Foundation. All rights reserved.', 'text'),
('footer_text_ur', '© ۲۰۲۵ ایس پی فاؤنڈیشن۔ تمام حقوق محفوظ ہیں۔', 'text'),
('logo_url', '/public/assets/images/logo.png', 'file'),
('primary_color', '#0D6D4E', 'color');

-- Loan Categories
INSERT INTO loan_categories (name_en, name_ur, description_en, description_ur, display_order, is_active) VALUES
('Business Loan', 'کاروباری قرض', 'Loans for business expansion and growth', 'کاروبار کی توسیع اور ترقی کے لیے قرض', 1, TRUE),
('Startup Loan', 'اسٹارٹ اپ قرض', 'Loans for new business ventures', 'نئے کاروباری منصوبوں کے لیے قرض', 2, TRUE),
('Equipment Loan', 'آلات کا قرض', 'Loans for purchasing business equipment', 'کاروباری آلات کی خریداری کے لیے قرض', 3, TRUE);

-- Loan Plans
INSERT INTO loan_plans (category_id, plan_name_en, plan_name_ur, min_amount, max_amount, duration_months, eligibility_en, eligibility_ur, is_active) VALUES
(1, 'Small Business Loan', 'چھوٹا کاروباری قرض', 50000.00, 500000.00, 12, 'Business registered for at least 6 months', 'کاروبار کم از کم 6 ماہ کے لیے رجسٹرڈ ہو', TRUE),
(1, 'Medium Business Loan', 'درمیانہ کاروباری قرض', 500000.00, 2000000.00, 24, 'Business registered for at least 1 year with good credit', 'کاروبار اچھی کریڈٹ کے ساتھ کم از کم 1 سال کے لیے رجسٹرڈ ہو', TRUE),
(2, 'Startup Initial Capital', 'اسٹارٹ اپ ابتدائی سرمایہ', 100000.00, 1000000.00, 18, 'Valid business plan and registration documents', 'درست کاروباری منصوبہ اور رجسٹریشن دستاویزات', TRUE),
(3, 'Equipment Purchase Loan', 'آلات کی خریداری کا قرض', 200000.00, 3000000.00, 36, 'Existing business with equipment purchase invoice', 'آلات کی خریداری کی رسید کے ساتھ موجودہ کاروبار', TRUE);
```

3. Click **RUN**

---

### Step 6: Verify Database Setup

1. Go to **Table Editor** in Supabase
2. You should see all 13 tables created
3. Check `admin_users` table - should have 1 row (admin user)
4. Check `landing_sections` - should have 4 rows
5. Check `loan_categories` - should have 3 rows
6. Check `loan_plans` - should have 4 rows

---

### Step 7: Update Connection Settings (Already Done ✅)

Your `.env` file is already configured with Supabase credentials:

```env
DB_TYPE=pgsql
DB_HOST=aws-1-ap-northeast-1.pooler.supabase.com
DB_NAME=postgres
DB_USER=postgres.bhuckxoaobofurwwqztg
DB_PASS=Tradelive8621772
```

---

## Testing Database Connection

Create a test file: `test-db.php` in the root directory:

```php
<?php
require_once 'config/database.php';
require_once 'core/Database.php';

try {
    $conn = Database::getConnection();
    echo "✅ Database connected successfully!\n\n";

    // Test query
    $result = Database::fetchOne("SELECT COUNT(*) as count FROM admin_users");
    echo "✅ Admin users count: " . $result->count . "\n";

    $result = Database::fetchOne("SELECT COUNT(*) as count FROM loan_categories");
    echo "✅ Loan categories count: " . $result->count . "\n";

    echo "\n🎉 Database setup is working perfectly!";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
```

Run: `php test-db.php`

---

## Troubleshooting

### Issue: Connection failed
**Solution:**
- Check Supabase project is running
- Verify credentials in `.env` file
- Check firewall/network settings

### Issue: Tables already exist
**Solution:**
- Drop existing tables first in Supabase SQL Editor:
```sql
DROP TABLE IF EXISTS activity_logs, email_logs, documents, application_data,
applications, loan_plans, loan_categories, form_fields, form_steps, forms,
landing_sections, admin_users, settings, users CASCADE;
```
- Then run schema again

### Issue: Permission denied
**Solution:**
- Ensure you're using the correct Supabase service role key
- Check table permissions in Supabase

---

## Next Steps After Database Setup

1. ✅ Database tables created
2. ✅ Admin user created (admin / Admin@123)
3. ✅ Sample content loaded
4. 🚀 **Test the application**: `http://localhost/loan_web_app/public/`
5. 🔐 **Login to admin panel**: `http://localhost/loan_web_app/public/admin`

---

## What You Can Do Now

### As Public User:
- ✅ View landing page with loan categories
- ✅ Register new account (CNIC-based)
- ✅ Login with CNIC + password + CAPTCHA
- ✅ Switch language (EN ↔ UR)

### As Admin:
- ✅ Login to admin panel (username: admin, password: Admin@123)
- 🚧 Manage content (coming in next phase)
- 🚧 Build forms (coming in next phase)
- 🚧 View applications (coming in next phase)

---

**Database Setup Complete! 🎉**

Iske baad `http://localhost/loan_web_app/public/` pe ja kar application test kar sakte hain!
