# Atterberg Lab Pro — Hostinger quraşdırması

**Sayt:** https://atterberg.erp-intel.az/

**Subdomen qovluğu:** `/home/u676475061/domains/erp-intel.az/public_html/_subdomains_/atterberg`

## 1. hPanel-i hazırla

1. Subdomen üçün SSL-i aktiv et.
2. **PHP Configuration** bölməsində PHP 8.4 seç. Minimum versiya PHP 8.4.1-dir.
3. **Databases** bölməsində `u676475061_atterberg` istifadəçisinin eyni adlı bazaya bağlı olduğunu yoxla. Əvvəl paylaşılmış baza parolunu dəyiş.
4. **SSH Access** bölməsində göstərilən əmrlə serverə qoşul.

## 2. Laravel üçün alt qovluq yarat

SSH terminalında:

```bash
cd /home/u676475061/domains/erp-intel.az/public_html/_subdomains_/atterberg
pwd
ls -la
mkdir -p laravel
```

Qovluqda əvvəlki quraşdırma varsa, dəyişiklikdən əvvəl ehtiyat nüsxəsini veb kökündən kənarda saxla. Köhnə `.env`, mənbə faylları və arxivlər subdomenin açıq kökündə qalmamalıdır.

`laravel/.htaccess` faylını yarat:

```apache
Require all denied
```

Məxfi faylları yükləməzdən əvvəl qorumanı yoxla:

```bash
printf 'access-check\n' > laravel/access-check.txt
curl -sS -o /dev/null -w '%{http_code}\n' https://atterberg.erp-intel.az/laravel/access-check.txt
curl -sS -o /dev/null -w '%{http_code}\n' https://erp-intel.az/_subdomains_/atterberg/laravel/access-check.txt
```

Subdomendə **403** gözlənilir. Əsas domen faylı göstərməməlidir. **200** və ya gözlənilməyən cavab görsən, səbəbini yoxlayana qədər layihəni və `.env` faylını yükləmə. Yoxlamadan sonra `laravel/access-check.txt` faylını sil. [Hostinger-də girişin məhdudlaşdırılması](https://www.hostinger.com/tutorials/how-to-restrict-access-to-your-website-using-htaccess/)

## 3. React-i yığ və faylları yüklə

Kompüterində, `package.json` olan qovluqda:

```powershell
npm ci
npm run build
```

Layihəni File Manager ilə **`atterberg/laravel/`** qovluğuna yüklə. `artisan`, `composer.json`, `composer.lock`, `.env.example` və `public/` birbaşa bu qovluqda olmalıdır. `storage/` və `bootstrap/cache/` strukturlarını saxla. `laravel/.htaccess` faylını qoruyub saxla. Yerli `.env`, `node_modules/` və `vendor/` qovluqlarını yükləməyə ehtiyac yoxdur.

SSH-də, `atterberg` qovluğunda:

```bash
mkdir -p app
cp -a laravel/public/app/. app/
```

Laravel HTML-i `laravel/public/app/` qovluğundan oxuyur. Brauzer JavaScript və CSS fayllarını `atterberg/app/` qovluğundan yükləyir.

## 4. Subdomenin giriş fayllarını yarat

**`atterberg/index.php`** faylı:

```php
<?php

require __DIR__.'/laravel/public/index.php';
```

Layihənin içindəki `laravel/public/index.php` ayrıca fayldır və olduğu kimi qalır.

**`atterberg/.htaccess`** faylı:

```apache
DirectoryIndex index.php
RewriteEngine On
RewriteRule ^laravel(?:/|$) - [F,L,NC]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [L]
```

## 5. Serverdə .env faylını qur

```bash
cd /home/u676475061/domains/erp-intel.az/public_html/_subdomains_/atterberg/laravel
cp -n .env.example .env
```

File Manager-də `atterberg/laravel/.env` faylını aç. Yeni baza parolunu qeyd et. İlk quraşdırmada `APP_KEY` sahəsi boş qalır. İşləyən quraşdırmanın açarını saxla.

```dotenv
APP_NAME="Atterberg Lab Pro"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://atterberg.erp-intel.az
APP_LOCALE=az
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u676475061_atterberg
DB_USERNAME=u676475061_atterberg
DB_PASSWORD='YENI_PAROLU_BURA_YAZ'
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
LOG_CHANNEL=stderr
HASH_DRIVER=argon2id
```

Hər parametr ayrıca sətirdə olmalıdır. Sətirlərin sonuna əks sləş əlavə etmə.

## 6. Composer, miqrasiya və administrator

`atterberg/laravel` qovluğunda əmrləri ardıcıl icra et. Bir əmr xəta verərsə, səbəbini aradan qaldırandan sonra davam et.

```bash
PHP=/opt/alt/php84/usr/bin/php
"$PHP" -v
"$PHP" /usr/local/bin/composer2 install --no-dev --optimize-autoloader
"$PHP" /usr/local/bin/composer2 check-platform-reqs --no-dev
```

**Yalnız ilk quraşdırmada** tətbiq açarını yarat:

```bash
"$PHP" artisan key:generate
```

Sonra:

```bash
"$PHP" artisan migrate --force
"$PHP" artisan lab:user admin@erp-intel.az --role=admin
"$PHP" artisan config:cache
```

`lab:user` administratorun adını və parolunu terminalda soruşur. Eyni e-poçtla hesab artıq varsa, mövcud hesabdan istifadə et. [Hostinger-də Composer və PHP versiyası](https://www.hostinger.com/support/5792082-how-to-solve-common-composer-issues-at-hostinger/)

## 7. Saytı yoxla

1. [atterberg.erp-intel.az](https://atterberg.erp-intel.az/) ünvanını aç və administrator hesabı ilə daxil ol.
2. Layihə, quyu və nümunə yarat. Sınağı hesabla, saxla və PDF ixrac et.
3. API 404 qaytarırsa, açıq qovluqdakı `.htaccess` və `index.php` fayllarını yoxla.
4. React faylları 404 qaytarırsa, `atterberg/app/assets/` qovluğunun mövcudluğunu yoxla.
5. 500 xətası çıxırsa, Hostinger-in PHP jurnalına və `storage/` ilə `bootstrap/cache/` qovluqlarının yazı icazələrinə bax.

Hostinger sorğuları `index.php` vasitəsilə Laravel-ə ötürür. Daimi `php artisan serve` prosesi lazım deyil.

## 8. Sonrakı yeniləmələr

Yeni React yığımını həm `laravel/public/app/`, həm də `atterberg/app/` qovluğuna yerləşdir. Backend yenilənəndə `.env` və mövcud `APP_KEY` dəyərini saxla. Miqrasiyadan əvvəl bazanın ehtiyat nüsxəsini al. Lazım olduqda Composer quraşdırmasını, miqrasiyanı və `config:cache` əmrini PHP 8.4 ilə icra et.
