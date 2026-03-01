# URL Shortener

A Laravel-based URL shortening service with click tracking, analytics dashboard, and content safety filtering.

---

## Features

- **URL Shortening** — Generate short, unique URLs using Base62 encoding via Hashids
- **Click Tracking & Analytics** — Track total clicks, browser types, and top referrers per link
- **Analytics Dashboard** — View statistics for all shortened links in one place
- **Content Safety Filtering** — Block adult and malicious URLs using Sightengine and Google Safe Browsing APIs
- **Email Statistics** — Optionally collect user email to send usage statistics later

---

## Requirements

- PHP 8.2+
- Laravel 12+
- MySQL
- Node.js & NPM
- Composer

---

## Installation

### 1. Clone the repository
```bash
git clone git@github.com:llemurya/url-shortener.git
cd url-shortener
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node dependencies
```bash
npm install
```

### 4. Copy environment file
```bash
cp .env.example .env
```

### 5. Generate application key
```bash
php artisan key:generate
```

### 6. Configure your database in `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run migrations
```bash
php artisan migrate
```

### 8. Build assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 9. Start the server
```bash
php artisan serve
```

---

## API Keys Setup

This project uses two external APIs for content safety filtering. You need to obtain API keys for both services and add them to your `.env` file.

---

### Google Safe Browsing

Used to detect malicious, phishing, and malware URLs.

**How to get the API key:**
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Go to **APIs & Services → Library**
4. Search for **Safe Browsing API** and enable it
5. Go to **APIs & Services → Credentials**
6. Click **Create Credentials → API Key**
7. Copy the generated key

**Add to `.env`:**
```env
GOOGLE_SAFE_BROWSING_KEY=your_api_key_here
```

---

### Sightengine

Used to detect adult content and unsafe URLs.

**How to get API credentials:**
1. Go to [sightengine.com](https://sightengine.com) and create a free account
2. After signing in, go to your **Dashboard**
3. Find your **API User** and **API Secret** under API credentials
4. Copy both values

**Add to `.env`:**
```env
SIGHTENGINE_USER=your_api_user_here
SIGHTENGINE_SECRET=your_api_secret_here
```

---

## Environment Variables Reference

| Variable | Description | Required |
|---|---|---|
| `APP_KEY` | Laravel application key (auto-generated) | ✅ |
| `DB_DATABASE` | MySQL database name | ✅ |
| `DB_USERNAME` | MySQL username | ✅ |
| `DB_PASSWORD` | MySQL password | ✅ |
| `GOOGLE_SAFE_BROWSING_KEY` | Google Safe Browsing API key | ✅ |
| `SIGHTENGINE_USER` | Sightengine API user | ✅ |
| `SIGHTENGINE_SECRET` | Sightengine API secret | ✅ |
| `CACHE_STORE` | Cache driver (default: `database`) | ❌ |

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ShortLinkController.php   # Handles URL shortening & redirects
│   │   └── DashboardController.php   # Analytics dashboard
│   └── Requests/
│       ├── StoreShortLinkRequest.php # Validates & checks URL safety
│       └── SaveEmailRequest.php      # Validates email submission
├── Models/
│   ├── ShortLink.php                 # Short link model with accessors & scopes
│   └── LinkClick.php                 # Click tracking model
├── Services/
│   ├── ShortLinkService.php          # Handles short link creation
│   ├── ShortCodeGenerator.php        # Generates short codes via Hashids
│   ├── UrlSafetyChecker.php          # Google Safe Browsing integration
│   ├── UrlModerationService.php      # Sightengine integration
│   └── ClickTrackingService.php      # Tracks clicks, browser, referrer
└── Traits/
    └── HasUrlCache.php               # Shared URL result caching trait

resources/views/
├── layouts/
│   └── app.blade.php                 # Shared layout
└── shortlinks/
    ├── create.blade.php              # URL shortener form
    └── dashboard.blade.php           # Analytics dashboard
```

---

## Usage

### Shorten a URL
1. Visit `http://127.0.0.1:8000`
2. Enter a long URL and click **Shorten**
3. Copy your short URL

### View Analytics
1. Visit `http://127.0.0.1:8000/dashboard`
2. See all shortened links with click stats, browser breakdown, and top referrers

---

## Content Safety

Every URL submitted goes through two safety checks before being shortened:

- **Google Safe Browsing** — blocks malware, phishing, and unwanted software URLs
- **Sightengine** — blocks adult content and unsafe URLs

Results are cached for **7 days** to avoid redundant API calls.

---

## License

MIT
