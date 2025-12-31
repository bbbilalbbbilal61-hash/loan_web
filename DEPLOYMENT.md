# Deployment Guide - S.P Foundation Loan Management System

## Pre-Deployment Checklist

### 1. Database Setup (Supabase PostgreSQL)

✅ **Step 1:** Login to Supabase Dashboard
- URL: https://supabase.com
- Select your project

✅ **Step 2:** Run SQL Schema
- Go to SQL Editor
- Copy content from: `database/SUPABASE_QUICK_SETUP.sql`
- Paste and RUN

✅ **Step 3:** Verify Tables
- Check Table Editor
- Should see 13 tables created

### 2. Environment Configuration

✅ **Already Configured:**
```env
DB_TYPE=pgsql
DB_HOST=aws-1-ap-northeast-1.pooler.supabase.com
DB_NAME=postgres
DB_USER=postgres.bhuckxoaobofurwwqztg
DB_PASS=Tradelive8621772
```

### 3. File Permissions

```bash
chmod -R 755 public/uploads
chmod -R 755 storage
```

### 4. Web Server Configuration

**Apache (Current Setup):**
- ✅ .htaccess files already configured
- Ensure mod_rewrite is enabled

**Access URLs:**
- Public: `http://localhost/loan_web_app/public/`
- Admin: `http://localhost/loan_web_app/public/admin`

---

## Testing Checklist

### Database Connection
```bash
php test-db.php
```

Expected: ✅ All tables show count

### Public Features
- [ ] Landing page loads
- [ ] Language switcher (EN ↔ UR)
- [ ] User registration
- [ ] User login (CNIC + Password + CAPTCHA)
- [ ] Loan categories display
- [ ] Loan plans display

### Admin Features
- [ ] Admin login (admin / Admin@123)
- [ ] Dashboard loads
- [ ] Manage categories
- [ ] Manage plans
- [ ] View applications
- [ ] Edit content

---

## Default Credentials

**Admin Panel:**
- Username: `admin`
- Password: `Admin@123`
- URL: `/admin`

⚠️ **CRITICAL:** Change admin password immediately after first login!

---

## Features Implemented

### ✅ Complete Features:
1. **Dynamic Form System** - Forms render from database
2. **Bilingual Support** - English + Urdu with RTL
3. **User Authentication** - CNIC-based registration/login
4. **Admin Panel** - Complete dashboard
5. **Loan Categories** - Full CRUD
6. **Loan Plans** - Full CRUD
7. **Landing Page** - Dynamic content
8. **Content Management** - Edit landing sections
9. **Application System** - Multi-step loan applications
10. **File Uploads** - Secure with MIME validation
11. **CSRF Protection** - All forms secured
12. **Session Management** - Secure sessions
13. **Email Service** - Notification system
14. **PDF Export** - Application PDFs (basic)
15. **SMS Hooks** - Integration structure ready

### 🎨 UI Features:
- ✅ Government-style design (Punjab Government match)
- ✅ Dark green header (#0D6D4E)
- ✅ White form cards with shadows
- ✅ Yellow instruction banners
- ✅ Dotted section dividers
- ✅ Progress indicators
- ✅ Responsive design
- ✅ RTL support for Urdu

---

## Architecture Overview

**Pattern:** MVC-lite with EAV for dynamic forms

**File Structure:**
- `config/` - Configuration files
- `core/` - Core classes (Database, Session, Validator, etc.)
- `controllers/` - Application logic
- `models/` - Data access layer
- `views/` - HTML templates
- `public/` - Public assets + entry point
- `lib/` - External services (Email, PDF, SMS)

**Database Tables:** 13 tables
- Core: users, admin_users, settings
- Forms: forms, form_steps, form_fields
- Loans: loan_categories, loan_plans
- Applications: applications, application_data, documents
- Logs: email_logs, activity_logs
- Content: landing_sections

---

## Security Features

- ✅ PDO prepared statements (SQL injection prevention)
- ✅ CSRF tokens on all forms
- ✅ XSS prevention (output escaping)
- ✅ Password hashing (bcrypt)
- ✅ Session hijacking prevention
- ✅ File upload validation (MIME type)
- ✅ Rate limiting (login attempts)
- ✅ Admin route protection

---

## Next Steps After Deployment

1. **Change Admin Password**
2. **Configure Email Settings** (in .env)
3. **Create Registration Form** (via Form Builder)
4. **Create Loan Application Form** (via Form Builder)
5. **Add More Loan Categories/Plans**
6. **Test Complete User Flow**

---

## Support & Documentation

- README: `README.md`
- Database Setup: `DATABASE_SETUP.md`
- This Guide: `DEPLOYMENT.md`

**Built for S.P Foundation** 🚀
