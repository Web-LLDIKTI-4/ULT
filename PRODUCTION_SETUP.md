# Tutorial Deploy Laravel ke Production

## 1. Persiapan Server

### Persyaratan Server:
- PHP 8.1 atau lebih tinggi
- MySQL 8.0 atau MariaDB 10.3+
- Redis (opsional, untuk cache)
- Nginx atau Apache
- Node.js dan npm (untuk build assets)
- Composer

### Install Dependencies di Ubuntu/Debian:
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP dan extensions
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-gd php8.1-mbstring php8.1-zip php8.1-intl php8.1-bcmath php8.1-redis

# Install MySQL
sudo apt install mysql-server

# Install Redis
sudo apt install redis-server

# Install Nginx
sudo apt install nginx

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

## 2. Konfigurasi Database

```bash
# Login ke MySQL
sudo mysql -u root -p

# Buat database dan user
CREATE DATABASE splt_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'splt_user'@'localhost' IDENTIFIED BY 'password_yang_kuat';
GRANT ALL PRIVILEGES ON splt_production.* TO 'splt_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 3. Deploy Aplikasi

### Upload ke Server:
```bash
# Clone repository atau upload files
git clone https://github.com/your-repo/Web-SPLT.git /var/www/splt
cd /var/www/splt

# Install dependencies
composer install --optimize-autoloader --no-dev

# Install node modules dan build assets
npm install
npm run build

# Set permissions
sudo chown -R www-data:www-data /var/www/splt
sudo chmod -R 755 /var/www/splt
sudo chmod -R 775 /var/www/splt/storage
sudo chmod -R 775 /var/www/splt/bootstrap/cache
```

## 4. Konfigurasi Environment

### Salin dan edit file .env:
```bash
cp .env.production .env
nano .env
```

### Edit konfigurasi berikut di .env:
```
APP_URL=https://yourdomain.com
DB_DATABASE=splt_production
DB_USERNAME=splt_user
DB_PASSWORD=password_yang_kuat
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
```

### Generate Application Key:
```bash
php artisan key:generate
```

### Run Migrations dan Seeders:
```bash
php artisan migrate --force
php artisan db:seed --force
```

## 5. Konfigurasi Web Server

### Nginx Configuration (/etc/nginx/sites-available/splt):
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/splt/public;

    index index.php index.html index.htm;

    # SSL Configuration
    ssl_certificate /path/to/your/cert.pem;
    ssl_certificate_key /path/to/your/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512:ECDHE-RSA-AES256-GCM-SHA384:DHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers off;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Gzip Compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_proxied expired no-cache no-store private auth;
    gzip_types
        text/plain
        text/css
        text/xml
        text/javascript
        application/x-javascript
        application/xml+rss
        application/javascript
        application/json;
}
```

### Enable site dan restart Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/splt /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

## 6. SSL Certificate

### Menggunakan Let's Encrypt:
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

## 7. Optimizations untuk Production

```bash
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Cache events
php artisan event:cache

# Optimize autoloader
composer dump-autoload --optimize

# Clear dan cache semua
php artisan optimize
```

## 8. Setup Queue Worker (Optional)

### Buat systemd service (/etc/systemd/system/splt-worker.service):
```ini
[Unit]
Description=SPLT Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/splt/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

### Enable dan start service:
```bash
sudo systemctl enable splt-worker
sudo systemctl start splt-worker
```

## 9. Setup Cron Jobs

```bash
sudo crontab -e

# Tambahkan baris berikut:
* * * * * cd /var/www/splt && php artisan schedule:run >> /dev/null 2>&1
```

## 10. Monitoring dan Maintenance

### Setup Log Rotation:
```bash
sudo nano /etc/logrotate.d/splt

/var/www/splt/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    copytruncate
}
```

### Backup Script:
```bash
#!/bin/bash
# backup.sh
BACKUP_DIR="/backup/splt"
DATE=$(date +%Y%m%d_%H%M%S)

# Database backup
mysqldump -u splt_user -p splt_production > $BACKUP_DIR/database_$DATE.sql

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/splt --exclude=/var/www/splt/storage/logs

# Keep only last 7 days
find $BACKUP_DIR -type f -mtime +7 -delete
```

## 11. Security Checklist

- [ ] Update semua packages secara regular
- [ ] Setup firewall (ufw)
- [ ] Disable directory listing
- [ ] Hide server information
- [ ] Setup fail2ban
- [ ] Regular security audits
- [ ] Monitor logs untuk aktivitas mencurigakan

## 12. Performance Monitoring

### Install monitoring tools:
```bash
# Install htop untuk monitoring
sudo apt install htop

# Install netdata untuk monitoring real-time
bash <(curl -Ss https://my-netdata.io/kickstart.sh)
```

## Troubleshooting Common Issues

1. **Permission Issues**: Pastikan www-data memiliki akses ke storage dan bootstrap/cache
2. **Database Connection**: Cek kredensial database di .env
3. **Asset Loading**: Pastikan npm run build berhasil dan assets ter-publish
4. **Email Issues**: Verifikasi App Password Gmail dan SMTP settings
5. **Cache Issues**: Clear semua cache jika ada perubahan config

Semoga tutorial ini membantu untuk deploy aplikasi Laravel ke production dengan aman dan optimal!
