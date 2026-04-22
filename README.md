# VulnShop - Vulnerable Web Lab

An intentionally vulnerable e-commerce web application for bug hunting training.

## 🚀 Quick Start

### Prerequisites
- Docker & Docker Compose installed on your VPS

### Installation

```bash
cd /root/.gemini/antigravity/scratch/vulnshop

# Build and start the containers
docker-compose up -d --build

# Check status
docker-compose ps
```

### Access

From your Windows machine:
1. Open browser: `http://YOUR_VPS_IP:8050`
2. Enter Basic Auth credentials:
   - Username: `labadmin`
   - Password: `VulnSh0p_S3cur3_2024!`

### Default Users

| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | Admin |
| john | password123 | User |
| jane | jane2024 | User |
| bob | bobsecure | User |
| alice | alice123 | User |

## 🎯 Vulnerability Modules

| Module | Location | Vulnerabilities |
|--------|----------|-----------------|
| Login/Register | `/auth/login.php` | SQL Injection, Brute Force |
| Profile | `/profile/view.php?id=X` | IDOR, CSRF, Mass Assignment |
| File Upload | `/upload/payment.php` | Unrestricted File Upload |
| Reviews | `/products/reviews.php?id=X` | Stored XSS |
| Stock Check | `/api/stock.php` | SSRF |

## 🎚️ Difficulty Levels

Access `/admin/settings.php` to change difficulty:

- **EASY**: No security controls
- **MEDIUM**: Basic filters (bypassable)
- **HARD**: Advanced filters (still bypassable)

## 📊 Payload Logging

All exploitation attempts are logged. View them at `/admin/dashboard.php`

## 🔄 Reset Database

Option 1: Via web interface at `/admin/settings.php`

Option 2: Via Docker:
```bash
docker-compose down -v && docker-compose up -d
```

## ⚠️ Security Warnings

- This is an **INTENTIONALLY VULNERABLE** application
- **NEVER** use real credentials
- Keep Basic Auth password secure
- Consider firewall rules to restrict access to your IP only

## 🛠️ Troubleshooting

### Container not starting?
```bash
docker-compose logs
```

### Database connection issues?
```bash
docker-compose restart mysql
sleep 10
docker-compose restart php
```

### Reset everything?
```bash
docker-compose down -v
docker-compose up -d --build
```
