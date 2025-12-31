-- CashMaal Payment Gateway Database Schema
-- Run this SQL to add payment tables to your database

-- Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    application_id INTEGER,
    user_id INTEGER,
    order_id VARCHAR(100) NOT NULL UNIQUE,
    transaction_id VARCHAR(100),
    amount DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    currency VARCHAR(10) NOT NULL DEFAULT 'PKR',
    payment_method VARCHAR(50) DEFAULT 'cashmaal',
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    type VARCHAR(50) NOT NULL DEFAULT 'application_fee',
    description TEXT,
    customer_name VARCHAR(255),
    customer_email VARCHAR(255),
    customer_phone VARCHAR(50),
    gateway_response JSONB,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_application FOREIGN KEY (application_id)
        REFERENCES applications(id) ON DELETE SET NULL,
    CONSTRAINT fk_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE SET NULL
);

-- Payment Settings Table
CREATE TABLE IF NOT EXISTS payment_settings (
    id SERIAL PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type VARCHAR(20) NOT NULL DEFAULT 'string',
    group_name VARCHAR(50) DEFAULT 'general',
    description TEXT,
    is_encrypted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Payment Logs Table (for debugging)
CREATE TABLE IF NOT EXISTS payment_logs (
    id SERIAL PRIMARY KEY,
    payment_id INTEGER,
    action VARCHAR(50) NOT NULL,
    request_data JSONB,
    response_data JSONB,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_payment FOREIGN KEY (payment_id)
        REFERENCES payments(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_payments_order_id ON payments(order_id);
CREATE INDEX IF NOT EXISTS idx_payments_transaction_id ON payments(transaction_id);
CREATE INDEX IF NOT EXISTS idx_payments_user_id ON payments(user_id);
CREATE INDEX IF NOT EXISTS idx_payments_application_id ON payments(application_id);
CREATE INDEX IF NOT EXISTS idx_payments_status ON payments(status);
CREATE INDEX IF NOT EXISTS idx_payments_created_at ON payments(created_at);
CREATE INDEX IF NOT EXISTS idx_payment_logs_payment_id ON payment_logs(payment_id);
CREATE INDEX IF NOT EXISTS idx_payment_settings_key ON payment_settings(setting_key);
CREATE INDEX IF NOT EXISTS idx_payment_settings_group ON payment_settings(group_name);

-- Insert default payment settings
INSERT INTO payment_settings (setting_key, setting_value, setting_type, group_name, description) VALUES
    ('cashmaal_enabled', 'false', 'boolean', 'cashmaal', 'Enable CashMaal payment gateway'),
    ('cashmaal_merchant_id', '', 'string', 'cashmaal', 'CashMaal Merchant ID'),
    ('cashmaal_secret_key', '', 'password', 'cashmaal', 'CashMaal Secret Key'),
    ('cashmaal_api_key', '', 'string', 'cashmaal', 'CashMaal API Key'),
    ('cashmaal_test_mode', 'true', 'boolean', 'cashmaal', 'Enable test mode (sandbox)'),
    ('application_fee_enabled', 'true', 'boolean', 'fees', 'Enable application fee'),
    ('application_fee_amount', '500', 'number', 'fees', 'Application fee amount in PKR'),
    ('application_fee_description', 'Loan Application Fee', 'string', 'fees', 'Application fee description'),
    ('processing_fee_enabled', 'true', 'boolean', 'fees', 'Enable processing fee'),
    ('processing_fee_percentage', '1.5', 'number', 'fees', 'Processing fee percentage of loan amount'),
    ('processing_fee_min', '500', 'number', 'fees', 'Minimum processing fee in PKR'),
    ('processing_fee_max', '5000', 'number', 'fees', 'Maximum processing fee in PKR'),
    ('payment_methods', 'all', 'string', 'general', 'Default payment method (all, jazzcash, easypaisa, bank_card)')
ON CONFLICT (setting_key) DO NOTHING;

-- Comments for tables
COMMENT ON TABLE payments IS 'Stores all payment transactions';
COMMENT ON TABLE payment_settings IS 'Stores payment gateway configuration';
COMMENT ON TABLE payment_logs IS 'Stores payment activity logs for debugging';
