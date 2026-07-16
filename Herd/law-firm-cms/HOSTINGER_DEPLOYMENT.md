# Hostinger Deployment Notes

## Required upload folders/files

Upload the project code, including:

- `app`
- `bootstrap`
- `config`
- `database`
- `public`
- `resources`
- `routes`
- `storage` folders except local logs/cache if you want a clean upload
- `artisan`
- `composer.json`
- `composer.lock`
- `package.json`
- `package-lock.json`
- `vite.config.js`
- generated `public/build`
- `public/css/lawfirm.css`
- `public/js/lawfirm.js`

Never upload your local `.env` to a public repository. Create/edit `.env` privately on Hostinger.

## Production `.env` essentials

```env
APP_NAME="Quick Legal Corporation CMS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your_hostinger_mysql_host
DB_PORT=3306
DB_DATABASE=your_hostinger_database_name
DB_USERNAME=your_hostinger_database_user
DB_PASSWORD="your_hostinger_database_password"

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
```

## Commands after upload

Run these from the Laravel project root:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

If assets were not built before upload, run locally before upload:

```bash
npm install
npm run build
```

Then upload `public/build`.

## Public document root

The domain document root must point to Laravel's `public` folder. If Hostinger cannot point the domain directly to `public`, keep public web files inside the domain folder and move the rest of Laravel outside public web root, then update `public/index.php` paths carefully.

## Must test after deployment

- `/`
- `/about`
- `/services`
- `/services/category/tax-fbr-services`
- `/services/ntn-registration`
- `/search?q=ntn`
- `/contact`
- `/blog`
- `/case-studies`
- `/privacy-policy`
- `/terms`
- `/disclaimer`
- `/sitemap.xml`
- `/admin`

