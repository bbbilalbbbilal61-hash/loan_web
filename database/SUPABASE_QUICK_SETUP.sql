-- ============================================
-- SUPABASE QUICK SETUP SCRIPT
-- Copy and paste this entire file in Supabase SQL Editor
-- ============================================

-- Step 1: Create all tables
-- ============================================

-- Users table
CREATE TABLE users (
  id BIGSERIAL PRIMARY KEY,
  cnic VARCHAR(15) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  email VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'blocked')),
  registration_data JSONB DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_users_cnic ON users(cnic);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_status ON users(status);

-- Landing sections table
CREATE TABLE landing_sections (
  id BIGSERIAL PRIMARY KEY,
  section_key VARCHAR(100) NOT NULL UNIQUE,
  title_en VARCHAR(255) DEFAULT NULL,
  title_ur VARCHAR(255) DEFAULT NULL,
  content_en TEXT DEFAULT NULL,
  content_ur TEXT DEFAULT NULL,
  image_url VARCHAR(255) DEFAULT NULL,
  display_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_landing_section_key ON landing_sections(section_key);
CREATE INDEX idx_landing_display_order ON landing_sections(display_order);

-- Forms table
CREATE TABLE forms (
  id BIGSERIAL PRIMARY KEY,
  form_type VARCHAR(50) NOT NULL,
  form_name VARCHAR(255) NOT NULL,
  description TEXT DEFAULT NULL,
  is_multi_step BOOLEAN DEFAULT FALSE,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_forms_type ON forms(form_type);
CREATE INDEX idx_forms_active ON forms(is_active);

-- Form steps table
CREATE TABLE form_steps (
  id BIGSERIAL PRIMARY KEY,
  form_id BIGINT NOT NULL REFERENCES forms(id) ON DELETE CASCADE,
  step_number INT NOT NULL,
  step_name_en VARCHAR(255) NOT NULL,
  step_name_ur VARCHAR(255) NOT NULL,
  description_en TEXT DEFAULT NULL,
  description_ur TEXT DEFAULT NULL,
  display_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_form_steps_form_id ON form_steps(form_id);
CREATE INDEX idx_form_steps_number ON form_steps(step_number);

-- Form fields table
CREATE TABLE form_fields (
  id BIGSERIAL PRIMARY KEY,
  form_id BIGINT NOT NULL REFERENCES forms(id) ON DELETE CASCADE,
  step_id BIGINT DEFAULT NULL REFERENCES form_steps(id) ON DELETE CASCADE,
  field_name VARCHAR(100) NOT NULL,
  field_type VARCHAR(50) NOT NULL,
  label_en VARCHAR(255) NOT NULL,
  label_ur VARCHAR(255) NOT NULL,
  placeholder_en VARCHAR(255) DEFAULT NULL,
  placeholder_ur VARCHAR(255) DEFAULT NULL,
  is_required BOOLEAN DEFAULT FALSE,
  validation_rules JSONB DEFAULT NULL,
  options JSONB DEFAULT NULL,
  display_order INT DEFAULT 0,
  column_width INT DEFAULT 12,
  help_text_en TEXT DEFAULT NULL,
  help_text_ur TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_form_fields_form_id ON form_fields(form_id);
CREATE INDEX idx_form_fields_step_id ON form_fields(step_id);
CREATE INDEX idx_form_fields_order ON form_fields(display_order);

-- Loan categories table
CREATE TABLE loan_categories (
  id BIGSERIAL PRIMARY KEY,
  name_en VARCHAR(255) NOT NULL,
  name_ur VARCHAR(255) NOT NULL,
  description_en TEXT DEFAULT NULL,
  description_ur TEXT DEFAULT NULL,
  icon_url VARCHAR(255) DEFAULT NULL,
  is_active BOOLEAN DEFAULT TRUE,
  display_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_loan_categories_active ON loan_categories(is_active);
CREATE INDEX idx_loan_categories_order ON loan_categories(display_order);

-- Loan plans table
CREATE TABLE loan_plans (
  id BIGSERIAL PRIMARY KEY,
  category_id BIGINT NOT NULL REFERENCES loan_categories(id) ON DELETE CASCADE,
  plan_name_en VARCHAR(255) NOT NULL,
  plan_name_ur VARCHAR(255) NOT NULL,
  min_amount DECIMAL(15,2) NOT NULL,
  max_amount DECIMAL(15,2) NOT NULL,
  duration_months INT NOT NULL,
  eligibility_en TEXT DEFAULT NULL,
  eligibility_ur TEXT DEFAULT NULL,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_loan_plans_category ON loan_plans(category_id);
CREATE INDEX idx_loan_plans_active ON loan_plans(is_active);

-- Applications table
CREATE TABLE applications (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  category_id BIGINT NOT NULL REFERENCES loan_categories(id),
  plan_id BIGINT NOT NULL REFERENCES loan_plans(id),
  application_number VARCHAR(50) NOT NULL UNIQUE,
  status VARCHAR(20) DEFAULT 'pending' CHECK (status IN ('pending', 'under_review', 'approved', 'rejected')),
  submitted_at TIMESTAMP DEFAULT NULL,
  reviewed_at TIMESTAMP DEFAULT NULL,
  reviewed_by BIGINT DEFAULT NULL,
  admin_remarks TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX idx_applications_number ON applications(application_number);
CREATE INDEX idx_applications_user_id ON applications(user_id);
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_applications_submitted ON applications(submitted_at);

-- Application data table
CREATE TABLE application_data (
  id BIGSERIAL PRIMARY KEY,
  application_id BIGINT NOT NULL REFERENCES applications(id) ON DELETE CASCADE,
  field_id BIGINT NOT NULL REFERENCES form_fields(id) ON DELETE CASCADE,
  field_value TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(application_id, field_id)
);
CREATE INDEX idx_app_data_application ON application_data(application_id);
CREATE INDEX idx_app_data_field ON application_data(field_id);

-- Documents table
CREATE TABLE documents (
  id BIGSERIAL PRIMARY KEY,
  application_id BIGINT NOT NULL REFERENCES applications(id) ON DELETE CASCADE,
  field_id BIGINT NOT NULL REFERENCES form_fields(id) ON DELETE CASCADE,
  original_filename VARCHAR(255) NOT NULL,
  stored_filename VARCHAR(255) NOT NULL,
  file_path VARCHAR(500) NOT NULL,
  file_type VARCHAR(50) NOT NULL,
  file_size BIGINT NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_documents_application ON documents(application_id);
CREATE INDEX idx_documents_field ON documents(field_id);

-- Settings table
CREATE TABLE settings (
  id BIGSERIAL PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT DEFAULT NULL,
  setting_type VARCHAR(50) DEFAULT 'text',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_settings_key ON settings(setting_key);

-- Admin users table
CREATE TABLE admin_users (
  id BIGSERIAL PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(255) NOT NULL,
  role VARCHAR(20) DEFAULT 'admin' CHECK (role IN ('super_admin', 'admin', 'viewer')),
  is_active BOOLEAN DEFAULT TRUE,
  last_login TIMESTAMP DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_admin_username ON admin_users(username);
CREATE INDEX idx_admin_email ON admin_users(email);
CREATE INDEX idx_admin_active ON admin_users(is_active);

-- Email logs table
CREATE TABLE email_logs (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT DEFAULT NULL REFERENCES users(id) ON DELETE SET NULL,
  application_id BIGINT DEFAULT NULL REFERENCES applications(id) ON DELETE SET NULL,
  email_type VARCHAR(50) NOT NULL,
  recipient_email VARCHAR(255) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  status VARCHAR(20) DEFAULT 'sent' CHECK (status IN ('sent', 'failed')),
  sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  error_message TEXT DEFAULT NULL
);
CREATE INDEX idx_email_logs_user ON email_logs(user_id);
CREATE INDEX idx_email_logs_application ON email_logs(application_id);
CREATE INDEX idx_email_logs_type ON email_logs(email_type);
CREATE INDEX idx_email_logs_status ON email_logs(status);

-- Activity logs table
CREATE TABLE activity_logs (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT DEFAULT NULL,
  admin_id BIGINT DEFAULT NULL,
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(50) DEFAULT NULL,
  entity_id BIGINT DEFAULT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  user_agent TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_activity_user ON activity_logs(user_id);
CREATE INDEX idx_activity_admin ON activity_logs(admin_id);
CREATE INDEX idx_activity_action ON activity_logs(action);
CREATE INDEX idx_activity_entity ON activity_logs(entity_type);
CREATE INDEX idx_activity_created ON activity_logs(created_at);

-- Step 2: Create update triggers
-- ============================================

CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
   NEW.updated_at = CURRENT_TIMESTAMP;
   RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_users_updated_at BEFORE UPDATE ON users FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_landing_sections_updated_at BEFORE UPDATE ON landing_sections FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_forms_updated_at BEFORE UPDATE ON forms FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_form_steps_updated_at BEFORE UPDATE ON form_steps FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_form_fields_updated_at BEFORE UPDATE ON form_fields FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_loan_categories_updated_at BEFORE UPDATE ON loan_categories FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_loan_plans_updated_at BEFORE UPDATE ON loan_plans FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_applications_updated_at BEFORE UPDATE ON applications FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_application_data_updated_at BEFORE UPDATE ON application_data FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_settings_updated_at BEFORE UPDATE ON settings FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_admin_users_updated_at BEFORE UPDATE ON admin_users FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

-- Step 3: Insert admin user
-- ============================================

INSERT INTO admin_users (username, email, password_hash, full_name, role, is_active)
VALUES (
  'admin',
  'admin@spfoundation.org',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'System Administrator',
  'super_admin',
  TRUE
);

-- Step 4: Insert sample content
-- ============================================

-- Landing sections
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
('logo_url', '/assets/images/logo.png', 'file'),
('primary_color', '#0D6D4E', 'color');

-- Loan categories
INSERT INTO loan_categories (name_en, name_ur, description_en, description_ur, display_order, is_active) VALUES
('Business Loan', 'کاروباری قرض', 'Loans for business expansion and growth', 'کاروبار کی توسیع اور ترقی کے لیے قرض', 1, TRUE),
('Startup Loan', 'اسٹارٹ اپ قرض', 'Loans for new business ventures', 'نئے کاروباری منصوبوں کے لیے قرض', 2, TRUE),
('Equipment Loan', 'آلات کا قرض', 'Loans for purchasing business equipment', 'کاروباری آلات کی خریداری کے لیے قرض', 3, TRUE);

-- Loan plans
INSERT INTO loan_plans (category_id, plan_name_en, plan_name_ur, min_amount, max_amount, duration_months, eligibility_en, eligibility_ur, is_active) VALUES
(1, 'Small Business Loan', 'چھوٹا کاروباری قرض', 50000.00, 500000.00, 12, 'Business registered for at least 6 months', 'کاروبار کم از کم 6 ماہ کے لیے رجسٹرڈ ہو', TRUE),
(1, 'Medium Business Loan', 'درمیانہ کاروباری قرض', 500000.00, 2000000.00, 24, 'Business registered for at least 1 year with good credit', 'کاروبار اچھی کریڈٹ کے ساتھ کم از کم 1 سال کے لیے رجسٹرڈ ہو', TRUE),
(2, 'Startup Initial Capital', 'اسٹارٹ اپ ابتدائی سرمایہ', 100000.00, 1000000.00, 18, 'Valid business plan and registration documents', 'درست کاروباری منصوبہ اور رجسٹریشن دستاویزات', TRUE),
(3, 'Equipment Purchase Loan', 'آلات کی خریداری کا قرض', 200000.00, 3000000.00, 36, 'Existing business with equipment purchase invoice', 'آلات کی خریداری کی رسید کے ساتھ موجودہ کاروبار', TRUE);

-- ============================================
-- SETUP COMPLETE!
-- ============================================
-- You should now have:
-- ✅ 13 tables created
-- ✅ 1 admin user (username: admin, password: Admin@123)
-- ✅ 4 landing sections
-- ✅ 6 settings
-- ✅ 3 loan categories
-- ✅ 4 loan plans
-- ============================================
