# Web Design Document (WDD)

## Project Title
**S.P Foundation – Dynamic Loan Management Web Application**

---

## 1. Project Overview

S.P Foundation is a business-focused loan providing organization. The objective of this project is to build a **fully dynamic, government-style loan web application** using **Pure PHP + Bootstrap**, supporting **MySQL & PostgreSQL**, where **all frontend forms, content, and loan logic are controlled by the Admin Panel**.

The UI/UX must be an **exact functional and visual match** of the provided Punjab Government loan application form (green + white theme), while remaining **fully editable and reusable**.

---

## 2. Core Design Philosophy (VERY IMPORTANT)

- UI must look **100% identical in layout, spacing, hierarchy, and color logic** to the provided reference image
- No hardcoded forms (EVERYTHING dynamic)
- Admin is the single authority to build and manage:
  - Landing page
  - Registration form
  - Loan application forms
  - Loan categories & plans
- Government-style UX (clean, minimal, formal)

---

## 3. Technology Stack

### Frontend
- Bootstrap 5 (Grid, Forms, Alerts, Progress)
- Custom CSS (theme override)
- Vanilla JavaScript

### Backend
- Pure PHP (No framework)
- PDO (Database abstraction)
- MVC-lite folder structure

### Database
- MySQL 8+
- PostgreSQL 14+
- Dual schema support

---

## 4. Theme & UI Requirements (STRICT)

### Color Palette
- Primary Green: Government Dark Green
- Secondary Green: Light Green (progress, borders)
- Background: White
- Instruction Banner: Yellow
- Error: Red

### UI Rules
- White background for all forms
- Dotted separators between sections
- Rounded cards with subtle shadow
- Green header bar on every page
- Required fields marked with red (*)
- Urdu + English labels for every field

---

## 5. Typography

### English
- Font: Sans-serif (Inter / Roboto)

### Urdu
- Font: Noto Nastaliq Urdu
- RTL alignment

---

## 6. Landing Page (Public)

### Page Name
**S.P Foundation**

### Sections (Admin Controlled – CRUD)
- Hero Section
- About Loans
- Loan Categories
- Loan Plans
- How It Works
- Eligibility Criteria
- Apply Now CTA

### Key Rule
- Landing page content must be editable from admin

---

## 7. Registration System (Dynamic)

### Key Requirement
- Registration form is built using **Admin Form Builder**
- Same UI style as loan application form

### Registration Flow
1. User clicks Register from landing page
2. Dynamic admin-built form loads
3. User submits form
4. User account created
5. Redirect to Login page

---

## 8. Login System

### Login Fields
- CNIC
- Password
- Text-based CAPTCHA

### Flow
- On success → redirect directly to Loan Application Form

(No user dashboard)

---

## 9. Loan Application System (CORE MODULE)

### Structure

**Step-based Form System:**
1. General Information
2. Required / Attached Documents
3. Feedback / Remarks

### Visual Components
- Step progress bar (Active / Completed / Pending)
- Section titles with Urdu + English
- Dotted dividers

### Field Types Supported
- Text
- CNIC
- Date
- Dropdown
- Radio buttons
- File upload (Image / PDF)

### Admin Controls
- Steps creation
- Section creation
- Field creation
- Field validation rules

---

## 10. Loan Categories & Plans (Admin CRUD)

### Loan Categories
- Name
- Description
- Status (Active/Inactive)

### Loan Plans
- Category mapping
- Plan name
- Min / Max amount
- Duration
- Eligibility text
- Status

---

## 11. Admin Panel (100% CRUD System)

### Admin Modules

#### Content Management
- Landing page sections
- Text & labels

#### Form Builder
- Registration form
- Loan application forms
- Step-wise builder

#### Loan Management
- Categories
- Plans

#### Applications
- View submissions
- View documents
- Change application status

#### Settings
- Logo
- Theme colors
- Footer text

---

## 12. Database Design Principles

- PDO-based queries
- No DB-specific SQL in PHP
- Separate schema files for MySQL & PostgreSQL
- All IDs bigint based

---

## 13. Security Requirements

- Prepared statements
- File upload validation
- Session-based authentication
- CSRF tokens
- Admin route protection

---

## 14. User Flow Summary

Visitor → Landing Page → Register → Login → Select Loan Category & Plan → Fill Step-by-Step Loan Form → Upload Documents → Submit

---

## 15. Scalability & Future Ready

- SMS integration
- Email notifications
- PDF export
- Role-based admin
- API support

---

## 16. Final Instruction for AI Developer (Claude Opus 4.5)

> Build this project **EXACTLY according to this WDD**.
> UI must be visually identical to the provided government loan form reference.
> All forms, fields, and content must be dynamically controlled by the Admin Panel.
> Use Pure PHP + Bootstrap only.
> Ensure MySQL & PostgreSQL compatibility using PDO.

---

**END OF DOCUMENT**

