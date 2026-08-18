# MyZoo Marketplace - O'rnatish Qo'llanmasi

## 📋 Talablar

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+ (optional, frontend uchun)

## 🚀 Boshlash

### 1. Repository ni clone qilish

```bash
git clone https://github.com/broraxmonovv/myzoo.git
cd myzoo
```

### 2. Laravel o'rnatish

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Database o'rnatish

```bash
# .env faylida DB_DATABASE=myzoo qilib o'zgartiring
mkdir -p storage/logs
php artisan migrate
php artisan db:seed
```

### 4. Storage linkini yaratish

```bash
php artisan storage:link
```

### 5. Eskiz.uz va Payme ma'lumotlarini o'rnatish

`.env` faylida:
```
ESKIZ_EMAIL=your_email@example.com
ESKIZ_PASSWORD=your_password

PAYME_MERCHANT_ID=your_merchant_id
PAYME_SERVICE_PASSWORD=your_password
```

### 6. Serverni ishga tushirish

```bash
php artisan serve
```

Browser'da: `http://localhost:8000`

## 🧪 Testing

```bash
php artisan test
```

## 📁 Muhim Kataloglar

- `/app` - Aplikatsiya kodi
- `/database` - Migratsiyalar va seeds
- `/resources` - Views, CSS
- `/routes` - Route fayllar
- `/storage` - Yuklab olingan rasimlar
- `/public` - Public fayllar

## 🐛 Muammolarni hal qilish

### Storage papkasi ruxsati yo'q
```bash
chmod -R 775 storage bootstrap/cache
```

### Cache tozalash
```bash
php artisan cache:clear
php artisan config:clear
```

### Compose komandasi
```bash
composer dump-autoload
```
