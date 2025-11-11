🧾 SIK Kemasan

Sistem manajemen penjualan, pembelian, dan stok bahan baku berbasis Laravel dengan autentikasi dan role-based access.

🚀 Fitur Utama

1. Login & Logout dengan role: admin, manajer, penjualan, pembelian
2. CRUD untuk Penjualan, Pembelian, dan Bahan Baku
3. Dashboard dengan total penjualan, stok rendah, dan jatuh tempo terdekat
4. Update stok otomatis saat ada transaksi jual/beli

🧭 Alur Pengguna
Login → /login
Dashboard → ringkasan data dan notifikasi stok
Penjualan → tambah/edit/hapus penjualan (stok berkurang)
Pembelian → tambah/edit/hapus pembelian (stok bertambah)
Bahan Baku → kelola data dan stok bahan

💼 Alur Bisnis
Penjualan mengurangi stok dan menambah pendapatan
Pembelian menambah stok bahan
Manajer/Admin memantau performa lewat dashboar
Sistem menampilkan peringatan stok rendah (<100)

⚙️ Cara Menjalankan
git clone https://github.com/yourusername/sik_kemasan.git
cd sik_kemasan
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

Buka di browser: http://localhost:8000/login

🧩 Model Utama
Penjualan :	Data transaksi penjualan
Pembelian : Data transaksi pembelian
Bahan : Data bahan baku dan stok
User : Data pengguna & role