# Menu Service — Sistem Manajemen Layanan Makanan (IS-06-02)

**Pengembang:**
- **Nama:** Muhammad Hendri Adi Fardana
- **NIM:** `1204220127`
- **Mata Kuliah:** Integrasi Aplikasi Enterprise (IS-06-02) — S1 Sistem Informasi, Telkom University Surabaya

---

## Ringkasan & Highlight Layanan

**Menu Service** adalah layanan mandiri berbasis RESTful API dalam arsitektur *microservice* sistem manajemen layanan makanan yang berfungsi mengelola item menu restoran secara *real-time* serta terintegrasi dengan ekosistem layanan lainnya (seperti Order Service dan Hasura).

- **Manajemen Menu Real-Time:** Menyediakan operasi CRUD lengkap untuk menambah, melihat, mengubah, dan menghapus item menu restoran melalui RESTful API.
- **Arsitektur Terkontainerisasi:** Dijalankan dalam ekosistem Docker Compose (`menu-service` pada port `8082:8082`) bersama basis data PostgreSQL terpisah (`menu-db-1` pada port `5434:5432`, database `menuservice`).
- **Siap Integrasi:** Dirancang agar mudah dihubungkan dengan layanan pemesanan, promosi, maupun analitik data.

## Tautan Terkait

- **Repositori GitHub (Menu Service):** `https://github.com/hendrii1/menu-service`
- **Dokumentasi API (Postman):** `https://documenter.getpostman.com/view/35042464/2sB2qi7cVq#f0c1175c-93c4-4570-8605-4fe9e7c81231`

## Peran dalam Ekosistem Microservice

- **Layanan:** `menu-service` (`8082:8082`)
- **Basis Data:** PostgreSQL (`menu-db-1`, port `5434:5432`, database `menuservice`)
- **Layanan Terkait:** Terhubung dalam jaringan aplikasi bersama `user-service`, `payment-service`, `order-service`, `hasura`, dan `rabbitmq`

## Endpoint RESTful API

- `GET /menus` *(atau sesuai dokumentasi Postman)* — Mengambil daftar seluruh menu
- `POST /menus` — Menambahkan item menu baru
- `GET /menus/{id}` — Mengambil detail menu berdasarkan ID
- `PUT /menus/{id}` — Memperbarui data menu berdasarkan ID
- `DELETE /menus/{id}` — Menghapus item menu berdasarkan ID

## Menjalankan Layanan

1. Pastikan Docker dan Docker Compose aktif, serta basis data PostgreSQL untuk Menu Service (`menuservice`) sudah dikonfigurasi.
2. Jalankan kontainer layanan melalui Docker Compose dari direktori orkestrasi proyek:
   ```bash
   docker compose up -d
   ```
3. Uji *endpoint* Menu Service menggunakan Postman atau klien HTTP sesuai dokumentasi API yang tersedia.