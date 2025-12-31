-- PostgreSQL Database Schema for S.P Foundation Loan Management System
-- Compatible with Supabase
-- Database: loan_web_app

-- --------------------------------------------------------
-- Table structure for table "users"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "hero_images"
-- --------------------------------------------------------

CREATE TABLE hero_images (
  id BIGSERIAL PRIMARY KEY,
  title_en VARCHAR(255) NOT NULL,
  title_ur VARCHAR(255) NOT NULL,
  subtitle_en TEXT DEFAULT NULL,
  subtitle_ur TEXT DEFAULT NULL,
  image_path VARCHAR(500) NOT NULL,
  button_text_en VARCHAR(100) DEFAULT NULL,
  button_text_ur VARCHAR(100) DEFAULT NULL,
  button_link VARCHAR(500) DEFAULT NULL,
  display_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_hero_images_order ON hero_images(display_order);
CREATE INDEX idx_hero_images_active ON hero_images(is_active);

-- --------------------------------------------------------
-- Table structure for table "landing_sections"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "forms"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "form_steps"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "form_fields"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "loan_categories"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "loan_plans"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "applications"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "application_data"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "documents"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "settings"
-- --------------------------------------------------------

CREATE TABLE settings (
  id BIGSERIAL PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT DEFAULT NULL,
  setting_type VARCHAR(50) DEFAULT 'text',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_settings_key ON settings(setting_key);

-- --------------------------------------------------------
-- Table structure for table "admin_users"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "email_logs"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Table structure for table "activity_logs"
-- --------------------------------------------------------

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

-- --------------------------------------------------------
-- Triggers for updated_at timestamps
-- --------------------------------------------------------

CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
   NEW.updated_at = CURRENT_TIMESTAMP;
   RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_users_updated_at BEFORE UPDATE ON users FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_hero_images_updated_at BEFORE UPDATE ON hero_images FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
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
