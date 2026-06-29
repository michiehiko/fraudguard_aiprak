# FraudGuard — Expert System for Fraud Detection

A Laravel-based expert system that uses **backward chaining inference** to analyze financial transactions and classify them as **Fraud**, **Suspicious**, or **Normal**. Built with a dark glassmorphism UI, role-based access control, and a full case management workflow.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3+, Laravel 13.8 |
| Database | MySQL 8.0+ |
| Frontend | Blade templates, custom CSS (no Tailwind/Bootstrap) |
| PDF export | barryvdh/laravel-dompdf |
| Excel export | maatwebsite/excel |
| Icons | Google Material Symbols (CDN) |

---

## Requirements

Before cloning, make sure you have:

- **PHP 8.3+** with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- **Composer 2.x**
- **MySQL 8.0+** (or MariaDB 10.6+)
- **Node.js 18+** and **npm** (for asset building)
- **Git**

---

## Installation

### 1. Clone the repository

```bash
git clone <repository-url> fraudguard
cd fraudguard
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Copy environment file

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Configure the database

Open `.env` and set your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fraudguard_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database in MySQL first:

```sql
CREATE DATABASE fraudguard_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Configure seed accounts (optional)

The seeder creates three default accounts. You can change their credentials in `.env` before seeding:

```env
SEED_ADMIN_NAME="System Admin"
SEED_ADMIN_EMAIL="admin@fraudguard.local"
SEED_ADMIN_PASSWORD="changeme"

SEED_EXPERT_NAME="John Doe"
SEED_EXPERT_EMAIL="expert@fraudguard.local"
SEED_EXPERT_PASSWORD="changeme"

SEED_ANALYST_NAME="Sarah Jane"
SEED_ANALYST_EMAIL="analyst@fraudguard.local"
SEED_ANALYST_PASSWORD="changeme"
```

> **Important:** Change these passwords before deploying to any shared or production environment.

### 7. Run migrations and seeders

```bash
php artisan migrate --seed
```

This creates all tables and seeds:
- 3 default user accounts (admin, expert, analyst)
- 22 inference rules for the backward chaining engine

### 8. Build frontend assets

```bash
npm install
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open your browser at **http://localhost:8000**

---

## Default Login Accounts

| Role | Email | Password | Access |
|---|---|---|---|
| **Admin** | admin@fraudguard.local | changeme | Everything |
| **Expert** | expert@fraudguard.local | changeme | Knowledge Base, Dashboard, Settings |
| **Analyst** | analyst@fraudguard.local | changeme | Fraud Analysis, Cases, Reports, Simulation |

New accounts can also be registered at `/register` (analyst or expert roles only). Admin accounts are created by an existing admin via the Settings page.

---

## Project Structure

```
fraudguard/
├── app/
│   ├── Console/Commands/
│   │   ├── ClearAllData.php           # fraud:clear-all command
│   │   └── ClearFraudData.php         # fraud:clear-data command
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── FraudAnalysisController.php
│   │   ├── FraudCaseController.php
│   │   ├── KnowledgeBaseController.php
│   │   ├── ReportController.php
│   │   ├── SettingsController.php
│   │   ├── TransactionController.php
│   │   └── AuditLogController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Transaction.php
│   │   ├── FraudCase.php
│   │   ├── InferenceRule.php
│   │   ├── TraceLog.php
│   │   └── AuditLog.php
│   └── Services/
│       ├── BackwardChainingEngine.php  # Core inference engine
│       └── AuditLogger.php
├── database/
│   ├── migrations/                     # All table schemas
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       └── InferenceRuleSeeder.php     # 22 pre-built rules
├── public/assets/css/                  # Custom CSS per page (no build step)
├── resources/views/
│   ├── layouts/app.blade.php           # Main authenticated layout (sidebar)
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── fraud_analysis.blade.php
│   ├── fraud_analysis_detail.blade.php
│   ├── fraud_cases.blade.php
│   ├── fraud_case_detail.blade.php
│   ├── knowledge_base.blade.php
│   ├── reports.blade.php
│   ├── settings.blade.php
│   ├── audit_logs.blade.php
│   └── landing.blade.php
└── routes/web.php
```

---

## User Roles & Permissions

| Feature | Admin | Analyst | Expert |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ |
| Transaction Simulation | ✓ | ✓ | — |
| Fraud Analysis (view + Cases tab) | ✓ | ✓ | — |
| Fraud Cases (full management) | ✓ | — | — |
| Knowledge Base (rules) | ✓ | — | ✓ |
| Reports & Export | ✓ | ✓ | — |
| Audit Logs | ✓ | — | — |
| User Management | ✓ | — | — |
| Settings (own profile) | ✓ | ✓ | ✓ |

> **Analysts** access fraud cases through the **Cases tab** on the Fraud Analysis page — not a separate nav item.

---

## How the Inference Engine Works

The `BackwardChainingEngine` (`app/Services/BackwardChainingEngine.php`) uses backward chaining to classify each transaction:

1. **Tests Fraud rules** first (confidence weights 75–92)
2. If no Fraud rule matches, **tests Suspicious rules** (55–68)
3. If no Suspicious rule matches, **tests Normal rules** (78–90)
4. If absolutely no rule matches, defaults to **Normal at 70% confidence**

Each rule has a `confidence_weight` (0–100) returned directly as the confidence score when the rule fires. The engine writes a full **TraceLog** for every rule tested, recording all evaluated conditions — accessible on the Analysis Detail page.

**Supported condition operators:** `>`, `<`, `>=`, `<=`, `==`, `!=`, `contains`

**Supported condition fields:** `amount`, `location`, `device_id`, `time_of_transaction`, `account_history`, `transaction_type`

---

## Artisan Commands

### Utility commands

```bash
# Clear ALL data (including users & rules) and re-seed defaults
php artisan fraud:clear-all

# Clear fraud data only — keeps users and inference rules intact
php artisan fraud:clear-data

# Skip confirmation prompt on either command
php artisan fraud:clear-all --force
php artisan fraud:clear-data --force
```

### Seeding

```bash
# Seed everything (users + rules)
php artisan db:seed

# Seed only inference rules (resets rule IDs to start from 1)
php artisan db:seed --class=InferenceRuleSeeder
```

---

## Environment Variables Reference

| Variable | Default | Description |
|---|---|---|
| `APP_KEY` | *(generated)* | Laravel app key — run `php artisan key:generate` |
| `APP_URL` | `http://localhost:8000` | Base URL of the application |
| `DB_DATABASE` | `fraudguard_db` | MySQL database name |
| `DB_USERNAME` | `root` | MySQL username |
| `DB_PASSWORD` | *(empty)* | MySQL password |
| `SEED_ADMIN_EMAIL` | `admin@fraudguard.local` | Admin email used at seeding time |
| `SEED_ADMIN_PASSWORD` | `changeme` | Admin password used at seeding time |
| `SEED_EXPERT_EMAIL` | `expert@fraudguard.local` | Expert email used at seeding time |
| `SEED_ANALYST_EMAIL` | `analyst@fraudguard.local` | Analyst email used at seeding time |

---

## Common Issues

### `php artisan` fails with class not found
```bash
composer dump-autoload
```

### Blank page or 500 error after cloning
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Migration fails with "Access denied"
Ensure `DB_USERNAME` and `DB_PASSWORD` in `.env` match your MySQL credentials, and the database exists before running migrations.

### Assets not loading (CSS / JS 404)
```bash
npm install
npm run build
```

### "No application encryption key" error
```bash
php artisan key:generate
```

### Pages look broken (icons 48px / buttons oversized)
The custom CSS uses page-scoped class wrappers to override Laravel's global glass-card styles. If you add a new page, wrap all content in a page-specific class (e.g. `.my-page`) and add icon resets at the top of its CSS file:

```css
.my-page .glass-card .material-symbols-outlined {
  font-size: 20px;
  color: inherit;
  margin-bottom: 0;
}
```

---

## License

This project is for educational and academic purposes.
