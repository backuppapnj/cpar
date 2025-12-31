# Walkthrough: Materi Presentasi CPAR PA Penajam

## Deliverables yang Dihasilkan

### 1. Mockup UI (5 Halaman)

```carousel
![Dashboard Utama - Menampilkan statistik CPAR, grafik tren, dan daftar CPAR terbaru](./mockups/cpar_dashboard_mockup_1767191807047.png)
<!-- slide -->
![Form Input CPAR Baru - Form lengkap untuk submit laporan ketidaksesuaian](./mockups/cpar_form_mockup_1767191830439.png)
<!-- slide -->
![Daftar CPAR - Tabel data dengan filter dan pencarian](./mockups/cpar_list_mockup_1767191855716.png)
<!-- slide -->
![Detail CPAR & Workflow - Halaman detail dengan timeline approval](./mockups/cpar_detail_mockup_1767191879405.png)
<!-- slide -->
![Laporan & Reporting - Dashboard analytics dengan chart dan export](./mockups/cpar_report_mockup_1767192077852.png)
```

---

### 2. Dokumen Spesifikasi Lengkap

Dokumen spesifikasi teknis tersedia di: [spesifikasi_cpar.md](./spesifikasi_cpar.md)

**Isi Dokumen:**

- Pendahuluan & Latar Belakang
- Deskripsi Sistem
- Struktur Organisasi PA Kelas II & Role Pengguna
- Fitur Inti & Pendukung (14 fitur)
- Arsitektur Sistem & Tech Stack
- Alur Proses Bisnis
- Diagram Use Case (14 use case)
- Spesifikasi Teknis (Hardware, Software, Database)
- Keamanan & Kepatuhan SPBE
- Rencana Implementasi & Estimasi Anggaran

---

### 3. Diagram Use Case

```mermaid
flowchart TB
    subgraph Actors
        A1[👤 Staf/Pelapor]
        A2[👤 Koordinator<br/>Panmud/Kasubag]
        A3[👤 Verifikator<br/>Panitera/Sekretaris]
        A4[👤 Pimpinan<br/>Ketua/Wakil Ketua]
        A5[👤 Admin]
    end

    subgraph UC_CPAR [Manajemen CPAR]
        UC1((Submit CPAR))
        UC2((View CPAR List))
        UC3((View Detail))
        UC4((Update Progress))
        UC5((Root Cause Analysis))
        UC6((Review & Approve))
        UC7((Verify Effectiveness))
        UC8((Close CPAR))
    end

    subgraph UC_Report [Reporting]
        UC9((Dashboard))
        UC10((Generate Report))
        UC11((Export Data))
    end

    subgraph UC_Admin [Administrasi]
        UC12((Manage Users))
        UC13((Master Data))
        UC14((Audit Log))
    end

    A1 --> UC1 & UC2 & UC3 & UC4
    A2 --> UC2 & UC3 & UC5 & UC6 & UC9
    A3 --> UC2 & UC3 & UC6 & UC7 & UC9
    A4 --> UC2 & UC3 & UC6 & UC8 & UC9 & UC10
    A5 --> UC12 & UC13 & UC14 & UC10 & UC11
```

---

### 4. Alur Proses CPAR

```mermaid
flowchart LR
    A[🔍 Identifikasi<br/>Temuan] --> B[📝 Pelaporan<br/>Submit CPAR]
    B --> C[👀 Review Awal<br/>Panmud/Kasubag]
    C --> D[🔬 Investigasi<br/>Root Cause]
    D --> E[🔧 Tindakan<br/>Korektif/Preventif]
    E --> F[📊 Monitoring<br/>Progress]
    F --> G[✅ Verifikasi<br/>Panitera/Sekretaris]
    G --> H[📋 Approval<br/>Ketua]
    H --> I[🏁 Close-out<br/>Arsip CPAR]
```

---

## Ringkasan Fitur Aplikasi

| Kategori            | Fitur                                                                                                                          |
| ------------------- | ------------------------------------------------------------------------------------------------------------------------------ |
| **Fitur Inti**      | Submit CPAR, Workflow Approval, Root Cause Analysis, Tindakan Korektif/Preventif, Verifikasi Efektivitas, Dashboard, Reporting |
| **Fitur Pendukung** | User Management, Master Data, Notifikasi, Audit Trail, Search/Filter, Document Upload                                          |
| **Kepatuhan**       | SPBE, Keamanan BSSN, Struktur PA Kelas II                                                                                      |

---

## Struktur File

```
cpar-papenajam/
├── docs/
│   ├── spesifikasi_cpar.md    # Dokumen spesifikasi lengkap
│   └── walkthrough.md         # Ringkasan materi presentasi
└── mockups/
    ├── cpar_dashboard_mockup.png
    ├── cpar_form_mockup.png
    ├── cpar_list_mockup.png
    ├── cpar_detail_mockup.png
    └── cpar_report_mockup.png
```
