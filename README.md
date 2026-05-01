# 📱 Mobile Number Collector

A simple Laravel app that collects mobile numbers and displays them in a live list.

---

## 🚀 Deploy to Railway (Free)

### Step 1 — Install Git & push to GitHub
1. Download and install Git: https://git-scm.com
2. Create a free account at https://github.com
3. Create a **new repository** (name it `mobile-collector`, make it Public)
4. Open your terminal/command prompt in this project folder and run:

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/mobile-collector.git
git push -u origin main
```

### Step 2 — Deploy on Railway
1. Go to https://railway.app and sign up (free with GitHub)
2. Click **"New Project"** → **"Deploy from GitHub repo"**
3. Select your `mobile-collector` repository
4. Railway will auto-detect it and start building (takes ~2 minutes)
5. Once deployed, click **"Generate Domain"** to get your public URL

That's it! Your app is live. ✅

---

## 💻 Run Locally (Alternative)

Requirements: PHP 8.2+, Composer

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Then open http://localhost:8000

---

## 🗂 Project Structure

```
app/
  Http/Controllers/MobileNumberController.php   ← handles form & list
  Models/MobileNumber.php                        ← database model
database/
  migrations/..._create_mobile_numbers_table.php ← DB schema
resources/views/mobile/index.blade.php           ← the full UI
routes/web.php                                   ← URL routes
nixpacks.toml                                    ← Railway build config
```

## 🔧 Features
- Submit mobile number + optional name
- Live list of all submissions (newest first)
- Delete any entry
- Validates phone number format
- SQLite database (no setup needed)
- Responsive on mobile
