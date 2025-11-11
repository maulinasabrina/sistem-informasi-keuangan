# 🧾 SIK Kemasan

Sistem manajemen **penjualan, pembelian, dan stok bahan baku** berbasis **Laravel** dengan autentikasi dan role-based access.

---

## 🚀 Fitur Utama

- Login & Logout dengan role: **admin**, **manajer**, **penjualan**, **pembelian**  
- CRUD untuk **Penjualan**, **Pembelian**, dan **Bahan Baku**  
- Dashboard berisi **total penjualan**, **stok rendah**, dan **jatuh tempo terdekat**  
- **Update stok otomatis** saat ada transaksi jual/beli  

---

## 🧭 Alur Pengguna

1. **Login** → `/login`  
2. **Dashboard** → menampilkan ringkasan data & notifikasi stok  
3. **Penjualan** → tambah/edit/hapus penjualan _(stok berkurang)_  
4. **Pembelian** → tambah/edit/hapus pembelian _(stok bertambah)_  
5. **Bahan Baku** → kelola data & stok bahan  

---

## 💼 Alur Bisnis

- **Penjualan** → mengurangi stok & menambah pendapatan  
- **Pembelian** → menambah stok bahan  
- **Manajer/Admin** → memantau performa lewat dashboard  
- Sistem menampilkan **peringatan stok rendah (< 100)**  

---

## ⚙️ Cara Menjalankan

```bash
git clone https://github.com/yourusername/sik_kemasan.git
cd sik_kemasan
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
