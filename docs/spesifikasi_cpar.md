# DOKUMEN SPESIFIKASI TEKNIS

# Aplikasi CPAR (Corrective Preventive Action Request)

## Pengadilan Agama Penajam Kelas II

---

**Versi Dokumen:** 1.0  
**Tanggal:** 31 Desember 2024  
**Status:** Draft untuk Presentasi

---

## DAFTAR ISI

1. [Pendahuluan](#1-pendahuluan)
2. [Deskripsi Sistem](#2-deskripsi-sistem)
3. [Struktur Organisasi & Role Pengguna](#3-struktur-organisasi--role-pengguna)
4. [Fitur Aplikasi](#4-fitur-aplikasi)
5. [Arsitektur Sistem](#5-arsitektur-sistem)
6. [Alur Proses Bisnis](#6-alur-proses-bisnis)
7. [Diagram Use Case](#7-diagram-use-case)
8. [Spesifikasi Teknis](#8-spesifikasi-teknis)
9. [Keamanan & Kepatuhan SPBE](#9-keamanan--kepatuhan-spbe)
10. [Rencana Implementasi](#10-rencana-implementasi)

---

## 1. PENDAHULUAN

### 1.1 Latar Belakang

Pengadilan Agama Penajam sebagai lembaga peradilan yang berada di bawah Mahkamah Agung RI dituntut untuk terus meningkatkan kualitas layanan dan tata kelola organisasi. Dalam rangka mewujudkan Reformasi Birokrasi dan mendukung Sistem Pemerintahan Berbasis Elektronik (SPBE), diperlukan suatu sistem yang dapat mengelola proses perbaikan berkelanjutan (_continuous improvement_) secara sistematis.

Aplikasi **CPAR (Corrective Preventive Action Request)** dirancang untuk mengelola:

- Identifikasi dan pelaporan ketidaksesuaian
- Analisis akar masalah
- Tindakan korektif dan preventif
- Monitoring dan evaluasi efektivitas perbaikan

### 1.2 Tujuan

1. Menyediakan sistem terpadu untuk pengelolaan ketidaksesuaian dan perbaikan
2. Meningkatkan transparansi dan akuntabilitas proses perbaikan
3. Memudahkan monitoring dan evaluasi kinerja unit kerja
4. Mendukung pencapaian target Zona Integritas (ZI) dan Wilayah Bebas Korupsi (WBK)
5. Menyediakan data untuk pengambilan keputusan berbasis bukti

### 1.3 Ruang Lingkup

Aplikasi CPAR ini mencakup seluruh unit kerja internal Pengadilan Agama Penajam sesuai **Perma 7/2015**:

- **Kepaniteraan:**
  - Panitera Muda Gugatan
  - Panitera Muda Permohonan
  - Panitera Muda Hukum
  - Kelompok Jabatan Fungsional (PP, JSP, Pranata Peradilan)
- **Kesekretariatan:**
  - Subbagian Perencanaan, Teknologi Informasi, dan Pelaporan
  - Subbagian Kepegawaian, Organisasi, dan Tata Laksana
  - Subbagian Umum dan Keuangan
  - Kelompok Jabatan Fungsional (Arsiparis, Pustakawan, Pranata Komputer, Bendahara)

---

## 2. DESKRIPSI SISTEM

### 2.1 Gambaran Umum

```
┌─────────────────────────────────────────────────────────────────┐
│                    APLIKASI CPAR PA PENAJAM                     │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐        │
│  │Dashboard │  │ Manajemen│  │ Workflow │  │ Laporan  │        │
│  │   &      │  │   CPAR   │  │ Approval │  │    &     │        │
│  │Monitoring│  │          │  │          │  │Reporting │        │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘        │
│                                                                 │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐        │
│  │  Master  │  │ Manajemen│  │ Notifi-  │  │  Audit   │        │
│  │   Data   │  │  User    │  │  kasi    │  │  Trail   │        │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘        │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

### 2.2 Karakteristik Sistem

| Aspek             | Deskripsi                       |
| ----------------- | ------------------------------- |
| **Platform**      | Web-based Application           |
| **Akses**         | Browser (Chrome, Firefox, Edge) |
| **Responsif**     | Desktop & Mobile Friendly       |
| **Bahasa**        | Bahasa Indonesia                |
| **Basis Standar** | SPBE, ISO 9001:2015             |

---

## 3. STRUKTUR ORGANISASI & ROLE PENGGUNA

> [!NOTE]
> Struktur organisasi berdasarkan **Perma Nomor 7 Tahun 2015** tentang Organisasi dan Tata Kerja Kepaniteraan dan Kesekretariatan Peradilan

### 3.1 Struktur Organisasi PA Kelas II (Perma 7/2015)

```
                              ┌─────────────────────┐
                              │      KETUA PA       │
                              │   (Approval Final)  │
                              └──────────┬──────────┘
                                         │
                              ┌──────────┴──────────┐
                              │    WAKIL KETUA      │
                              │  (Review Strategis) │
                              └──────────┬──────────┘
                                         │
             ┌───────────────────────────┴───────────────────────────┐
             │                                                       │
┌────────────┴────────────┐                           ┌──────────────┴──────────────┐
│       PANITERA          │                           │         SEKRETARIS          │
│     (Kepaniteraan)      │                           │      (Kesekretariatan)      │
└────────────┬────────────┘                           └──────────────┬──────────────┘
             │                                                       │
   ┌─────────┼─────────┐                    ┌────────────────────────┼────────────────────────┐
   │         │         │                    │                        │                        │
┌──┴──┐   ┌──┴──┐   ┌──┴──┐          ┌──────┴──────┐          ┌──────┴──────┐          ┌──────┴──────┐
│Panmud│  │Panmud│  │Panmud│         │  Subbag     │          │  Subbag     │          │  Subbag     │
│Gugatan│ │Permoh│  │Hukum │         │ Perencanaan,│          │ Kepegawaian,│          │   Umum &    │
│      │  │     │   │      │         │   TI &      │          │ Organisasi &│          │  Keuangan   │
│      │  │     │   │      │         │ Pelaporan   │          │ Tata Laksana│          │             │
└──┬───┘  └──┬──┘   └──┬───┘         └──────┬──────┘          └──────┬──────┘          └──────┬──────┘
   │         │         │                    │                        │                        │
┌──┴──┐   ┌──┴──┐   ┌──┴──┐          ┌──────┴──────┐          ┌──────┴──────┐          ┌──────┴──────┐
│ PP  │   │ PP  │   │ PP  │          │  Pranata    │          │   Staf      │          │  Bendahara  │
│ JSP │   │ JSP │   │ JSP │          │  Komputer   │          │             │          │   Staf      │
└─────┘   └─────┘   └─────┘          │  Arsiparis  │          │             │          │             │
                                     └─────────────┘          └─────────────┘          └─────────────┘
```

**Keterangan:**

- **PP:** Panitera Pengganti
- **JSP:** Juru Sita / Juru Sita Pengganti

### 3.2 Jabatan Fungsional (Perma 7/2015)

| Unit                | Jabatan Fungsional                                                    |
| ------------------- | --------------------------------------------------------------------- |
| **Kepaniteraan**    | Panitera Pengganti, Juru Sita, Juru Sita Pengganti, Pranata Peradilan |
| **Kesekretariatan** | Arsiparis, Pustakawan, Pranata Komputer, Bendahara                    |

### 3.3 Matriks Role & Hak Akses

| No  | Role                            | Jabatan (Perma 7/2015)                                                     | Hak Akses                               |
| --- | ------------------------------- | -------------------------------------------------------------------------- | --------------------------------------- |
| 1   | **Super Admin**                 | Kasubbag Perencanaan, TI & Pelaporan                                       | Kelola sistem, user, master data        |
| 2   | **Pimpinan**                    | Ketua PA                                                                   | Approval final, dashboard eksekutif     |
| 3   | **Wakil Pimpinan**              | Wakil Ketua                                                                | Review strategis, monitoring global     |
| 4   | **Verifikator Kepaniteraan**    | Panitera                                                                   | Verifikasi CPAR kepaniteraan            |
| 5   | **Verifikator Kesekretariatan** | Sekretaris                                                                 | Verifikasi CPAR kesekretariatan         |
| 6   | **Koordinator Kepaniteraan**    | Panmud Gugatan / Permohonan / Hukum                                        | Review awal, assign PIC kepaniteraan    |
| 7   | **Koordinator Kesekretariatan** | Kasubbag Perencanaan TI & Pelaporan / Kepegawaian Ortala / Umum & Keuangan | Review awal, assign PIC kesekretariatan |
| 8   | **Pelapor/PIC**                 | PP, JSP, Pranata Peradilan, Staf, PPNPN                                    | Submit CPAR, implementasi               |

---

## 4. FITUR APLIKASI

### 4.1 Fitur Inti (Core Features)

#### 4.1.1 Manajemen Laporan Ketidaksesuaian

| Fitur           | Deskripsi                                                   |
| --------------- | ----------------------------------------------------------- |
| Input CPAR      | Form input temuan ketidaksesuaian                           |
| Kategorisasi    | Pilih kategori: Administrasi, Pelayanan, Infrastruktur, dll |
| Upload Bukti    | Lampirkan foto/dokumen pendukung                            |
| Tingkat Urgensi | Tentukan level: Low, Medium, High, Critical                 |

#### 4.1.2 Workflow Persetujuan Berjenjang

| Level   | Approval Path         | Keterangan            |
| ------- | --------------------- | --------------------- |
| Level 1 | Staf → Panmud/Kasubag | CPAR ringan           |
| Level 2 | + Panitera/Sekretaris | CPAR sedang           |
| Level 3 | + Wakil Ketua         | CPAR berdampak luas   |
| Level 4 | + Ketua               | CPAR kritis/strategis |

#### 4.1.3 Root Cause Analysis

- Template **5 Why Analysis**
- Template **Fishbone/Ishikawa Diagram**
- Dokumentasi investigasi
- Identifikasi faktor penyebab

#### 4.1.4 Tindakan Korektif & Preventif

| Komponen               | Deskripsi                   |
| ---------------------- | --------------------------- |
| Rencana Tindakan       | Deskripsi langkah perbaikan |
| PIC (Person In Charge) | Penunjukan penanggung jawab |
| Target Waktu           | Deadline penyelesaian       |
| Progress Tracking      | Monitoring implementasi     |

#### 4.1.5 Verifikasi Efektivitas

- Checklist verifikasi tindakan
- Evaluasi hasil perbaikan
- Re-open jika tidak efektif
- Close-out resmi dengan approval

#### 4.1.6 Dashboard & Monitoring

| Widget        | Fungsi                           |
| ------------- | -------------------------------- |
| Summary Cards | Total, Open, In Progress, Closed |
| Trend Chart   | Grafik tren CPAR bulanan         |
| Pie Chart     | Distribusi per kategori          |
| Aging Report  | CPAR yang melewati deadline      |
| Recent CPAR   | Daftar CPAR terbaru              |

#### 4.1.7 Reporting & Dokumentasi

- Cetak laporan CPAR individual
- Rekap bulanan/triwulan/tahunan
- Export ke Excel/PDF
- Form CPAR standar

### 4.2 Fitur Pendukung (Supporting Features)

| No  | Fitur                   | Deskripsi                        |
| --- | ----------------------- | -------------------------------- |
| 1   | **User Management**     | Kelola akun, role, dan hak akses |
| 2   | **Master Data**         | Kelola kategori, unit kerja, SLA |
| 3   | **Notifikasi**          | In-app, email, reminder deadline |
| 4   | **Audit Trail**         | Log aktivitas sistem             |
| 5   | **Search & Filter**     | Pencarian dan filter data        |
| 6   | **Document Management** | Upload, versioning, preview      |
| 7   | **Backup & Recovery**   | Keamanan data                    |

---

## 5. ARSITEKTUR SISTEM

### 5.1 Arsitektur Aplikasi

```
┌─────────────────────────────────────────────────────────────────┐
│                        PRESENTATION LAYER                        │
│  ┌───────────────┐  ┌───────────────┐  ┌───────────────┐        │
│  │   Web Browser │  │   Mobile      │  │   Admin       │        │
│  │   (Client)    │  │   Browser     │  │   Panel       │        │
│  └───────────────┘  └───────────────┘  └───────────────┘        │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        APPLICATION LAYER                         │
│  ┌───────────────┐  ┌───────────────┐  ┌───────────────┐        │
│  │   API Gateway │  │  Auth Service │  │  Notification │        │
│  └───────────────┘  └───────────────┘  │    Service    │        │
│                                        └───────────────┘        │
│  ┌───────────────┐  ┌───────────────┐  ┌───────────────┐        │
│  │  CPAR Service │  │Report Service │  │  File Service │        │
│  └───────────────┘  └───────────────┘  └───────────────┘        │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                          DATA LAYER                              │
│  ┌───────────────┐  ┌───────────────┐  ┌───────────────┐        │
│  │   PostgreSQL  │  │ File Storage  │  │    Redis      │        │
│  │   Database    │  │   (MinIO)     │  │    Cache      │        │
│  └───────────────┘  └───────────────┘  └───────────────┘        │
└─────────────────────────────────────────────────────────────────┘
```

### 5.2 Tech Stack Rekomendasi

| Layer            | Teknologi           | Keterangan         |
| ---------------- | ------------------- | ------------------ |
| **Frontend**     | React.js / Next.js  | Modern, responsif  |
| **Backend**      | Node.js / Express   | Scalable, REST API |
| **Database**     | PostgreSQL          | Relational, robust |
| **Cache**        | Redis               | Session, caching   |
| **File Storage** | MinIO / S3          | Document storage   |
| **Hosting**      | Docker / Kubernetes | Containerized      |

---

## 6. ALUR PROSES BISNIS

### 6.1 Alur Utama CPAR

```
┌──────────────────────────────────────────────────────────────────────────┐
│                           ALUR PROSES CPAR                               │
└──────────────────────────────────────────────────────────────────────────┘

┌─────────┐    ┌─────────┐    ┌─────────┐    ┌─────────┐    ┌─────────┐
│   1.    │    │   2.    │    │   3.    │    │   4.    │    │   5.    │
│ IDENTI- │ →  │ PELAPOR-│ →  │ REVIEW  │ →  │INVESTI- │ →  │TINDAKAN │
│  FIKASI │    │   AN    │    │  AWAL   │    │  GASI   │    │PERBAIKAN│
└─────────┘    └─────────┘    └─────────┘    └─────────┘    └─────────┘
     │              │              │              │              │
  Temuan         Submit        Koordinator    Root Cause     Implementasi
  Masalah        CPAR          Review       Analysis       Korektif
                                                            Preventif
                                                                │
                                                                ▼
┌─────────┐    ┌─────────┐    ┌─────────┐    ┌─────────┐    ┌─────────┐
│   10.   │    │   9.    │    │   8.    │    │   7.    │    │   6.    │
│ CLOSE-  │ ←  │  FINAL  │ ←  │VERIFI-  │ ←  │APPROVAL │ ←  │MONITORING│
│   OUT   │    │ APPROVAL│    │  KASI   │    │BERJENJANG│   │ PROGRESS │
└─────────┘    └─────────┘    └─────────┘    └─────────┘    └─────────┘
     │              │              │              │              │
   Arsip         Ketua        Cek Efektif    Panitera/       Tracking
   CPAR          Approve      Perbaikan     Sekretaris      Deadline
```

### 6.2 Alur per Role

#### **Alur Pelapor (Staf)**

1. Login ke sistem
2. Identifikasi ketidaksesuaian
3. Submit CPAR dengan bukti pendukung
4. Monitor status CPAR
5. Implementasi tindakan perbaikan (jika ditunjuk sebagai PIC)
6. Update progress

#### **Alur Koordinator (Panmud/Kasubag)**

1. Terima notifikasi CPAR baru
2. Review kelengkapan dan validitas
3. Tentukan tingkat urgensi
4. Assign PIC jika diperlukan
5. Approve/Return dengan catatan
6. Monitor progress unit

#### **Alur Verifikator (Panitera/Sekretaris)**

1. Review CPAR yang sudah diapprove koordinator
2. Validasi analisis akar masalah
3. Approve rencana tindakan
4. Verifikasi efektivitas perbaikan
5. Eskalasi ke pimpinan jika perlu

#### **Alur Pimpinan (Ketua/Wakil Ketua)**

1. Review CPAR strategis/kritis
2. Final approval
3. Monitor dashboard eksekutif
4. Review laporan berkala

---

## 7. DIAGRAM USE CASE

### 7.1 Use Case Diagram Utama

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#1e3a5f'}}}%%
flowchart TB
    subgraph Actors
        A1[👤 Staf/Pelapor]
        A2[👤 Koordinator]
        A3[👤 Verifikator]
        A4[👤 Pimpinan]
        A5[👤 Admin]
    end

    subgraph UC_CPAR [Use Case - Manajemen CPAR]
        UC1((Submit CPAR))
        UC2((View CPAR List))
        UC3((View CPAR Detail))
        UC4((Update Progress))
        UC5((Root Cause Analysis))
        UC6((Review & Approve))
        UC7((Verify Effectiveness))
        UC8((Close CPAR))
    end

    subgraph UC_Report [Use Case - Reporting]
        UC9((View Dashboard))
        UC10((Generate Report))
        UC11((Export Data))
    end

    subgraph UC_Admin [Use Case - Administrasi]
        UC12((Manage Users))
        UC13((Manage Master Data))
        UC14((View Audit Log))
    end

    A1 --> UC1
    A1 --> UC2
    A1 --> UC3
    A1 --> UC4

    A2 --> UC2
    A2 --> UC3
    A2 --> UC5
    A2 --> UC6
    A2 --> UC9

    A3 --> UC2
    A3 --> UC3
    A3 --> UC6
    A3 --> UC7
    A3 --> UC9

    A4 --> UC2
    A4 --> UC3
    A4 --> UC6
    A4 --> UC8
    A4 --> UC9
    A4 --> UC10

    A5 --> UC12
    A5 --> UC13
    A5 --> UC14
    A5 --> UC10
    A5 --> UC11
```

### 7.2 Daftar Use Case Detail

| ID    | Use Case             | Aktor                              | Deskripsi                            |
| ----- | -------------------- | ---------------------------------- | ------------------------------------ |
| UC-01 | Submit CPAR          | Staf                               | Membuat dan submit laporan CPAR baru |
| UC-02 | View CPAR List       | All                                | Melihat daftar CPAR dengan filter    |
| UC-03 | View CPAR Detail     | All                                | Melihat detail lengkap CPAR          |
| UC-04 | Update Progress      | Staf/PIC                           | Update progress implementasi         |
| UC-05 | Root Cause Analysis  | Koordinator                        | Input analisis akar masalah          |
| UC-06 | Review & Approve     | Koordinator, Verifikator, Pimpinan | Review dan approval CPAR             |
| UC-07 | Verify Effectiveness | Verifikator                        | Verifikasi efektivitas perbaikan     |
| UC-08 | Close CPAR           | Pimpinan                           | Menutup CPAR secara resmi            |
| UC-09 | View Dashboard       | Koordinator+                       | Melihat dashboard monitoring         |
| UC-10 | Generate Report      | Pimpinan, Admin                    | Generate laporan                     |
| UC-11 | Export Data          | Admin                              | Export data ke Excel/PDF             |
| UC-12 | Manage Users         | Admin                              | Kelola akun pengguna                 |
| UC-13 | Manage Master Data   | Admin                              | Kelola kategori, unit, SLA           |
| UC-14 | View Audit Log       | Admin                              | Lihat log aktivitas sistem           |

### 7.3 Use Case Detail: Submit CPAR (UC-01)

**Use Case ID:** UC-01  
**Nama:** Submit CPAR  
**Aktor:** Staf/Pelapor  
**Deskripsi:** Pengguna membuat dan mengirimkan laporan ketidaksesuaian baru

**Pre-conditions:**

- Pengguna sudah login
- Pengguna memiliki role Pelapor

**Main Flow:**

1. Pengguna memilih menu "Buat CPAR Baru"
2. Sistem menampilkan form input CPAR
3. Pengguna mengisi informasi umum (judul, kategori, unit kerja)
4. Pengguna mendeskripsikan ketidaksesuaian
5. Pengguna menentukan tingkat urgensi
6. Pengguna upload bukti pendukung (opsional)
7. Pengguna menekan tombol Submit
8. Sistem memvalidasi kelengkapan data
9. Sistem menyimpan CPAR dengan status "Submitted"
10. Sistem mengirim notifikasi ke Koordinator unit terkait
11. Sistem menampilkan konfirmasi & nomor CPAR

**Alternative Flow:**

- 8a. Data tidak lengkap → Sistem menampilkan pesan error
- 7a. Simpan Draft → CPAR disimpan sebagai draft

**Post-conditions:**

- CPAR tersimpan di database
- Notifikasi terkirim ke Koordinator
- CPAR muncul di daftar dengan status "Submitted"

---

## 8. SPESIFIKASI TEKNIS

### 8.1 Kebutuhan Hardware (Server)

| Komponen | Spesifikasi Minimum | Rekomendasi |
| -------- | ------------------- | ----------- |
| CPU      | 4 Core              | 8 Core      |
| RAM      | 8 GB                | 16 GB       |
| Storage  | 100 GB SSD          | 250 GB SSD  |
| Network  | 100 Mbps            | 1 Gbps      |

### 8.2 Kebutuhan Software

| Komponen   | Teknologi                               |
| ---------- | --------------------------------------- |
| OS Server  | Ubuntu 22.04 LTS / Windows Server 2019+ |
| Web Server | Nginx / Apache                          |
| Runtime    | Node.js 18+                             |
| Database   | PostgreSQL 15+                          |
| Container  | Docker (opsional)                       |

### 8.3 Kebutuhan Client

| Aspek    | Requirement                                   |
| -------- | --------------------------------------------- |
| Browser  | Chrome 90+, Firefox 90+, Edge 90+, Safari 14+ |
| Resolusi | Minimum 1366x768                              |
| Internet | Minimum 1 Mbps                                |

### 8.4 Database Design (Simplified)

```
┌─────────────────┐       ┌─────────────────┐
│     users       │       │   departments   │
├─────────────────┤       ├─────────────────┤
│ id              │       │ id              │
│ nip             │       │ name            │
│ name            │       │ parent_id       │
│ email           │───────│ created_at      │
│ role_id         │       └─────────────────┘
│ department_id   │
│ created_at      │
└─────────────────┘
         │
         │
         ▼
┌─────────────────┐       ┌─────────────────┐
│     cpars       │       │   categories    │
├─────────────────┤       ├─────────────────┤
│ id              │       │ id              │
│ cpar_number     │       │ name            │
│ title           │───────│ sla_days        │
│ description     │       │ created_at      │
│ category_id     │       └─────────────────┘
│ department_id   │
│ urgency_level   │
│ status          │       ┌─────────────────┐
│ root_cause      │       │   attachments   │
│ corrective_action│      ├─────────────────┤
│ preventive_action│      │ id              │
│ pic_id          │───────│ cpar_id         │
│ target_date     │       │ file_name       │
│ reporter_id     │       │ file_path       │
│ created_at      │       │ created_at      │
│ updated_at      │       └─────────────────┘
└─────────────────┘
         │
         ▼
┌─────────────────┐       ┌─────────────────┐
│cpar_approvals   │       │  cpar_comments  │
├─────────────────┤       ├─────────────────┤
│ id              │       │ id              │
│ cpar_id         │       │ cpar_id         │
│ approver_id     │       │ user_id         │
│ level           │       │ comment         │
│ status          │       │ created_at      │
│ comment         │       └─────────────────┘
│ approved_at     │
└─────────────────┘
```

---

## 9. KEAMANAN & KEPATUHAN SPBE

### 9.1 Standar Keamanan

| Aspek           | Implementasi                                 |
| --------------- | -------------------------------------------- |
| **Autentikasi** | Username/Password + 2FA (opsional)           |
| **Otorisasi**   | Role-Based Access Control (RBAC)             |
| **Enkripsi**    | HTTPS/TLS 1.3, AES-256 untuk data sensitif   |
| **Session**     | JWT Token dengan expiry                      |
| **Password**    | Bcrypt hashing, min 8 karakter, kompleksitas |
| **Audit Trail** | Log semua aktivitas dengan timestamp         |

### 9.2 Kepatuhan SPBE

| Aspek SPBE             | Implementasi                                 |
| ---------------------- | -------------------------------------------- |
| **Tata Kelola**        | Alur persetujuan sesuai struktur             |
| **Layanan Digital**    | Aplikasi berbasis web                        |
| **Keamanan Informasi** | Standar BSSN, enkripsi, access control       |
| **Infrastruktur**      | Cloud-ready, dapat di Data Center Pemerintah |
| **Aplikasi**           | Open source technology                       |
| **Interoperabilitas**  | REST API untuk integrasi                     |

### 9.3 Backup & Recovery

| Item            | Kebijakan                      |
| --------------- | ------------------------------ |
| Database Backup | Daily incremental, Weekly full |
| File Backup     | Daily incremental              |
| Retention       | 30 hari                        |
| RTO             | 4 jam                          |
| RPO             | 24 jam                         |

---

## 10. RENCANA IMPLEMENTASI

### 10.1 Timeline Proyek

```
Bulan 1          Bulan 2          Bulan 3          Bulan 4
│                │                │                │
▼                ▼                ▼                ▼
┌────────────────┐
│  FASE 1:       │
│  Persiapan &   │
│  Requirement   │
└────────────────┘
                 ┌────────────────┐
                 │  FASE 2:       │
                 │  Development   │
                 │  Core Features │
                 └────────────────┘
                                  ┌────────────────┐
                                  │  FASE 3:       │
                                  │  Testing &     │
                                  │  UAT           │
                                  └────────────────┘
                                                   ┌────────────────┐
                                                   │  FASE 4:       │
                                                   │  Deployment &  │
                                                   │  Training      │
                                                   └────────────────┘
```

### 10.2 Estimasi Anggaran

| Item                       | Estimasi Biaya                  |
| -------------------------- | ------------------------------- |
| Development (4 bulan)      | Rp 50.000.000 - 100.000.000     |
| Server & Hosting (1 tahun) | Rp 6.000.000 - 12.000.000       |
| Domain & SSL               | Rp 500.000 - 1.000.000          |
| Training                   | Rp 5.000.000 - 10.000.000       |
| Maintenance (1 tahun)      | Rp 12.000.000 - 24.000.000      |
| **Total**                  | **Rp 73.500.000 - 147.000.000** |

> **Catatan:** Estimasi dapat disesuaikan berdasarkan spesifikasi final dan vendor yang dipilih.

### 10.3 Sumber Daya

| Role                    | Jumlah | Tugas                 |
| ----------------------- | ------ | --------------------- |
| Project Manager         | 1      | Koordinasi proyek     |
| System Analyst          | 1      | Analisis kebutuhan    |
| Full-stack Developer    | 2      | Pengembangan aplikasi |
| UI/UX Designer          | 1      | Desain antarmuka      |
| QA Tester               | 1      | Pengujian aplikasi    |
| Admin Sistem (Internal) | 1      | Operasional           |

---

## LAMPIRAN

### A. Mockup UI

Lihat file terpisah untuk mockup UI:

1. Dashboard Utama
2. Daftar CPAR
3. Form Input CPAR
4. Detail CPAR & Workflow
5. Laporan & Reporting

### B. Referensi

1. Peraturan Presiden No. 95 Tahun 2018 tentang SPBE
2. ISO 9001:2015 - Quality Management System
3. Peraturan Mahkamah Agung terkait Reformasi Birokrasi
4. Standar Keamanan Informasi BSSN

---

**Dokumen ini disusun untuk keperluan presentasi rancangan Aplikasi CPAR Pengadilan Agama Penajam.**

_© 2024 - Tim Pengembang Aplikasi CPAR PA Penajam_
