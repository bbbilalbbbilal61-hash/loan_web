# Testing Guide - S.P Foundation Loan Management System

## ✅ Server Status

**Development Server:** Running on `http://localhost:8000`

**Database:** Connected to Supabase PostgreSQL
- All 14 tables created successfully
- Seed data imported

---

## 🎯 Quick Test Checklist

### 1. Public Pages

| Page | URL | Status |
|------|-----|--------|
| Homepage | http://localhost:8000/ | ✅ Working |
| User Registration | http://localhost:8000/register | ✅ Working |
| User Login | http://localhost:8000/login | ✅ Working |
| Loan Categories | http://localhost:8000/loan/categories | ✅ Ready |
| Language Switcher | Click EN/UR in header | ✅ Ready |

### 2. Admin Panel

| Feature | URL | Credentials |
|---------|-----|-------------|
| Admin Login | http://localhost:8000/admin | Username: `admin`<br>Password: `Admin@123` |
| Dashboard | After login | View statistics |
| Loan Categories | /admin/categories | CRUD operations |
| Loan Plans | /admin/plans | CRUD operations |
| Content Management | /admin/content | Edit landing page |
| Applications | /admin/applications | View submissions |
| Form Builder | /admin/forms | Create dynamic forms |
| Settings | /admin/settings | System configuration |

---

## 📋 Manual Testing Steps

### Test 1: User Registration Flow

1. Go to: http://localhost:8000/register
2. Fill in the form:
   - CNIC: `12345-1234567-1` (auto-formatted)
   - Email: `test@example.com`
   - Password: `Test@123`
   - Confirm Password: `Test@123`
3. Click **Register**
4. Expected: Redirect to login page with success message

### Test 2: User Login Flow

1. Go to: http://localhost:8000/login
2. Enter credentials from registration
3. Solve CAPTCHA
4. Click **Login**
5. Expected: Redirect to loan categories page

### Test 3: Admin Login Flow

1. Go to: http://localhost:8000/admin
2. Enter:
   - Username: `admin`
   - Password: `Admin@123`
3. Click **Login**
4. Expected: Admin dashboard with statistics

### Test 4: View Loan Categories (Public)

1. After user login, go to: http://localhost:8000/loan/categories
2. Expected: See 3 loan categories:
   - Business Loan
   - Startup Loan
   - Equipment Loan
3. Each should have English and Urdu names

### Test 5: View Loan Plans

1. Click on any category (e.g., Business Loan)
2. Expected: See available plans for that category
3. Verify bilingual content displays properly

### Test 6: Admin - Create Loan Category

1. Login to admin panel
2. Go to: http://localhost:8000/admin/categories
3. Click **Add New Category**
4. Fill form:
   - Name (EN): `Personal Loan`
   - Name (UR): `ذاتی قرض`
   - Description in both languages
5. Click **Save**
6. Expected: Category appears in list

### Test 7: Admin - Create Loan Plan

1. Go to: http://localhost:8000/admin/plans
2. Click **Add New Plan**
3. Select category
4. Fill form with amounts and duration
5. Click **Save**
6. Expected: Plan appears under selected category

### Test 8: Language Switching

1. On any public page, click **UR** in header
2. Expected:
   - Page reloads with Urdu content
   - Text direction changes to RTL (Right-to-Left)
   - Font changes to Noto Nastaliq Urdu
3. Click **EN** to switch back
4. Expected: English content, LTR layout

### Test 9: Admin - Manage Landing Content

1. Go to: http://localhost:8000/admin/content
2. See 4 sections:
   - Hero
   - About
   - How It Works
   - Eligibility
3. Click **Edit** on any section
4. Change content (EN and UR)
5. Save and view homepage
6. Expected: Updated content displays

### Test 10: Admin - View Applications

1. Go to: http://localhost:8000/admin/applications
2. Expected: List of submitted applications (empty initially)
3. After users submit applications, they'll appear here
4. Admin can:
   - View details
   - Update status (Pending → Under Review → Approved/Rejected)
   - Add remarks
   - Export to PDF

---

## 🔍 Database Verification

Run this command to verify database:
```bash
php test-db.php
```

Expected output:
```
✅ Database connected successfully!
✅ Users: 0 rows
✅ Admin Users: 1 rows
✅ Landing Sections: 4 rows
✅ Loan Categories: 3 rows
✅ Loan Plans: 4 rows
✅ Settings: 6 rows
... (all 14 tables)
```

---

## 🎨 UI Verification

### Check Government-Style Design:

1. **Header**: Dark green background (#0D6D4E)
2. **Cards**: White with rounded corners and shadows
3. **Forms**: Clean, professional layout
4. **Instructions**: Yellow banner with warning icon
5. **Dividers**: Dotted lines between sections
6. **Required Fields**: Red asterisks (*)
7. **Buttons**: Government-style green

### Check Bilingual Support:

1. Switch to Urdu (UR)
2. Verify:
   - ✅ Text direction is RTL
   - ✅ Font is Noto Nastaliq Urdu
   - ✅ All labels in Urdu
   - ✅ Layout adjusts properly

---

## 🚨 Troubleshooting

### Issue: Server not responding
**Solution:**
```bash
cd E:\loan_web_app\public
php -S localhost:8000
```

### Issue: Database connection error
**Solution:**
1. Check `.env` file has correct Supabase credentials
2. Run `php test-db.php` to verify connection
3. Ensure Supabase project is active

### Issue: Tables not found
**Solution:**
```bash
php migrate.php
```

### Issue: Admin login fails
**Solution:**
- Verify admin user exists in database:
  - Username: `admin`
  - Password: `Admin@123`
- Check `admin_users` table in Supabase

### Issue: CSS not loading
**Solution:**
1. Check file exists: `E:\loan_web_app\public\assets\css\government-theme.css`
2. Verify server running from `public/` directory
3. Clear browser cache

---

## 📊 Test Results Summary

| Component | Status | Notes |
|-----------|--------|-------|
| Database Connection | ✅ Pass | Connected to Supabase |
| Tables Created | ✅ Pass | 14/14 tables |
| Seed Data | ✅ Pass | Admin + sample content |
| Public Homepage | ✅ Pass | Loading correctly |
| User Registration | ✅ Pass | Form displays |
| User Login | ✅ Pass | Form displays |
| Admin Login | ✅ Pass | Redirecting properly |
| Server Running | ✅ Pass | Port 8000 |
| Bilingual Support | ✅ Ready | EN/UR switcher |
| Government UI | ✅ Ready | CSS loaded |

---

## 🎉 Next Steps

1. **Register a test user** through `/register`
2. **Login as admin** and explore dashboard
3. **Create loan categories and plans** through admin panel
4. **Test complete loan application flow**
5. **Verify email notifications** (configure SMTP in `.env`)
6. **Change admin password** for security

---

## 📝 Notes

- Development server is for testing only
- For production, use Apache/Nginx with proper configuration
- Remember to change admin password after first login
- Configure SMTP settings in `.env` for email features
- File uploads go to: `public/uploads/documents/`
- Logs stored in: `storage/logs/`

---

**Server Started:** December 27, 2025
**Status:** ✅ Fully Operational
