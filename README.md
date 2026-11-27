# TP9DPBO2526C2

Aplikasi web **PHP Native + MySQL** dengan arsitektur **Model–View–Presenter (MVP)** untuk mengelola data rekrutmen karyawan.

### 📄 Janji

Saya Afzaal Zaidan Febryanto dengan NIM 2508692 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## 🚀 Fitur Utama

| Modul | Fitur |
|-------|-------|
| Kandidat | CRUD lengkap: Daftar, Tambah, Ubah (prefill), Hapus (konfirmasi) |
| Lowongan | CRUD lengkap: Daftar, Tambah, Ubah (prefill + dropdown status), Hapus (konfirmasi) |

Navigasi antar modul tersedia di halaman daftar masing-masing.

---

## 📂 Struktur Folder

```
TP9DPBO2526C2/
├── project/
│   ├── index.php                          ← Router utama
│   ├── models/
│   │   ├── DB.php                         ← Koneksi PDO
│   │   ├── Kandidat.php                   ← Entity Kandidat
│   │   ├── KontrakModel.php               ← Interface Model Kandidat
│   │   ├── TabelKandidat.php              ← Implementasi Model Kandidat
│   │   ├── Lowongan.php                   ← Entity Lowongan
│   │   ├── KontrakModelLowongan.php       ← Interface Model Lowongan
│   │   └── TabelLowongan.php              ← Implementasi Model Lowongan
│   ├── views/
│   │   ├── KontrakView.php                ← Interface View Kandidat
│   │   ├── ViewKandidat.php               ← Implementasi View Kandidat
│   │   ├── KontrakViewLowongan.php        ← Interface View Lowongan
│   │   └── ViewLowongan.php               ← Implementasi View Lowongan
│   ├── presenters/
│   │   ├── KontrakPresenter.php           ← Interface Presenter Kandidat
│   │   ├── PresenterKandidat.php          ← Implementasi Presenter Kandidat
│   │   ├── KontrakPresenterLowongan.php   ← Interface Presenter Lowongan
│   │   └── PresenterLowongan.php          ← Implementasi Presenter Lowongan
│   └── template/
│       ├── skin.html                      ← Template daftar Kandidat
│       ├── form.html                      ← Template form Kandidat
│       ├── skin_lowongan.html             ← Template daftar Lowongan
│       └── form_lowongan.html             ← Template form Lowongan
├── dokumentasi/                           ← Screenrecord (isi manual)
├── mvp_db.sql                             ← Export database (kandidat + lowongan)
└── README.md
```

---

## 🗄 Database

Database: **`mvp_kandidat_db`**

### Tabel `kandidat`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT, AUTO_INCREMENT, PK | ID unik kandidat |
| `nama` | VARCHAR(100) NOT NULL | Nama lengkap |
| `posisi` | VARCHAR(100) NOT NULL | Posisi yang dilamar |
| `domisili` | VARCHAR(100) NOT NULL | Kota domisili |
| `skorTes` | INT NOT NULL DEFAULT 0 | Skor tes (0–100) |
| `pengalamanTahun` | INT NOT NULL DEFAULT 0 | Pengalaman kerja (tahun) |

### Tabel `lowongan`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT, AUTO_INCREMENT, PK | ID unik lowongan |
| `judul` | VARCHAR(100) NOT NULL | Judul posisi |
| `departemen` | VARCHAR(100) NOT NULL | Departemen terkait |
| `lokasi` | VARCHAR(100) NOT NULL | Lokasi kerja |
| `kuota` | INT NOT NULL | Jumlah posisi tersedia |
| `tanggalTutup` | DATE NOT NULL | Batas akhir pendaftaran |
| `status` | ENUM('Dibuka','Ditutup') NOT NULL DEFAULT 'Dibuka' | Status lowongan |

---

## 🧩 Desain Program — Arsitektur MVP (Strict Passive View)

Setiap komponen memiliki tanggung jawab yang jelas, berkomunikasi melalui interface (kontrak).

### Tanggung Jawab Komponen

| Komponen | Tanggung Jawab |
|----------|----------------|
| **Model** | Akses data: query SELECT, INSERT, UPDATE, DELETE via prepared statement. Tidak ada HTML. |
| **View** | Membaca template HTML dan mengganti placeholder (`{{TOKEN}}`) dengan data siap tampil. Tidak ada `foreach`, `count()`, `require Model`, atau `new Entity`. |
| **Presenter** | Validasi input, business logic, hitung total, rakit baris `<tr>` HTML, kirim string ke View. Tidak ada SQL. |

### Daftar Class dan Interface

| File | Jenis | Peran |
|------|-------|-------|
| `KontrakModel` | Interface | Kontrak CRUD Kandidat |
| `TabelKandidat` | Class (implements KontrakModel) | Model Kandidat |
| `Kandidat` | Class | Entity Kandidat |
| `KontrakView` | Interface | Kontrak View Kandidat |
| `ViewKandidat` | Class (implements KontrakView) | View Kandidat |
| `KontrakPresenter` | Interface | Kontrak Presenter Kandidat |
| `PresenterKandidat` | Class (implements KontrakPresenter) | Presenter Kandidat |
| `KontrakModelLowongan` | Interface | Kontrak CRUD Lowongan |
| `TabelLowongan` | Class (implements KontrakModelLowongan) | Model Lowongan |
| `Lowongan` | Class | Entity Lowongan |
| `KontrakViewLowongan` | Interface | Kontrak View Lowongan |
| `ViewLowongan` | Class (implements KontrakViewLowongan) | View Lowongan |
| `KontrakPresenterLowongan` | Interface | Kontrak Presenter Lowongan |
| `PresenterLowongan` | Class (implements KontrakPresenterLowongan) | Presenter Lowongan |
| `DB` | Class | Koneksi PDO & helper query |

### Diagram Arsitektur

Diagram alur berikut berlaku untuk modul **Kandidat** maupun **Lowongan**.

```mermaid
flowchart LR
    U[Browser] <-->|request / halaman HTML| I[index.php]
    I <-->|panggil method / string HTML| P[Presenter]
    P <-->|minta atau ubah data / entity| M[Model]
    M <-->|SQL / hasil query| D[(MySQL)]
    P <-->|data siap tampil / string HTML| V[View]
    V -->|membaca| T[Template HTML]
```

---

## 🔄 Alur Program

### Modul Kandidat

1. **Read (Daftar)**
   - User membuka `index.php` → Router membuat `PresenterKandidat`
   - Presenter memanggil `Model->getAllKandidat()` → mendapat array objek `Kandidat`
   - Presenter menghitung total, merakit baris `<tr>` HTML via `buildRowHtml()`
   - Presenter memanggil `View->renderDaftar($rowsHtml, $total)` → View mengganti `{{TABLE_ROWS}}` dan `{{TOTAL_DATA}}` di template
   - Halaman HTML dikembalikan ke browser

2. **Create (Tambah)**
   - User klik "+ Tambah Kandidat" → GET `index.php?screen=add`
   - Presenter memanggil `View->renderForm("Tambah Kandidat Baru", "tambah", [])` → form kosong
   - User mengisi form dan submit POST → Router memvalidasi tipe bilangan bulat lalu memanggil `Presenter->tambahKandidat()`
   - Presenter memvalidasi (teks `nama`/`posisi`/`domisili` wajib diisi & maks 100 karakter, `skorTes` 0–100, `pengalamanTahun` 0–60)
   - Jika valid → `Model->addKandidat()` → INSERT ke database
   - Redirect ke `index.php` (PRG pattern)

3. **Update (Ubah)**
   - User klik "Edit" → GET `index.php?screen=edit&id=X`
   - Presenter memanggil `Model->getKandidatById(X)` → data di-prefill ke form
   - User submit → POST `action=ubah` → Router memeriksa `id` & angka → Presenter memvalidasi (batas yang sama seperti Create) → `Model->updateKandidat()`
   - Redirect ke `index.php`

4. **Delete (Hapus)**
   - User klik "Hapus" → konfirmasi JavaScript → POST `action=hapus` + `id`
   - Presenter memanggil `Model->deleteKandidat()` → DELETE dari database
   - Redirect ke `index.php`

### Modul Lowongan

Alur identik dengan Kandidat, menggunakan parameter `?modul=lowongan`:

1. **Read** — `index.php?modul=lowongan` → `PresenterLowongan->tampilkanLowongan()`
2. **Create** — `index.php?modul=lowongan&screen=add` → form → POST `action=tambah`
3. **Update** — `index.php?modul=lowongan&screen=edit&id=X` → form prefill (termasuk tanggal dan dropdown status) → POST `action=ubah`
4. **Delete** — POST `action=hapus` + `id` dengan konfirmasi

Validasi Lowongan: teks `judul`/`departemen`/`lokasi` wajib diisi & maks 100 karakter, `kuota` bilangan bulat 1–1000, `tanggalTutup` wajib diisi dengan format valid `Y-m-d`, dan `status` hanya `'Dibuka'` atau `'Ditutup'`.

---

## 🚀 Cara Menjalankan

1. **Import database**: buka phpMyAdmin, import file `mvp_db.sql` (akan membuat database `mvp_kandidat_db` beserta tabel `kandidat` dan `lowongan`).

2. **Letakkan folder**: salin folder `project/` ke `C:\xampp\htdocs\` (atau folder www Laragon).

3. **Jalankan web server**: nyalakan Apache & MySQL di XAMPP.

4. **Buka di browser**:
   - Kandidat: `http://localhost/project/index.php`
   - Lowongan: `http://localhost/project/index.php?modul=lowongan`

   Atau gunakan PHP built-in server:
   ```
   cd project
   php -S localhost:8000 -t .
   ```
   Lalu buka `http://localhost:8000/index.php`.

---

## 📸 Dokumentasi

Screenrecord demonstrasi program tersimpan di folder `dokumentasi/`:

- `dokumentasi/demo_kandidat.mp4` ← (isi manual)
- `dokumentasi/demo_lowongan.mp4` ← (isi manual)
