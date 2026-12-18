SISTEM INFORMASI MANAJEMEN PENYEWAAN PERALATAN ACARA
Teknologi: HTML, CSS, PHP Native, penyimpanan file JSON (tanpa MySQL/database).

CARA MENJALANKAN:
1. Ekstrak folder penyewaan_peralatan_acara ke C:\xampp\htdocs\
2. Buka XAMPP Control Panel, lalu klik Start pada Apache.
   MySQL tidak perlu dijalankan.
3. Buka browser dan akses http://localhost/penyewaan_peralatan_acara/
4. Login menggunakan:
   Username: admin
   Password: admin123
5. Tambahkan data pelanggan, lalu buat transaksi penyewaan.

PENYIMPANAN:
- data/peralatan.json
- data/pelanggan.json
- data/transaksi.json
Data disimpan sebagai file JSON. Pastikan folder data dapat ditulis oleh PHP.
Jangan menghapus file JSON saat aplikasi sedang digunakan.

CATATAN:
- Harga dihitung per unit per hari.
- Status pembayaran dapat dipilih Lunas atau Belum Lunas saat transaksi dibuat.
- Pengembalian dapat dikonfirmasi dari menu Pengembalian.
- Aplikasi contoh ini ditujukan untuk penggunaan lokal/pembelajaran.
- Sebelum dipasang di server publik, ganti kredensial login, tambahkan proteksi CSRF,
  validasi yang lebih ketat, pembatasan akses folder data, dan HTTPS.
