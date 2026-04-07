# Course Management

Du an quan ly khoa hoc xay dung voi Laravel 12.

## Yeu cau moi truong

- PHP >= 8.2
- Composer
- Node.js >= 18 va npm
- MySQL (neu dung XAMPP thi bat Apache + MySQL)

## Cai dat va chay nhanh

Tu thu muc du an, chay lan luot:

```bash
composer install
copy .env.example .env
php artisan key:generate
npm install
```

Sau do mo file `.env` va cau hinh database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=course_db
DB_USERNAME=root
DB_PASSWORD=
```

Tao database `course_db` trong MySQL (phpMyAdmin hoac CLI), roi chay migration:

```bash
php artisan migrate
```

Chay ung dung:

```bash
composer run dev
```

Lenh tren se khoi dong dong thoi:

- Laravel app server
- Queue listener
- Log viewer
- Vite dev server

Mo trinh duyet tai: http://127.0.0.1:8000

## Cach chay tung phan (neu can)

Neu ban muon tu chay rieng tung process:

```bash
php artisan serve
npm run dev
php artisan queue:listen --tries=1 --timeout=0
```

## Build production

```bash
npm run build
```

## Chay test

```bash
php artisan test
```

## Loi thuong gap

1. Loi ket noi MySQL

- Kiem tra MySQL da bat trong XAMPP.
- Kiem tra dung ten DB, user, password trong `.env`.

2. Loi APP_KEY missing

- Chay lai: `php artisan key:generate`

3. Loi assets khong load

- Dam bao da chay `npm install` va `npm run dev` (hoac `composer run dev`).

## Ghi chu

- Route trang chu: `/`
- Cac module chinh: `courses`, `lessons`, `enrollments`
