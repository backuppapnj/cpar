# STANDAR OPERASIONAL PROSEDUR (SOP)

# Aplikasi CPAR (Corrective Preventive Action Request)

## Pengadilan Agama Penajam Kelas II

---

**Nomor SOP:** SOP-IT-001/PA.PNJ/2025  
**Tanggal Berlaku:** 1 Januari 2026  
**Revisi:** 00  
**Halaman:** 1 dari 15

---

## DAFTAR ISI

1. [Tujuan](#1-tujuan)
2. [Ruang Lingkup](#2-ruang-lingkup)
3. [Definisi](#3-definisi)
4. [Referensi](#4-referensi)
5. [Penanggung Jawab](#5-penanggung-jawab)
6. [Prosedur](#6-prosedur)
7. [Flowchart](#7-flowchart)
8. [Ketentuan Peralihan](#8-ketentuan-peralihan)

---

## 1. TUJUAN

SOP ini bertujuan untuk:

1. Memberikan panduan penggunaan Aplikasi CPAR bagi seluruh pegawai PA Penajam
2. Memastikan proses pelaporan dan penanganan ketidaksesuaian berjalan sistematis
3. Menjamin akuntabilitas dan transparansi dalam proses perbaikan berkelanjutan
4. Mendukung pencapaian Zona Integritas (ZI) dan Wilayah Bebas Korupsi (WBK)

---

## 2. RUANG LINGKUP

SOP ini berlaku untuk:

- Seluruh pegawai Pengadilan Agama Penajam (ASN dan PPNPN)
- Seluruh unit kerja (Kepaniteraan dan Kesekretariatan)
- Seluruh jenis ketidaksesuaian yang teridentifikasi dalam pelaksanaan tugas

---

## 3. DEFINISI

| Istilah                 | Definisi                                                                          |
| ----------------------- | --------------------------------------------------------------------------------- |
| **CPAR**                | Corrective Preventive Action Request - Permintaan tindakan korektif dan preventif |
| **Ketidaksesuaian**     | Kondisi yang tidak sesuai dengan standar, SOP, atau peraturan yang berlaku        |
| **Tindakan Korektif**   | Tindakan untuk menghilangkan penyebab ketidaksesuaian yang terdeteksi             |
| **Tindakan Preventif**  | Tindakan untuk mencegah terulangnya ketidaksesuaian                               |
| **PIC**                 | Person In Charge - Penanggung jawab pelaksanaan tindakan perbaikan                |
| **Root Cause Analysis** | Analisis akar masalah untuk mengidentifikasi penyebab ketidaksesuaian             |
| **Verifikasi**          | Proses pemeriksaan efektivitas tindakan perbaikan                                 |

---

## 4. REFERENSI

1. Peraturan Presiden No. 95 Tahun 2018 tentang SPBE
2. **Perma Nomor 7 Tahun 2015** tentang Organisasi dan Tata Kerja Kepaniteraan dan Kesekretariatan Peradilan
3. Peraturan Mahkamah Agung tentang Reformasi Birokrasi
4. ISO 9001:2015 - Sistem Manajemen Mutu
5. Keputusan Ketua PA Penajam tentang Penerapan Aplikasi CPAR

---

## 5. PENANGGUNG JAWAB

> **Dasar:** Perma Nomor 7 Tahun 2015 tentang Organisasi dan Tata Kerja Kepaniteraan dan Kesekretariatan Peradilan

| Role                            | Jabatan (Perma 7/2015)                                                     | Tanggung Jawab                           |
| ------------------------------- | -------------------------------------------------------------------------- | ---------------------------------------- |
| **Pimpinan**                    | Ketua PA                                                                   | Approval final, monitoring strategis     |
| **Wakil Pimpinan**              | Wakil Ketua                                                                | Review CPAR strategis                    |
| **Verifikator Kepaniteraan**    | Panitera                                                                   | Verifikasi CPAR di Kepaniteraan          |
| **Verifikator Kesekretariatan** | Sekretaris                                                                 | Verifikasi CPAR di Kesekretariatan       |
| **Koordinator Kepaniteraan**    | Panmud Gugatan / Permohonan / Hukum                                        | Review awal, penugasan PIC               |
| **Koordinator Kesekretariatan** | Kasubbag Perencanaan TI & Pelaporan / Kepegawaian Ortala / Umum & Keuangan | Review awal, penugasan PIC               |
| **Pelapor**                     | PP, JSP, Pranata Peradilan, Staf, PPNPN                                    | Identifikasi & pelaporan ketidaksesuaian |
| **PIC**                         | Pegawai yang ditunjuk                                                      | Implementasi tindakan perbaikan          |
| **Admin Sistem**                | Kasubbag Perencanaan, TI & Pelaporan                                       | Pengelolaan sistem & user                |

**Keterangan:**

- **PP:** Panitera Pengganti
- **JSP:** Juru Sita / Juru Sita Pengganti

---

## 6. PROSEDUR

### 6.1 Login ke Sistem

**Pelaksana:** Semua pengguna

| No  | Langkah                                    | Keterangan                               |
| --- | ------------------------------------------ | ---------------------------------------- |
| 1   | Buka browser (Chrome/Firefox/Edge)         | -                                        |
| 2   | Akses URL: `https://cpar.pa-penajam.go.id` | Gunakan jaringan kantor                  |
| 3   | Masukkan NIP dan Password                  | Password default: NIP                    |
| 4   | Klik tombol **Login**                      | -                                        |
| 5   | Ganti password saat login pertama          | Min. 8 karakter, kombinasi huruf & angka |

> **Catatan:** Jika lupa password, hubungi Admin Sistem (Kasubag Kepeg, IT & Pelaporan)

---

### 6.2 Submit CPAR Baru

**Pelaksana:** Pelapor (Staf/PP/PPNPN)  
**Waktu:** Maksimal 1 hari kerja setelah temuan

| No  | Langkah                               | Keterangan                           |
| --- | ------------------------------------- | ------------------------------------ |
| 1   | Login ke sistem                       | Lihat SOP 6.1                        |
| 2   | Klik menu **"Buat CPAR Baru"**        | Pada sidebar kiri                    |
| 3   | Isi **Judul CPAR**                    | Singkat dan jelas, maks 100 karakter |
| 4   | Pilih **Kategori**                    | Pilih sesuai jenis ketidaksesuaian   |
| 5   | Pilih **Unit Kerja**                  | Unit kerja terkait temuan            |
| 6   | Pilih **Tingkat Urgensi**             | Low / Medium / High / Critical       |
| 7   | Isi **Deskripsi Ketidaksesuaian**     | Jelaskan apa, kapan, dimana, dampak  |
| 8   | Upload **Bukti Pendukung** (opsional) | Foto/dokumen, maks 5MB per file      |
| 9   | Klik **Submit**                       | Sistem akan generate nomor CPAR      |
| 10  | Catat nomor CPAR untuk monitoring     | Format: CPAR-YYYY-XXXX               |

**Kategori CPAR:**

- Administrasi Perkara
- Pelayanan Publik
- Keuangan
- Kepegawaian
- Infrastruktur/Aset
- IT/Sistem
- Lainnya

---

### 6.3 Review CPAR oleh Koordinator

**Pelaksana:** Panmud / Kasubag  
**Waktu:** Maksimal 2 hari kerja

| No  | Langkah                                  | Keterangan                     |
| --- | ---------------------------------------- | ------------------------------ |
| 1   | Terima notifikasi CPAR baru              | Via email/in-app               |
| 2   | Login ke sistem                          | Lihat SOP 6.1                  |
| 3   | Buka menu **"Daftar CPAR"**              | Filter status: Submitted       |
| 4   | Klik nomor CPAR untuk melihat detail     | -                              |
| 5   | Review kelengkapan informasi             | Pastikan deskripsi jelas       |
| 6   | Tentukan/ubah tingkat urgensi jika perlu | -                              |
| 7   | Assign **PIC** jika diperlukan           | Pilih dari dropdown            |
| 8   | Lakukan **Root Cause Analysis**          | Gunakan metode 5 Why           |
| 9   | Tulis **Rencana Tindakan Korektif**      | Langkah perbaikan konkret      |
| 10  | Tulis **Rencana Tindakan Preventif**     | Langkah pencegahan             |
| 11  | Tentukan **Target Waktu**                | Sesuai tingkat urgensi         |
| 12  | Klik **Approve** untuk diteruskan        | Atau **Return** dengan catatan |

**Target Waktu berdasarkan Urgensi:**
| Urgensi | Target Penyelesaian |
|---------|---------------------|
| Critical | 3 hari kerja |
| High | 7 hari kerja |
| Medium | 14 hari kerja |
| Low | 30 hari kerja |

---

### 6.4 Implementasi Tindakan Perbaikan

**Pelaksana:** PIC (Person In Charge)  
**Waktu:** Sesuai target yang ditetapkan

| No  | Langkah                                  | Keterangan                          |
| --- | ---------------------------------------- | ----------------------------------- |
| 1   | Terima notifikasi penugasan sebagai PIC  | Via email/in-app                    |
| 2   | Login ke sistem                          | Lihat SOP 6.1                       |
| 3   | Buka CPAR yang ditugaskan                | Menu Daftar CPAR → Filter: My Tasks |
| 4   | Pahami rencana tindakan yang ditetapkan  | -                                   |
| 5   | Laksanakan tindakan korektif             | -                                   |
| 6   | Laksanakan tindakan preventif            | -                                   |
| 7   | Update **Progress** secara berkala       | Minimal 1x per minggu               |
| 8   | Upload bukti pelaksanaan                 | Foto/dokumen pendukung              |
| 9   | Jika selesai, klik **Mark as Completed** | Sistem akan notify Verifikator      |

> **Catatan:** Jika target tidak dapat dipenuhi, ajukan perpanjangan waktu melalui komentar dengan alasan yang jelas.

---

### 6.5 Verifikasi oleh Panitera/Sekretaris

**Pelaksana:** Panitera / Sekretaris  
**Waktu:** Maksimal 3 hari kerja setelah PIC submit completion

| No  | Langkah                                 | Keterangan               |
| --- | --------------------------------------- | ------------------------ |
| 1   | Terima notifikasi CPAR perlu verifikasi | Via email/in-app         |
| 2   | Login ke sistem                         | Lihat SOP 6.1            |
| 3   | Buka CPAR yang akan diverifikasi        | Status: Verifying        |
| 4   | Review tindakan yang telah dilaksanakan | -                        |
| 5   | Cek bukti pelaksanaan                   | Pastikan sesuai rencana  |
| 6   | **Verifikasi lapangan** jika diperlukan | Cek kondisi langsung     |
| 7   | Evaluasi efektivitas perbaikan          | Apakah masalah teratasi? |
| 8   | Pilih tindakan:                         | -                        |
|     | a. **Approve** → Teruskan ke Pimpinan   | Jika efektif             |
|     | b. **Return** → Kembalikan ke PIC       | Jika belum efektif       |
| 9   | Tambahkan catatan verifikasi            | -                        |

---

### 6.6 Final Approval oleh Pimpinan

**Pelaksana:** Ketua PA / Wakil Ketua  
**Waktu:** Maksimal 2 hari kerja

| No  | Langkah                                    | Keterangan               |
| --- | ------------------------------------------ | ------------------------ |
| 1   | Terima notifikasi CPAR perlu approval      | Via email/in-app         |
| 2   | Login ke sistem                            | Lihat SOP 6.1            |
| 3   | Buka CPAR yang akan di-approve             | Status: Pending Approval |
| 4   | Review keseluruhan proses CPAR             | -                        |
| 5   | Pilih tindakan:                            | -                        |
|     | a. **Approve & Close** → CPAR selesai      | Jika setuju              |
|     | b. **Return** → Kembalikan untuk perbaikan | Jika ada catatan         |
| 6   | Tambahkan catatan jika diperlukan          | -                        |

---

### 6.7 Monitoring Dashboard

**Pelaksana:** Koordinator / Verifikator / Pimpinan  
**Waktu:** Berkala (harian/mingguan)

| No  | Langkah                          | Keterangan                       |
| --- | -------------------------------- | -------------------------------- |
| 1   | Login ke sistem                  | Lihat SOP 6.1                    |
| 2   | Buka menu **Dashboard**          | Halaman utama setelah login      |
| 3   | Lihat ringkasan statistik        | Total, Open, In Progress, Closed |
| 4   | Perhatikan **Aging Report**      | CPAR yang melewati deadline      |
| 5   | Tindak lanjuti CPAR yang overdue | Hubungi PIC terkait              |
| 6   | Lihat grafik tren                | Identifikasi pola masalah        |

---

### 6.8 Generate Laporan

**Pelaksana:** Admin / Pimpinan  
**Waktu:** Bulanan / Triwulanan / Tahunan

| No  | Langkah                              | Keterangan                   |
| --- | ------------------------------------ | ---------------------------- |
| 1   | Login ke sistem                      | Lihat SOP 6.1                |
| 2   | Buka menu **Laporan**                | -                            |
| 3   | Pilih periode laporan                | Tanggal mulai - selesai      |
| 4   | Pilih filter (opsional)              | Unit kerja, kategori, status |
| 5   | Klik **Generate Report**             | -                            |
| 6   | Pilih format: **PDF** atau **Excel** | -                            |
| 7   | Download laporan                     | -                            |
| 8   | Arsipkan sesuai ketentuan            | -                            |

---

## 7. FLOWCHART

```mermaid
flowchart TD
    A[Temuan Ketidaksesuaian] --> B[Pelapor Submit CPAR]
    B --> C{Review Koordinator}
    C -->|Approve| D[Root Cause Analysis]
    C -->|Return| B
    D --> E[Tentukan Tindakan & PIC]
    E --> F[PIC Implementasi]
    F --> G[Update Progress]
    G --> H{Selesai?}
    H -->|Belum| G
    H -->|Ya| I[Verifikasi Panitera/Sekretaris]
    I --> J{Efektif?}
    J -->|Tidak| F
    J -->|Ya| K[Final Approval Ketua]
    K --> L{Disetujui?}
    L -->|Tidak| I
    L -->|Ya| M[CPAR Closed]
    M --> N[Arsip & Evaluasi]
```

---

## 8. KETENTUAN PERALIHAN

### 8.1 Ketentuan Umum

1. SOP ini berlaku efektif sejak tanggal ditetapkan
2. Seluruh pegawai wajib mengikuti prosedur ini
3. Pelanggaran akan ditindaklanjuti sesuai ketentuan kepegawaian

### 8.2 Dukungan Teknis

- **Helpdesk:** Kasubag Kepegawaian, IT & Pelaporan
- **Email:** it@pa-penajam.go.id
- **Jam Layanan:** Senin-Jumat, 08.00-16.00 WITA

### 8.3 Revisi SOP

SOP ini akan dievaluasi dan direvisi secara berkala minimal 1 (satu) tahun sekali atau jika terdapat perubahan signifikan pada sistem.

---

## LAMPIRAN

### A. Format Nomor CPAR

```
CPAR-YYYY-XXXX
│    │    │
│    │    └── Nomor urut (0001-9999)
│    └─────── Tahun (4 digit)
└──────────── Prefix tetap
```

### B. Tingkat Urgensi

| Level        | Kriteria                                          | SLA     |
| ------------ | ------------------------------------------------- | ------- |
| **Critical** | Berdampak langsung pada pelayanan publik/reputasi | 3 hari  |
| **High**     | Berdampak pada kinerja unit/proses bisnis         | 7 hari  |
| **Medium**   | Berdampak terbatas, dapat ditoleransi sementara   | 14 hari |
| **Low**      | Dampak minimal, perbaikan administratif           | 30 hari |

### C. Kategori Ketidaksesuaian

1. **Administrasi Perkara** - Kesalahan input, keterlambatan minutasi
2. **Pelayanan Publik** - Keluhan layanan, antrian berlebih
3. **Keuangan** - Kesalahan pencatatan, keterlambatan realisasi
4. **Kepegawaian** - Absensi, keterlambatan proses kepegawaian
5. **Infrastruktur/Aset** - Kerusakan, pemeliharaan
6. **IT/Sistem** - Error sistem, gangguan jaringan
7. **Lainnya** - Ketidaksesuaian lain yang tidak tercakup

---

**Ditetapkan di:** Penajam  
**Pada Tanggal:** **\*\***\_\_\_\_**\*\***

**KETUA PENGADILAN AGAMA PENAJAM**

---

**[Nama Ketua PA]**  
**NIP. **\*\*\***\*\_\_\_\*\***\*\*\*\*\*\*

---

_Dokumen ini adalah bagian dari Sistem Manajemen Mutu Pengadilan Agama Penajam_
