# Koleksi Postman Klinik API

Koleksi `Klinik API Laravel - CRUD P10-P12` menguji login Sanctum, lalu request CRUD untuk Poli, Pegawai, dan Pasien. Urutannya sudah disusun agar ID dari request POST dipakai oleh GET detail, PUT, dan DELETE.

## Persiapan

1. Dari folder proyek Laravel, isi database contoh bila diperlukan:

   ```powershell
   php artisan migrate --seed
   ```

2. Jalankan API:

   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. Di Postman, pilih **Import** lalu impor `Klinik API.postman_collection.json`.
4. Jika alamat server berbeda, buka variabel koleksi `baseUrl` dan ganti nilainya. Default-nya `http://127.0.0.1:8000/api`.

## Menjalankan tes

- Pilih koleksi, lalu klik **Run**.
- Jalankan semua request secara berurutan. Request login pertama memakai contoh `budi@klinik.com` / `budi123` dari `DatabaseSeeder` dan otomatis menyimpan token.
- Request CRUD memakai token tersebut. Data uji dibuat dengan nilai NIP/email/nomor rekam medis yang berubah mengikuti timestamp.
- Request DELETE di tiap folder menghapus record yang dibuat oleh POST pada rangkaian itu. Jika rangkaian dihentikan sebelum DELETE, record uji yang sudah dibuat tetap ada.
- Request terakhir melakukan logout dan mencabut token.

Setiap request memiliki skrip **Post-response** yang memeriksa status HTTP dan isi respons. Hasilnya terlihat di tab **Test Results** atau hasil Collection Runner.
