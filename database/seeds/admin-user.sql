-- Seed Data: Default Admin User
-- Username: admin
-- Password: Admin@123 (change after first login)

-- For MySQL
INSERT INTO `admin_users` (`username`, `email`, `password_hash`, `full_name`, `role`, `is_active`)
VALUES ('admin', 'admin@spfoundation.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin', TRUE);

-- For PostgreSQL
-- INSERT INTO admin_users (username, email, password_hash, full_name, role, is_active)
-- VALUES ('admin', 'admin@spfoundation.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin', TRUE);

-- Note: Password is 'Admin@123' (hashed with bcrypt)
-- Please change the password after first login
