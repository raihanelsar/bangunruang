# BangunRuang

Aplikasi **BangunRuang** adalah sistem web untuk visualisasi dan perhitungan geometri ruang (misalnya bangun ruang 3D: kubus, balok, bola, dsb).  
Dikembangkan dengan Laravel + frontend modern (JS) untuk mendukung tampilan interaktif dan responsif.

---

## 🔧 Tech Stack

- **Backend / Framework:** Laravel (PHP)  
- **Frontend / Build:** JavaScript  
- **Database:** MySQL   
- **Tools:** Git, Composer, npm / Yarn  

---

## ✨ Fitur Utama

- Perhitungan luas / volume berbagai bangun ruang  
- Tampilan interaktif untuk membantu visualisasi (fitur frontend)  
- CRUD data bangun ruang (menambah, mengubah, menghapus)  
- Validasi input & error handling  
- (Tambahkan fitur-fitur lainnya sesuai proyekmu)  

---
## 🚀 Instalasi & Setup Lokal

Ikuti langkah-langkah ini untuk menjalankan proyek secara lokal:

```bash
# clone repo
git clone https://github.com/raihanelsar/bangunruang.git
cd bangunruang

# install composer dependencies
composer install

# install JS dependencies
npm install  # atau yarn install

# salin file .env
cp .env.example .env

# sesuaikan konfigurasi DB di .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

# generate app key
php artisan key:generate

# migrasi database & seeding (jika ada seed data)
php artisan migrate
php artisan db:seed

# build frontend (jika ada)
npm run dev  # atau npm run build / npm run prod

# jalankan server Laravel
php artisan serve

```
---
## 📸 Demo / Screenshot
<img width="1303" height="445" alt="image" src="https://github.com/user-attachments/assets/132e742a-2c39-4cad-b6da-29269cd49a60" />

<img width="1304" height="262" alt="image" src="https://github.com/user-attachments/assets/8e00031e-d5ba-47d7-8463-1f6bf561a899" />
