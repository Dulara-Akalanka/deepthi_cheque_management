# Quick Start Guide - Cheque Management System

## 🚀 Get Started in 3 Steps

### Step 1: Start the Development Server
Open PowerShell in the project directory and run:
```bash
php artisan serve
```
The app will be available at `http://localhost:8000`

### Step 2: Login
Use these credentials:
- **Email**: admin@example.com
- **Password**: password

### Step 3: Explore the Features

## 📋 Feature Checklist

Your Cheque Management System includes:

✅ **Authentication**
- Secure login system
- Demo account pre-configured

✅ **Dashboard**
- Week summary of unsettled cheques
- Bank-wise pending amounts
- Quick modals for detailed view

✅ **Bank Management**
- Add, edit, and delete banks
- Set active/inactive status
- Pre-loaded with 3 sample banks

✅ **Calendar & Transactions**
- Click-to-add transactions
- Two entry forms (Cheque & Deposit)
- Auto-populated date field
- Visual event markers

✅ **Records & Filtering**
- Advanced search and filtering
- Cheque-specific filters
- Deposit amount filtering
- Date range filtering
- Pagination support

✅ **Professional UI**
- Responsive design
- Sidebar navigation
- Color-coded status badges
- Bootstrap 5 styling
- Font Awesome icons

## 📁 Key Files

| File | Purpose |
|------|---------|
| `routes/web.php` | All application routes |
| `app/Http/Controllers/` | Request handlers |
| `app/Models/` | Database models |
| `resources/views/` | UI templates |
| `database/migrations/` | Database schema |
| `database/seeders/` | Sample data |

## 🔧 Common Commands

```bash
# Start dev server
php artisan serve

# Run migrations
php artisan migrate:fresh --seed

# Rebuild database
php artisan migrate:rollback --step=5

# Clear cache
php artisan cache:clear

# Build assets (if needed)
npm run build
```

## 📧 Demo Data

### Pre-configured Banks:
1. State Bank of India (SBI)
2. ICICI Bank
3. HDFC Bank

All set to "active" status by default.

### Demo User:
- Email: admin@example.com
- Password: password

## 🎨 Custom Styling

Main CSS is in: `resources/views/layouts/app.blade.php`

Key color variables:
- Primary: `#2c3e50` (Dark slate)
- Secondary: `#3498db` (Blue)
- Success: `#27ae60` (Green)
- Danger: `#e74c3c` (Red)

## 🐛 Troubleshooting

### Page not loading?
```bash
php artisan config:clear
php artisan cache:clear
```

### Database issues?
```bash
php artisan migrate:fresh --seed
```

### Need to reset?
```bash
php artisan migrate:refresh
php artisan db:seed
```

## 📊 Database Overview

### 3 Main Tables:
1. **bank_details** - Bank information
2. **cheque_details** - Cheque records
3. **deposit_details** - Cash deposits

Plus Laravel's built-in:
- users
- sessions
- password_reset_tokens

## 🎯 Next Steps

1. ✅ Login to the system
2. ✅ Add a few banks
3. ✅ Add some test cheques and deposits
4. ✅ Check the dashboard summary
5. ✅ Try filtering in records view

## 📞 Support Resources

- **Laravel Docs**: https://laravel.com/docs
- **Bootstrap Docs**: https://getbootstrap.com/docs
- **FullCalendar**: https://fullcalendar.io/docs

---

**Enjoy building with your Cheque Management System!** 🎉
