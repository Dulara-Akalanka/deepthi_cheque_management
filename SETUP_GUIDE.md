# Cheque Management System

A comprehensive Laravel-based web application for managing bank cheques, cash deposits, and tracking settlement status. Built with a modern UI featuring calendar-based transaction entry, filtering capabilities, and a detailed dashboard summary.

## Features

### 1. **Authentication System**
- Secure login with email and password
- Session-based authentication
- Logout functionality
- Demo account included (admin@example.com / password)

### 2. **Dashboard**
- Week-wise summary of unsettled cheques
- Bank-wise breakdown of pending amounts
- Quick view of total unsettled cheques
- Modal view for detailed bank information

### 3. **Bank Management**
- Add new banks with simple form
- View all banks in a responsive table
- Update bank status (active/inactive)
- Delete banks from the system
- Status tracking with badges

### 4. **Calendar & Transaction Entry**
- Interactive JavaScript calendar interface
- Click on any date to open transaction entry modal
- Two-tab interface:
  - **Cheque Tab**: Add cheque details
    - Bank selection dropdown (auto-populated from Bank Management)
    - Date auto-selected from calendar click
    - Company name field
    - Amount (decimal support)
    - Cheque number
    - Cheque settlement checkbox
  - **Deposit Tab**: Add cash deposits
    - Deposit date (auto-selected)
    - Deposit amount (decimal support)
- Visual event markers on calendar for:
  - Red markers for cheques
  - Green markers for deposits

### 5. **Records & Filtering**
- View all cheques and deposits in tabular format
- Advanced filtering options:
  - **Cheque Filters**: Bank name, Company name, Cheque number, Date range, Settlement status
  - **Deposit Filters**: Date range, Amount range
- Responsive data table with sorting
- Pagination support (25 records per page)
- Toggle between cheque and deposit records

### 6. **UI/UX Features**
- Professional sidebar navigation
- Top navigation bar with user info
- Responsive design for mobile and desktop
- Bootstrap 5 styling with custom CSS
- Font Awesome icons throughout
- Color-coded status indicators (badges)
- Toast notifications for actions

## Database Schema

### Tables

#### `bank_details`
```
- id (primary key)
- bank_name (string)
- status (string: active/inactive)
- created_at
- updated_at
```

#### `cheque_details`
```
- id (primary key)
- bank_id (foreign key to bank_details)
- date (date)
- company_name (string)
- amount (decimal)
- cheque_no (string)
- cheque_settle (boolean)
- created_at
- updated_at
```

#### `deposit_details`
```
- id (primary key)
- deposit_date (date)
- deposit_amount (decimal)
- created_at
- updated_at
```

## Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- SQLite or another database
- Node.js & npm (for frontend assets)

### Steps

1. **Navigate to project directory**
   ```bash
   cd c:\Projects\deepthi_cheque_management
   ```

2. **Copy environment file**
   ```bash
   copy .env.example .env
   ```

3. **Generate application key**
   ```bash
   php artisan key:generate
   ```

4. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

5. **Run migrations and seed database**
   ```bash
   php artisan migrate:fresh --seed
   ```
   This will:
   - Create all required tables
   - Create demo user (admin@example.com / password)
   - Create sample banks (SBI, ICICI, HDFC)

6. **Build frontend assets**
   ```bash
   npm run dev
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```
   The application will be available at `http://localhost:8000`

## Usage Guide

### Login
1. Navigate to the login page
2. Use demo credentials:
   - Email: `admin@example.com`
   - Password: `password`
3. Click "Login" button

### Adding Banks
1. Go to "Bank Management" from sidebar
2. Click "Add New Bank" button
3. Enter bank name
4. Click "Add Bank"

### Adding Transactions
1. Go to "Cheque Calendar"
2. Click on any date on the calendar
3. Modal opens with two tabs:
   - **Cheque**: Fill in bank, company, amount, cheque no.
   - **Deposit**: Fill in deposit amount
4. Submit form to save

### Viewing Records
1. Go to "Records" from sidebar
2. Select record type (Cheques or Deposits)
3. Apply filters as needed
4. Browse through paginated results

### Dashboard Insights
1. View "Dashboard" from sidebar
2. See week summary by bank
3. Click "View" button to see detailed cheques for each bank
4. Monitor unsettled amounts

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── BankController.php
│   │   ├── ChequeController.php
│   │   └── RecordsController.php
├── Models/
│   ├── User.php
│   ├── BankDetail.php
│   ├── ChequeDetail.php
│   └── DepositDetail.php

database/
├── migrations/
│   ├── *_create_users_table.php
│   ├── *_create_bank_details_table.php
│   ├── *_create_cheque_details_table.php
│   └── *_create_deposit_details_table.php
├── seeders/
│   └── DatabaseSeeder.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── auth/
│   │   └── login.blade.php
│   ├── bank/
│   │   └── index.blade.php
│   ├── cheque/
│   │   └── calendar.blade.php
│   ├── records/
│   │   └── index.blade.php
│   └── dashboard.blade.php

routes/
└── web.php
```

## Routes

### Public Routes
- `GET /login` - Login form
- `POST /login` - Process login

### Protected Routes (Authenticated Users)
- `GET /` - Redirect to dashboard or login
- `GET /dashboard` - Dashboard
- `GET /bank` - Bank management page
- `POST /bank` - Store new bank
- `PATCH /bank/{bank}/status` - Update bank status
- `DELETE /bank/{bank}` - Delete bank
- `GET /cheque/calendar` - Calendar page
- `POST /cheque` - Store cheque
- `POST /deposit` - Store deposit
- `GET /cheque/getByDate` - Get transactions for a date (AJAX)
- `GET /records` - Records listing with filters
- `POST /logout` - Logout user

## Technologies Used

### Backend
- **Framework**: Laravel 11
- **Language**: PHP 8.1+
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Authentication**: Laravel Session Guard
- **ORM**: Eloquent

### Frontend
- **Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6.4
- **Calendar**: FullCalendar 6.1.8
- **Build Tool**: Vite

### Additional Libraries
- jQuery (for DOM manipulation)

## Customization

### Change Database
Edit `.env` file:
```
DB_CONNECTION=mysql  # or postgres
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cheque_management
DB_USERNAME=root
DB_PASSWORD=password
```

### Customize Bank List
Edit [database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php) to add or change the default banks.

### Modify Styling
Edit [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php) - All CSS is embedded in the style tag.

## Common Tasks

### Reset Database
```bash
php artisan migrate:fresh --seed
```

### Create New User
```bash
php artisan tinker
> User::create(['name' => 'John Doe', 'email' => 'john@example.com', 'password' => Hash::make('password')])
```

### View Database in Browser
If using SQLite, the database is stored in `database/database.sqlite`

## Troubleshooting

### Blank Page or 500 Error
1. Check `storage/logs/laravel.log` for errors
2. Ensure `.env` file is properly configured
3. Run `php artisan config:clear`
4. Run `php artisan cache:clear`

### Migrations Not Running
1. Ensure database is configured correctly in `.env`
2. Run `php artisan migrate:fresh --seed`

### Calendar Not Showing Events
1. Check browser console for JavaScript errors
2. Ensure FullCalendar library is loaded
3. Verify events are in the database

## Security Notes

- Change the demo password in production
- Never commit `.env` file to version control
- Use strong passwords for all users
- Consider implementing two-factor authentication
- Regularly backup your database

## Future Enhancements

- Email notifications for unsettled cheques
- PDF export for cheques
- SMS alerts
- Multi-user support with role-based access
- Cheque image upload/storage
- Payment gateway integration
- Monthly/yearly reports
- Reminder system for pending settlements

## Support

For issues or questions, please refer to the Laravel documentation at [laravel.com](https://laravel.com)

## License

This project is licensed under the MIT License - see the LICENSE file for details.

---

**Created**: April 27, 2026
**Version**: 1.0
