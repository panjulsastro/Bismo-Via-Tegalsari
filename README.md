# Website Pendakian Gunung Bismo via Tegalsari
PHP 8.1+ dengan ekstensi PDO_SQLite. Jalankan dari folder ini:
`php -S 0.0.0.0:8080 -t .`
Buka http://localhost:8080

Login awal admin: `admin` / `GantiPassword!123` — segera ubah dari dashboard.
Database otomatis dibuat di `data/bismo.sqlite`.

Fitur: halaman publik, registrasi rombongan, daftar anggota, checklist perbekalan, kode registrasi, dashboard admin, status pendaftaran, berita/pengumuman, ekspor CSV UTF-8 yang dapat dibuka di Excel, dan rekap cetak yang dapat disimpan sebagai PDF melalui browser.

CATATAN SEBELUM ONLINE:
- CSV kompatibel Excel, bukan XLSX native. PDF menggunakan fitur Print > Save as PDF browser.
- Pastikan PHP punya PDO_SQLite. Jalankan `php -m` untuk memeriksa.
- Ganti foto hero, kontak, jadwal, tarif, kuota, aturan, dan informasi jalur dengan data resmi pengelola. Jangan menganggap data contoh sebagai ketentuan resmi.
- Sistem ini belum memproses pembayaran, persetujuan otomatis, kuota real-time, atau notifikasi WhatsApp.
- Sebelum menerima data publik: pasang HTTPS, backup otomatis, rate limit/CAPTCHA, kebijakan privasi, pembatasan akses folder data, audit keamanan, dan akun admin unik.
