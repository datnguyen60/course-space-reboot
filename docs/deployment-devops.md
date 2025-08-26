# Deployment và DevOps

## 1. Kiến trúc Deployment

### 1.1 Development Environment
```yaml
# docker-compose.dev.yml
version: '3.8'
services:
  moodle:
    image: moodle:latest
    ports:
      - "8080:80"
    environment:
      - MOODLE_DATABASE_TYPE=mariadb
      - MOODLE_DATABASE_HOST=db
      - MOODLE_DATABASE_NAME=moodle
      - MOODLE_DATABASE_USER=moodle
      - MOODLE_DATABASE_PASSWORD=moodle123
    volumes:
      - ./moodle:/var/www/html
      - ./moodle_data:/var/moodledata
    depends_on:
      - db
      - redis

  db:
    image: mariadb:10.6
    ports:
      - "3306:3306"
    environment:
      - MYSQL_ROOT_PASSWORD=root123
      - MYSQL_DATABASE=moodle
      - MYSQL_USER=moodle
      - MYSQL_PASSWORD=moodle123
    volumes:
      - ./mariadb_data:/var/lib/mysql

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"
    command: redis-server --appendonly yes
    volumes:
      - redis_data:/data

  phpmyadmin:
    image: phpmyadmin:latest
    ports:
      - "8081:80"
    environment:
      - PMA_HOST=db
      - PMA_USER=root
      - PMA_PASSWORD=root123

volumes:
  redis_data:
```

### 1.2 Production Environment
```yaml
# docker-compose.prod.yml
version: '3.8'
services:
  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf
      - ./ssl:/etc/nginx/ssl
      - moodle_static:/var/www/html
    depends_on:
      - moodle

  moodle:
    image: moodle:4.3-apache
    environment:
      - MOODLE_DATABASE_TYPE=mariadb
      - MOODLE_DATABASE_HOST=db
      - MOODLE_DATABASE_NAME=moodle_prod
      - MOODLE_DATABASE_USER=moodle_user
      - MOODLE_DATABASE_PASSWORD=${DB_PASSWORD}
      - MOODLE_SITEURL=https://yourdomain.com
    volumes:
      - moodle_data:/var/moodledata
      - moodle_static:/var/www/html
      - ./plugins:/var/www/html/local
    depends_on:
      - db
      - redis

  db:
    image: mariadb:10.6
    environment:
      - MYSQL_ROOT_PASSWORD=${DB_ROOT_PASSWORD}
      - MYSQL_DATABASE=moodle_prod
      - MYSQL_USER=moodle_user
      - MYSQL_PASSWORD=${DB_PASSWORD}
    volumes:
      - db_data:/var/lib/mysql
      - ./mysql.cnf:/etc/mysql/conf.d/custom.cnf

  redis:
    image: redis:7-alpine
    command: redis-server --appendonly yes --requirepass ${REDIS_PASSWORD}
    volumes:
      - redis_data:/data

  backup:
    image: alpine:latest
    volumes:
      - db_data:/backup/db
      - moodle_data:/backup/moodle
      - ./backups:/backups
    command: |
      sh -c "
        apk add --no-cache mysql-client tar gzip
        while true; do
          mysqldump -h db -u moodle_user -p${DB_PASSWORD} moodle_prod > /backups/db_backup_$(date +%Y%m%d_%H%M%S).sql
          tar -czf /backups/moodle_backup_$(date +%Y%m%d_%H%M%S).tar.gz -C /backup moodle
          find /backups -name '*.sql' -mtime +7 -delete
          find /backups -name '*.tar.gz' -mtime +7 -delete
          sleep 86400
        done
      "

volumes:
  db_data:
  redis_data:
  moodle_data:
  moodle_static:
```

## 2. CI/CD Pipeline

### 2.1 GitHub Actions Workflow
```yaml
# .github/workflows/ci-cd.yml
name: CI/CD Pipeline

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    services:
      mysql:
        image: mariadb:10.6
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: moodle_test
        options: >-
          --health-cmd="mysqladmin ping"
          --health-interval=10s
          --health-timeout=5s
          --health-retries=3

    steps:
    - uses: actions/checkout@v3

    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.1'
        extensions: mbstring, xml, ctype, iconv, intl, pdo_mysql, gd, zip

    - name: Install dependencies
      run: |
        composer install --no-dev --optimize-autoloader
        npm install

    - name: Run PHP CodeSniffer
      run: vendor/bin/phpcs --standard=moodle plugins/

    - name: Run PHPUnit tests
      run: |
        cp config-dist.php config.php
        # Configure test database
        vendor/bin/phpunit --configuration phpunit.xml

    - name: Run JavaScript tests
      run: npm test

  deploy-staging:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/develop'
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Deploy to staging
      run: |
        echo "Deploying to staging server..."
        # SSH deployment script

  deploy-production:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Deploy to production
      run: |
        echo "Deploying to production server..."
        # Production deployment script
```

### 2.2 Deployment Script
```bash
#!/bin/bash
# deploy.sh

set -e

ENV=${1:-staging}
BACKUP_DIR="/var/backups/moodle"
APP_DIR="/var/www/moodle"

echo "Starting deployment to $ENV environment..."

# Create backup
echo "Creating backup..."
mkdir -p $BACKUP_DIR/$(date +%Y%m%d_%H%M%S)
cp -r $APP_DIR $BACKUP_DIR/$(date +%Y%m%d_%H%M%S)/
mysqldump -u moodle_user -p moodle_prod > $BACKUP_DIR/$(date +%Y%m%d_%H%M%S)/database.sql

# Pull latest code
echo "Pulling latest code..."
cd $APP_DIR
git pull origin main

# Update dependencies
echo "Updating dependencies..."
composer install --no-dev --optimize-autoloader
npm install --production

# Run database migrations
echo "Running database migrations..."
php admin/cli/upgrade.php --non-interactive

# Clear caches
echo "Clearing caches..."
php admin/cli/purge_caches.php

# Restart services
echo "Restarting services..."
systemctl restart apache2
systemctl restart redis

echo "Deployment completed successfully!"
```

## 3. Monitoring và Logging

### 3.1 Monitoring Stack
```yaml
# monitoring/docker-compose.yml
version: '3.8'
services:
  prometheus:
    image: prom/prometheus:latest
    ports:
      - "9090:9090"
    volumes:
      - ./prometheus.yml:/etc/prometheus/prometheus.yml
      - prometheus_data:/prometheus

  grafana:
    image: grafana/grafana:latest
    ports:
      - "3000:3000"
    environment:
      - GF_SECURITY_ADMIN_PASSWORD=admin123
    volumes:
      - grafana_data:/var/lib/grafana
      - ./grafana/dashboards:/etc/grafana/provisioning/dashboards

  elasticsearch:
    image: elasticsearch:7.14.0
    environment:
      - discovery.type=single-node
      - "ES_JAVA_OPTS=-Xms512m -Xmx512m"
    ports:
      - "9200:9200"
    volumes:
      - es_data:/usr/share/elasticsearch/data

  logstash:
    image: logstash:7.14.0
    volumes:
      - ./logstash.conf:/usr/share/logstash/pipeline/logstash.conf
    depends_on:
      - elasticsearch

  kibana:
    image: kibana:7.14.0
    ports:
      - "5601:5601"
    environment:
      - ELASTICSEARCH_HOSTS=http://elasticsearch:9200
    depends_on:
      - elasticsearch

volumes:
  prometheus_data:
  grafana_data:
  es_data:
```

### 3.2 Nginx Configuration
```nginx
# nginx.conf
upstream moodle_backend {
    server moodle:80;
}

server {
    listen 80;
    server_name yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com;

    ssl_certificate /etc/nginx/ssl/cert.pem;
    ssl_certificate_key /etc/nginx/ssl/key.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512;
    
    client_max_body_size 100M;
    
    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self'" always;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    # Static files caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # API rate limiting
    location /api/ {
        limit_req zone=api burst=20 nodelay;
        proxy_pass http://moodle_backend;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    location / {
        proxy_pass http://moodle_backend;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}

# Rate limiting
http {
    limit_req_zone $binary_remote_addr zone=api:10m rate=10r/s;
}
```

## 4. Database Optimization

### 4.1 MySQL Configuration
```ini
# mysql.cnf
[mysqld]
# Performance settings
innodb_buffer_pool_size = 2G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT

# Connection settings
max_connections = 200
max_connect_errors = 100000

# Query cache
query_cache_type = 1
query_cache_size = 256M
query_cache_limit = 2M

# Slow query log
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 2

# Binary logging
log_bin = /var/log/mysql/mysql-bin.log
binlog_format = ROW
expire_logs_days = 7

# Replication (if needed)
server_id = 1
```

### 4.2 Database Indexing Strategy
```sql
-- Optimized indexes for performance
CREATE INDEX idx_sessions_date_teacher ON sessions(date, teacher_id);
CREATE INDEX idx_sessions_course_date ON sessions(course_id, date);
CREATE INDEX idx_attendances_session_student ON attendances(session_id, student_id);
CREATE INDEX idx_leave_requests_teacher_status ON leave_requests(teacher_id, status);
CREATE INDEX idx_notifications_receiver_status ON notifications(receiver_id, status);
CREATE INDEX idx_audit_logs_user_created ON audit_logs(user_id, created_at);

-- Composite indexes for common queries
CREATE INDEX idx_sessions_composite ON sessions(teacher_id, date, status);
CREATE INDEX idx_grades_composite ON grades(student_id, exam_id, entered_at);
```

## 5. Security Measures

### 5.1 Environment Variables
```bash
# .env.production
DB_HOST=db
DB_NAME=moodle_prod
DB_USER=moodle_user
DB_PASSWORD=super_secure_password_123!
DB_ROOT_PASSWORD=root_secure_password_456!

REDIS_PASSWORD=redis_secure_password_789!

MOODLE_ADMIN_EMAIL=admin@yourdomain.com
MOODLE_ADMIN_PASSWORD=admin_secure_password_abc!

JWT_SECRET=jwt_super_secret_key_xyz!
ENCRYPTION_KEY=encryption_key_32_characters_long

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=noreply@yourdomain.com
SMTP_PASSWORD=smtp_password

SMS_API_KEY=sms_api_key
SMS_API_SECRET=sms_api_secret

BACKUP_ENCRYPTION_KEY=backup_encryption_key
```

### 5.2 Security Checklist
```bash
#!/bin/bash
# security-check.sh

echo "Running security checks..."

# 1. Check file permissions
echo "Checking file permissions..."
find /var/www/moodle -type f -name "*.php" -not -perm 644 -ls
find /var/www/moodle -type d -not -perm 755 -ls

# 2. Check for outdated packages
echo "Checking for outdated packages..."
composer outdated --direct

# 3. Check for security vulnerabilities
echo "Checking for security vulnerabilities..."
composer audit

# 4. Verify SSL configuration
echo "Checking SSL configuration..."
openssl s_client -connect yourdomain.com:443 -servername yourdomain.com

# 5. Check database security
echo "Checking database security..."
mysql -e "SELECT user, host FROM mysql.user WHERE user = '';"
mysql -e "SELECT user, host FROM mysql.user WHERE password = '';"

# 6. Check for exposed sensitive files
echo "Checking for exposed files..."
curl -I https://yourdomain.com/.env
curl -I https://yourdomain.com/config.php
curl -I https://yourdomain.com/.git/

echo "Security check completed!"
```

## 6. Performance Optimization

### 6.1 Caching Strategy
```php
// Redis caching configuration
$CFG->session_handler_class = '\core\session\redis';
$CFG->session_redis_host = '127.0.0.1';
$CFG->session_redis_port = 6379;
$CFG->session_redis_database = 0;
$CFG->session_redis_auth = 'redis_password';
$CFG->session_redis_prefix = 'mdl_sess_';

// Application cache
$CFG->cachejs = true;
$CFG->enablecompletion = true;
$CFG->completiondefault = true;

// Database query cache
$CFG->dboptions = array(
    'dbpersist' => false,
    'dbsocket' => false,
    'fetchbuffersize' => 100000,
    'fpsqlsiteid' => 'default',
);
```

### 6.2 Performance Monitoring
```javascript
// JavaScript performance monitoring
window.addEventListener('load', function() {
    setTimeout(function() {
        const timing = performance.timing;
        const loadTime = timing.loadEventEnd - timing.navigationStart;
        
        // Send metrics to monitoring service
        fetch('/api/metrics/performance', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                loadTime: loadTime,
                domContentLoaded: timing.domContentLoadedEventEnd - timing.navigationStart,
                timeToFirstByte: timing.responseStart - timing.navigationStart,
                url: window.location.href,
                userAgent: navigator.userAgent
            })
        });
    }, 0);
});
```

## 7. Disaster Recovery

### 7.1 Backup Strategy
```bash
#!/bin/bash
# backup.sh

BACKUP_DIR="/var/backups/moodle"
DATE=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=30

# Create backup directory
mkdir -p $BACKUP_DIR/$DATE

# Database backup
mysqldump -u moodle_user -p$DB_PASSWORD moodle_prod | gzip > $BACKUP_DIR/$DATE/database.sql.gz

# Files backup
tar -czf $BACKUP_DIR/$DATE/moodledata.tar.gz /var/moodledata
tar -czf $BACKUP_DIR/$DATE/moodle_code.tar.gz /var/www/moodle

# Upload to cloud storage (AWS S3)
aws s3 sync $BACKUP_DIR/$DATE s3://your-backup-bucket/moodle/$DATE/

# Encrypt sensitive backups
gpg --symmetric --cipher-algo AES256 --compress-algo 1 --s2k-mode 3 \
    --s2k-digest-algo SHA512 --s2k-count 65536 \
    --passphrase $BACKUP_ENCRYPTION_KEY \
    $BACKUP_DIR/$DATE/database.sql.gz

# Clean old backups
find $BACKUP_DIR -type d -mtime +$RETENTION_DAYS -exec rm -rf {} \;

echo "Backup completed: $DATE"
```

### 7.2 Recovery Procedures
```bash
#!/bin/bash
# restore.sh

BACKUP_DATE=$1
BACKUP_DIR="/var/backups/moodle/$BACKUP_DATE"

if [ -z "$BACKUP_DATE" ]; then
    echo "Usage: $0 <backup_date>"
    exit 1
fi

echo "Starting restoration from backup: $BACKUP_DATE"

# Stop services
systemctl stop apache2
systemctl stop mysql

# Restore database
mysql -u root -p$DB_ROOT_PASSWORD -e "DROP DATABASE IF EXISTS moodle_prod;"
mysql -u root -p$DB_ROOT_PASSWORD -e "CREATE DATABASE moodle_prod;"
gunzip -c $BACKUP_DIR/database.sql.gz | mysql -u root -p$DB_ROOT_PASSWORD moodle_prod

# Restore files
rm -rf /var/moodledata/*
tar -xzf $BACKUP_DIR/moodledata.tar.gz -C /

rm -rf /var/www/moodle/*
tar -xzf $BACKUP_DIR/moodle_code.tar.gz -C /

# Set permissions
chown -R www-data:www-data /var/www/moodle
chown -R www-data:www-data /var/moodledata

# Start services
systemctl start mysql
systemctl start apache2

echo "Restoration completed!"
```

Đây là hệ thống tài liệu hoàn chỉnh bao gồm tất cả các flow, feature và khía cạnh kỹ thuật cần thiết cho hệ thống quản lý trung tâm dạy và học. Bạn có muốn tôi bổ sung thêm chi tiết nào khác không?
