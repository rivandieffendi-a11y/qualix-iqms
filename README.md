# IQMS UMKM — Integrated Quality Management System (ISO 9001)

Sistem Manajemen Mutu Terintegrasi berbasis **Laravel 11** dengan arsitektur **Multi-Tenant Isolasi Data per UMKM** (`ApplyUmkmScope`).

## Fitur Utama
1. **Onboarding & Isolasi Multi-Tenant UMKM**: Registrasi mandiri Pemilik UMKM (`ow`), pengaturan profil & batas toleransi defect rate (`Incoming`, `In-Process`, `Final`), manajemen produk/SKU, dan manajemen tim (`QC`, `Supervisor`, `Manajer Mutu`).
2. **Inspeksi Mutu Digital**: Pencatatan inspeksi per lot/batch dengan evaluasi otomatis lulus/gagal terhadap ambang toleransi UMKM.
3. **NCR (Non-Conformance Report) & CAPA 5-Why**: Pencatatan ketidaksesuaian produk beserta foto bukti, analisis akar masalah 5-Why, tindakan korektif & preventif, serta verifikasi penutupan.
4. **Pengendalian Dokumen Mutu**: Unggah SOP, Instruksi Kerja, dan Formulir (PDF/DOCX), manajemen revisi otomatis, persetujuan Manajer Mutu, dan **tombol Unduh terkendali** (`dokumen.download`).
5. **Audit Internal (ISO 9001 Klausul 9.2)**: Penjadwalan dan pelaksanaan audit internal dengan checklist (`Sesuai`, `Observasi`, `Ketidaksesuaian`), cetak berita acara audit, serta tindak lanjut temuan audit langsung menjadi NCR.
6. **Laporan KPI Mutu & COPQ + Ekspor CSV/Excel**: Perhitungan otomatis *Defect Rate*, *First Time Through (FTT)*, *Cost of Poor Quality (COPQ)*, grafik tren, diagram Pareto cacat, cetak PDF, dan **ekspor laporan ke CSV/Excel** (`laporan.export`).

## Cara Instalasi & Menjalankan
1. Ekstrak folder ini ke direktori web server Anda (mis. `C:\laragon\www\IQMS` atau `C:\xampp\htdocs\IQMS`).
2. Pastikan database MySQL `iqms_db` sudah dibuat (sesuaikan `.env` jika perlu).
3. Jalankan migrasi, seeder data contoh, dan verifikasi isolasi data:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan iqms:cek
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000` di browser.

## Akun Uji Coba (Password semua akun: `Pass1234`)
- **Admin Platform**: `admin@iqms.test`
- **UMKM 1 — Konveksi Jaya Abadi**:
  - Pemilik UMKM: `owner1@iqms.test`
  - Manajer Mutu: `mm1@iqms.test`
  - Supervisor: `sv1@iqms.test`
  - QC Inspector: `qc1@iqms.test`
- **UMKM 2 — Batik Sekar Melati** (untuk uji pemisahan data antar-UMKM):
  - Pemilik UMKM: `owner2@iqms.test`
  - Manajer Mutu: `mm2@iqms.test`
  - QC Inspector: `qc2@iqms.test`
