## TEST PT SMS DIMAS PURBO CHOIRUL MUSTAQIM

## 🚀 Requirements

Pastikan environment sudah terinstall:

* PHP >= 8.1
* Composer
* MySQL / MariaDB
* Laravel 12
* Postman (opsional untuk testing)

---

## 📦 Installation

1. Clone repository

```bash
git clone https://github.com/dms-pcm/dimaspurbochoirulm_tes_online_PTSMS.git
cd dimaspurbochoirulm_tes_online_PTSMS
```

2. Install dependency

```bash
composer install
```

3. Copy file environment

```bash
cp .env.example .env
```

4. Generate key

```bash
php artisan key:generate
```

---

## ⚙️ Configuration

Edit file `.env` dan sesuaikan database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_ptsms
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🗄️ Migration & Stored Procedure

Jalankan migration:

```bash
php artisan migrate --seed
```

Migration akan otomatis:

* Membuat tabel (`products`, `purchases`, `purchase_items`)
* Membuat stored procedure:

  * `sp_report_purchases`

Jika ingin reset database:

```bash
php artisan migrate:fresh --seed
```

---

## ▶️ Running Project

Jalankan server:

```bash
php artisan serve
```

Akses API di:

```
http://localhost:8000
```

---

## 🧪 Testing (Postman)

### Headers

```
Content-Type: application/json
Accept: application/json
```
