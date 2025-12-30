## 🚀 Quick Start

### Prerequisites

- **PHP 8.4+** with extensions
- **Node.js & npm**
- **Database** (MySQL/PostgreSQL/SQLite)

### Manual Installation Commands

**1. Install PHP (choose your platform):**
```bash
# Windows
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))

# Linux
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.4)"

# macOS
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.4)"
```

**2. Setup Laravel Web App:**
```bash
composer install
npm install

#Windows
Copy-Item .env.example .env
#Linux/Mac
cp .env.example .env
#Please configure your Google information in .env


php artisan key:generate
php artisan migrate  # Select 'yes' if database doesn't exist
php artisan db:seed
npm run build
php artisan serve    # Runs on http://localhost:8000
```
