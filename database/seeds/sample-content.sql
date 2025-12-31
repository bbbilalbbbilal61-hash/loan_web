-- Seed Data: Sample Landing Page Content

-- For MySQL
INSERT INTO `landing_sections` (`section_key`, `title_en`, `title_ur`, `content_en`, `content_ur`, `display_order`, `is_active`) VALUES
('hero', 'Welcome to S.P Foundation', 'ایس پی فاؤنڈیشن میں خوش آمدید', 'Empowering businesses through accessible loan solutions', 'قابل رسائی قرض کے حل کے ذریعے کاروباروں کو بااختیار بنانا', 1, TRUE),
('about', 'About Our Loans', 'ہمارے قرضوں کے بارے میں', 'S.P Foundation provides business-focused loan solutions to help entrepreneurs grow their ventures.', 'ایس پی فاؤنڈیشن کاروباری افراد کو ان کے کاروبار کو بڑھانے میں مدد کے لیے کاروبار پر مبنی قرض کے حل فراہم کرتی ہے۔', 2, TRUE),
('how_it_works', 'How It Works', 'یہ کیسے کام کرتا ہے', 'Simple 3-step process: Register, Apply, Get Approved', 'سادہ 3 قدمی عمل: رجسٹر کریں، درخواست دیں، منظوری حاصل کریں', 3, TRUE),
('eligibility', 'Eligibility Criteria', 'اہلیت کا معیار', 'Check if you qualify for our loan programs', 'چیک کریں کہ آیا آپ ہمارے قرض پروگراموں کے لیے اہل ہیں', 4, TRUE);

-- Sample Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`) VALUES
('site_name_en', 'S.P Foundation', 'text'),
('site_name_ur', 'ایس پی فاؤنڈیشن', 'text'),
('footer_text_en', '© 2025 S.P Foundation. All rights reserved.', 'text'),
('footer_text_ur', '© ۲۰۲۵ ایس پی فاؤنڈیشن۔ تمام حقوق محفوظ ہیں۔', 'text'),
('logo_url', '/assets/images/logo.png', 'file'),
('primary_color', '#0D6D4E', 'color');

-- Sample Loan Category
INSERT INTO `loan_categories` (`name_en`, `name_ur`, `description_en`, `description_ur`, `display_order`, `is_active`) VALUES
('Business Loan', 'کاروباری قرض', 'Loans for business expansion and growth', 'کاروبار کی توسیع اور ترقی کے لیے قرض', 1, TRUE),
('Startup Loan', 'اسٹارٹ اپ قرض', 'Loans for new business ventures', 'نئے کاروباری منصوبوں کے لیے قرض', 2, TRUE);

-- Sample Loan Plans
INSERT INTO `loan_plans` (`category_id`, `plan_name_en`, `plan_name_ur`, `min_amount`, `max_amount`, `duration_months`, `eligibility_en`, `eligibility_ur`, `is_active`) VALUES
(1, 'Small Business Loan', 'چھوٹا کاروباری قرض', 50000.00, 500000.00, 12, 'Business registered for at least 6 months', 'کاروبار کم از کم 6 ماہ کے لیے رجسٹرڈ ہو', TRUE),
(1, 'Medium Business Loan', 'درمیانہ کاروباری قرض', 500000.00, 2000000.00, 24, 'Business registered for at least 1 year with good credit history', 'کاروبار اچھی کریڈٹ ہسٹری کے ساتھ کم از کم 1 سال کے لیے رجسٹرڈ ہو', TRUE);

-- For PostgreSQL (uncomment if using PostgreSQL)
-- INSERT INTO landing_sections (section_key, title_en, title_ur, content_en, content_ur, display_order, is_active) VALUES
-- ('hero', 'Welcome to S.P Foundation', 'ایس پی فاؤنڈیشن میں خوش آمدید', 'Empowering businesses through accessible loan solutions', 'قابل رسائی قرض کے حل کے ذریعے کاروباروں کو بااختیار بنانا', 1, TRUE),
-- ('about', 'About Our Loans', 'ہمارے قرضوں کے بارے میں', 'S.P Foundation provides business-focused loan solutions to help entrepreneurs grow their ventures.', 'ایس پی فاؤنڈیشن کاروباری افراد کو ان کے کاروبار کو بڑھانے میں مدد کے لیے کاروبار پر مبنی قرض کے حل فراہم کرتی ہے۔', 2, TRUE);
