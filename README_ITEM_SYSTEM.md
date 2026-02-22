# Item System

A Laravel + Vue.js (Inertia) application for managing companies, products (items), stocks, sales, purchases, and reports. Based on the same structure as the pharmacy system but branded as **Item System** for general products.

## Requirements

- PHP 8.1+
- Composer
- Node.js & npm
- MySQL (port **3307** as per your specification)

## Setup

### 1. Database

Create a MySQL database named `item_system` (or update `.env` with your DB name).

```sql
CREATE DATABASE item_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Environment

The `.env` file is already configured with:

- `APP_NAME="Item System"`
- `DB_PORT=3307`
- `DB_DATABASE=item_system`
- `HASH_DRIVER=bcrypt`

Update `DB_USERNAME` and `DB_PASSWORD` if needed.

### 3. Install dependencies

```bash
cd C:\Users\hadim\item_system
composer install
npm install
```

### 4. Generate key and run migrations

```bash
php artisan key:generate
php artisan migrate --seed
```

Default system admin login (from migration):

- **Email:** systemadmin@gmail.com  
- **Password:** system@123  

### 5. Run the application

**Terminal 1 – Laravel:**

```bash
php artisan serve
```

**Terminal 2 – Vite (frontend):**

```bash
npm run dev
```

Open: **http://127.0.0.1:8000**

---

## Features (included)

- **Public pages:** Home, Top Companies, Search Items, Features, Services, Contact Us, Login  
- **Languages:** English, Dari (فارسی), Pashto (پښتو) – switchable in the UI  
- **Roles:** System Admin, Company Owner (admin), Company User (sale person / purchase person)  
- **System Admin:** Dashboard (with Chart.js bar/line charts), Companies CRUD, Company Profiles (view), Company Users (view), Data Reports, Top Companies report, Profile, Settings (currency, language, backup), Logout  
- **Company Owner/Admin:** Dashboard with charts, Add (Users, Category, Item Type, Suppliers), Products, Purchases, Stocks, Sales, Sale Reports (today, basic, advanced), Sale Reversals, Expense, Profile, Logout  
- **Company Users:** Access by role (sale person / purchase person)  
- **Charts:** Chart.js used for yearly/monthly/daily sales (bar, line, pie)  

## Design

- Tailwind CSS for layout and styling  
- Chart.js for all graphs (bar, line, pie)  
- Responsive layout; existing color scheme and components from the base system  

## Database port

MySQL is configured to use **port 3307** in `.env` (`DB_PORT=3307`). Change it if your server uses a different port.

## Production build

```bash
npm run build
```

Then point your web server document root to the `public` folder.
