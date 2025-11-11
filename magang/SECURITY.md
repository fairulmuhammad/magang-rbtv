# 🔒 Security Policy

## Sensitive Data Management

This repository follows security best practices to protect sensitive information.

### ✅ What's Protected

1. **Environment Variables** (`.env`)
   - APP_KEY
   - Database credentials
   - API keys and tokens
   - Mail passwords
   - AWS credentials

2. **Database Dumps with User Data**
   - SQL files with user passwords (even hashed)
   - Personal information
   - Email addresses

3. **Docker Secrets**
   - `docker-compose.override.yml` (local overrides)

4. **Logs and Cache**
   - Application logs
   - Debug information

### 🚫 Never Commit

- `.env` file (use `.env.example` instead)
- `docker-compose.override.yml` (use `.example` version)
- SQL dumps with user data
- API keys or tokens
- Passwords (even if hashed)
- SSH keys or certificates

### ✅ Safe to Commit

- `.env.example` (with placeholder values)
- `docker-compose.yml` (using environment variables)
- `docker-compose.override.yml.example`
- SQL dumps with sample/anonymized data only
- Configuration files without secrets

---

## Setup for New Developers

### 1. Clone Repository
```bash
git clone https://github.com/fairulmuhammad/magang-rbtv.git
cd magang-rbtv
```

### 2. Setup Environment
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# OR with Docker
docker exec -it magang-app php artisan key:generate
```

### 3. Configure Database
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=db  # or 127.0.0.1 for local
DB_PORT=3306
DB_DATABASE=magang_news_new
DB_USERNAME=root
DB_PASSWORD=your_secure_password  # Change this!
```

### 4. Docker Override (Optional)
```bash
# Copy override example
cp docker-compose.override.yml.example docker-compose.override.yml

# Edit with your local settings
nano docker-compose.override.yml
```

---

## Current Security Implementations

### ✅ Environment Variables
- All credentials use `${VAR:-default}` syntax in `docker-compose.yml`
- Sensitive data stored in `.env` (gitignored)
- `.env.example` provided with safe defaults

### ✅ Database
- SQL dumps with user data are gitignored
- Passwords are hashed (bcrypt)
- Sample data only in seeders

### ✅ Authentication
- Filament admin panel with secure authentication
- Role-based access control (RBAC)
- Password hashing using bcrypt (rounds=12)

### ✅ Git Security
- `.gitignore` configured to exclude:
  - `.env` files
  - SQL dumps in `/database/import/`
  - SQLite databases
  - Log files
  - Docker overrides
  - Archive folder with screenshots

---

## Reporting Security Issues

If you discover a security vulnerability, please email:
- **Email**: security@rbtvjogja.tv (or your security contact)
- **Do NOT** open a public GitHub issue

---

## Checklist Before Committing

- [ ] No `.env` file in commit
- [ ] No real passwords in code
- [ ] No API keys or tokens
- [ ] No SQL dumps with user data
- [ ] No personal information
- [ ] All secrets use environment variables
- [ ] `.env.example` updated if needed

---

## Environment Variables Reference

### Required
```env
APP_KEY=base64:...              # Auto-generated, never share
DB_PASSWORD=...                 # Database password
```

### Optional (for production)
```env
MAIL_PASSWORD=...               # Email service password
AWS_ACCESS_KEY_ID=...          # AWS credentials
AWS_SECRET_ACCESS_KEY=...      # AWS credentials
REDIS_PASSWORD=...             # Redis password
```

---

## Production Deployment

### Additional Security Steps

1. **Change Default Passwords**
   ```bash
   # Generate strong password
   openssl rand -base64 32
   ```

2. **Set Proper Permissions**
   ```bash
   chmod 600 .env
   chmod 755 storage bootstrap/cache
   ```

3. **Disable Debug Mode**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

4. **Use HTTPS**
   - Configure SSL/TLS certificates
   - Force HTTPS in production

5. **Database Security**
   - Use strong passwords (16+ characters)
   - Restrict database access to application only
   - Regular backups with encryption

6. **Firewall Configuration**
   - Only expose necessary ports
   - Use VPN for admin access

---

## Audit Trail

| Date | Action | Description |
|------|--------|-------------|
| 2025-10-27 | Initial Setup | Created security policy and .gitignore |
| 2025-10-27 | Docker Security | Moved credentials to environment variables |
| 2025-10-27 | SQL Protection | Added database dumps to .gitignore |

---

**Last Updated**: October 27, 2025
