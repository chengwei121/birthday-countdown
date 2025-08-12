# Deployment Guide for Birthday Countdown App

## Option 1: Heroku (Recommended for Beginners)

### Prerequisites:
- Heroku account (free)
- Git installed
- Heroku CLI installed

### Steps:

1. **Install Heroku CLI:**
   ```bash
   # Download from: https://devcenter.heroku.com/articles/heroku-cli
   # Or use winget on Windows:
   winget install --id=Heroku.HerokuCLI
   ```

2. **Login to Heroku:**
   ```bash
   heroku login
   ```

3. **Create Heroku app:**
   ```bash
   heroku create your-app-name
   ```

4. **Add PostgreSQL database:**
   ```bash
   heroku addons:create heroku-postgresql:mini
   ```

5. **Set environment variables:**
   ```bash
   heroku config:set APP_ENV=production
   heroku config:set APP_DEBUG=false
   heroku config:set APP_URL=https://your-app-name.herokuapp.com
   heroku config:set DB_CONNECTION=pgsql
   ```

6. **Deploy:**
   ```bash
   git add .
   git commit -m "Prepare for deployment"
   git push heroku main
   ```

7. **Run migrations:**
   ```bash
   heroku run php artisan migrate
   ```

8. **Open your app:**
   ```bash
   heroku open
   ```

## Option 2: Railway

### Steps:

1. **Go to [Railway.app](https://railway.app)**
2. **Connect your GitHub repository**
3. **Add PostgreSQL service**
4. **Set environment variables:**
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `DB_CONNECTION=pgsql`
5. **Deploy automatically**

## Option 3: Render

### Steps:

1. **Go to [Render.com](https://render.com)**
2. **Create new Web Service**
3. **Connect your GitHub repository**
4. **Set build command:** `composer install --no-dev --optimize-autoloader`
5. **Set start command:** `php artisan serve --host 0.0.0.0 --port $PORT`
6. **Add PostgreSQL database service**
7. **Set environment variables**

## Option 4: VPS (DigitalOcean, Vultr, Linode)

### Prerequisites:
- VPS with Ubuntu 20.04+
- Basic Linux knowledge

### Steps:

1. **Connect to your VPS:**
   ```bash
   ssh root@your-server-ip
   ```

2. **Update system:**
   ```bash
   apt update && apt upgrade -y
   ```

3. **Install LAMP stack:**
   ```bash
   apt install apache2 mysql-server php8.2 php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip unzip git -y
   ```

4. **Install Composer:**
   ```bash
   curl -sS https://getcomposer.org/installer | php
   mv composer.phar /usr/local/bin/composer
   ```

5. **Clone your repository:**
   ```bash
   cd /var/www
   git clone https://github.com/yourusername/birthday-countdown.git
   cd birthday-countdown
   composer install --no-dev --optimize-autoloader
   ```

6. **Set permissions:**
   ```bash
   chown -R www-data:www-data /var/www/birthday-countdown
   chmod -R 755 /var/www/birthday-countdown
   chmod -R 775 /var/www/birthday-countdown/storage
   chmod -R 775 /var/www/birthday-countdown/bootstrap/cache
   ```

7. **Configure Apache:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

8. **Set up virtual host:**
   ```bash
   nano /etc/apache2/sites-available/birthday-countdown.conf
   ```

   Add this content:
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/birthday-countdown/public
       
       <Directory /var/www/birthday-countdown/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

9. **Enable site and modules:**
   ```bash
   a2ensite birthday-countdown
   a2enmod rewrite
   systemctl restart apache2
   ```

## Environment Variables to Set:

```bash
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=birthday_countdown
DB_USERNAME=your_username
DB_PASSWORD=your_password
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_DRIVER=sync
```

## Post-Deployment Checklist:

- [ ] Run `php artisan migrate`
- [ ] Set proper file permissions
- [ ] Configure SSL certificate
- [ ] Set up domain DNS
- [ ] Test all functionality
- [ ] Monitor error logs
- [ ] Set up backups

## Troubleshooting:

### Common Issues:
1. **500 Internal Server Error:** Check storage permissions
2. **Database Connection Failed:** Verify database credentials
3. **Page Not Found:** Ensure .htaccess is working
4. **Slow Performance:** Enable OPcache and optimize

### Useful Commands:
```bash
# Check Laravel logs
php artisan log:show

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Check application status
php artisan about
```

## Cost Comparison:

| Platform | Free Tier | Paid Plans | Difficulty |
|----------|-----------|------------|------------|
| Heroku | ✅ | $7/month+ | Easy |
| Railway | ✅ | $5/month+ | Easy |
| Render | ✅ | $7/month+ | Easy |
| DigitalOcean | ❌ | $5/month+ | Medium |
| VPS | ❌ | $3-6/month+ | Hard |

**Recommendation:** Start with Heroku for easy deployment, then move to VPS when you need more control or lower costs. 