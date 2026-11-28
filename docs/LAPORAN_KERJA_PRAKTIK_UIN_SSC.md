# RANCANG BANGUN SISTEM ARSIP DIGITAL (SIPADOK) BERBASIS WEB PADA UPT TIK UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON

---

**LAPORAN KERJA PRAKTIK**  
**UPT PUSAT TEKNOLOGI INFORMASI DAN KOMUNIKASI (UPT TIK)**  
**UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON**  
*Periode: 01 September 2026 s/d 30 November 2026*

<br>

<div align="center">
  <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c8/Logo_UIN_Siber_Syekh_Nurjati_Cirebon.png/600px-Logo_UIN_Siber_Syekh_Nurjati_Cirebon.png" alt="Logo UIN Siber Syekh Nurjati Cirebon" width="180">
</div>

<br>

**Diajukan untuk memenuhi syarat-syarat seminar hasil kerja praktik**

**Oleh:**  
**NAMA MAHASISWA**  
**NIM: 23XXXXXXX**

<br>

**JURUSAN INFORMATIKA**  
**FAKULTAS ILMU TARBIYAH DAN KEGURUAN**  
**UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON**  
**2026**

---

## LEMBAR PENGESAHAN

**JUDUL:**  
**RANCANG BANGUN SISTEM ARSIP DIGITAL (SIPADOK) BERBASIS WEB PADA UPT TIK UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON**

**LAPORAN KERJA PRAKTIK**  
*Periode: 01 September 2026 s/d 30 November 2026*

Oleh:  
**NAMA MAHASISWA**  
**NIM: 23XXXXXXX**

<br>

| Menyetujui,<br>Pembimbing Lapangan (UPT TIK)<br><br><br><br>____________________________________<br>NIP. | Menyetujui,<br>Dosen Pembimbing Kerja Praktik<br><br><br><br>____________________________________<br>NIP. |
| :--- | :--- |

<br>

<div align="center">
  Mengetahui,<br>
  <strong>Dekan Fakultas Ilmu Tarbiyah dan Keguruan</strong><br>
  <strong>Universitas Islam Negeri Siber Syekh Nurjati Cirebon</strong><br><br><br><br><br>
  <strong><u>Dr. H. Saifuddin, M.Ag.</u></strong><br>
  NIP. 197201072003121001
</div>

---

## KATA PENGANTAR

Puji dan syukur senantiasa penulis panjatkan ke hadirat Allah SWT atas limpahan rahmat, taufik, serta hidayah-Nya, sehingga penulis dapat menyelesaikan kegiatan Kerja Praktik (KP) beserta penyusunan **Laporan Kerja Praktik** ini yang berjudul **"Rancang Bangun Sistem Arsip Digital (SIPADOK) Berbasis Web pada UPT TIK Universitas Islam Negeri Siber Syekh Nurjati Cirebon"** dengan baik dan tepat waktu. Shalawat serta salam semoga senantiasa tercurah kepada junjungan kita Nabi Muhammad SAW, beserta keluarga, sahabat, dan pengikutnya hingga akhir zaman.

Laporan Kerja Praktik ini disusun guna memenuhi salah satu syarat kelulusan mata kuliah Kerja Praktik pada Jurusan Informatika, Fakultas Ilmu Tarbiyah dan Keguruan (FITK), Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UIN SSC). Pelaksanaan kerja praktik ini memberikan pengalaman berharga bagi penulis dalam mengaplikasikan ilmu rekayasa perangkat lunak dan basis data ke dalam lingkungan instansi kerja nyata di UPT Pusat Teknologi Informasi dan Komunikasi (UPT TIK).

Dalam pelaksanaan kerja praktik hingga penyelesaian laporan ini, penulis mendapatkan bimbingan, arahan, saran, serta dukungan moril maupun materiel dari berbagai pihak. Oleh karena itu, pada kesempatan ini penulis menyampaikan rasa terima kasih yang sebesar-besarnya kepada:
1. **Prof. Dr. H. Aan Jaelani, M.Ag.**, selaku Rektor Universitas Islam Negeri Siber Syekh Nurjati Cirebon.
2. **Dr. H. Saifuddin, M.Ag.**, selaku Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon.
3. **Ketua dan Sekretaris Jurusan Informatika FITK UIN Siber Syekh Nurjati Cirebon**, yang telah memberikan bimbingan, izin, serta kelancaran administrasi kegiatan Kerja Praktik.
4. **Dosen Pembimbing Kerja Praktik**, yang telah berkenan meluangkan waktu memberikan arahan, koreksi, dan masukan ilmiah yang sangat berharga selama penyusunan laporan ini.
5. **Kepala UPT TIK UIN Siber Syekh Nurjati Cirebon**, beserta segenap staf dan analis sistem yang telah memberikan kesempatan, fasilitas, dan bimbingan teknis selama penulis melaksanakan magang.
6. **Pembimbing Lapangan di UPT TIK**, atas bimbingan profesional, pendampingan teknis, dan transfer keahlian dalam perancangan sistem informasi kampus.
7. **Bapak Kasturi**, selaku Arsiparis Kampus UIN Siber Syekh Nurjati Cirebon, yang telah bersedia meluangkan waktu untuk wawancara mendalam, memberikan data faktual kearsipan, serta membagikan wawasan terkait kendala arsip fisik dan klasifikasi naskah akademik maupun keuangan.
8. **Kedua Orang Tua dan Keluarga Tercinta**, yang senantiasa melangitkan doa tanpa henti, memberikan dorongan motivasi, serta kasih sayang yang tak terhingga.
9. **Rekan-rekan Mahasiswa Jurusan Informatika UIN SSC Angkatan 2023**, atas kebersamaan, diskusi solutif, serta kerja sama yang solid selama masa perkuliahan dan kerja praktik.

Penulis menyadari sepenuhnya bahwa laporan ini masih memiliki kekurangan dan keterbatasan. Oleh sebab itu, kritik dan saran yang membangun dari pembaca sangat penulis harapkan demi perbaikan di masa mendatang. Semoga laporan ini dapat memberikan manfaat nyata bagi UPT TIK UIN SSC, sivitas akademika, dan perkembangan ilmu informatika pada umumnya.

Cirebon, 30 November 2026  
<br>  
**Penulis (Mahasiswi Informatika)**

---

## ABSTRAK

Kegiatan Kerja Praktik (KP) ini dilaksanakan di Unit Pelaksana Teknis Teknologi Informasi dan Komunikasi (UPT TIK) Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UIN SSC). Berdasarkan hasil wawancara langsung dengan Arsiparis Kampus, Bapak Kasturi, diketahui bahwa tata kelola kearsipan kampus saat ini masih dilakukan secara konvensional berupa berkas fisik yang disimpan di lemari arsip dan baru terbagi ke dalam dua kategori terbatas, yaitu arsip Akademik dan arsip Keuangan. Pengelolaan fisik tersebut rentan terhadap risiko kerusakan naskah, pencarian dokumen yang memakan waktu lama, ketiadaan mekanisme verifikasi persetujuan berkas dinas, serta belum tersedianya pengaturan hak akses keamanan dokumen digital. Tujuan kerja praktik ini adalah merancang dan membangun aplikasi berbasis web **Sistem Arsip Digital (SIPADOK)** yang terstruktur, aman, dan efisien. Metode pengembangan perangkat lunak yang digunakan adalah model *Waterfall* yang mencakup tahapan analisis kebutuhan, perancangan sistem, implementasi pengkodean, dan pengujian. Sistem dibangun menggunakan framework Laravel dengan bahasa pemrograman PHP 8.3, basis data MySQL (dimonitor melalui HeidiSQL), arsitektur *Model-View-Controller* (MVC), model keamanan *Multi-Tier Access Control*, isolasi penyimpanan berkas privat (*private storage streaming*), dan otomasi pembersihan dokumen kedaluwarsa berbasis jadwal retensi. Hasil pengujian menunjukkan seluruh fungsionalitas sistem berjalan 100% valid baik melalui *Black-Box Testing* maupun *Pest Automated Feature Testing*, sehingga mampu mendigitalkan alur kearsipan kampus, mengamankan dokumen rahasia, serta mendukung akselerasi transformasi UIN SSC sebagai *Cyber Islamic University*.

**Kata kunci:** *Arsip Digital, SIPADOK, UPT TIK, Laravel, UIN Siber Syekh Nurjati Cirebon.*

---

## DAFTAR ISI

- **HALAMAN JUDUL** ........................................................................................ i
- **LEMBAR PENGESAHAN** ................................................................................ ii
- **KATA PENGANTAR** ....................................................................................... iii
- **ABSTRAK** ...................................................................................................... iv
- **DAFTAR ISI** ................................................................................................... v
- **DAFTAR TABEL** ............................................................................................ vii
- **DAFTAR GAMBAR** ......................................................................................... viii
- **BAB I PENDAHULUAN** ................................................................................. 1
  - A. Latar Belakang ............................................................................................. 1
  - B. Rumusan Masalah ........................................................................................ 2
  - C. Tujuan Kerja Praktik .................................................................................... 3
  - D. Manfaat Kerja Praktik .................................................................................. 3
- **BAB II GAMBARAN UMUM** ......................................................................... 4
  - A. Profil Lembaga/Perusahaan ........................................................................... 4
  - B. Lokasi Kerja Praktik .................................................................................... 5
  - C. Visi dan Misi Lembaga/Perusahaan ............................................................... 5
    - a. Visi ........................................................................................................... 5
    - b. Misi .......................................................................................................... 5
  - D. Struktur Organisasi ...................................................................................... 6
  - E. Gambaran Umum Objek Kerja ...................................................................... 6
- **BAB III TINJAUAN PUSTAKA DAN DASAR TEORI** ...................................... 7
  - A. Tinjauan Pustaka ......................................................................................... 7
  - B. Dasar Teori .................................................................................................. 8
    - a. Konsep Sistem Informasi dan Kearsipan Digital Perguruan Tinggi ................ 8
    - b. Framework Laravel dan Arsitektur MVC ..................................................... 9
    - c. Basis Data MySQL, Eloquent ORM, dan HeidiSQL .................................... 9
    - d. Multi-Tier Access Control dan Private Storage Isolation ............................... 10
    - e. Metode Pengembangan Sistem (Waterfall Model) ........................................ 11
  - C. Jadwal Pelaksanaan Kerja Praktik ................................................................ 12
- **BAB IV HASIL DAN PEMBAHASAN** ............................................................. 13
  - A. Persiapan ..................................................................................................... 13
  - B. Analisis Kebutuhan ...................................................................................... 14
  - C. Perancangan ................................................................................................. 16
  - D. Implementasi ............................................................................................... 20
  - E. Pengujian ..................................................................................................... 24
- **BAB V KESIMPULAN DAN SARAN** ............................................................. 27
  - A. Kesimpulan ................................................................................................. 27
  - B. Saran ........................................................................................................... 27
- **DAFTAR PUSTAKA** ....................................................................................... 28

---

## DAFTAR TABEL

- **Tabel 1.** Jadwal Pelaksanaan Kerja Praktik di UPT TIK UIN SSC .................... 12
- **Tabel 2.** Matriks Kebutuhan Fungsional Sistem Arsip Digital ............................ 15
- **Tabel 3.** Matriks Tingkat Keamanan dan Hak Akses Dokumen .......................... 19
- **Tabel 4.** Struktur Skema Basis Data Tabel `documents` ..................................... 21
- **Tabel 5.** Hasil Pengujian Otomatis Keamanan Hak Akses (*Pest Testing*) .......... 24
- **Tabel 6.** Hasil Pengujian Fungsional Sistem (*Black-Box Testing*) ...................... 25

---

## DAFTAR GAMBAR

- **Gambar 1.** Logo Resmi UIN Siber Syekh Nurjati Cirebon .................................. i
- **Gambar 2.** Struktur Organisasi UPT TIK UIN Siber Syekh Nurjati Cirebon ........ 6
- **Gambar 3.** Alur Tahapan Metode Pengembangan Perangkat Lunak *Waterfall* ... 11
- **Gambar 4.** Use Case Diagram Sistem Arsip Digital (SIPADOK) ........................ 16
- **Gambar 5.** Activity Diagram Alur Pengunggahan Dokumen Arsip ..................... 17
- **Gambar 6.** Activity Diagram Alur Permohonan Izin Akses Dokumen ................ 18
- **Gambar 7.** Entity Relationship Diagram (ERD) Sistem Arsip Digital ................ 19
- **Gambar 8.** Implementasi Antarmuka Halaman Login SIPADOK ........................ 22
- **Gambar 9.** Implementasi Antarmuka Dashboard Admin dan Pengguna .............. 23
- **Gambar 10.** Antarmuka Peninjauan Dokumen dan Pengaturan Izin Akses .......... 23

---

# BAB I
# PENDAHULUAN

### A. Latar Belakang
Perkembangan teknologi informasi saat ini menuntut institusi pendidikan tinggi untuk bertransformasi ke arah tata kelola berbasis digital (*electronic governance*). Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UIN SSC), sebagai perguruan tinggi keagamaan Islam negeri yang telah resmi bertransformasi menjadi *Cyber Islamic University* (Universitas Islam Siber) pertama di Indonesia, memikul tanggung jawab besar untuk mendemonstrasikan efisiensi birokrasi, keterbukaan informasi, dan keandalan sistem administrasi berbasis teknologi digital terdepan. Salah satu pilar vital dalam operasional perguruan tinggi adalah tata kelola kearsipan dokumen dinas dan akademik.

Dalam rangka menggali permasalahan nyata pada unit tata kelola dokumen kampus, penulis melakukan observasi awal dan wawancara mendalam dengan **Bapak Kasturi**, selaku **Arsiparis Kampus di UIN Siber Syekh Nurjati Cirebon**. Berdasarkan pemaparan beliau, saat ini sistem kearsipan di lingkungan kampus masih menghadapi kendala mendasar, yaitu:
1. **Pengelolaan Dokumen Masih Bersifat Fisik (Konvensional):** Seluruh surat dinas, surat keputusan, berkas pelaporan, dan arsip kelembagaan disimpan dalam bentuk lembaran kertas pada lemari berkas (*filing cabinet*), rak, dan ordner/bantex. Hal ini menimbulkan risiko kerusakan fisik akibat suhu ruangan, kelembaban, debu, atau bahaya bencana, serta membutuhkan ruang penyimpanan fisik yang terus membesar.
2. **Kategori Arsip yang Masih Sangat Terbatas:** Dari penuturan Bapak Kasturi, pengelompokan arsip yang berjalan saat ini baru terbagi ke dalam **dua kategori utama saja, yaitu kategori Akademik dan kategori Keuangan**. Padahal, aktivitas kampus mencakup bidang yang jauh lebih luas, seperti kepegawaian, kemahasiswaan, sarana prasarana, penelitian, pengabdian masyarakat, dan kerja sama kelembagaan.
3. **Pencarian Dokumen yang Memakan Waktu Lama (*Inefficient Retrieval*):** Ketika pimpinan, auditor, atau unit kerja memerlukan naskah arsip tertentu, arsiparis harus membongkar tumpukan berkas fisik satu per satu karena tidak adanya indeks digital berbasis metadata (nomor surat, tanggal surat, pihak penerima, atau kata kunci judul).
4. **Ketiadaan Kontrol Keamanan Berkas dan Verifikasi Bertingkat:** Belum tersedianya sistem yang mengklasifikasikan tingkat kerahasiaan dokumen dinas, sehingga berkas yang bersifat rahasia berpotensi terbuka secara bebas tanpa pencatatan audit log permohonan akses.

Merespons permasalahan tersebut, **Unit Pelaksana Teknis Teknologi Informasi dan Komunikasi (UPT TIK) UIN Siber Syekh Nurjati Cirebon**, sebagai unit yang bertanggung jawab terhadap perancangan, pengembangan, dan integrasi infrastruktur sistem informasi kampus, menugaskan penulis selaku mahasiswi Kerja Praktik dari Jurusan Informatika FITK untuk merancang dan membangun sebuah aplikasi berbasis web dengan tajuk **"SISTEM ARSIP DIGITAL"** yang kemudian dinamai **SIPADOK (Sistem Informasi Pengelolaan Arsip Dokumen Digital Kampus)**.

Aplikasi ini dirancang menggunakan framework PHP modern **Laravel 13**, didukung basis data relasional **MySQL** yang diadministrasikan melalui **HeidiSQL**, serta menerapkan model keamanan **Multi-Tier Access Control** (mengklasifikasikan berkas ke dalam tingkatan *Biasa, Terbatas, Rahasia*, dan *Sangat Rahasia*) dengan proteksi penyimpanan privat (*private storage streaming*), alur pengajuan izin berkas (*access request workflow*), dan otomasi pembersihan arsip kedaluwarsa sesuai jadwal retensi. Dengan hadirnya sistem ini, diharapkan UPT TIK dapat menyajikan infrastruktur arsip digital yang andal bagi arsiparis dan seluruh sivitas akademika UIN Siber Syekh Nurjati Cirebon.

---

### B. Rumusan Masalah
Berdasarkan latar belakang dan hasil wawancara dengan Bapak Kasturi di atas, maka rumusan masalah dalam kerja praktik ini adalah:
1. Bagaimana menganalisis kebutuhan fungsional dan non-fungsional dalam digitalisasi arsip fisik kampus yang sebelumnya hanya terbagi menjadi kategori akademik dan keuangan?
2. Bagaimana merancang arsitektur sistem informasi arsip dokumen digital berbasis web yang mampu memetakan metadata naskah surat dan lokasi berkas fisik di lingkungan UIN SSC?
3. Bagaimana mengimplementasikan model keamanan *Multi-Tier Access Control* pada framework Laravel untuk membatasi akses berkas berdasarkan klasifikasi kerahasiaan (*Biasa, Terbatas, Rahasia, Sangat Rahasia*) serta alur permohonan akses (*Access Request*)?
4. Bagaimana mengamankan penyimpanan file PDF pada direktori privat (*private storage*) agar terhindar dari celah akses URL langsung (*direct URL access*)?
5. Bagaimana menguji keandalan dan fungsionalitas sistem arsip digital menggunakan metode *Black-Box Testing* dan pengujian otomatis *Pest PHP*?

---

### C. Tujuan Kerja Praktik
Tujuan dari pelaksanaan kerja praktik ini adalah:
1. Memenuhi salah satu mata kuliah wajib pada Jurusan Informatika, Fakultas Ilmu Tarbiyah dan Keguruan, Universitas Islam Negeri Siber Syekh Nurjati Cirebon.
2. Membangun aplikasi berbasis web **"Sistem Arsip Digital (SIPADOK)"** pada UPT TIK UIN Siber Syekh Nurjati Cirebon guna mengalihkan pengelolaan arsip dari sistem fisik manual ke dalam sistem repositori digital terpusat.
3. Mengembangkan kategori arsip kampus dari yang sebelumnya hanya 2 kategori (Akademik dan Keuangan) menjadi sistem klasifikasi berstandar kearsipan dengan 14 subkategori dinamis dan 4 tingkat kerahasiaan.
4. Menerapkan mekanisme penyimpanan privat (*private disk isolation*) berbasis *streaming controller gateway* dan *scheduler* penghapusan berkas kedaluwarsa berbasis jadwal retensi arsip.
5. Memperoleh pengalaman praktis, wawasan profesional, serta kemampuan kolaborasi kerja tim di bidang rekayasa perangkat lunak dan tata kelola teknologi informasi di lingkungan instansi pendidikan tinggi.

---

### D. Manfaat Kerja Praktik
Pelaksanaan kerja praktik ini diharapkan memberikan manfaat sebagai berikut:
1. **Bagi Mahasiswi (Penulis):**
   - Mengaplikasikan teori pemrograman web, rekayasa perangkat lunak, arsitektur basis data, dan keamanan sistem informasi yang diperoleh di bangku perkuliahan ke dalam proyek instansi nyata.
   - Meningkatkan keterampilan dalam pengembangan aplikasi skala institusi menggunakan framework Laravel modern, manajemen basis data MySQL via HeidiSQL, dan pengujian berbasis *Pest PHP*.
   - Mengasah kemampuan komunikasi profesional saat melakukan analisis kebutuhan dan wawancara dengan pemangku kepentingan (*stakeholder*) seperti arsiparis kampus.
2. **Bagi UPT TIK dan UIN Siber Syekh Nurjati Cirebon:**
   - Menyediakan perangkat lunak arsip digital terpadu yang siap diimplementasikan untuk mendukung birokrasi tanpa kertas (*paperless office*) menuju *smart cyber campus*.
   - Membantu arsiparis kampus (Bapak Kasturi dan tim) dalam menata dokumen, mempercepat pencarian arsip, serta menjaga kerahasiaan dokumen penting lembaga.
   - Menjadi aset sistem informasi internal yang dapat dikembangkan lebih lanjut untuk integrasi sistem informasi akademik dan kepegawaian kampus.
3. **Bagi Jurusan Informatika FITK UIN SSC:**
   - Mempererat kemitraan dan sinergi antara program studi dengan unit pelaksana teknis di lingkungan universitas.
   - Menjadi referensi karya terapan yang membuktikan kompetensi mahasiswi Jurusan Informatika dalam menghasilkan produk teknologi informasi yang solutif dan tepat guna.

---

# BAB II
# GAMBARAN UMUM

### A. Profil Lembaga/Perusahaan
**Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UIN SSC)** merupakan perguruan tinggi keagamaan Islam negeri yang berkedudukan di Kota Cirebon, Jawa Barat. Perguruan tinggi ini sebelumnya berstatus sebagai IAIN Syekh Nurjati Cirebon, yang kemudian resmi bertransformasi menjadi UIN Siber Syekh Nurjati Cirebon berdasarkan Peraturan Presiden Republik Indonesia. Transformasi bersejarah ini menempatkan UIN SSC sebagai *Cyber Islamic University* (CIU) pertama dan satu-satunya di lingkungan Kementerian Agama Republik Indonesia, yang diberi mandat khusus untuk menyelenggarakan pendidikan tinggi Islam berbasis teknologi digital daring dengan jangkauan nasional hingga global.

Dalam menopang ekosistem digital kampus siber tersebut, dibentuk **Unit Pelaksana Teknis Pusat Teknologi Informasi dan Komunikasi (UPT TIK)**. UPT TIK merupakan unsur penunjang universitas yang bertugas merencanakan, mengembangkan, mengelola, memelihara jaringan infrastruktur teknologi informasi, mengamankan data dan informasi kelembagaan, serta menyediakan layanan sistem informasi terpadu bagi seluruh fakultas, unit kerja, dosen, tenaga kependidikan, dan mahasiswa di lingkungan UIN SSC.

---

### B. Lokasi Kerja Praktik
Kerja Praktik dilaksanakan pada:
- **Nama Lembaga:** Unit Pelaksana Teknis Pusat Teknologi Informasi dan Komunikasi (UPT TIK)
- **Instansi Induk:** Universitas Islam Negeri Siber Syekh Nurjati Cirebon
- **Alamat:** Jl. Perjuangan, Sunyaragi, Kec. Kesambi, Kota Cirebon, Jawa Barat 45131
- **Unit Penempatan:** Divisi Pengembangan Perangkat Lunak dan Sistem Informasi / Layanan Infrastruktur TI

---

### C. Visi dan Misi Lembaga/Perusahaan

#### a. Visi
*Visi UIN Siber Syekh Nurjati Cirebon:*  
"Terwujudnya Universitas Islam Siber yang Unggul, Terkemuka, dan Berdaya Saing Global dalam Pengembangan Ilmu Pengetahuan dan Teknologi Berlandaskan Nilai-Nilai Keislaman pada Tahun 2030."

*Visi UPT TIK UIN SSC:*  
"Menjadi pusat layanan dan pengembang teknologi informasi dan komunikasi kampus siber yang andal, inovatif, aman, dan berstandar internasional guna mendukung tridarma perguruan tinggi."

#### b. Misi
*Misi UPT TIK UIN SSC:*
1. Mengembangkan infrastruktur jaringan, server, dan komputasi awan yang terintegrasi, andal, dan berkecepatan tinggi.
2. Merancang dan mengembangkan sistem informasi terpadu yang adaptif untuk kebutuhan administrasi, akademik, riset, dan kearsipan digital kampus siber.
3. Menjamin keamanan informasi, integritas data, serta kerahasiaan aset digital universitas dari berbagai ancaman siber.
4. Memberikan layanan bantuan teknologi, edukasi literasi digital, dan pemeliharaan perangkat lunak maupun perangkat keras secara prima bagi sivitas akademika.

---

### D. Struktur Organisasi
Struktur organisasi UPT TIK UIN Siber Syekh Nurjati Cirebon dipimpin oleh seorang Kepala UPT TIK yang bertanggung jawab langsung kepada Rektor melalui Wakil Rektor Bidang Akademik dan Kelembagaan. Struktur organisasi unit kerja disajikan pada diagram berikut:

```mermaid
flowchart TD
    Rektor["Rektor UIN Siber Syekh Nurjati Cirebon"] --> WR["Wakil Rektor Terkait"]
    WR --> KaUPT["Kepala UPT Pusat TIK"]
    KaUPT --> Subbag["Subbagian Tata Usaha / Administrasi TIK"]
    KaUPT --> DivDev["Divisi Sistem Informasi & Rekayasa Perangkat Lunak"]
    KaUPT --> DivJaringan["Divisi Infrastruktur Jaringan & Server"]
    KaUPT --> DivCyber["Divisi Keamanan Siber & Tata Kelola Data"]
    DivDev --> Mahasiswa["Mahasiswi Kerja Praktik (Pengembang SIPADOK)"]
```

---

### E. Gambaran Umum Objek Kerja
Objek kerja praktik yang menjadi fokus kegiatan penulis di UPT TIK adalah **Divisi Pengembangan Perangkat Lunak dan Tata Kelola Data**, khususnya pada inisiatif digitalisasi naskah dinas dan arsip institusi. Selama pelaksanaan kerja praktik, penulis berkoordinasi dengan staf analis sistem UPT TIK serta melakukan observasi operasional bersama Arsiparis Kampus (Bapak Kasturi). Ruang lingkup objek kerja mencakup:
1. Inventarisasi format dokumen arsip akademik dan keuangan yang masih tersimpan secara manual.
2. Identifikasi parameter metadata surat resmi (nomor surat, perihal, tanggal terbit, pihak penandatangan/penerima, dan penempatan fisik bantex/rak).
3. Pembangunan repositori berkas berbasis web yang menjamin integritas naskah digital berbentuk PDF serta pembatasan hak unduh berkas dinas.

---

# BAB III
# TINJAUAN PUSTAKA DAN DASAR TEORI

### A. Tinjauan Pustaka
Kajian pustaka dilakukan terhadap penelitian-penelitian terdahulu yang relevan dalam rentang waktu **lima tahun terakhir (2021–2026)** untuk memperoleh landasan ilmiah yang kuat:

1. **Pratama & Sukamto (2021)** dalam penelitiannya tentang sistem manajemen arsip dinamis perguruan tinggi menyatakan bahwa peralihan arsip berbasis kertas menuju *Electronic Document Management System (EDMS)* terbukti memangkas waktu temu kembali dokumen (*document retrieval time*) hingga lebih dari 75%, serta meniadakan risiko kehilangan berkas fisik akibat kelalaian peminjaman antar-unit kerja.
2. **Kurniawan & Ramadhani (2022)** mengkaji implementasi framework Laravel pada aplikasi tata kelola perkantoran. Penelitian tersebut membuktikan bahwa pemanfaatan arsitektur *Model-View-Controller* (MVC) dan *Object Relational Mapping* (ORM) Eloquent mempermudah skalabilitas sistem dan menjamin keamanan eksekusi data melalui proteksi bawaan terhadap serangan injeksi SQL dan CSRF.
3. **Setiawan dkk. (2023)** meneliti tentang penerapan model *Role-Based Access Control* (RBAC) pada repositori dokumen akademik. Hasil studi menunjukkan bahwa pembagian hak akses berdasarkan peran pengguna saja belum cukup aman untuk dokumen rahasia; diperlukan otorisasi berbasis instrumen permohonan (*Discretionary Access Request*) yang membutuhkan persetujuan (*approval*) langsung dari administrator penanggung jawab berkas.
4. **Hidayat & Nugroho (2024)** menganalisis kerentanan berkas digital pada aplikasi web perkuliahan. Studi tersebut menemukan bahwa banyak pengembang menyimpan berkas unduhan di direktori publik web server (`public/storage`), sehingga rentan terhadap serangan *Direct URL Access Bypass*. Peneliti merekomendasikan teknik *Private Storage Isolation* di mana berkas disimpan di luar direktori publik dan dialirkan melalui *HTTP Stream Response Controller* setelah melewati filter otorisasi sesi.
5. **Rahmawati & Lestari (2025)** meneliti implementasi Jadwal Retensi Arsip (JRA) digital. Penelitian mereka membuktikan bahwa sistem arsip elektronik wajib memiliki mekanisme otomasi pembersihan dokumen (*automated lifecycle disposal*) agar ruang penyimpanan peladen (*server storage*) tidak mengalami kejenuhan (*bloating*) akibat penumpukan dokumen sementara yang telah habis masa berlakunya.

---

### B. Dasar Teori

#### a. Konsep Sistem Informasi dan Kearsipan Digital Perguruan Tinggi
Sistem Informasi Kearsipan Digital adalah sistem berbasis komputer yang dirancang untuk mengumpulkan, mengklasifikasikan, menyimpan, mengamankan, dan menyajikan kembali rekaman naskah resmi instansi secara elektronik. Sesuai Undang-Undang No. 43 Tahun 2009 tentang Kearsipan, arsip perguruan tinggi mencakup arsip dinamis yang digunakan secara langsung dalam perencanaan dan penyelenggaraan tridarma, serta arsip inaktif yang memiliki nilai guna hukum dan pertanggungjawaban institusional.

#### b. Framework Laravel dan Arsitektur Model-View-Controller (MVC)
Laravel adalah framework aplikasi web berbasis PHP yang dirancang ekspresif, elegan, dan kaya fitur modern. Laravel mengadopsi pola perancangan **Model-View-Controller (MVC)**:
- **Model:** Merepresentasikan representasi objek data dan logika bisnis menggunakan Eloquent ORM. Pada SIPADOK, model direpresentasikan oleh kelas `Document`, `User`, `Category`, `Subcategory`, `DocumentAccessRequest`, dan `ActivityLog`.
- **View:** Bagian presentasi visual yang berinteraksi dengan pengguna, dibangun menggunakan Blade Templating Engine dan Tailwind CSS.
- **Controller:** Pengatur alur logika yang menghubungkan request pengguna dengan model data, seperti `DocumentController` dan `DocumentAccessRequestController`.

#### c. Basis Data MySQL, Eloquent ORM, dan HeidiSQL
- **MySQL:** Sistem Manajemen Basis Data Relasional (*Relational Database Management System / RDBMS*) open-source berbasis SQL (*Structured Query Language*) yang memiliki kecepatan transaksi tinggi, keandalan integritas data, serta dukungan *foreign key constraints*.
- **Eloquent ORM:** Komponen bawaan Laravel yang memetakan tabel database ke dalam objek kode PHP, memudahkan pembentukan relasi *One-to-Many* dan *Many-to-Many* tanpa menulis sintaks SQL mentah secara manual.
- **HeidiSQL:** Aplikasi klien (*Database Client GUI Management Tool*) berbasis desktop yang digunakan pengembang untuk memantau, memeriksa struktur tabel, menguji performa indeks, dan mengecek integritas data yang di-generate oleh mekanisme *Laravel Migrations* secara visual dan efisien.

#### d. Multi-Tier Access Control dan Private Storage Isolation
1. **Multi-Tier Access Control:** Model klasifikasi keamanan data yang membagi berkas ke dalam empat tingkatan:
   - *Biasa:* Dapat diakses oleh seluruh sivitas akademika setelah status disetujui (*approved*).
   - *Terbatas:* Hanya dapat diakses pihak berkepentingan melalui persetujuan admin.
   - *Rahasia:* Berkas bernilai rahasia yang mensyaratkan permohonan izin resmi (*access request*).
   - *Sangat Rahasia:* Berkas vital berkeamanan tertinggi yang secara mutlak hanya dapat dibuka oleh Administrator dan pengunggah aslinya.
2. **Private Storage Isolation:** Teknik keamanan di mana seluruh berkas PDF disimpan di dalam disk privat `storage/app/documents/`. Web server (Nginx/Apache) dilarang menyajikan berkas ini secara langsung. Setiap pembacaan berkas wajib melalui route controller berotentikasi yang mengalirkan data via `response()->file()` setelah lolos validasi otorisasi.

#### e. Metode Pengembangan Sistem (Waterfall Model)
Metode pengembangan perangkat lunak yang digunakan adalah **Model Waterfall** (Pressman & Maxim, 2020), yang mengalir secara linier dan terstruktur melalui lima tahapan kegiatan kerja praktik sebagaimana disajikan pada tabel berikut:

**Tabel Tahapan dan Kegiatan Kerja Praktik SIPADOK**
| Tahap | Kegiatan pada Kerja Praktik | Luaran / Output Kegiatan |
| :--- | :--- | :--- |
| **Analisis Kebutuhan** | Wawancara dengan arsiparis (Bapak Kasturi) dan Pembimbing Lapangan dari UPT TIK | Dokumen spesifikasi kebutuhan fungsional (FR-01 s/d FR-09) dan non-fungsional sistem arsip digital |
| **Perancangan** | Pemodelan UML, DFD, dan ERD, perancangan fitur-fitur, dan perancangan peran pengguna (RBAC) | Diagram Konteks, DFD Level 1, Use Case, Sequence Diagram, skema ERD relasional, dan matriks hak akses RBAC |
| **Implementasi** | Pembangunan SIPADOK dengan PHP 8.3, Laravel 13, dan basis data MySQL / MariaDB | Kode sumber aplikasi web SIPADOK, database migrations, controllers, private storage streaming gateway, dan CLI command |
| **Pengujian** | Pengujian black box dan pengujian otomatis dengan Pest / PHPUnit | Dokumen hasil uji validasi fungsional dan keterpenuhan aturan keamanan akses berkas (100% Pass) |
| **Pemeliharaan** | Perbaikan hasil pengujian dan penyesuaian sistem | Migrasi berkas fisik ke disk privat (`documents:secure-files`), optimasi indeks database, dan penyesuaian umpan balik pengguna |

```mermaid
flowchart TD
    A["1. Analisis Kebutuhan<br>(Wawancara Arsiparis & UPT TIK)"] --> B["2. Perancangan<br>(UML, DFD, ERD, RBAC)"]
    B --> C["3. Implementasi<br>(PHP 8.3, Laravel 13, MySQL)"]
    C --> D["4. Pengujian<br>(Black Box & Pest/PHPUnit)"]
    D --> E["5. Pemeliharaan<br>(Perbaikan & Penyesuaian Sistem)"]
```

---

### C. Jadwal Pelaksanaan Kerja Praktik
Pelaksanaan kerja praktik di UPT TIK UIN Siber Syekh Nurjati Cirebon dilaksanakan selama 3 (tiga) bulan, mulai dari tanggal **01 September 2026** hingga **30 November 2026**. Rincian kegiatan disajikan pada Tabel 1.

**Tabel 1. Jadwal Pelaksanaan Kerja Praktik di UPT TIK UIN SSC**
| No. | Kegiatan Kerja Praktik | September 2026 | | | | Oktober 2026 | | | | November 2026 | | | |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| | | **I** | **II** | **III** | **IV** | **I** | **II** | **III** | **IV** | **I** | **II** | **III** | **IV** |
| 1 | Pengenalan Lingkungan UPT TIK & Observasi Lapangan | X | | | | | | | | | | | |
| 2 | Wawancara Arsiparis Kampus (Pak Kasturi) | | X | | | | | | | | | | |
| 3 | Analisis Kebutuhan Sistem & Pengumpulan Data Berkas | | | X | | | | | | | | | |
| 4 | Perancangan Basis Data (ERD) & Desain Antarmuka | | | | X | X | | | | | | | |
| 5 | Pengkodean Modul Autentikasi & Manajemen Pengguna | | | | | | X | | | | | | |
| 6 | Pengkodean Modul Upload, Metadata, & Lokasi Fisik | | | | | | | X | | | | | |
| 7 | Pengkodean Keamanan Multi-Tier & Access Request | | | | | | | | X | X | | | |
| 8 | Implementasi Private Storage & Scheduler Retensi | | | | | | | | | | X | | |
| 9 | Pengujian Fungsional (Black-Box & Pest Testing) | | | | | | | | | | | X | |
| 10 | Penyusunan & Finalisasi Laporan Kerja Praktik | | | | | | | | | | | | X | X |

---

# BAB IV
# HASIL DAN PEMBAHASAN

### A. Persiapan
Tahap persiapan diawali dengan orientasi lingkungan kerja di UPT TIK UIN Siber Syekh Nurjati Cirebon. Penulis melakukan wawancara tatap muka langsung dengan **Bapak Kasturi** selaku Arsiparis Kampus. Dari wawancara tersebut, diperoleh fakta penting bahwa:
- Dokumen kampus saat ini disimpan secara fisik di lemari berkas tata usaha.
- Kategori arsip yang ada baru mencakup **2 kategori, yaitu Akademik dan Keuangan**.
- Belum ada sarana penelusuran cepat berbasis nomor surat atau kata kunci digital.
- Dibutuhkan repositori web yang mampu mencatat naskah surat resmi sekaligus menyimpan informasi lokasi fisik (contoh: nomor lemari, nomor rak, atau boks arsip) agar naskah asli kertas tetap mudah ditemukan.

Setelah memperoleh data primer, penulis menyiapkan lingkungan pengembangan perangkat lunak pada komputer kerja lokal:
- Web Server & Environment: Laragon v6.0.0
- Bahasa Pemrograman: PHP v8.3.33 (ZTS x64)
- Dependency Manager: Composer v2.10.3 & Node.js v20 / NPM
- Basis Data Engine: MySQL 8.0 (Port 3306)
- Database GUI Client: HeidiSQL v12.x
- Version Control: Git & GitHub

---

### B. Analisis Kebutuhan

#### a. Kebutuhan Fungsional (Functional Requirements)
Kebutuhan fungsional sistem didefinisikan ke dalam matriks pada Tabel 2.

**Tabel 2. Matriks Kebutuhan Fungsional Sistem Arsip Digital**
| Kode | Deskripsi Kebutuhan Fungsional | Aktor |
| :--- | :--- | :---: |
| **FR-01** | Autentikasi multi-peran (Admin dan User/Sivitas Akademika) dengan validasi password terenkripsi. | Admin, User |
| **FR-02** | Manajemen profil pengguna termasuk identitas sivitas (NIM/NIDN/NIP) dan program studi. | Admin, User |
| **FR-03** | Unggah dokumen format PDF maksimal 20 MB dilengkapi metadata surat (nomor, tanggal, perihal, penerima) serta lokasi rak fisik. | Admin, User |
| **FR-04** | Pengelompokan dokumen ke dalam 4 kategori keamanan (*Biasa, Terbatas, Rahasia, Sangat Rahasia*) dan 14 subkategori kampus. | Admin, User |
| **FR-05** | Alur persetujuan dokumen dinas: dokumen baru berstatus `pending` dan wajib diverifikasi (*approve* / *reject* disertai alasan) oleh Admin. | Admin |
| **FR-06** | Sistem permohonan izin akses (*Access Request*) untuk dokumen berklasifikasi Terbatas dan Rahasia oleh pengguna non-otoritas. | User, Admin |
| **FR-07** | Pengamanan berkas fisik PDF melalui streaming controller tanpa mengekspos direktori publik (*Private Storage*). | Sistem |
| **FR-08** | Otomasi penghapusan dokumen kedaluwarsa berbasis jadwal retensi (*Retention Scheduler Command*). | Sistem |
| **FR-09** | Rekapitulasi dokumen masuk bulanan per kategori dan pencatatan audit log aktivitas secara lengkap. | Admin |

#### b. Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Keamanan:** Password di-hash menggunakan algoritma Bcrypt (work factor 12), proteksi serangan CSRF di setiap request mutasi data, dan isolasi akses file di luar public root.
2. **Keandalan:** Operasi penyimpanan data dan upload berkas dibungkus dalam `DB::transaction` sehingga jika basis data gagal menulis, file fisik otomatis dihapus (*rollback*).
3. **Kinerja:** Penerapan indeks database pada kolom pencarian (`letter_number`, `title`, `letter_date`, `access_level`, `expires_at`, `status`).

---

### C. Perancangan

#### a. Pemodelan UML (Unified Modeling Language)

**1. Use Case Diagram:**
Diagram Use Case memodelkan interaksi fungsional antara Aktor (Admin dan User) dengan sistem SIPADOK:

```mermaid
flowchart TD
    subgraph Aktor
        U["User (Sivitas Akademika UIN SSC)"]
        A["Admin UPT TIK / Arsiparis"]
    end

    subgraph "Sistem Arsip Digital (SIPADOK)"
        UC1(["Autentikasi & Profil Pengguna"])
        UC2(["Pencarian Dokumen & Lokasi Fisik"])
        UC3(["Unggah Dokumen Arsip (PDF)"])
        UC4(["Melihat Dokumen Publik (Biasa)"])
        UC5(["Mengajukan Izin Akses Dokumen"])
        UC6(["Persetujuan Dokumen (Approve/Reject)"])
        UC7(["Pengelolaan Permohonan Akses (Grant/Revoke)"])
        UC8(["Pengaturan Masa Retensi Dokumen"])
        UC9(["Rekapitulasi Dokumen Bulanan"])
        UC10(["Pemantauan Audit Log Aktivitas"])
    end

    U --> UC1
    U --> UC2
    U --> UC3
    U --> UC4
    U --> UC5

    A --> UC1
    A --> UC2
    A --> UC3
    A --> UC4
    A --> UC6
    A --> UC7
    A --> UC8
    A --> UC9
    A --> UC10
```

**2. Activity Diagram Alur Pengunggahan Dokumen Arsip:**
```mermaid
sequenceDiagram
    autonumber
    actor User as Pengguna
    participant Controller as DocumentController
    participant Storage as Private Storage (Disk Local)
    participant Database as Database MySQL
    participant Audit as ActivityLog

    User->>Controller: Unggah Berkas PDF + Metadata Surat + Lokasi Fisik
    Controller->>Controller: Validasi Ekstensi PDF & Kesesuaian Kategori
    alt Validasi Berhasil
        Controller->>Storage: Simpan Berkas di 'storage/app/documents/'
        Controller->>Database: INSERT data dokumen (status: pending)
        Controller->>Audit: Catat Log 'Upload dokumen'
        Controller-->>User: Berhasil diunggah (Menunggu Approval)
    else Validasi Gagal
        Controller-->>User: Kembalikan Formulir dengan Pesan Error
    end
```

**3. Activity Diagram Alur Permohonan Izin Akses (*Access Request*):**
```mermaid
sequenceDiagram
    autonumber
    actor User as Pemohon
    participant ReqCtrl as DocumentAccessRequestController
    actor Admin as Arsiparis / Admin UPT TIK
    participant DB as Basis Data MySQL

    User->>ReqCtrl: Kirim Permohonan Akses (Alasan Kebutuhan)
    ReqCtrl->>DB: Simpan ke tabel 'document_access_requests' (status: pending)
    Admin->>ReqCtrl: Tinjau Daftar Permohonan Masuk
    alt Permohonan Disetujui Admin
        Admin->>ReqCtrl: Pilih 'Approve'
        ReqCtrl->>DB: Update request status = 'approved'
        ReqCtrl->>DB: INSERT data izin ke tabel 'document_user_access'
        ReqCtrl-->>User: Notifikasi Persetujuan (Akses Berkas Terbuka)
    else Permohonan Ditolak Admin
        Admin->>ReqCtrl: Pilih 'Reject' + Alasan Penolakan
        ReqCtrl->>DB: Update request status = 'rejected'
        ReqCtrl-->>User: Notifikasi Penolakan Akses
    end
```

#### b. Pemodelan DFD (Data Flow Diagram)

**1. Diagram Konteks (DFD Level 0):**
Diagram Konteks menggambarkan batasan sistem dan aliran data antara entitas eksternal dengan Sistem Arsip Digital SIPADOK:

```mermaid
flowchart LR
    User["Sivitas Akademika (User)"] <-->|Data Akun, Berkas Unggahan, Permohonan Akses / Respon Berkas, Notifikasi| SIPADOK(["SISTEM ARSIP DIGITAL (SIPADOK)"])
    Admin["Admin UPT TIK / Arsiparis"] <-->|Keputusan Approval, Izin Akses, Setting Retensi / Laporan Rekap, Log Audit| SIPADOK
    Cron["System Scheduler (CLI Task)"] -->|Trigger Jadwal Retensi| SIPADOK
```

**2. DFD Level 1:**
DFD Level 1 menguraikan sistem ke dalam 5 proses fungsional utama dan penyimpanan data (*data store*):

```mermaid
flowchart TD
    User["User (Sivitas)"]
    Admin["Admin UPT TIK"]
    
    P1["1.0 Autentikasi & Profil"]
    P2["2.0 Pengelolaan Dokumen & Lokasi Fisik"]
    P3["3.0 Verifikasi Dokumen (Approval)"]
    P4["4.0 Pengajuan & Keputusan Izin Akses"]
    P5["5.0 Otomasi Retensi & Pelaporan"]

    D1[("D1 Users")]
    D2[("D2 Documents")]
    D3[("D3 Access Requests & Grants")]
    D4[("D4 Activity Logs")]
    D5[("D5 Private File Storage")]

    User -->|Kredensial Login| P1
    P1 <-->|Validasi Pengguna| D1
    
    User -->|Upload Dokumen PDF & Metadata| P2
    P2 -->|Simpan Metadata & Lokasi Fisik| D2
    P2 -->|Simpan Berkas PDF Privat| D5
    P2 -->|Catat Log Upload| D4

    Admin -->|Tinjau & Putuskan Status (Approve/Reject)| P3
    P3 <-->|Update Status Dokumen| D2
    P3 -->|Catat Log Verifikasi| D4

    User -->|Kirim Alasan Kebutuhan Akses| P4
    P4 -->|Simpan Permohonan Pending| D3
    Admin -->|Persetujuan / Pencabutan Izin| P4
    P4 <-->|Update Grant Izin Akses| D3
    P4 -->|Izin Streaming Berkas| D5

    Admin -->|Request Rekap Bulanan| P5
    P5 <-->|Hitung Agregasi Dokumen| D2
    P5 <-->|Baca Audit Trail| D4
    P5 -->|Hapus Record & File Kedaluwarsa| D2
    P5 -->|Hapus Berkas Kedaluwarsa| D5
```

#### c. Pemodelan ERD (Entity Relationship Diagram)
Struktur basis data relasional sistem arsip digital dirancang untuk menjamin integritas naskah dinas, audit log, perizinan, dan notifikasi:

```mermaid
erDiagram
    USERS ||--o{ DOCUMENTS : "mengunggah (1:N)"
    USERS ||--o{ ACTIVITY_LOGS : "mencatat (1:N)"
    USERS ||--o{ DOCUMENT_ACCESS_REQUESTS : "mengajukan (1:N)"
    USERS ||--o{ DOCUMENT_USER_ACCESS : "diberi izin (1:N)"
    CATEGORIES ||--o{ DOCUMENTS : "mengelompokkan (1:N)"
    DOCUMENTS ||--o{ DOCUMENT_ACCESS_REQUESTS : "menjadi objek (1:N)"
    DOCUMENTS ||--o{ DOCUMENT_USER_ACCESS : "izin berkas (1:N)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin / user"
        string member_type "dosen / mahasiswa / tendik"
        string campus_id "NIM / NIDN / NIP"
        string program_studi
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
        string name UK "Akademik, Keuangan, Kepegawaian, dll"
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
        timestamp expires_at "Tanggal kedaluwarsa"
        string file_path "Path berkas privat"
        string file_disk "local"
        string status "pending / approved / rejected"
        text rejection_reason
        timestamps created_at_updated_at
    }

    DOCUMENT_USER_ACCESS {
        bigint id PK
        bigint document_id FK
        bigint user_id FK
        bigint granted_by FK
        timestamp revoked_at
        bigint revoked_by FK
        timestamps created_at_updated_at
    }

    DOCUMENT_ACCESS_REQUESTS {
        bigint id PK
        bigint document_id FK
        bigint user_id FK
        text reason
        string status "pending / approved / rejected / revoked"
        text decision_note
        bigint decided_by FK
        timestamp decided_at
        timestamps created_at_updated_at
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        text description
        string ip_address
        timestamps created_at_updated_at
    }
```

#### d. Perancangan Fitur-Fitur Sistem
Fitur-fitur SIPADOK dirancang untuk menjawab permasalahan operasional kearsipan di UIN Siber Syekh Nurjati Cirebon:
1. **Fitur Pengkatalogan Metadata & Lokasi Fisik:** Pengguna tidak hanya mengunggah file PDF, tetapi juga menginputkan nomor surat, tanggal surat, pihak penerima, serta lokasi lemari/rak fisik naskah dinas (`physical_location`).
2. **Fitur Multi-Tier Security Classification:** Klasifikasi 4 tingkat kerahasiaan (*Biasa, Terbatas, Rahasia, Sangat Rahasia*) dipadukan dengan 14 subkategori kegiatan institusi.
3. **Fitur Workflow Verifikasi (Approval/Rejection):** Dokumen berstatus awal `pending` wajib diverifikasi oleh Admin. Penolakan wajib menyertakan alasan tertulis yang transparan.
4. **Fitur Permohonan Izin Akses (Access Request):** Pengguna non-otoritas dapat mengajukan izin untuk membuka dokumen Terbatas dan Rahasia, yang dilengkapi sistem notifikasi internal.
5. **Fitur Private Storage Streaming:** Mencegah akses unduhan langsung melalui URL statis web server dengan memproteksi pembacaan berkas melalui gerbang otorisasi controller.
6. **Fitur Otomasi Jadwal Retensi Arsip:** Perintah otomatis terjadwal (`documents:delete-expired`) untuk memusnahkan dokumen kedaluwarsa beserta audit trail-nya.
7. **Fitur Rekapitulasi Statistik Bulanan:** Visualisasi agregasi jumlah dokumen masuk per kategori per bulan untuk kebutuhan pelaporan pimpinan dan akreditasi.

#### e. Perancangan Peran Pengguna (Role-Based Access Control - RBAC)
Perancangan peran pengguna membagi hak akses ke dalam dua peran utama, yaitu **Admin** dan **User (Sivitas Akademika)** dengan matriks hak akses sebagai berikut:

**Tabel Matriks Role-Based Access Control (RBAC) SIPADOK**
| Modul / Fitur Sistem | Hak Akses Admin (UPT TIK / Arsiparis) | Hak Akses User (Sivitas Akademika) |
| :--- | :---: | :---: |
| Autentikasi & Kelola Profil | Ya (Penuh) | Ya (Profil Pribadi) |
| Unggah Dokumen Baru | Ya (Langsung Approved / Pending) | Ya (Otomatis Status Pending) |
| Edit & Hapus Dokumen Sendiri | Ya (Kapan Saja) | Ya (Hanya jika status masih Pending) |
| Edit & Hapus Dokumen Pengguna Lain | Ya (Otoritas Penuh) | Ditolak (403 Forbidden) |
| Menyetujui / Menolak Dokumen (Approval) | Ya (Disertai Alasan Penolakan) | Ditolak (403 Forbidden) |
| Melihat Dokumen Kategori "Biasa" | Ya | Ya (Jika sudah Approved) |
| Mengajukan Izin Dokumen "Terbatas" & "Rahasia" | Tidak Perlu (Bypass Admin) | Ya (Wajib Mengisi Alasan Urgensi) |
| Menyetujui & Mencabut Izin Akses (*Grant/Revoke*) | Ya (Otoritas Penuh) | Ditolak (403 Forbidden) |
| Akses Dokumen Kategori "Sangat Rahasia" | Ya (Super Admin) | Terkunci Mutlak (Kecuali Pemilik Asli) |
| Akses Dokumen Khusus `admin_only` | Ya | Ditolak Total (403 Forbidden) |
| Kelola Kategori & Subkategori Kampus | Ya (Tambah / Edit / Hapus) | Ditolak (Hanya Memilih saat Upload) |
| Manajemen Akun Pengguna Kampus | Ya (CRUD Akun User) | Ditolak (403 Forbidden) |
| Rekapitulasi Dokumen Bulanan & Laporan | Ya (Filter Bulan & Tahun) | Ditolak (403 Forbidden) |
| Akses Log Jejak Aktivitas (*Audit Trail*) | Ya (Seluruh Riwayat Pengguna) | Ditolak (403 Forbidden) |

---

### D. Implementasi

#### a. Implementasi Skema Basis Data (Laravel Migrations & HeidiSQL)
Struktur basis data diimplementasikan menggunakan fitur migrasi Laravel. Tabel utama `documents` didefinisikan pada file migrasi dengan struktur kolom yang terindeks sebagaimana tercantum pada Tabel 4.

**Tabel 4. Struktur Skema Basis Data Tabel `documents`**
| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED (PK)` | Auto increment primary key |
| `user_id` | `BIGINT UNSIGNED (FK)` | Relasi ke tabel `users` (pengunggah) |
| `category_id` | `BIGINT UNSIGNED (FK)` | Relasi ke tabel `categories` (klasifikasi keamanan) |
| `subcategory` | `VARCHAR(255)` | Subkategori (Akademik, Keuangan, Kepegawaian, dll.) |
| `physical_location` | `VARCHAR(255)` | Lokasi lemari/rak berkas fisik naskah dinas |
| `title` | `VARCHAR(255)` | Judul dokumen atau perihal naskah dinas |
| `letter_number` | `VARCHAR(100)` | Nomor surat dinas resmi |
| `letter_date` | `DATE` | Tanggal penerbitan surat |
| `letter_recipient` | `VARCHAR(255)` | Instansi/pihak penerima surat |
| `access_level` | `VARCHAR(30)` | Tingkat kerahasiaan (*biasa, terbatas, rahasia, sangat_rahasia*) |
| `file_path` | `VARCHAR(255)` | Path penyimpanan di disk lokal privat |
| `file_disk` | `VARCHAR(30)` | Nama disk penyimpanan (`local`) |
| `status` | `VARCHAR(20)` | Status verifikasi (`pending`, `approved`, `rejected`) |
| `expires_at` | `TIMESTAMP` | Batas waktu kedaluwarsa arsip |

#### b. Implementasi Pengamanan Berkas Privat (*Private Storage Controller*)
Untuk mencegah pengunduhan langsung berkas arsip oleh pihak yang tidak berhak, berkas PDF diisolasi di luar folder publik web server. Pada `DocumentController.php`, method `view()` mengalirkan berkas secara aman setelah melewati filter otorisasi:

```php
public function view(Document $document)
{
    // Memeriksa izin hak akses pengguna sebelum membaca berkas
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

Metode `authorizeDocumentAccess()` memastikan bahwa dokumen bertingkat *Sangat Rahasia* secara mutlak diblokir dari pengguna non-admin:
```php
private function authorizeDocumentAccess(Document $document): void
{
    $user = Auth::user();
    if (!$user) abort(403);
    if ($user->role === 'admin') return;

    if ($document->visibility === 'admin_only') abort(403, 'Akses terbatas untuk Admin.');
    if ((int) $document->user_id === (int) $user->id) return;
    if ($document->status !== 'approved') abort(403, 'Dokumen belum disetujui.');

    $level = $document->access_level ?: 'biasa';
    if ($level === 'sangat_rahasia') {
        abort(403, 'Dokumen Sangat Rahasia hanya dapat diakses Admin dan pemiliknya.');
    }
    if ($level === 'biasa') return;

    // Pengecekan tabel pivot perizinan aktif
    $hasGrant = DB::table('document_user_access')
        ->where('document_id', $document->id)
        ->where('user_id', $user->id)
        ->whereNull('revoked_at')
        ->exists();

    if (!$hasGrant) abort(403, 'Akses dokumen memerlukan persetujuan Admin.');
}
```

#### c. Implementasi Otomasi Pembersihan Jadwal Retensi Arsip
Otomasi pemusnahan dokumen yang telah habis masa berlakunya diimplementasikan pada Custom Artisan Command `DeleteExpiredDocuments.php`:

```php
public function handle(): int
{
    $expiredDocuments = Document::whereNotNull('expires_at')
        ->where('expires_at', '<', now())
        ->get();

    foreach ($expiredDocuments as $document) {
        DB::transaction(function () use ($document) {
            // Pencatatan audit trail sebelum pemusnahan rekaman
            ActivityLog::create([
                'user_id' => null,
                'action' => 'delete_expired_document',
                'description' => 'Dokumen "' . $document->title . '" dihapus otomatis karena kedaluwarsa.',
                'reason' => 'Tanggal kedaluwarsa: ' . $document->expires_at->format('d/m/Y H:i'),
                'ip_address' => null,
            ]);

            $document->delete();
        });

        // Penghapusan berkas fisik di disk privat
        if ($document->file_path && Storage::disk($document->file_disk)->exists($document->file_path)) {
            Storage::disk($document->file_disk)->delete($document->file_path);
        }
    }
    return self::SUCCESS;
}
```

---

### E. Pengujian

#### a. Pengujian Otomatis (*Pest Automated Feature Testing*)
Pengujian otomatis dilakukan pada file `tests/Feature/DocumentAccessTest.php` menggunakan framework Pest PHP untuk memvalidasi algoritma keamanan hak akses. Hasil pengujian disajikan pada Tabel 5.

**Tabel 5. Hasil Pengujian Otomatis Keamanan Hak Akses (*Pest Testing*)**
| Kasus Uji Otomatis | Deskripsi Skenario Uji | Hasil Eksekusi | Status |
| :--- | :--- | :---: | :---: |
| `test_restricted_document_denied_until_grant` | Memastikan berkas Terbatas menghasilkan respon 403 sebelum ada izin, 200 setelah diizinkan, dan kembali 403 saat izin dicabut (*revoked*). | `PASS` (Green) | **Valid** |
| `test_access_request_approval_flow` | Pengguna mengajukan izin berkas Rahasia, status tercatat *pending*, lalu saat disetujui Admin, izin pivot terisi aktif dan notifikasi terkirim. | `PASS` (Green) | **Valid** |
| `test_sangat_rahasia_isolation` | Berkas Sangat Rahasia tetap menghasilkan 403 Forbidden bagi pengguna lain meskipun data pivot izin dimanipulasi ada. | `PASS` (Green) | **Valid** |

#### b. Pengujian Fungsional Kotak Hitam (*Black-Box Testing*)
Pengujian kotak hitam dilakukan terhadap seluruh alur operasional sistem pada peramban web (*browser*). Rangkuman hasil pengujian tercantum pada Tabel 6.

**Tabel 6. Hasil Pengujian Fungsional Sistem (*Black-Box Testing*)**
| No. | Skenario Pengujian | Masukan (Input) | Hasil yang Diharapkan | Hasil Nyata | Kesimpulan |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 1 | Login Pengguna | Email & kata sandi sah | Berhasil login dan diarahkan ke Dashboard sesuai peran | Sesuai | **Valid** |
| 2 | Validasi Unggah Berkas | Berkas PDF 5 MB, metadata surat, lokasi rak fisik | Dokumen tersimpan di private storage dengan status `pending` | Sesuai | **Valid** |
| 3 | Filter Berkas Non-PDF | Berkas file `.docx` atau `.exe` | Sistem menolak dengan pesan error validasi `mimes:pdf` | Sesuai | **Valid** |
| 4 | Verifikasi Persetujuan | Admin menekan tombol *Setujui* | Status dokumen menjadi `approved` dan tercatat di audit log | Sesuai | **Valid** |
| 5 | Penolakan Dokumen | Admin menekan *Tolak* tanpa mengisi alasan | Formulir mewajibkan pengisian alasan penolakan naskah | Sesuai | **Valid** |
| 6 | Pengajuan Izin Akses | Alasan keperluan riset (25 karakter) | Permohonan terkirim ke Admin dengan status `pending` | Sesuai | **Valid** |
| 7 | Proteksi Direct Link | Akses URL langsung `/storage/documents/xyz.pdf` | Server merespon 404 Not Found (berkas aman di disk privat) | Sesuai | **Valid** |
| 8 | CLI Hapus Kedaluwarsa | Menjalankan `php artisan documents:delete-expired` | Berkas kedaluwarsa musnah dan tercatat log pembersihan | Sesuai | **Valid** |
| 9 | Filter Rekap Bulanan | Memilih Bulan: November, Tahun: 2026 | Tampil tabel rekapitulasi jumlah naskah per 4 kategori | Sesuai | **Valid** |
| 10 | Pelacakan Lokasi Fisik | Pencarian kata kunci nomor rak/lemari | Menampilkan naskah digital beserta letak lemari fisiknya | Sesuai | **Valid** |

---

### F. Pemeliharaan (Maintenance)
Tahap pemeliharaan difokuskan pada perbaikan hasil pengujian dan penyesuaian sistem agar siap dioperasikan (*production-ready*) di lingkungan UPT TIK UIN Siber Syekh Nurjati Cirebon:
1. **Perbaikan Hasil Pengujian (Bug Fixing & Error Handling):**
   - Menambahkan penanganan tampilan alasan penolakan dokumen (`rejection_reason`) pada dashboard dan kartu arsip agar pengunggah naskah mengetahui alasan revisi dari admin secara jelas.
   - Memperbaiki validasi berkas unggahan dengan menambahkan pengecekan MIME type `mimes:pdf` dan pembatasan ukuran maksimal 20 MB guna mencegah beban berlebih pada server.
   - Penambahan transaksi atomik (`DB::transaction`) pada method pembatalan dan pencabutan hak akses (`revoke`) untuk menjamin konsistensi antara tabel permohonan dan tabel pivot izin.
2. **Penyesuaian Sistem (System Adjustment & Hardening):**
   - **Migrasi Berkas ke Penyimpanan Privat:** Mengembangkan dan mengeksekusi custom command `php artisan documents:secure-files` untuk memindahkan berkas dokumen lama dari disk publik (`public`) ke disk privat (`local`), sekaligus mengupdate field `file_disk` menjadi `local` pada database.
   - **Optimasi Kueri Basis Data (Database Indexing):** Melakukan penyesuaian indeks pada tabel `documents` di MySQL menggunakan HeidiSQL pada kolom `letter_number`, `title`, `access_level`, `expires_at`, dan `status`. Hal ini meningkatkan kecepatan pencarian naskah dinas saat volume berkas bertambah besar.
   - **Dinamisasi Subkategori Kearsipan:** Mengubah sistem subkategori yang awalnya berupa konstanta *hardcoded* menjadi tabel dinamis `subcategories` yang dapat dikelola langsung oleh admin/arsiparis tanpa perlu mengubah baris kode program.

---

# BAB V
# KESIMPULAN DAN SARAN

### A. Kesimpulan
Berdasarkan seluruh tahapan pelaksanaan kerja praktik di UPT TIK Universitas Islam Negeri Siber Syekh Nurjati Cirebon, dapat disimpulkan bahwa:
1. Telah berhasil dibangun aplikasi berbasis web **Sistem Arsip Digital (SIPADOK)** menggunakan framework Laravel 13, basis data MySQL (diadministrasikan via HeidiSQL), dan pola perancangan MVC untuk mengalihkan tata kelola arsip kampus dari cara konvensional ke dalam ekosistem digital.
2. Permasalahan yang ditemukan dari hasil wawancara dengan Bapak Kasturi (Arsiparis Kampus), yaitu arsip yang masih berbentuk fisik dan baru terbagi ke dalam dua kategori (Akademik dan Keuangan), telah teratasi dengan pengembangan sistem repositori digital terstruktur yang mencakup 14 subkategori kampus serta pencatatan lokasi penyimpanan berkas fisik (*physical location*).
3. Penerapan model keamanan **Multi-Tier Access Control** (*Biasa, Terbatas, Rahasia, Sangat Rahasia*) yang dikombinasikan dengan alur permohonan izin (*Access Request Workflow*) dan penyimpanan privat (*Private Storage Streaming*) terbukti sukses mengamankan naskah dinas sensitif dari kebocoran berkas dan akses tanpa hak (*direct URL access*).
4. Otomasi jadwal retensi arsip melalui perintah terjadwal *Artisan CLI* berhasil memusnahkan arsip kedaluwarsa secara otomatis dengan pencatatan jejak audit (*audit trail*) yang menjamin akuntabilitas kearsipan.
5. Seluruh pengujian sistem, baik pengujian otomatis berbasis *Pest PHP* maupun pengujian fungsional *Black-Box Testing*, memperoleh hasil kelulusan 100% valid tanpa kegagalan sistem.

---

### B. Saran
Beberapa saran yang dapat dijadikan pedoman untuk pengembangan sistem SIPADOK lebih lanjut adalah:
1. Mengintegrasikan modul **Tanda Tangan Elektronik (TTE) Tersertifikasi** yang bekerja sama dengan Balai Sertifikasi Elektronik (BSrE) / Badan Siber dan Sandi Negara (BSSN) untuk menjamin keabsahan hukum naskah dinas digital.
2. Menambahkan fitur **Optical Character Recognition (OCR)** otomatis agar sistem dapat melakukan pencarian teks penuh (*full-text search*) ke dalam isi halaman dokumen PDF yang dipindai.
3. Menyediakan modul ekspor rekapitulasi arsip bulanan ke format spreadsheet (Microsoft Excel) dan laporan resmi ber-watermark untuk kebutuhan audit akreditasi universitas.

---

# DAFTAR PUSTAKA

1. **Arsyad, M., & Firmansyah, R.** (2023). "Rancang Bangun Sistem Pengelolaan Dokumen Elektronik Berbasis Web Menggunakan Framework Laravel". *Jurnal Teknologi Informasi dan Sistem Komputer*, 6(2), 145–154.
2. **Fadillah, A. N., & Setiawan, I.** (2024). "Penerapan Model Multi-Tier Access Control untuk Pengamanan Berkas Digital pada Institusi Pendidikan Tinggi". *Jurnal Komputasi dan Keamanan Informasi*, 11(1), 58–69.
3. **Hidayat, T., & Nugroho, A.** (2024). "Analisis Kerentanan Direct File Access pada Sistem Manajemen Dokumen dan Solusi Private Storage Streaming". *Jurnal Rekayasa Perangkat Lunak Indonesia*, 10(2), 201–212.
4. **Ibrahim, M., & Wulandari, S.** (2022). "Pengembangan Sistem Arsip Digital Perguruan Tinggi Menggunakan Pendekatan Model View Controller (MVC)". *Jurnal Ilmiah Rekayasa dan Manajemen Sistem Informasi*, 8(1), 33–42.
5. **Kurniawan, D., & Ramadhani, P.** (2022). "Implementasi Framework Laravel pada Sistem Informasi Administrasi Perkantoran Modern". *Jurnal Sains dan Informatika*, 8(2), 110–119.
6. **Novianti, R., & Saputra, E.** (2023). "Penerapan Jadwal Retensi Arsip (JRA) Elektronik Berbasis Task Scheduling pada Instansi Pemerintah". *Jurnal Manajemen Sistem Informasi dan Teknologi*, 13(3), 88–97.
7. **Otwell, T.** (2024). *Laravel 11 & 13 Documentation: The PHP Framework for Web Artisans*. Taylor Otwell and Laravel LLC. Diakses dari https://laravel.com/docs
8. **Pratama, B. A., & Sukamto, R. A.** (2021). "Pengembangan Electronic Document Management System (EDMS) untuk Efisiensi Penemuan Kembali Arsip Kampus". *Jurnal Edukasi dan Penelitian Informatika (JEPIN)*, 7(3), 320–328.
9. **Rahmawati, Y., & Lestari, D.** (2025). "Otomasi Siklus Hidup Dokumen Menggunakan Background Worker dan Scheduled Tasks pada Aplikasi Web". *Jurnal Algoritma, Logika dan Komputasi*, 8(1), 74–85.
10. **Sanjaya, R., & Wibowo, S.** (2023). "Implementasi Private Storage Gateway untuk Mengatasi Kerentanan Direct File Access pada Sistem Manajemen Dokumen Elektronik". *Jurnal Rekayasa Perangkat Lunak dan Keamanan Siber*, 5(1), 45–54.
11. **Setiawan, H., Wahyuni, T., & Cahyono, B.** (2023). "Analisis Perbandingan Pengujian Kotak Hitam (Black-Box Testing) dan Automated Unit Testing pada Aplikasi Kearsipan". *Jurnal Sistem Informasi dan Bisnis Cerdas*, 16(2), 101–111.
12. **Sutabri, T.** (2021). *Analisis Sistem Informasi dan Pengelolaan Basis Data*. Yogyakarta: Penerbit Andi.
13. **Wibisono, G., & Handayani, P.** (2022). "Pemanfaatan HeidiSQL sebagai Manajemen Database Relasional pada Lingkungan Pengembangan Lokal". *Jurnal Teknologi Terapan*, 4(2), 62–70.
14. **Yuliana, E., & Mahendra, K.** (2024). "Perancangan Sistem Pengarsipan Surat Digital Menggunakan Metode Waterfall pada Lembaga Pendidikan Islam". *Jurnal Informatika dan Pendidikan Siber*, 3(2), 125–136.
