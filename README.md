HEAD
# E-Commerce
Website E-Commerce using Laravel 11

## Konfigurasi checkout, ongkir, dan pembayaran

Checkout memakai dropdown provinsi → kabupaten/kota → kecamatan → kelurahan/desa dari Wilayah.id. Layanan mencocokkan wilayah terpilih ke ID tujuan RajaOngkir secara otomatis untuk menghitung ongkir, lalu pembayaran diselesaikan melalui Midtrans Snap. Simpan nilai rahasia hanya di `.env` lokal; jangan commit file `.env` atau menaruh key di frontend.

1. Daftar/login ke dashboard RajaOngkir Komerce, buka **Developer → Settings → API Key**, lalu salin API key **Shipping Cost**.
2. Cari alamat toko melalui endpoint pencarian tujuan RajaOngkir (misalnya `GET https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search=nama-kota&limit=10`, dengan header `key`). Gunakan `id` lokasi toko sebagai `RAJAONGKIR_ORIGIN_ID`. Lokasi pelanggan dipilih dari dropdown Wilayah.id dan dicocokkan oleh server.
3. Daftar/login ke [Midtrans MAP](https://dashboard.midtrans.com/), buka **Settings → Access Keys**, dan siapkan Server Key dengan izin **Snap Checkout: Write** serta **Core API: Read**. Izin Core API Read dipakai untuk mengecek ulang status pembayaran ketika pelanggan kembali dari halaman Midtrans. Salin juga **Client Key** dan **Signature Secret Key** pada tab Payment. Mulai dengan kredensial Sandbox.
4. Atur Payment Notification URL Midtrans ke `https://domain-toko.example/payment/midtrans/notification`. Server harus dapat diakses Midtrans melalui HTTPS. Simpan Signature Secret Key jika dashboard akun menampilkannya.
5. Isi konfigurasi di bawah pada `.env`, kemudian jalankan `php artisan config:clear` dan `php artisan migrate`.

```dotenv
RAJAONGKIR_API_KEY=key_shipping_cost_anda
RAJAONGKIR_ORIGIN_ID=12345
RAJAONGKIR_BASE_URL=https://rajaongkir.komerce.id/api/v1
MIDTRANS_SERVER_KEY=SB-Mid-server-anda
MIDTRANS_CLIENT_KEY=SB-Mid-client-anda
MIDTRANS_SIGNATURE_KEY=secret_signature_anda
MIDTRANS_PRODUCTION=false
```

Setelah akun Midtrans disetujui untuk transaksi langsung, ganti key dengan kredensial Production dan `MIDTRANS_PRODUCTION=true`. Jangan pernah membagikan atau memasukkan Server Key, Signature Secret Key, maupun RajaOngkir API Key ke kode browser atau repositori publik.
