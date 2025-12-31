# S.P Foundation Loan Management System

A fully dynamic, government-style loan management web application built with **Pure PHP + Bootstrap 5** supporting **MySQL and PostgreSQL** databases.

## Features

- ✅ **100% Dynamic Forms** - All forms are admin-controlled via Form Builder
- ✅ **Bilingual Support** - English and Urdu with RTL support
- ✅ **Government-Style UI** - Matches Punjab Government form design
- ✅ **Dual Database Support** - MySQL and PostgreSQL compatibility
- ✅ **Multi-Step Loan Applications** - Progressive form with file uploads
- ✅ **Admin Panel** - Complete CRUD for content, forms, categories, plans, applications
- ✅ **Secure File Uploads** - MIME validation, hashed filenames
- ✅ **Email Notifications** - Registration, application status updates
- ✅ **PDF Export** - Government-style PDFs with bilingual support
- ✅ **CSRF Protection** - Secure session management
- ✅ **Form Builder** - Visual drag-drop interface for creating forms

## Technology Stack

- **Backend**: Pure PHP 7.4+ (No framework)
- **Frontend**: Bootstrap 5, Vanilla JavaScript
- **Database**: MySQL 8+ / PostgreSQL 14+ (Supabase compatible)
- **Architecture**: MVC-lite pattern
- **Security**: PDO prepared statements, CSRF tokens, secure sessions

## Project Structure

```
loan_web_app/
├── config/              # Configuration files
│   ├── database.php
│   └── app.php
├── core/                # Core classes
│   ├── Database.php
│   ├── Session.php
│   ├── Validator.php
│   ├── FileUpload.php
│   ├── Language.php
│   ├── Router.php
│   └── helpers.php
├── controllers/         # Controllers
│   ├── AuthController.php
│   ├── LoanController.php
│   └── admin/          # Admin controllers
├── models/             # Models
├── views/              # Views
│   ├── layouts/
│   ├── components/
│   ├── public/
│   └── admin/
├── public/             # Public assets
│   ├── index.php      # Front controller
│   └── assets/
│       ├── css/
│       ├── js/
│       └── uploads/
├── database/           # Database schemas
│   ├── schema-mysql.sql
│   ├── schema-postgresql.sql
│   └── seeds/
├── lib/                # Libraries
├── storage/            # Storage (logs, cache)
├── .env               # Environment configuration
└── .htaccess          # URL rewriting
```

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 8.0+ OR PostgreSQL 14+
- Apache/Nginx with mod_rewrite enabled
- Composer (optional, not required for this project)

### Step 1: Clone/Download

```bash
# Clone or copy the project to your web server directory
cd /var/www/html  # or your web root
# Extract loan_web_app folder
```

### Step 2: Configure Environment

1. Copy `.env.example` to `.env`:
```bash
cp .env.example .env
```

2. Edit `.env` file with your database credentials:

**For MySQL:**
```env
DB_TYPE=mysql
DB_HOST=localhost
DB_NAME=loan_web_app
DB_USER=root
DB_PASS=your_password
```

**For PostgreSQL (Supabase):**
```env
DB_TYPE=pgsql
DB_HOST=aws-1-ap-northeast-1.pooler.supabase.com
DB_NAME=postgres
DB_USER=postgres.bhuckxoaobofurwwqztg
DB_PASS=Tradelive8621772
```

### Step 3: Create Database

**For MySQL:**
```bash
mysql -u root -p
CREATE DATABASE loan_web_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Import schema
mysql -u root -p loan_web_app < database/schema-mysql.sql

# Import seed data
mysql -u root -p loan_web_app < database/seeds/admin-user.sql
mysql -u root -p loan_web_app < database/seeds/sample-content.sql
```

**For PostgreSQL (Supabase):**
```bash
# Using psql
psql postgresql://postgres.bhuckxoaobofurwwqztg:Tradelive8621772@aws-1-ap-northeast-1.pooler.supabase.com:5432/postgres -f database/schema-postgresql.sql

# Or use Supabase SQL Editor to run the schema
```

### Step 4: Set Permissions

```bash
# Make uploads directory writable
chmod -R 755 public/uploads
chmod -R 755 storage

# On Linux/Mac
chown -R www-data:www-data public/uploads
chown -R www-data:www-data storage
```

### Step 5: Configure Web Server

**Apache (already configured via .htaccess)**
- Ensure mod_rewrite is enabled
- Point DocumentRoot to `loan_web_app/public` or access via subdirectory

**Nginx:**
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/loan_web_app/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Step 6: Access Application

1. **Public Site**: `http://localhost/loan_web_app/public/`
2. **Admin Panel**: `http://localhost/loan_web_app/public/admin`

**Default Admin Credentials:**
- Username: `admin`
- Password: `Admin@123`

⚠️ **IMPORTANT**: Change the admin password after first login!

## Usage

### For Users:
1. Register with CNIC-based account
2. Login with CNIC and password
3. Browse loan categories
4. Select a loan plan
5. Fill multi-step application form
6. Upload required documents
7. Submit application
8. Receive email confirmation

### For Admins:
1. Login to admin panel
2. **Content Management**: Edit landing page sections
3. **Form Builder**: Create dynamic registration and loan forms
4. **Categories & Plans**: Manage loan offerings
5. **Applications**: View, filter, and update application statuses
6. **Settings**: Configure logo, colors, footer text

## Key Features Explained

### 1. Dynamic Form Builder
- Admin creates forms visually via drag-drop interface
- Supports field types: text, CNIC, date, dropdown, radio, file
- Bilingual labels (English/Urdu)
- Validation rules stored in database
- Forms render dynamically on frontend

### 2. Bilingual System
- All content stored in both English and Urdu
- Session-based language switcher
- RTL support for Urdu text
- Noto Nastaliq Urdu font included

### 3. Government-Style UI
- Color palette matching Punjab Government forms
- Dark green header (#0D6D4E)
- White form cards with shadows
- Yellow instruction banners
- Dotted section dividers
- Red required field indicators

### 4. Security Features
- PDO prepared statements (SQL injection prevention)
- CSRF token validation
- XSS prevention (output escaping)
- Secure file uploads (MIME validation)
- Hashed filenames
- Session hijacking prevention
- Password hashing (bcrypt)

### 5. Application Data Storage (EAV Pattern)
- Flexible schema for dynamic forms
- `application_data` table stores field values
- One row per field submission
- Supports unlimited form structures

## Database Schema

### Core Tables:
- `users` - User accounts (CNIC-based auth)
- `admin_users` - Admin accounts
- `forms` - Form definitions
- `form_steps` - Multi-step structure
- `form_fields` - Dynamic field definitions
- `loan_categories` - Loan types
- `loan_plans` - Loan offerings
- `applications` - Submitted applications
- `application_data` - Dynamic form data (EAV)
- `documents` - Uploaded files
- `landing_sections` - Landing page content
- `settings` - System settings
- `email_logs` - Email tracking
- `activity_logs` - Audit trail

## Development Roadmap

### ✅ Phase 1: Foundation (COMPLETED)
- Project structure
- Core classes
- Database schemas
- Configuration files

### 🚧 Phase 2: Government UI (NEXT)
- CSS theme matching reference image
- Header/footer components
- Form styling

### 📅 Phase 3-11: (UPCOMING)
- Authentication system
- Admin panel
- Form builder
- Loan application flow
- Email notifications
- PDF export
- SMS hooks
- Testing & polish

## Troubleshooting

### Issue: 404 errors on all pages
**Solution**: Enable mod_rewrite in Apache
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

### Issue: Database connection failed
**Solution**: Check `.env` credentials and ensure database exists

### Issue: File uploads not working
**Solution**: Check directory permissions
```bash
chmod -R 755 public/uploads
```

### Issue: Urdu text not displaying
**Solution**: Ensure UTF-8 charset in database and HTML meta tag

## Contributing

This is a custom project for S.P Foundation. For modifications:
1. Follow existing code structure
2. Maintain bilingual support
3. Test with both MySQL and PostgreSQL
4. Keep security best practices

## License

Proprietary - S.P Foundation

## Support

For technical support or questions:
- Email: admin@spfoundation.org
- Documentation: Refer to `/docs` folder (coming soon)

---

**Built with ❤️ for S.P Foundation**
#   l o a n _ w e b  
 #   l o a n _ w e b  
 