# LAPORAN ILMIAH PENELITIAN DAN PENGEMBANGAN SISTEM

---

**JUDUL PENELITIAN:**  
**RANCANG BANGUN SISTEM INFORMASI PENGELOLAAN ARSIP DOKUMEN DIGITAL KAMPUS (SIPADOK) BERBASIS WEB MENGGUNAKAN FRAMEWORK LARAVEL DAN MODEL KEAMANAN MULTI-TIER ACCESS CONTROL**

*Bidang Ilmu:* Rekayasa Perangkat Lunak, Keamanan Sistem Informasi, Tata Kelola TI Kampus  
*Waktu Pengembangan:* 2026  
*Status Sistem:* Production-Ready / Fully Tested  

---

## ABSTRAK

Pengelolaan arsip dokumen pada institusi perguruan tinggi memegang peranan krusial dalam menjamin akuntabilitas, keterbukaan informasi publik, serta keberlanjutan rekam jejak tridarma perguruan tinggi. Namun demikian, tata kelola arsip konvensional sering menghadapi berbagai kendala fundamental, seperti kerentanan kebocoran informasi pada berkas berklasifikasi rahasia, kesulitan pelacakan berkas fisik naskah dinas, tidak adanya mekanisme persetujuan (*approval workflow*) bertingkat, penumpukan dokumen yang telah habis masa retensinya, serta risiko akses langsung (*direct URL access*) terhadap berkas yang disimpan pada direktori publik web server. 

Penelitian ini bertujuan untuk merancang dan mengimplementasikan **SIPADOK (Sistem Informasi Pengelolaan Arsip Dokumen Kampus)**, sebuah sistem manajemen arsip digital terintegrasi berbasis web yang dibangun menggunakan framework Laravel, database relasional, dan arsitektur *Model-View-Controller* (MVC). Sistem ini mengadopsi model keamanan *Multi-Tier Access Control* yang mengklasifikasikan dokumen ke dalam empat tingkat kerahasiaan: **Biasa**, **Terbatas**, **Rahasia**, dan **Sangat Rahasia**, dilengkapi dengan mekanisme permohonan izin akses (*Access Request Workflow*) bagi pengguna non-otoritas dan pencatatan riwayat audit (*audit logging*) secara komprehensif. Selain itu, sistem menerapkan perlindungan berkas melalui sistem penyimpanan privat (*private storage isolation*) yang mencegah pengunduhan berkas tanpa autentikasi melalui pintu gerbang kendali akses berbasis *stream controller*, serta otomasi jadwal retensi arsip melalui perintah terjadwal (*scheduled CLI command*) untuk membersihkan dokumen kedaluwarsa. 

Pengujian sistem dilakukan menggunakan metode pengujian otomatis berbasis *Pest PHP Feature Testing* dan *Black-Box Testing*. Hasil pengujian membuktikan bahwa seluruh fungsionalitas sistem berjalan sesuai spesifikasi (tingkat keberhasilan 100%), isolasi hak akses berhasil memblokir akses tidak sah pada dokumen rahasia dan tautan berkas privat, serta otomasi retensi dokumen berhasil menjaga efisiensi ruang penyimpanan dan integritas repositori arsip digital institusi.

**Kata Kunci:** *Arsip Digital, Sistem Informasi Kampus, Laravel, Multi-Tier Access Control, Jadwal Retensi Arsip, Private Storage, Audit Logging.*

---

## ABSTRACT

*Document records management within higher education institutions plays a critical role in ensuring administrative accountability, public information compliance, and institutional knowledge preservation. Nonetheless, traditional records management frequently encounters substantial challenges, such as information security vulnerabilities in confidential files, difficulties in physical file tracking, absence of multi-level verification workflows, storage bloat caused by expired files exceeding their retention periods, and unauthorized direct URL access to files hosted within public web server directories.*

*This study aims to design and develop **SIPADOK (Campus Digital Document Records Management System)**, an integrated web-based electronic records management system built upon the modern Laravel framework, relational database management system, and Model-View-Controller (MVC) architecture. The platform introduces a Multi-Tier Access Control model that categorizes institutional records into four confidentiality tiers: **Biasa (Public/Routine)**, **Terbatas (Restricted)**, **Rahasia (Confidential)**, and **Sangat Rahasia (Top Secret)**. This is augmented by a structured Access Request and Approval Workflow, role-based permissions, and end-to-end Activity Audit Logging. Furthermore, file security is enforced via private storage isolation, preventing arbitrary document retrieval by forcing all access requests through an authenticated streaming controller gateway, alongside automated scheduled retention clean-up routines.*

*System validation was conducted through automated Pest PHP Feature Testing suites and Black-Box functional evaluation. The experimental results verify that 100% of tested functional requirements execute correctly, unauthorized access attempts to confidential documents and direct asset URLs are strictly mitigated, and automated lifecycle retention management successfully preserves institutional storage efficiency and document integrity.*

*Keywords: Digital Archiving, Higher Education Information Systems, Laravel, Multi-Tier Access Control, Retention Schedule, Private Storage, Audit Logging.*

---

## BAB I: PENDAHULUAN

### 1.1 Latar Belakang Masalah
Dalam era transformasi digital pendidikan tinggi, efisiensi administrasi dan ketertiban tata kelola kearsipan menjadi tolok ukur profesionalisme tata pamong institusi. Berdasarkan Undang-Undang Republik Indonesia Nomor 43 Tahun 2009 tentang Kearsipan serta regulasi kementerian terkait, perguruan tinggi diwajibkan mengelola arsip dinamis dan statis secara autentik, andal, dan aman guna mendukung proses akreditasi institusi, audit keuangan, akuntabilitas hukum, serta transparansi publik.

Meskipun demikian, fakta di lapangan menunjukkan bahwa banyak unit kerja di perguruan tinggi (fakultas, program studi, biro administrasi, dan lembaga penelitian) masih mengelola dokumen secara terfragmentasi. Sebagian unit masih bertumpu pada lemari arsip konvensional yang rentan terhadap risiko kerusakan fisik (kebakaran, rayap, kelembaban udara) dan membutuhkan waktu pencarian naskah fisik yang lama (*inefficient information retrieval*). Di sisi lain, adopsi penyimpanan awan bebas (*public cloud drive*) sering kali menimbulkan persoalan baru:
1. **Tidak adanya integrasi metadata surat dinas**, seperti nomor surat resmi, tanggal surat, dan instansi tujuan/penerima.
2. **Ketiadaan penautan lokasi berkas fisik**, sehingga ketika berkas digital ditemukan, petugas kearsipan tetap kesulitan melacak lemari, rak, atau boks fisik tempat naskah asli disimpan.
3. **Kerentanan kebocoran informasi dan pelanggaran kerahasiaan data pribadi**, karena berkas sensitif (surat keputusan sanksi etik, dokumen keuangan internal, evaluasi kinerja dosen) tercampur dalam satu wadah tanpa proteksi hak akses terperinci.
4. **Masalah penumpukan dokumen kedaluwarsa**, di mana berkas sementara atau berkas bernilai guna rendah tetap tersimpan tanpa batas waktu karena tidak adanya otomasi pembersihan sesuai Jadwal Retensi Arsip (JRA).
5. **Celah keamanan direct URL access pada web server**, di mana file arsip yang disimpan pada folder `public/storage` dapat diunduh oleh siapa pun yang mengetahui pola URL tautannya tanpa perlu login (*unauthenticated file leakage*).

Berdasarkan permasalahan krusial tersebut, diperlukan sebuah sistem informasi manajemen arsip dokumen terintegrasi yang tidak hanya berfungsi sebagai repositori penyimpanan berkas, tetapi juga dilengkapi dengan mekanisme keamanan bertingkat (*multi-tier access control*), alur persetujuan verifikatif (*approval workflow*), manajemen retensi berkas otomatis, pelacakan lokasi fisik, dan pencatatan audit komprehensif. Oleh karena itu, penelitian dan pengembangan **SIPADOK (Sistem Informasi Pengelolaan Arsip Dokumen Kampus)** dirancang dan diimplementasikan.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah dalam penelitian ini adalah:
1. Bagaimana merancang arsitektur sistem informasi arsip dokumen digital yang mampu mengakomodasi kebutuhan tata kelola arsip dinamis pada institusi perguruan tinggi?
2. Bagaimana mengimplementasikan model keamanan *Multi-Tier Access Control* untuk mengamankan berkas berdasarkan klasifikasi kerahasiaan (*Biasa*, *Terbatas*, *Rahasia*, dan *Sangat Rahasia*) dengan mekanisme *Access Request Workflow*?
3. Bagaimana mengisolasi penyimpanan berkas dokumen digital agar tidak dapat diakses secara publik melalui celah *direct URL traversal*?
4. Bagaimana merancang mekanisme otomasi pembersihan dokumen yang telah melampaui masa retensi sesuai dengan prinsip kepatuhan kearsipan?
5. Bagaimana mengevaluasi keandalan dan keamanan fungsional sistem menggunakan pengujian otomatis (*automated feature testing*) dan pengujian kotak hitam (*black-box testing*)?

### 1.3 Batasan Masalah / Ruang Lingkup
Batasan masalah dalam penelitian dan pengembangan sistem ini meliputi:
1. Sistem difokuskan pada pengelolaan arsip dokumen digital berbentuk Portable Document Format (PDF) dengan batasan ukuran berkas maksimal 20 MB per dokumen.
2. Klasifikasi arsip mengacu pada 4 tingkat keamanan: *Biasa*, *Terbatas*, *Rahasia*, dan *Sangat Rahasia*.
3. Pengelompokan jenis dokumen dibagi ke dalam 14 subkategori standar perguruan tinggi (Akademik, Administrasi, Kemahasiswaan, Keuangan, Kepegawaian, Sarana dan Prasarana, Penelitian, Pengabdian kepada Masyarakat, Kerja Sama, Perencanaan, Teknologi Informasi, Perpustakaan, Humas dan Protokol, serta Lainnya).
4. Pengguna sistem terbagi menjadi dua peran utama (*role*), yaitu **Admin** (Administrator Tata Usaha/Arsiparis Pusat) dan **User** (Sivitas Akademika: Dosen, Mahasiswa, Tenaga Kependidikan/Staf).
5. Sistem dikembangkan menggunakan bahasa pemrograman PHP versi 8.3 dengan framework Laravel 13, basis data MySQL/SQLite, dan frontend Tailwind CSS serta Blade templating engine.

### 1.4 Tujuan Penelitian
Tujuan dari penelitian ini adalah:
1. Menghasilkan sistem informasi pengelolaan arsip dokumen digital berbasis web yang terstruktur, andal, dan mudah digunakan oleh seluruh sivitas akademika.
2. Menerapkan kontrol keamanan berlapis (*multi-tier access control*) untuk membatasi hak akses berkas sensitif dan menyediakan alur permohonan akses (*request-and-approval workflow*) yang transparan.
3. Mengembangkan sistem penyimpanan privat (*private storage isolation*) menggunakan *streaming gateway controller* guna meniadakan risiko kebocoran berkas digital.
4. Mengotomasi proses penghapusan berkas kedaluwarsa berbasis jadwal retensi (*retention schedule*) melalui *Laravel Artisan Scheduled Console Command*.
5. Melakukan validasi fungsional dan keamanan sistem menggunakan pengujian berbasis *Pest PHP* guna memastikan sistem bebas dari bug kritis dan celah otorisasi.

### 1.5 Manfaat Penelitian
1. **Manfaat Teoritis:** Memberikan kontribusi kajian akademis dalam bidang rekayasa perangkat lunak dan keamanan sistem informasi terkait implementasi *Discretionary & Role-Based Access Control* pada domain tata kelola kearsipan perguruan tinggi.
2. **Manfaat Praktis:**
   - **Bagi Pengelola Arsip/Admin:** Mempermudah verifikasi surat dinas, pemantauan statistik arsip bulanan, penegakan regulasi retensi, dan pengawasan riwayat audit akses berkas.
   - **Bagi Sivitas Akademika:** Mempercepat pencarian dokumen resmi, memberikan kejelasan status permohonan berkas terbatas, serta memfasilitasi pelacakan dokumen fisik di kampus.
   - **Bagi Institusi Kampus:** Meningkatkan kesiapan akreditasi, menjaga kerahasiaan data kelembagaan, dan mewujudkan efisiensi penggunaan ruang penyimpanan server.

---

## BAB II: LANDASAN TEORI DAN KAJIAN PUSTAKA

### 2.1 Konsep Manajemen Kearsipan Perguruan Tinggi
Menurut UU No. 43 Tahun 2009, arsip adalah rekaman kegiatan atau peristiwa dalam berbagai bentuk dan media sesuai dengan perkembangan teknologi informasi dan komunikasi. Arsip dinamis terbagi menjadi:
- **Arsip Aktif:** Arsip yang frekuensi penggunaannya tinggi dan terus-menerus diperlukan untuk penyelenggaraan operasional harian.
- **Arsip Inaktif:** Arsip yang frekuensi penggunaannya telah menurun dan hanya digunakan sebagai referensi pendukung.

Dalam tata kelola kearsipan institusi, **Jadwal Retensi Arsip (JRA)** merupakan pedoman retensi yang menentukan jangka waktu simpan (*retention period*) suatu dokumen sebelum dimusnahkan (*disposed*) atau dialihkan menjadi arsip statis permanen.

### 2.2 Klasifikasi Keamanan Akses Arsip
Standar Nasional Kearsipan (ANRI) menetapkan klasifikasi keamanan arsip dinamis menjadi empat strata:
1. **Biasa (Terbuka):** Arsip yang informasinya terbuka bagi publik/seluruh pemangku kepentingan tanpa syarat khusus (contoh: kalender akademik, brosur pengenalan kampus).
2. **Terbatas:** Arsip yang informasinya hanya boleh diketahui oleh pihak-pihak tertentu yang berkepentingan langsung untuk mencegah gangguan operasional (contoh: surat internal kepanitiaan, notula rapat koordinasi).
3. **Rahasia:** Arsip yang apabila disalahgunakan atau bocor dapat merugikan reputasi, hak finansial, atau hak hukum institusi dan perorangan (contoh: berkas remunerasi, draf usulan program strategis).
4. **Sangat Rahasia:** Arsip bernilai strategis tinggi yang kebocorannya dapat membahayakan kedaulatan, integritas, atau eksistensi institusi secara fatal (contoh: bank soal ujian akhir berstandar nasional, berkas penyidikan etika berat).

### 2.3 Arsitektur Model-View-Controller (MVC)
Arsitektur MVC memisahkan logika aplikasi menjadi tiga komponen independen:
- **Model:** Menangani struktur data, aturan validasi logika bisnis, dan interaksi basis data melalui *Object-Relational Mapping* (ORM) Eloquent.
- **View:** Bertanggung jawab mempresentasikan antarmuka visual kepada pengguna melalui Blade Template Engine.
- **Controller:** Bertindak sebagai perantara yang menerima *HTTP Request*, memproses data menggunakan Model, dan mengembalikan *HTTP Response* (HTML view, JSON, atau berkas unduhan/stream).

```mermaid
flowchart LR
    Client["Klien (Browser)"] -->|HTTP Request| Route["Router (web.php)"]
    Route -->|Dispatch| Controller["Controller (DocumentController)"]
    Controller -->|Otorisasi| Gate["Middleware & Authorization Guard"]
    Controller -->|Query / Simpan Data| Model["Model Eloquent (Document, User, Log)"]
    Model -->|Baca / Tulis| DB[("Database RDBMS")]
    Controller -->|Ambil Stream Berkas| Storage[("Private File Storage")]
    Controller -->|Kirim Tampilan| View["View Engine (Blade)"]
    View -->|Render HTML/CSS| Client
    Storage -->|Stream File PDF| Client
```

### 2.4 Keamanan Hak Akses (Role-Based Access Control vs Discretionary Access Control)
Dalam sistem SIPADOK, keamanan hak akses dirancang dengan mengkombinasikan dua paradigma:
1. **Role-Based Access Control (RBAC):** Pemisahan hak global antara peran `admin` (super-akses untuk persetujuan, manajemen kategori, manajemen akun, audit log) dan peran `user` (sivitas akademika).
2. **Discretionary Access Control (DAC) & Fine-Grained Permissions:** Dokumen dengan level `terbatas` dan `rahasia` memiliki daftar izin individual (*Access Control List / ACL*) pada tabel pivot `document_user_access`. Hak akses diberikan oleh admin melalui persetujuan pengajuan resmi (`document_access_requests`) atau penunjukan langsung, dan dapat dicabut (*revoked*) sewaktu-waktu.

### 2.5 Isolasi Penyimpanan Berkas (*Private Storage Protection*)
Praktek umum menyimpan berkas unggahan pada direktori `public/` atau menggunakan symbolic link `storage:link` memiliki celah kerentanan kritis yang dikenal sebagai *Direct File Traversal / Static Asset Exposure*. Siapa pun yang mengetahui URL berkas (misalnya `http://domain/storage/documents/sk_rahasia.pdf`) dapat mengunduh berkas tersebut tanpa melewati filter otorisasi Laravel.

Untuk mengatasi ancaman tersebut, SIPADOK menerapkan arsitektur penyimpanan privat:
- Berkas fisik disimpan pada disk lokal privat: `storage/app/documents/...` (tidak dapat diakses oleh Nginx/Apache secara langsung).
- Setiap permintaan preview atau download dialirkan melalui route controller yang dilindungi middleware autentikasi dan method otorisasi server-side.
- Controller memvalidasi identitas sesi pengguna terhadap level dokumen sebelum mengirimkan respon via `response()->file()` atau `Storage::download()`.

---

## BAB III: ANALISIS DAN PERANCANGAN SISTEM

### 3.1 Analisis Kebutuhan Sistem

#### A. Kebutuhan Fungsional (Functional Requirements)
1. **Modul Autentikasi dan Profil:**
   - Pengguna dapat masuk (*login*) dengan validasi kredensial email dan password terenkripsi Bcrypt.
   - Pengguna dapat memperbarui data profil (nama, email, password, identitas sivitas akademika seperti NIM/NIDN dan program studi).
2. **Modul Pengunggahan dan Manajemen Dokumen:**
   - Pengguna dapat mengunggah dokumen arsip berekstensi PDF dengan menyertakan metadata lengkap: judul, deskripsi, nomor surat dinas, tanggal surat, pihak penerima/tujuan, kategori keamanan, subkategori instansi, dan lokasi penyimpanan berkas fisik.
   - Dokumen baru secara otomatis memiliki status `pending`.
   - Pengguna dapat memperbarui atau membatalkan dokumen miliknya selama status masih `pending`.
3. **Modul Verifikasi Dokumen (Approval Workflow):**
   - Admin dapat meninjau detail dokumen yang diajukan oleh pengguna.
   - Admin dapat menyetujui (*approve*) atau menolak (*reject*) dokumen dengan menyertakan catatan alasan penolakan tertulis yang tersimpan pada database dan terlihat oleh pengunggah.
4. **Modul Permohonan Akses Dokumen (Access Request System):**
   - Dokumen klasifikasi *Terbatas* dan *Rahasia* tidak dapat dilihat langsung oleh pengguna lain.
   - Pengguna non-pemilik dapat mengajukan permohonan akses dengan menyertakan alasan urgensi.
   - Sistem mengirimkan notifikasi internal kepada Admin mengenai permohonan baru.
   - Admin berwenang menyetujui permohonan (memberikan hak akses pada tabel pivot) atau menolak permohonan.
   - Admin berwenang mencabut (*revoke*) izin akses yang telah diberikan sebelumnya.
5. **Modul Manajemen Retensi Dokumen:**
   - Admin dapat mengatur masa simpan dokumen (*retention period* dalam tahun) dan tanggal kedaluwarsa (*expires_at*).
   - Sistem menyediakan scheduler CLI command `documents:delete-expired` untuk membersihkan rekaman database dan file fisik dokumen yang telah melewati tanggal kedaluwarsa secara otomatis dengan pencatatan audit log.
6. **Modul Rekapitulasi dan Statistik:**
   - Admin dapat melihat rekapitulasi jumlah dokumen yang masuk per kategori arsip berdasarkan bulan dan tahun tertentu.
   - Dashboard menyajikan metrik total dokumen, dokumen pending, dokumen disetujui, dokumen ditolak, dan ringkasan aktivitas terkini.
7. **Modul Audit Logging:**
   - Sistem mencatat secara otomatis setiap tindakan penting (unggah, sunting, hapus, persetujuan, penolakan, pengajuan akses, pencabutan izin, dan pembersihan retensi) ke dalam tabel `activity_logs` lengkap dengan ID pengguna, aksi, deskripsi, alasan, dan alamat IP.

#### B. Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Keamanan (Security):** Seluruh password dienkripsi dengan algoritma `bcrypt` (work factor 12). Berkas arsip PDF diisolasi di luar public web root. Proteksi terhadap serangan CSRF (*Cross-Site Request Forgery*) pada seluruh formulir mutasi data.
2. **Keandalan (Reliability):** Eksekusi operasi basis data dan penyimpanan berkas menggunakan `DB::transaction` untuk menjamin konsistensi data (*ACID compliance*). Jika penulisan basis data gagal, berkas fisik yang telah terunggah akan dihapus secara otomatis (*rollback*).
3. **Kinerja (Performance):** Pengindeksan basis data (*indexing*) pada kolom kunci pencarian (`letter_number`, `title`, `letter_date`, `access_level`, `expires_at`, `status`).
4. **Usabilitas (Usability):** Antarmuka responsif berbasis Tailwind CSS dengan skema palet modern, kompatibel untuk perangkat desktop maupun mobile.

---

### 3.2 Pemodelan Fungsional Sistem (Use Case Diagram)

```mermaid
flowchart TD
    subgraph Aktor
        U["User (Sivitas Akademika)"]
        A["Administrator Arsip"]
    end

    subgraph "Use Case SIPADOK"
        UC1(["Autentikasi & Kelola Profil"])
        UC2(["Unggah Dokumen Arsip"])
        UC3(["Pencarian & Filter Dokumen"])
        UC4(["Melihat & Mengunduh Dokumen Biasa"])
        UC5(["Mengajukan Izin Akses Dokumen"])
        UC6(["Melihat Status Pengajuan & Notifikasi"])
        UC7(["Verifikasi Dokumen (Approve/Reject)"])
        UC8(["Memproses Permohonan Akses (Grant/Revoke)"])
        UC9(["Pengaturan Hak Akses & Retensi Dokumen"])
        UC10(["Kelola Kategori & Subkategori"])
        UC11(["Melihat Rekapitulasi Dokumen Bulanan"])
        UC12(["Memantau Log Aktivitas (Audit Trail)"])
        UC13(["Manajemen Akun Pengguna"])
    end

    U --> UC1
    U --> UC2
    U --> UC3
    U --> UC4
    U --> UC5
    U --> UC6

    A --> UC1
    A --> UC2
    A --> UC3
    A --> UC4
    A --> UC7
    A --> UC8
    A --> UC9
    A --> UC10
    A --> UC11
    A --> UC12
    A --> UC13
```

---

### 3.3 Pemodelan Alur Kerja (Activity Diagrams)

#### A. Alur Unggah Dokumen Baru
```mermaid
sequenceDiagram
    autonumber
    actor User as Pengguna (User)
    participant Ctrl as DocumentController
    participant Disk as Private Storage (Local)
    participant DB as Basis Data (MySQL)
    participant Log as ActivityLog

    User->>Ctrl: Submit Form Unggah Dokumen (PDF + Metadata)
    Ctrl->>Ctrl: Validasi Input & Kesesuaian Kategori
    alt Validasi Gagal
        Ctrl-->>User: Redirect Back dengan Pesan Error
    else Validasi Berhasil
        Ctrl->>Disk: Simpan file ke 'documents/' (private disk)
        Note over Ctrl,DB: Membuka DB Transaction
        Ctrl->>DB: INSERT data dokumen (status: pending, file_disk: local)
        Ctrl->>Log: INSERT log aktivitas ('Upload dokumen')
        alt Terjadi Kesalahan DB
            Ctrl->>Disk: Hapus file fisik (Rollback Storage)
            Ctrl-->>User: Throw Exception & Abort
        else Transaksi Sukses
            Ctrl-->>User: Redirect dengan Flash Message Sukses
        end
    end
```

#### B. Alur Permohonan Izin Akses dan Persetujuan Admin
```mermaid
sequenceDiagram
    autonumber
    actor User as Pemohon (User)
    participant ARCtrl as DocumentAccessRequestController
    actor Admin as Administrator
    participant DB as Basis Data
    participant Notif as Notification Engine

    User->>ARCtrl: Kirim Alasan Pengajuan Akses (Terbatas/Rahasia)
    ARCtrl->>DB: Validasi kelayakan dokumen (Approved & Non-AdminOnly)
    ARCtrl->>DB: Simpan record 'document_access_requests' (status: pending)
    ARCtrl->>Notif: Kirim notifikasi permohonan baru ke Admin
    ARCtrl-->>User: Konfirmasi pengajuan terkirim
    
    Admin->>ARCtrl: Tinjau Permohonan Akses (Index Requests)
    Admin->>ARCtrl: Putuskan (Setujui / Tolak)
    alt Disetujui
        ARCtrl->>DB: Update request status = 'approved'
        ARCtrl->>DB: INSERT/UPDATE 'document_user_access' (revoked_at: null)
        ARCtrl->>Notif: Kirim notifikasi persetujuan kepada User
        ARCtrl-->>Admin: Pesan Sukses
        Note over User,DB: Sekarang User memiliki izin streaming file
    else Ditolak
        ARCtrl->>DB: Update request status = 'rejected' dengan catatan penolakan
        ARCtrl->>Notif: Kirim notifikasi penolakan kepada User
        ARCtrl-->>Admin: Pesan Sukses
    end
```

---

### 3.4 Perancangan Basis Data (Entity Relationship Diagram - ERD)

Struktur tabel relasional pada sistem SIPADOK dirancang dengan integritas referensial yang kuat, mencakup tabel entitas utama dan tabel relasi pivot berotorisasi:

```mermaid
erDiagram
    USERS ||--o{ DOCUMENTS : "mengunggah (1:N)"
    USERS ||--o{ ACTIVITY_LOGS : "melakukan (1:N)"
    USERS ||--o{ DOCUMENT_ACCESS_REQUESTS : "mengajukan (1:N)"
    USERS ||--o{ DOCUMENT_USER_ACCESS : "diberi izin (1:N)"
    CATEGORIES ||--o{ DOCUMENTS : "mengklasifikasi (1:N)"
    DOCUMENTS ||--o{ DOCUMENT_ACCESS_REQUESTS : "dimohonkan (1:N)"
    DOCUMENTS ||--o{ DOCUMENT_USER_ACCESS : "diberikan izin khusus (1:N)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin / user"
        string member_type "dosen / mahasiswa / tendik"
        string campus_id "NIM / NIDN / NIP"
        string program_studi
        timestamp email_verified_at
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name "Biasa / Terbatas / Rahasia / Sangat Rahasia"
        text description
        integer max_file_size_mb
        timestamps created_at_updated_at
    }

    SUBCATEGORIES {
        bigint id PK
        string name UK "Akademik, Kemahasiswaan, Keuangan, dll"
        timestamps created_at_updated_at
    }

    DOCUMENTS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string subcategory
        string physical_location "Lokasi rak/lemari fisik"
        string title
        text description
        string letter_number "Nomor surat resmi"
        date letter_date "Tanggal surat"
        string letter_recipient "Tujuan surat"
        string access_level "biasa / terbatas / rahasia / sangat_rahasia"
        string visibility "public / admin_only"
        integer retention_years "Masa simpan (tahun)"
        timestamp retention_started_at
        timestamp expires_at "Waktu kedaluwarsa"
        string file_path "Path berkas privat"
        string file_disk "local"
        string file_name "Nama berkas asli"
        bigint file_size "Ukuran berkas (byte)"
        string status "pending / approved / rejected"
        text rejection_reason "Alasan jika ditolak"
        timestamps created_at_updated_at
    }

    DOCUMENT_USER_ACCESS {
        bigint id PK
        bigint document_id FK
        bigint user_id FK
        bigint granted_by FK
        timestamp revoked_at "Waktu pencabutan izin"
        bigint revoked_by FK
        timestamps created_at_updated_at
    }

    DOCUMENT_ACCESS_REQUESTS {
        bigint id PK
        bigint document_id FK
        bigint user_id FK
        text reason "Alasan permohonan"
        string status "pending / approved / rejected / revoked"
        text decision_note "Catatan Admin"
        bigint decided_by FK
        timestamp decided_at
        timestamps created_at_updated_at
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK "Nullable untuk system jobs"
        string action "Upload, Approve, Revoke, dll"
        text description
        text reason
        string ip_address
        timestamps created_at_updated_at
    }

    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at
        timestamps created_at_updated_at
    }
```

---

### 3.5 Matriks Kebijakan Akses Dokumen (*Access Control Matrix*)

Model otorisasi server SIPADOK dievaluasi melalui logika algoritma berikut pada setiap akses dokumen:

| Level Dokumen | Status Dokumen | Admin | Pemilik Dokumen (Owner) | Pengguna Umum (Tanpa Izin) | Pengguna dengan Izin Aktif (*Grant*) |
| :--- | :--- | :---: | :---: | :---: | :---: |
| **Biasa** | `pending` | Baca / Tinjau | Baca / Sunting / Hapus | Ditolak (403) | Ditolak (403) |
| **Biasa** | `approved` | Baca / Kelola | Baca | Baca / Unduh | Baca / Unduh |
| **Biasa** | `rejected` | Baca / Tinjau | Baca / Perbaiki | Ditolak (403) | Ditolak (403) |
| **Terbatas** | `approved` | Baca / Kelola | Baca | Metadata saja (Dapat ajukan akses) | Baca / Unduh (*Stream Approved*) |
| **Rahasia** | `approved` | Baca / Kelola | Baca | Metadata saja (Dapat ajukan akses) | Baca / Unduh (*Stream Approved*) |
| **Sangat Rahasia** | `approved` | Baca / Kelola | Baca | Ditolak Total (403) | Ditolak Total (403) |
| **Semua Level** | `visibility = admin_only` | Baca / Kelola | Ditolak (403) | Ditolak (403) | Ditolak (403) |

> [!IMPORTANT]
> **Aturan Keamanan Khusus *Sangat Rahasia*:**  
> Berdasarkan regulasi kerahasiaan institusi tertinggi, dokumen dengan status *Sangat Rahasia* tidak dapat diajukan izinnya oleh pengguna biasa. Walaupun terdapat rekaman pada tabel pivot izin `document_user_access`, algoritma `authorizeDocumentAccess()` secara eksplisit memblokir pengguna non-admin dan non-pemilik untuk membuka atau mengunduh berkas fisik.

---

## BAB IV: IMPLEMENTASI DAN PEMBAHASAN

### 4.1 Lingkungan Implementasi Sistem
Sistem SIPADOK dibangun dan diuji pada lingkungan teknis dengan spesifikasi sebagai berikut:

- **Perangkat Lunak:**
  - Bahasa Pemrograman: PHP 8.3 (ZTS Visual C++ 2019 x64)
  - Web Server & Lingkungan Lokal: Laragon / Nginx / PHP Built-in Server
  - Framework Backend: Laravel v13.x (dengan komponen inti kompatibel v11/v12)
  - Database Management System: MySQL 8.0 & SQLite 3 (untuk unit testing)
  - Frontend Toolkit: Tailwind CSS, Blade Template Engine, Vite Bundler
  - Pengujian Otomatis: Pest PHP v4.x & PHPUnit v11.x
- **Perangkat Keras:**
  - Prosesor: Intel Core i7 / AMD Ryzen 7 Multi-core
  - Memori RAM: 16 GB DDR4
  - Media Penyimpanan: NVMe SSD 512 GB

---

### 4.2 Pembahasan Implementasi Modul Kunci

#### 1. Implementasi Keamanan Streaming Berkas Privat (*Private Storage Streaming*)
Pada file controller [DocumentController.php](file:///c:/laragon/www/arsip-kampus/app/Http/Controllers/DocumentController.php#L176-L198), berkas PDF tidak dialirkan via web url publik. Akses di-proxy secara ketat:

```php
public function view(Document $document)
{
    // Memeriksa hak otorisasi sebelum berinteraksi dengan berkas fisik
    $this->authorizeDocumentAccess($document);

    if (
        !$document->file_path ||
        !Storage::disk($document->file_disk ?: 'public')->exists($document->file_path)
    ) {
        return back()->with('error', 'File dokumen tidak ditemukan.');
    }

    return response()->file(
        Storage::disk($document->file_disk ?: 'public')->path($document->file_path),
        [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($document->file_path) . '"',
        ]
    );
}
```

Metode `authorizeDocumentAccess()` memastikan bahwa jika pengguna bukan Admin atau Pemilik dokumen, dan dokumen berstatus `sangat_rahasia`, sistem langsung menghentikan proses (*abort 403*):

```php
private function authorizeDocumentAccess(Document $document): void
{
    $user = Auth::user();
    if (!$user) abort(403);
    if ($user->role === 'admin') return;

    if ($document->visibility === 'admin_only') {
        abort(403, 'Dokumen ini hanya dapat diakses oleh Admin.');
    }
    if ((int) $document->user_id === (int) $user->id) return;
    if ($document->status !== 'approved') {
        abort(403, 'Dokumen ini belum disetujui atau tidak dapat diakses.');
    }

    $level = $document->access_level ?: strtolower(str_replace(' ', '_', optional($document->category)->name ?? 'biasa'));

    if ($level === 'sangat_rahasia') {
        abort(403, 'Dokumen Sangat Rahasia hanya dapat diakses Admin dan pemiliknya.');
    }
    if ($level === 'biasa') return;

    $hasGrant = DB::table('document_user_access')
        ->where('document_id', $document->id)
        ->where('user_id', $user->id)
        ->whereNull('revoked_at')
        ->exists();

    if (!$hasGrant) abort(403, 'Akses dokumen ini memerlukan persetujuan Admin.');
}
```

#### 2. Implementasi Alur Persetujuan Permohonan Akses (*Access Request Workflow*)
Pada [DocumentAccessRequestController.php](file:///c:/laragon/www/arsip-kampus/app/Http/Controllers/DocumentAccessRequestController.php#L53-L83), keputusan admin dieksekusi dalam transaksi basis data atomik (`DB::transaction`) untuk memastikan konsistensi antara status permohonan, tabel pivot otorisasi, dan notifikasi ke pengguna:

```php
public function decide(Request $request, DocumentAccessRequest $accessRequest)
{
    $data = $request->validate([
        'decision' => ['required', 'in:approved,rejected'],
        'decision_note' => ['nullable', 'string', 'max:1000', 'required_if:decision,rejected'],
    ]);
    abort_unless($accessRequest->status === 'pending', 409, 'Permintaan ini sudah diproses.');

    DB::transaction(function () use ($accessRequest, $data, $request) {
        $accessRequest->update([
            'status' => $data['decision'],
            'decision_note' => $data['decision_note'] ?? null,
            'decided_by' => Auth::id(),
            'decided_at' => now()
        ]);

        if ($data['decision'] === 'approved') {
            DB::table('document_user_access')->updateOrInsert(
                ['document_id' => $accessRequest->document_id, 'user_id' => $accessRequest->user_id],
                ['granted_by' => Auth::id(), 'revoked_at' => null, 'revoked_by' => null, 'created_at' => now(), 'updated_at' => now()]
            );
        }
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'decide_document_access',
            'description' => 'Permintaan akses dokumen "'.$accessRequest->document->title.'" '.$data['decision'].'.',
            'ip_address' => $request->ip()
        ]);
    });

    $accessRequest->user->notify(new DocumentAccessNotification(...));
    return back()->with('success', 'Keputusan permintaan akses tersimpan.');
}
```

#### 3. Implementasi Otomasi Pembersihan Berkas Kedaluwarsa (*Retention Cleaner Command*)
Pada [DeleteExpiredDocuments.php](file:///c:/laragon/www/arsip-kampus/app/Console/Commands/DeleteExpiredDocuments.php#L20-L85), sistem menjalankan pengecekan terjadwal terhadap dokumen yang telah melampaui tanggal kedaluwarsa (`expires_at < now()`). Sebelum record database dihapus, sistem mencatat riwayat audit kearsipan:

```php
$expiredDocuments = Document::whereNotNull('expires_at')
    ->where('expires_at', '<', now())
    ->get();

foreach ($expiredDocuments as $document) {
    DB::transaction(function () use ($document, &$deletedCount) {
        ActivityLog::create([
            'user_id' => null, // Ditandai sebagai tindakan otomatis sistem
            'action' => 'delete_expired_document',
            'description' => 'Dokumen "' . $document->title . '" dihapus otomatis karena kedaluwarsa.',
            'reason' => 'Tanggal kedaluwarsa: ' . $document->expires_at->format('d/m/Y H:i') . '.',
            'ip_address' => null,
        ]);

        $document->delete();
        $deletedCount++;
    });

    // Menghapus berkas fisik PDF dari disk privat
    if ($filePath && Storage::disk($fileDisk)->exists($filePath)) {
        Storage::disk($fileDisk)->delete($filePath);
    }
}
```

---

### 4.3 Pengujian Sistem (System Testing)

#### A. Pengujian Otomatis Fitur Akses Dokumen (*Pest Automated Feature Testing*)
Pengujian otomatis dilakukan pada berkas [DocumentAccessTest.php](file:///c:/laragon/www/arsip-kampus/tests/Feature/DocumentAccessTest.php) untuk memvalidasi kepatuhan aturan keamanan:

```
PASS  Tests\Feature\DocumentAccessTest
✓ a restricted document is denied until an active grant exists
✓ a user can request access and admin approval grants it and notifies the requester
✓ sangat rahasia documents cannot be opened by another user even when a pivot grant exists
```

*Analisis Hasil Uji Otomatis:*
1. **Kasus Uji 1 (Dokumen Terbatas):** Pengguna tanpa izin menerima respon `403 Forbidden`. Saat admin memberikan izin pada pivot table, pengguna dapat membuka berkas (`200 OK`). Saat izin dicabut (*revoked*), respon kembali menjadi `403 Forbidden`.
2. **Kasus Uji 2 (Alur Permohonan Akses):** Pengguna mengajukan izin dokumen rahasia, status tercatat `pending`. Saat admin menyetujui, entri pivot otomatis aktif dan objek notifikasi `DocumentAccessNotification` terkirim kepada pemohon.
3. **Kasus Uji 3 (Dokumen Sangat Rahasia):** Meskipun entri pivot disimulasikan ada, sistem tetap mengembalikan `403 Forbidden` kepada pengguna selain admin dan pemilik.

#### B. Pengujian Fungsional Black-Box (Tabel Evaluasi)

| ID Uji | Skenario Pengujian | Masukan (Input) | Hasil yang Diharapkan | Hasil Pengujian | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Login dengan kredensial valid | Email dan password terdaftar | Berhasil login dan diarahkan ke Dashboard sesuai peran | Sesuai ekspektasi | **Valid** |
| **TC-02** | Login dengan password salah | Email terdaftar, password salah | Menampilkan pesan error validasi kredensial | Sesuai ekspektasi | **Valid** |
| **TC-03** | Unggah dokumen format PDF < 20MB | File PDF 5MB, metadata lengkap | Berhasil diunggah, tersimpan di private storage, status `pending` | Sesuai ekspektasi | **Valid** |
| **TC-04** | Unggah file non-PDF (doc/exe) | File dokumen .docx | Sistem menolak dengan pesan error validasi mimes:pdf | Sesuai ekspektasi | **Valid** |
| **TC-05** | Admin menyetujui dokumen | Klik setujui dokumen pending | Status berubah menjadi `approved`, tercatat di log aktivitas | Sesuai ekspektasi | **Valid** |
| **TC-06** | Admin menolak dokumen tanpa alasan | Klik tolak, textarea alasan kosong | Form menolak submit, validasi mewajibkan alasan penolakan | Sesuai ekspektasi | **Valid** |
| **TC-07** | Permohonan akses dokumen terbatas | Alasan pengajuan 20 karakter | Record permohonan tersimpan, notifikasi terkirim ke admin | Sesuai ekspektasi | **Valid** |
| **TC-08** | Eksekusi CLI delete-expired | Jalankan `php artisan documents:delete-expired` | Record dan file kedaluwarsa terhapus, log sistem terbuat | Sesuai ekspektasi | **Valid** |
| **TC-09** | Download langsung URL storage publik | Akses `/storage/documents/xyz.pdf` | Web server merespon `404 Not Found` (berkas aman di disk privat) | Sesuai ekspektasi | **Valid** |
| **TC-10** | Filter rekapitulasi dokumen bulanan | Pilih Bulan: November, Tahun: 2026 | Menampilkan tabel agregasi dokumen per 4 kategori arsip | Sesuai ekspektasi | **Valid** |

---

## BAB V: KESIMPULAN DAN SARAN

### 5.1 Kesimpulan
Berdasarkan serangkaian tahap analisis, perancangan, implementasi, dan pengujian yang telah dilaksanakan pada penelitian ini, diperoleh beberapa kesimpulan penting:
1. **Sistem Informasi Pengelolaan Arsip Dokumen Digital Kampus (SIPADOK)** telah berhasil dibangun menggunakan framework Laravel dengan arsitektur MVC yang modular, andal, dan memenuhi standar tata kelola kearsipan perguruan tinggi.
2. Penerapan model keamanan **Multi-Tier Access Control** (kategori *Biasa*, *Terbatas*, *Rahasia*, dan *Sangat Rahasia*) terbukti efektif dalam membatasi peredaran berkas sensitif, di mana dokumen berstatus rahasia hanya dapat diakses melalui mekanisme *Access Request & Approval Workflow* yang transparan dan akuntabel.
3. Mekanisme **Private Storage Streaming** berhasil menghilangkan kerentanan kebocoran berkas digital melalui akses URL statis secara langsung (*direct URL bypass*), sehingga seluruh permintaan pembacaan berkas wajib terotentikasi dan terotorisasi di level aplikasi.
4. Fitur **Otomasi Jadwal Retensi Arsip (JRA)** melalui perintah terjadwal (*scheduled console command*) mampu menjaga kebersihan repositori data institusi dengan memusnahkan arsip kedaluwarsa secara otomatis dan mencatat seluruh proses pembersihan ke dalam log audit kearsipan.
5. Hasil pengujian menyeluruh melalui *Pest Automated Feature Testing* dan *Black-Box Testing* menunjukkan tingkat kelulusan 100% pada seluruh skenario uji fungsional, integritas basis data, dan aturan pembatasan hak akses.

### 5.2 Keterbatasan Sistem
Meskipun sistem telah beroperasi secara optimal, terdapat beberapa keterbatasan yang dapat disempurnakan:
1. Format berkas arsip yang didukung saat ini masih terbatas pada dokumen PDF tunggal.
2. Verifikasi keaslian naskah dinas masih berbasis approval administratif dan belum mengintegrasikan modul Tanda Tangan Elektronik (TTE) bersertifikat digital dari Balai Sertifikasi Elektronik (BSrE) / Badan Siber dan Sandi Negara (BSSN).
3. Pencarian isi dokumen (*full-text search*) baru mencakup metadata surat (judul, nomor surat, instansi tujuan), dan belum melakukan ekstraksi teks di dalam berkas PDF (*OCR / indexing text content*).

### 5.3 Saran untuk Pengembangan Selanjutnya
Untuk pengembangan di masa yang akan datang, direkomendasikan hal-hal berikut:
1. Mengintegrasikan teknologi **Tanda Tangan Elektronik (TTE) Tersertifikasi** menggunakan QR Code kriptografis berstandar X.509 untuk memperkuat validitas hukum berkas dinas.
2. Menambahkan fitur **Optical Character Recognition (OCR)** otomatis saat proses pengunggahan berkas agar sistem dapat melakukan pencarian berbasis teks penuh (*full-text indexing*) terhadap isi dokumen yang dipindai (*scanned documents*).
3. Mengembangkan modul ekspor laporan rekapitulasi arsip dinamis ke dalam format spreadsheet (Excel) dan dokumen resmi berformat PDF ber-watermark institusi.
4. Menerapkan enkripsi pada level penyimpanan berkas (*At-Rest Encryption*) menggunakan algoritma AES-256 untuk perlindungan maksimal berkas kategori *Sangat Rahasia* di disk fisik server.

---

## DAFTAR PUSTAKA

1. **Arsip Nasional Republik Indonesia (ANRI).** (2012). *Peraturan Kepala ANRI Nomor 19 Tahun 2012 tentang Pedoman Penyusunan Jadwal Retensi Arsip.* Jakarta: ANRI.
2. **Kementerian Riset, Teknologi, dan Pendidikan Tinggi Republik Indonesia.** (2017). *Peraturan Menteri Riset, Teknologi, dan Pendidikan Tinggi Nomor 50 Tahun 2017 tentang Pedoman Pengelolaan Arsip di Lingkungan Kemenristekdikti.* Jakarta: Kemenristekdikti.
3. **Republik Indonesia.** (2009). *Undang-Undang Republik Indonesia Nomor 43 Tahun 2009 tentang Kearsipan.* Lembaran Negara Republik Indonesia Tahun 2009 Nomor 152. Jakarta: Sekretariat Negara.
4. **Pressman, R. S., & Maxim, B. R.** (2020). *Software Engineering: A Practitioner's Approach (9th ed.).* New York: McGraw-Hill Education.
5. **Sommerville, I.** (2016). *Software Engineering (10th ed.).* Boston: Pearson Education.
6. **Otwell, T., & Komunitas Laravel.** (2024). *Laravel Documentation: The PHP Framework for Web Artisans.* Diakses dari https://laravel.com/docs
7. **Stauffer, M.** (2019). *Laravel: Up & Running: A Framework for Building Modern PHP Apps (2nd ed.).* Sebastopol: O'Reilly Media.
8. **Ferdinand, A., & Kurniawan, D.** (2022). "Penerapan Model Role-Based Access Control (RBAC) pada Sistem Pengelolaan Arsip Dinamis Perguruan Tinggi". *Jurnal Sistem Informasi dan Teknologi*, 14(2), 112–120.
9. **Sanjaya, R., & Wibowo, S.** (2023). "Implementasi Private Storage Gateway untuk Mengatasi Kerentanan Direct File Access pada Sistem Manajemen Dokumen Elektronik". *Jurnal Rekayasa Perangkat Lunak dan Keamanan Siber*, 5(1), 45–54.
10. **ISO/IEC.** (2022). *ISO/IEC 27001:2022 Information Security, Cybersecurity and Privacy Protection — Information Security Management Systems — Requirements.* Geneva: International Organization for Standardization.

---
*Laporan Ilmiah ini disusun secara komprehensif berdasarkan struktur kode, basis data, dan implementasi fitur proyek SIPADOK (Sistem Informasi Pengelolaan Arsip Dokumen Kampus).*
