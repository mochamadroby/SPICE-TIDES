# Alur GitHub

Buat repository kosong `spice-tides` di GitHub, lalu dari folder project:

    git init
    git add .
    git status          # pastikan .env, vendor, node_modules TIDAK ikut
    git commit -m "SPICE TIDES: database, API, Blade, admin"
    git branch -M main
    git remote add origin https://github.com/USERNAME/spice-tides.git
    git push -u origin main

Untuk fitur baru:

    git switch -c fitur/nama-fitur
    git add . && git commit -m "Tambah ..."
    git push -u origin fitur/nama-fitur

Buka Pull Request, tunggu CI hijau, lalu merge.
