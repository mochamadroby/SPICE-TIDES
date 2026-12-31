# Tes API

## Postman
1. Import `spice-tides.postman_collection.json`.
2. Di tab **Variables**, isi `password` dengan password admin, lalu Save.
3. Jalankan `php artisan serve`, lalu klik **Run collection** (urutan 1–18). Semua tes harus hijau.

| No | Kasus | Harapan |
|---|---|---|
| 1 | Login admin | 200 + token |
| 2 | Daftar pulau | 200 + `meta` |
| 3 | Register kosong | 422 + `errors` |
| 4 | Tambah tanpa token | 401 |
| 5–8 | Create, Read, Update, Delete | 201, 200, 200, 200 |
| 9 | Baca data terhapus | 404 |
| 10 | Daftar rintangan dadu | 200 |
| 11 | Kirim pre-order tanpa login | 201, status `baru` |
| 12 | Pre-order kosong | 422 + `errors` |
| 13 | Daftar pre-order (admin) | 200 + `meta` |
| 14 | Ubah status pre-order | 200, status `diproses` |
| 15 | Simpan skor | 201, tercatat atas nama pemilik token |
| 16 | Papan peringkat | 200 |
| 17–18 | Hapus skor dan pre-order (admin) | 200 |

## curl (Git Bash atau Linux)

    B=http://127.0.0.1:8000/api/v1
    curl -s -H "Accept: application/json" $B/islands
    curl -s -X POST -H "Accept: application/json" $B/auth/register
    curl -s -X POST -H "Accept: application/json" -d email=admin@spicetides.test -d password='PASSWORD' $B/auth/login
    TOKEN=tempel_token_di_sini
    curl -s -X POST -H "Accept: application/json" -H "Authorization: Bearer $TOKEN" -d code=C-1 -d name=Tes -d ability=Coba $B/role-cards
