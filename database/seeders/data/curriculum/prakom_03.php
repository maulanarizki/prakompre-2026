<?php

return [
    'code' => 'PRAKOM-03',
    'slug' => 'pengelolaan-data',
    'category' => 'inti',
    'title' => '3. Pengelolaan Data',
    'short_label' => 'Pengelolaan Data',
    'priority_weight' => 18,
    'focus_phase' => 'skb_cat',
    'sort_order' => 3,
    'summary_md' => <<<'MD'
## Peta Konsep Pengelolaan Data (Basis Data, DAMA-DMBOK2 & Satu Data Indonesia)

Sebagai calon **Pranata Komputer Ahli Pertama di BPS**, domain **Pengelolaan Data** (`PRAKOM-03`, bobot prioritas **18**) merupakan jantung operasional organisasi statistik nasional. Mengacu kisi-kisi MenPANRB `B/5457/2024` serta sub-unsur Pengelolaan Data pada Lampiran **PermenPANRB No. 32 Tahun 2020**, materi ini menguji penguasaan ujung-ke-ujung: mulai dari pemodelan ERD dan aljabar normalisasi (`1NF`–`BCNF`), semantik SQL tiga-nilai (*three-valued logic*), *Window Functions*, optimasi B-Tree & partisi PostgreSQL, mekanisme transaksi MVCC/SSI, arsitektur Data Warehouse/Lakehouse/NoSQL, kerangka **DAMA-DMBOK2**, regulasi **Satu Data Indonesia (Perpres No. 39 Tahun 2019)**, **SIRUSA & GSBPM v5.1**, hingga perlindungan privasi data mikro (*Statistical Disclosure Control* & **UU PDP No. 27 Tahun 2022**).

### Arsitektur Pengelolaan Data BPS (Ujung-ke-Ujung)

Aliran data di lingkungan statistik resmi BPS memadukan lapisan transaksional, tata kelola, analitik, dan diseminasi secara terpadu:

```text
[1. OLTP & Spasial]   CAPI/CAWI & Aplikasi Operasional (3NF/BCNF, ACID, PostgreSQL/PostGIS SRID 4326 + GiST)
         │
         ▼  (PermenPANRB 32/2020: Data Crawling, Data Feeding, Data Loading)
[2. Ingestion & Staging]  Validasi Awal, Data Profiling, & Pengecekan 6 Dimensi Kualitas Data
         │
         ▼  (DAMA-DMBOK2: Governance Council, Data Steward, MDM Coexistence/Consolidation, Metadata Lineage)
[3. Gudang & Penyimpanan]
    ├── Data Warehouse (Kimball Star Schema, Conformed Dimensions, SCD 0–6, Drill-Across)
    ├── Data Lakehouse (Parquet + Transaction Log ACID, Time Travel, Row-Level Delete UU PDP)
    └── NoSQL Khusus (Columnar ClickHouse, Graph Index-Free Adjacency, Time-Series, Wide-Column Cassandra)
         │
         ▼  (UNECE GSBPM v5.1: Process [Mikro Edit/Imputasi] → Analyse [Makro + SDC] → Disseminate)
[4. Publikasi & SDI]   SIRUSA (MS-Keg/MS-Var/MS-Ind), Romantik, SDC (k-Anonymity/DP/Suppression), Portal SDI
```

### Tabel Komparasi Jebakan CAT SKB Prakom

#### 1. Normalisasi (1NF–BCNF) & Sifat Dekomposisi

| Konsep / Bentuk Normal | Syarat Kunci | Anomali / Jebakan Utama di CAT |
| :--- | :--- | :--- |
| **1NF** | Setiap sel bernilai atomik; tidak ada *repeating group* / multivalue | Menyimpan dua tabel beririsan kolom bukan pelanggaran 1NF; nilai jamak dalam 1 kolom koma-terpisah yang melanggar |
| **2NF** | 1NF + bebas *partial dependency* (atribut non-prima bergantung penuh pada seluruh PK komposit) | Hanya relevan jika ada **composite candidate key**; PK tunggal otomatis lolos 2NF jika sudah 1NF |
| **3NF** | 2NF + bebas *transitive dependency* (untuk setiap FD `X → Y`, `X` superkey **atau** `Y` adalah *prime attribute*) | Selalu dapat dicapai sambil mempertahankan **Lossless Join** DAN **Dependency Preservation** |
| **BCNF** | Untuk setiap FD non-trivial `X → Y`, `X` **wajib** berupa *superkey* (pengecualian *prime attribute* dicabut) | Tabel 3NF dengan semua atribut prima tetap melanggar BCNF jika determinan bukan superkey; dekomposisi BCNF selalu **Lossless Join**, namun **bisa kehilangan Dependency Preservation** |
| **Lossless vs Lossy Join** | Irisan `R₁ ∩ R₂` wajib menjadi *superkey* pada `R₁` **atau** `R₂` (`R₁ ∩ R₂ → R₁` atau `R₂`) | Jika irisan bukan superkey di keduanya → **lossy join** (memunculkan **spurious tuples** / baris palsu saat `NATURAL JOIN`) |

#### 2. Slowly Changing Dimension (SCD Type 0–6)

| Tipe SCD | Mekanisme Penyimpanan | Jejak Histori | Ciri Khas & Jebakan Ujian |
| :--- | :--- | :--- | :--- |
| **Type 0** | Pertahankan nilai asli; tidak pernah ditimpa | Tidak berubah | Dipakai pada atribut tetap (misal tanggal lahir, tanggal pendirian asli) |
| **Type 1** | Timpa (*overwrite*) nilai lama di baris yang sama | **Hilang** | Simpel, tetapi merusak akurasi historis laporan lampau |
| **Type 2** | Tambah baris versi baru + *surrogate key* + `effective_start/end` + `is_current` | **Lengkap penuh** | **Jebakan:** Fakta wajib simpan `sk_*` (*surrogate key*) dan kueri histori **jangan** memfilter `is_current = TRUE` atau me-join via *natural key* |
| **Type 3** | Tambah kolom baru (`previous_nilai`, `current_nilai`) di baris tetap | Terbatas (1/N langkah) | Tidak membentuk baris versi bertanggal efektif untuk penelusuran *point-in-time* |
| **Type 4** | Pisahkan atribut cepat berubah ke **Mini-Dimension** terpisah | Lengkap di fakta | Solusi baku **rapidly changing monster dimensions** (jutaan baris + atribut bulanan volatil) |
| **Type 6 (1+2+3)** | Baris versi bertanggal efektif (2) + update `current_*` di semua baris entitas (1) + kolom `previous_*` (3) | **Lengkap + akses instan** | Memungkinkan penelusuran histori, filter nilai terkini langsung, dan bandingkan nilai tepat sebelumnya **dalam 1 baris tanpa self-join** |

#### 3. Tabel Fakta Kimball & Aditivitas Measure

| Jenis Tabel Fakta | Granularitas & Perilaku Baris | FK Tanggal & Contoh BPS |
| :--- | :--- | :--- |
| **Transaction Fact** | 1 baris per peristiwa atomik titik waktu; sifat **insert-only** | 1 FK tanggal kejadian (misal transaksi ekspor harian per dokumen PEB) |
| **Periodic Snapshot** | 1 baris per interval kalender tetap (harian/bulanan); tambah baris baru tiap periode | 1 FK tanggal periode (misal posisi stok pangan bulanan per gudang) |
| **Accumulating Snapshot** | 1 baris per siklus alur kerja berawal-akhir jelas; baris di-**UPDATE** bertahap | **Banyak FK tanggal milestone** (`tgl_kirim`, `tgl_terima`, `tgl_validasi`) + metrik durasi (*lag times*) |
| **Factless Fact** | Mencatat peristiwa atau cakupan tanpa metrik numerik sama sekali | Contoh: absensi pelatihan petugas sensus, kelayakan program bantuan |

- **Fully Additive:** Arus/kuantitas kejadian (`volume_keluar_kg`) → sah di-`SUM` di semua dimensi.
- **Semi-Additive:** Saldo/posisi stok (`stok_akhir_kg`) → sah di-`SUM` lintas wilayah/komoditas, **HARAM di-`SUM` lintas waktu** (pakai `LAST` atau `AVG`).
- **Non-Additive:** Rasio, harga satuan, persentase (`harga_rata_per_kg`) → **HARAM di-`SUM`** di dimensi mana pun; hitung ulang dari `SUM(nilai) ÷ SUM(volume)`.

#### 4. Paradigma Penyimpanan Basis Data (OLTP vs Analitik vs NoSQL)

| Mesin / Paradigma | Arsitektur Fisik Inti | Beban Kerja Optimal | Anti-Pola / Jebakan CAT |
| :--- | :--- | :--- | :--- |
| **Row-Oriented RDBMS** (PostgreSQL) | Seluruh kolom 1 baris disimpan berdampingan di *heap page* | OLTP: `INSERT/UPDATE/DELETE` satuan cepat & transaksi ACID ketat | Lambat membaca 4 dari 90 kolom pada miliaran baris (harus memuat seluruh lebar baris ke I/O) |
| **Column-Oriented** (ClickHouse, Parquet) | Setiap kolom disimpan terpisah secara kontigu | OLAP: agregasi `SUM/AVG` sedikit kolom, *projection pushdown*, *vectorized execution*, kompresi tinggi | Sangat lambat untuk `UPDATE/DELETE` baris tunggal berfrekuensi tinggi |
| **Graph Database** (Neo4j) | **Index-free adjacency** (pointer fisik langsung antar-node, `O(1)` per *hop*) | Penelusuran relasi dalam 6–10 *hops* (kepemilikan silang, deteksi fraud) | Kueri analitik agregasi tabular penuh miliaran baris tanpa traversal graf |
| **Time-Series DB** (TimescaleDB, InfluxDB) | Partisi waktu otomatis (*chunks/hypertables*), kompresi **delta-of-delta & Gorilla/XOR**, *continuous aggregates* | Telemetri sensor *append-only* puluhan ribu titik/detik + retensi `DROP` partisi instan | Mengandalkan `DELETE` + `VACUUM FULL` atau indeks `Hash` (tidak mendukung pencarian rentang waktu) |
| **Wide-Column Store** (Apache Cassandra) | *Consistent hashing* berdasarkan **Partition Key** + urutan disk berdasar *Clustering Columns* | Ingesti log CAPI masif ratusan juta baris/hari terdistribusi horizontal | **Hotspot partisi** jika *partition key* terlalu kasar (misal `kode_prov` saja); wajib **composite partition key (time-bucketing)** seperti `(kode_prov, tanggal_hari)` |

#### 5. Isolation Levels (ANSI SQL-92 vs PostgreSQL MVCC/SSI)

| Level Isolasi | Dirty Read | Non-Repeatable Read | Phantom Read | Write Skew (PostgreSQL) |
| :--- | :--- | :--- | :--- | :--- |
| **READ UNCOMMITTED** | Mungkin (SQL-92) / **Dicegah di PG** | Mungkin | Mungkin | Mungkin |
| **READ COMMITTED** *(Default PG)* | **Dicegah** | Mungkin | Mungkin | Mungkin |
| **REPEATABLE READ** | **Dicegah** | **Dicegah** | Mungkin (SQL-92) / **Dicegah di PG** | **Mungkin terjadi!** *(Snapshot Isolation)* |
| **SERIALIZABLE** | **Dicegah** | **Dicegah** | **Dicegah** | **Dicegah** *(PostgreSQL SSI: `SQLSTATE 40001`)* |

#### 6. ETL vs ELT vs Data Lake vs Data Lakehouse

- **ETL (*Extract–Transform–Load*):** Transformasi dan pembersihan berjalan di mesin staging antara sebelum dimuat ke gudang terstruktur (*schema-on-write*).
- **ELT (*Extract–Load–Transform*):** Data mentah dimuat dulu ke platform target lalu ditransformasi di dalam mesin target menggunakan SQL/Spark terdistribusi.
- **Data Lake Polos (Parquet/CSV di Object Storage):** Murah dan fleksibel (*schema-on-read*), **tetapi gagal** pada baca-tulis konkuren (pembacaan file parsial), gagal menghapus baris tunggal (kepatuhan UU PDP), dan rentan *small-file problem*.
- **Data Lakehouse (Delta Lake / Apache Iceberg / Apache Hudi):** Menambahkan **lapisan transaction log & metadata snapshot berbasis ACID** di atas file kolumnar Parquet pada *object storage* → mendukung isolasi baca-tulis, **Time Travel**, *schema enforcement*, dan mutasi baris (`DELETE/UPDATE/MERGE`) secara atomik.

### Ringkasan Pasal Kunci Perpres No. 39 Tahun 2019 (Satu Data Indonesia)

| Pasal Kunci | Ketentuan Baku & Titik Uji CAT |
| :--- | :--- |
| **Pasal 3 & Pasal 4** | **4 Prinsip SDI:** Standar Data, Metadata, Interoperabilitas, Kode Referensi/Data Induk. **5 Unsur Standar Data (Pasal 4 ayat 2):** **Konsep, Definisi, Klasifikasi, Ukuran, Satuan** |
| **Pasal 7** | **Metadata:** Informasi terstruktur yang mendeskripsikan isi dan sumber data dalam format baku (di BPS selaras dengan **SIRUSA**: `MS-Keg`, `MS-Var`, `MS-Ind`) |
| **Pasal 9 & Pasal 37** | **Interoperabilitas (Pasal 9):** Konsisten sintaks/struktur/semantik + **format terbuka terbaca mesin** (JSON/CSV/XML, **bukan** PDF hasil scan). **Pasal 37:** Akses data antar-instansi lewat Portal SDI **bebas biaya (gratis) dan tanpa MoU/PKS** |
| **Pasal 10 & Pasal 16** | **Kode Referensi & Data Induk:** Bentuk kode serta Instansi Pusat yang bertindak sebagai **Walidata** atas kode tersebut wajib dibahas & disepakati di **Forum SDI Tingkat Pusat** (mengikat seluruh data Produsen Data) |
| **Pasal 12, 16, 17, 28, 30** | **Peran Kementerian PPN/Bappenas:** Ketua Dewan Pengarah (Pasal 12), asal Koordinator Forum SDI Pusat (Pasal 16), kedudukan Sekretariat SDI Pusat (Pasal 17), serta penetap **Data Prioritas & Rencana Aksi** (Pasal 28 & 30) |
| **Pasal 13 & Pasal 20** | **Pembina Data Pusat (Pasal 13):** **BPS** (Statistik), **BIG** (Geospasial), **Kemenkeu** (Keuangan Negara). **Pembina Data Daerah (Pasal 20):** Statistik oleh **Instansi Vertikal BPS daerah**; Geospasial oleh **Instansi Daerah Pengelola Simpul Jaringan JIGN** |
| **Pasal 21–24** | **1 Walidata Daerah** per Pemda (Pasal 21, umumnya Diskominfo); **Walidata Pendukung** di OPD atas penugasan Kepala Daerah (Pasal 22); **Produsen Data** adalah perangkat daerah penghasil data (Pasal 23–24) |
| **Pasal 34–35** | **Pemeriksaan Data:** Data reguler diperiksa kesesuaian prinsip SDI oleh **Walidata** (Pasal 34); khusus **Data Prioritas**, hasil pemeriksaan Walidata wajib disampaikan ke **Pembina Data untuk diperiksa kembali** (Pasal 35) |

### Checklist Troubleshooting SQL & Database

1. **Urutan Eksekusi Logis SQL:** `FROM/JOIN (ON)` → `WHERE` → `GROUP BY` → `HAVING` → `SELECT` → `Window (OVER)` → `DISTINCT` → `ORDER BY` → `LIMIT`.
2. **Filter `LEFT JOIN`:** Kondisi tabel kanan di `WHERE` membuang baris tak berpasangan (`NULL` gagal uji = `UNKNOWN`) dan mengubahnya menjadi `INNER JOIN`; taruh di **`ON`** agar baris tabel kiri tetap muncul dengan `COUNT(col) = 0`.
3. **Subquery `NOT IN` vs `NULL`:** Satu saja nilai `NULL` dalam daftar `NOT IN` membuat `x != NULL` bernilai `UNKNOWN`, sehingga seluruh ekspresi `AND` gagal menjadi `TRUE` dan kueri mengembalikan **0 baris**! Selalu gunakan `NOT EXISTS` atau saring `IS NOT NULL`.
4. **Agregat & `NULL`:** `COUNT(*)` menghitung baris `NULL`; `COUNT(col)`, `SUM`, dan `AVG` mengabaikan `NULL` (pembagi `AVG` hanyalah jumlah baris non-`NULL`). Pada `HAVING`, `UNKNOWN OR TRUE` tetap bernilai **`TRUE`**.
5. **Anti *Division-by-Zero*:** Pakai `COALESCE(num, 0) * 100 / NULLIF(den, 0)` → jika `den = 0`, `NULLIF(0, 0)` menghasilkan `NULL` sehingga hasil pembagian adalah `NULL` tanpa galat runtime.
6. **Window Frame `ROWS` vs `RANGE`:** Tanpa klausa frame eksplisit, `OVER (ORDER BY x)` memakai default **`RANGE`** (menjumlahkan seluruh *peer group* bernilai `x` sama secara serentak!). Pakai `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` untuk akumulasi bertahap per baris fisik.
7. **B-Tree *Leftmost Prefix* & Selektivitas:** Pencarian indeks `(a, b, c)` lumpuh jika `a` absen dan berhenti menyempit setelah operator rentang (`>=`, `BETWEEN`) pada `b`. Bila mayoritas baris cocok (*low selectivity*), `Seq Scan` mengalahkan `Index Scan` karena menghindari jutaan *random I/O*.
8. **Predikat *SARGable* & *Partition Pruning*:** Jangan membungkus kolom terindeks/kunci partisi dengan `EXTRACT(...)`, `COALESCE(...)`, atau casting `::text` di `WHERE`! Ubah ke rentang setengah-terbuka (`>=` dan `<`) serta tipe data asli.
9. **`Index-Only Scan` & `Heap Fetches`:** Covering index `INCLUDE` tetap memicu *Heap Fetches* tinggi bila **Visibility Map** belum ditandai `all-visible` akibat `VACUUM` tertunda. Ingat: `VACUUM` biasa berjalan *online* untuk pakai ulang ruang, sedangkan `VACUUM FULL` menyusutkan berkas disk namun memasang **`ACCESS EXCLUSIVE` lock**.
10. **Konkurensi & *Deadlock*:** `REPEATABLE READ` PostgreSQL rentan terhadap **Write Skew** (cegah dengan **`SERIALIZABLE` SSI** atau `SELECT ... FOR UPDATE`). Putus risiko *deadlock* (`SQLSTATE 40P01`) dengan **consistent lock ordering** (urutkan ID penguncian selalu seragam di seluruh aplikasi).
MD,
    'subtopics' => [
        [
            'slug' => 'pemodelan-erd-normalisasi-dan-sql',
            'title' => 'Pemodelan ERD, Normalisasi (1NF–BCNF), RDBMS, SQL, Optimasi Kueri & MVCC',
            'summary_md' => <<<'MD'
Kuasai perancangan skema relasional dari **ERD ke skema fisikal**, uji formal **Normalisasi 1NF–BCNF**, teknik **Attribute Closure (`X⁺`)**, serta syarat **Lossless Join** dan **Dependency Preservation**. Di sisi mesin RDBMS, perdalam jebakan **Three-Valued Logic (`NOT IN`, `LEFT JOIN ON vs WHERE`, `COUNT/AVG`, `COALESCE/NULLIF`, `EXISTS`)**, **Window Functions (`ROWS` vs `RANGE`)**, **B-Tree Leftmost Prefix**, **Index-Only Scan (`Heap Fetches` / Visibility Map)**, predikat **SARGable**, **Partition Pruning**, transaksi **ACID & ANSI SQL-92 vs PostgreSQL MVCC/SSI (`Write Skew`)**, **`VACUUM` vs `VACUUM FULL`**, **Deadlock**, serta perhitungan **Backup RTO/RPO**.
MD,
            'detail_md' => <<<'MD'
### 1. Pemodelan Data: Konseptual (ERD) → Logikal (Relasional) → Fisikal

Perancangan basis data relasional berjalan melalui tiga tingkat abstraksi:

1. **Model Konseptual (ERD / *Entity-Relationship Diagram*):** Menggambarkan entitas bisnis, atribut, dan hubungan tanpa terikat merek DBMS.
   - **Entitas Kuat (*Strong Entity*) vs Entitas Lemah (*Weak Entity*):** Entitas lemah tidak punya *Primary Key* mandiri sehingga PK-nya dibentuk dari gabungan *Primary Key* entitas induk (*identifying owner*) + *partial key* (discriminator).
   - **Atribut Komposit vs *Multivalued*:** Atribut komposit (misal `alamat` → `jalan`, `kelurahan`, `kode_pos`) dipecah menjadi beberapa kolom atomik; atribut *multivalued* (misal banyak nomor telepon per responden) wajib dipindahkan ke tabel anak tersendiri agar lolos 1NF.
   - **Pemetaan Kardinalitas ke Tabel Relasional:**
     - **1:1 (*One-to-One*):** Letakkan *Foreign Key* unik pada sisi yang partisipasinya wajib/opsional sesuai akses dominan (atau gabung menjadi satu tabel jika kedua sisi berpartisipasi total).
     - **1:N (*One-to-Many*):** Letakkan *Primary Key* dari sisi `1` sebagai *Foreign Key* di sisi `N`.
     - **M:N (*Many-to-Many*):** Wajib dipecah menjadi **tabel jembatan (*associative/junction table*)** yang memuat minimal dua *Foreign Key* menuju kedua entitas induknya (sering kali gabungan keduanya menjadi *composite PK*, atau ditambah *surrogate PK* + `UNIQUE(fk1, fk2)`).
     - **Supertype / Subtype (Generalisasi/Spesialisasi):** Dapat diimplementasikan dengan pola *Single Table Inheritance* (1 tabel besar + banyak `NULL`), *Class Table Inheritance* (tabel induk + tabel anak berbagi PK), atau *Concrete Table Inheritance* (masing-masing subtipe punya tabel lengkap).
2. **Model Logikal:** Menjabarkan tabel ternormalisasi (`1NF`–`BCNF`), menentukan *Candidate Key*, *Primary Key*, *Foreign Key*, serta batasan integritas referensial (`RESTRICT`, `NO ACTION`, `CASCADE`, `SET NULL`).
3. **Model Fisikal:** Mengoptimalkan tipe data presisi (`INTEGER`/`BIGINT`, `NUMERIC(16,2)` untuk nilai uang guna mencegah galat pembulatan *floating-point*, `TIMESTAMPTZ` untuk waktu lintas zona), memilih jenis indeks (B-Tree, Hash, GIN, GiST), menyusun partisi tabel, dan mengonfigurasi *tablespace/storage*.

---

### 2. Normalisasi (`1NF`–`BCNF`), *Attribute Closure* (`X⁺`) & Sifat Dekomposisi

Normalisasi bertujuan menghilangkan redundansi agar terhindar dari tiga anomali manipulasi data:
- **Insertion Anomaly:** Tidak dapat menyisipkan data entitas baru sebelum entitas pasangannya ada.
- **Update Anomaly:** Mengubah satu fakta membutuhkan pembaruan di banyak baris sekaligus; jika terlewat terjadi inkonsistensi.
- **Deletion Anomaly:** Menghapus baris transaksi ikut menghilangkan informasi master penting yang sebenarnya masih dibutuhkan.

#### A. Definisi Formal Bentuk Normal

Istilah wajib: **Prime Attribute** adalah atribut yang menjadi anggota *minimal salah satu* *Candidate Key*. **Non-Prime Attribute** adalah atribut yang tidak masuk ke *Candidate Key* mana pun.

| Tingkat Normal | Aturan Formal | Contoh Pelanggaran Klasik |
| :--- | :--- | :--- |
| **1NF** | Domain tiap kolom bersifat **atomik** (nilai tunggal, tak terpecah), urutan baris/kolom tidak signifikan, tidak ada *repeating groups* | Kolom `daftar_hobi` berisi `'Membaca, Olahraga'` atau kolom berulang `telp_1, telp_2, telp_3` |
| **2NF** | Sudah **1NF** + setiap *non-prime attribute* bergantung fungsional **penuh** pada seluruh bagian *Candidate Key* (bebas *partial dependency*) | PK komposit `(id_survei, kode_wilayah)` memiliki atribut `nama_wilayah` yang hanya bergantung pada `kode_wilayah` |
| **3NF** | Sudah **2NF** + tidak ada *non-prime attribute* yang bergantung secara **transitif** pada *Candidate Key* (`X → Y`: jika `X` bukan superkey, maka `Y` harus berupa *prime attribute*) | `id_petugas → kode_satker` dan `kode_satker → nama_satker` berada di satu tabel (`nama_satker` bergantung transitif lewat `kode_satker`) |
| **BCNF** | Untuk setiap ketergantungan fungsional non-trivial `X → Y`, determinan **`X` wajib berupa *superkey*** (tanpa pengecualian *prime attribute*) | Relasi `Penugasan(id_petugas, kode_wilayah, kode_kegiatan)` dengan `id_petugas → kode_kegiatan` dan `(kode_wilayah, kode_kegiatan) → id_petugas` |

> **Jebakan CAT 3NF vs BCNF:** Relasi `Penugasan(id_petugas, kode_wilayah, kode_kegiatan)` memiliki dua *Candidate Key*: `(kode_wilayah, kode_kegiatan)` dan `(kode_wilayah, id_petugas)`. Karena seluruh atributnya adalah *prime attribute*, aturan `id_petugas → kode_kegiatan` **lolos 3NF**, namun **melanggar BCNF** sebab determinan `id_petugas` bukan *superkey*!

#### B. Algoritma *Attribute Closure* (`X⁺`) untuk Mencari *Candidate Key*

*Closure* dari himpunan atribut `X` terhadap himpunan dependensi fungsional `F` (dilambangkan `X⁺`) adalah himpunan seluruh atribut yang dapat ditentukan secara fungsional oleh `X` melalui aksioma Armstrong (*Reflexivity, Augmentation, Transitivity*).

Langkah sistematis mencari seluruh **Candidate Key** minimal dari relasi `R`:
1. Kelompokkan semua atribut `R` menjadi empat kelas terhadap `F`:
   - **L (*Left-only*):** hanya muncul di sisi kiri FD → **pasti masuk** di setiap *candidate key*.
   - **N (*Neither*):** tidak muncul di sisi kiri maupun kanan FD → **pasti masuk** di setiap *candidate key*.
   - **R (*Right-only*):** hanya muncul di sisi kanan FD → tidak pernah diperlukan sebagai inti penentu jika sudah tercapai dari L/N/LR.
   - **LR (*Both sides*):** muncul di kiri dan kanan FD → kandidat kombinasi penguji.
2. Bentuk himpunan inti `Core = L ∪ N`. Hitung `Core⁺`. Jika `Core⁺ = R`, maka `Core` adalah satu-satunya *Candidate Key*.
3. Jika `Core⁺ ≠ R`, gabungkan `Core` dengan kombinasi 1 atribut dari `LR`, lalu 2 atribut dari `LR`, dan seterusnya. Setiap kombinasi `K` yang memenuhi `K⁺ = R` **dan** tidak memuat subset lain yang sudah merupakan *superkey* (**syarat minimalitas**) adalah **Candidate Key**.

#### C. Sifat Dekomposisi: *Lossless Join* vs *Dependency Preservation*

Saat memecah relasi `R` menjadi `R₁` dan `R₂`, ada dua syarat mutu yang wajib diuji:

1. **Lossless Join (Non-Additive Join):** Rekonstruksi `R₁ ⋈ R₂` harus mengembalikan tepat baris `R` asli tanpa tambahan baris palsu (*spurious tuples*).
   - **Uji Matematis:** Dekomposisi biner `{R₁, R₂}` bersifat *lossless* jika dan hanya jika irisan atributnya menjadi *superkey* pada salah satu tabel hasil:
     `(R₁ ∩ R₂) → R₁` dalam `F⁺` **ATAU** `(R₁ ∩ R₂) → R₂` dalam `F⁺`.
   - **Contoh Lossy Join:** `Alokasi_Survei(id_tim, kode_prov, kode_sektor)` (`id_tim → kode_prov`, `kode_sektor → kode_prov`) dipecah ke `T₁(id_tim, kode_prov)` dan `T₂(kode_prov, kode_sektor)`. Irisannya `{kode_prov}` bukan *superkey* di `T₁` maupun `T₂`. Saat digabung dengan `NATURAL JOIN`, semua tim di provinsi X dipasangkan dengan semua sektor di provinsi X (*Cartesian product* lokal) menghasilkan **spurious tuples**!
2. **Dependency Preservation:** Seluruh aturan FD asal dalam `F` tetap dapat divalidasi secara lokal di dalam masing-masing tabel pecahan tanpa perlu melakukan `JOIN` mahal antar-tabel.
   - **Teorema Keseimbangan:**
     - **3NF** **selalu** memiliki dekomposisi yang memenuhi **Lossless Join DAN Dependency Preservation** sekaligus.
     - **BCNF** **selalu** menjamin **Lossless Join**, namun pada kasus tertentu **mengorbankan Dependency Preservation** (seperti pada kasus `Penugasan`: dipecah ke `R₁(id_petugas, kode_kegiatan)` dan `R₂(id_petugas, kode_wilayah)`, irisan `{id_petugas}` superkey di `R₁` sehingga *lossless*, tetapi FD `(kode_wilayah, kode_kegiatan) → id_petugas` terbelah lintas tabel).
3. **Denormalisasi:** Menggabungkan kembali tabel secara terencana pada lingkungan analitik *read-heavy* (Data Warehouse / *materialized reporting*) untuk memangkas jumlah `JOIN`, dengan konsekuensi pengelolaan redundansi saat penulisan.

---

### 3. SQL Mendalam, Urutan Eksekusi Logis & *Three-Valued Logic* (3VL)

#### A. Klasifikasi Perintah & Urutan Eksekusi Logis SQL

- **DDL (*Data Definition Language*):** `CREATE`, `ALTER`, `DROP`, `TRUNCATE` (pada sebagian besar DBMS menyebabkan *implicit commit* kecuali pada PostgreSQL yang mendukung DDL transaksional!).
- **DML (*Data Manipulation Language*):** `SELECT`, `INSERT`, `UPDATE`, `DELETE`, `MERGE`.
- **DCL (*Data Control Language*):** `GRANT`, `REVOKE`.
- **TCL (*Transaction Control Language*):** `BEGIN`, `COMMIT`, `ROLLBACK`, `SAVEPOINT`.

**Urutan Eksekusi Logis Kueri `SELECT`:**

```text
1. FROM & JOIN (evaluasi kondisi ON)
2. WHERE          (menyaring baris individu sebelum pengelompokan)
3. GROUP BY       (membentuk kelompok baris)
4. HAVING         (menyaring kelompok setelah fungsi agregat)
5. SELECT         (menghitung ekspresi & alias kolom)
6. Window (OVER)  (dievaluasi pada hasil setelah WHERE/GROUP BY/HAVING)
7. DISTINCT       (menghilangkan duplikasi baris hasil)
8. ORDER BY       (mengurutkan keluaran akhir; boleh pakai alias SELECT)
9. LIMIT / OFFSET (memotong jumlah baris akhir)
```

> **Implikasi Penting:** Karena `WHERE` dieksekusi sebelum `SELECT`, alias kolom yang dibuat di `SELECT` tidak dapat dirujuk di klausa `WHERE` maupun `GROUP BY` standar SQL. `WHERE` memfilter baris sebelum agregasi; `HAVING` memfilter kelompok sesudah agregasi.

#### B. Jebakan *Three-Valued Logic* (`TRUE`, `FALSE`, `UNKNOWN`)

Di SQL, `NULL` bukan nilai nol atau string kosong melainkan *penanda ketiadaan nilai*. Setiap perbandingan biasa dengan `NULL` (`x = NULL`, `x != NULL`, `x >= 80`) menghasilkan **`UNKNOWN`**, bukan `TRUE` atau `FALSE` (wajib memakai `IS NULL` / `IS NOT NULL` / `IS DISTINCT FROM`).

Tabel Kebenaran 3VL:
- `TRUE AND UNKNOWN` = **`UNKNOWN`**
- `FALSE AND UNKNOWN` = **`FALSE`**
- `TRUE OR UNKNOWN` = **`TRUE`**
- `FALSE OR UNKNOWN` = **`UNKNOWN`**
- `NOT UNKNOWN` = **`UNKNOWN`**
- **Aturan Filter:** Klausa `WHERE` dan `HAVING` **hanya meloloskan baris bernilai `TRUE`** (nilai `FALSE` dan `UNKNOWN` sama-sama ditolak!). Sebaliknya, `CHECK` constraint pada DDL hanya menolak apabila bernilai `FALSE` (meloloskan `UNKNOWN`).

#### C. Lima Jebakan SQL Paling Sering Diujikan

1. **`NOT IN` dengan Subquery yang Mengandung `NULL`:**
   - Kueri `SELECT nama FROM petugas WHERE id NOT IN (SELECT id_petugas FROM pelanggaran);` jika hasil subquery adalah `(2, NULL)`, maka SQL menjabarkannya menjadi konjungsi:
     `id != 2 AND id != NULL`.
   - Untuk `id = 2`: `FALSE AND UNKNOWN` = `FALSE`.
   - Untuk `id = 1, 3, 4`: `TRUE AND UNKNOWN` = `UNKNOWN`.
   - Karena tidak ada satu pun baris bernilai `TRUE`, kueri mengembalikan **0 baris (kosong)**! Cukup **satu** nilai `NULL` di dalam daftar `NOT IN` untuk melumpuhkan seluruh hasil.
   - **Solusi Baku:** Gunakan `NOT EXISTS (SELECT 1 FROM pelanggaran p WHERE p.id_petugas = petugas.id)` atau tambahkan `WHERE id_petugas IS NOT NULL` di subquery.

2. **`LEFT JOIN`: Kondisi Tabel Kanan pada `ON` vs `WHERE`:**
   - **Taruh di `WHERE`:** `SELECT p.kode_prov, COUNT(l.id) FROM provinsi p LEFT JOIN laporan l ON p.kode_prov = l.kode_prov WHERE l.tahun = 2025 AND l.status = 'FINAL' GROUP BY p.kode_prov;`
     → `WHERE` dievaluasi *setelah* join. Provinsi tanpa laporan memiliki `l.tahun = NULL` dan `l.status = NULL`; pengujian `NULL = 2025` menghasilkan `UNKNOWN` sehingga baris provinsi itu **gugur**! Secara efektif `LEFT JOIN` menyusut menjadi `INNER JOIN`.
   - **Taruh di `ON`:** `... LEFT JOIN laporan l ON p.kode_prov = l.kode_prov AND l.tahun = 2025 AND l.status = 'FINAL' GROUP BY p.kode_prov;`
     → Syarat dievaluasi *saat* pencocokan. Seluruh baris tabel kiri tetap dipertahankan; baris tanpa pasangan mendapat `l.id = NULL` dan `COUNT(l.id)` menghasilkan integer **`0`** (bukan `NULL`).

3. **Fungsi Agregat & `NULL` (`COUNT(*)`, `COUNT(col)`, `SUM`, `AVG`):**
   - `COUNT(*)` menghitung **semua baris** dalam grup termasuk baris yang bernilai `NULL`.
   - `COUNT(col)`, `SUM(col)`, dan `AVG(col)` **mengabaikan `NULL`**. `AVG` pada `(80, NULL, 100)` bernilai `(80 + 100) ÷ 2 = 90` (bukan dibagi 3!).
   - Jika seluruh baris dalam grup bernilai `NULL`, maka `COUNT(col) = 0`, sedangkan `SUM(col)` dan `AVG(col)` menghasilkan **`NULL`**.
   - Pada `HAVING AVG(skor) >= 80 OR COUNT(*) = 1` untuk grup tunggal bernilai `NULL`: `NULL >= 80` → `UNKNOWN`, `1 = 1` → `TRUE`, lalu `UNKNOWN OR TRUE` = **`TRUE`** sehingga grup tersebut tetap tampil!

4. **`COALESCE` & `NULLIF` untuk Mencegah *Division-by-Zero*:**
   - `COALESCE(a, b, c)`: mengembalikan argumen pertama yang bukan `NULL`.
   - `NULLIF(a, b)`: mengembalikan `NULL` jika `a = b`, selain itu mengembalikan `a`.
   - Pola aman persentase capaian: `COALESCE(realisasi, 0) * 100 / NULLIF(target, 0)`. Jika `target = 0`, `NULLIF(0, 0)` menjadi `NULL` dan pembagian oleh `NULL` menghasilkan `NULL` dengan aman tanpa galat runtime *division by zero*.

5. **`EXISTS` (*Semi-Join*) vs `INNER JOIN`, dan `UNION` vs `UNION ALL`:**
   - Pada relasi `1:N` (misal 1 kelurahan punya 2 kejadian banjir), `INNER JOIN` menduplikasi baris induk menjadi 2 baris hasil (menghitung jumlah **peristiwa**). Sebaliknya, `WHERE EXISTS (SELECT 1 FROM ...)` bekerja sebagai **semi-join**: mengevaluasi bernilai boolean per baris tabel induk (`kelurahan`) lalu berhenti mengevaluasi subquery untuk baris induk tersebut begitu kecocokan pertama ditemukan (*short-circuit*) dan lanjut ke baris induk berikutnya (menghitung jumlah **entitas induk unik**).
   - `UNION` menggabungkan dua hasil dan menghapus duplikat (menuntut tahap *Sort/Hash* ekstra); `UNION ALL` langsung menyambungkan baris tanpa deduplikasi (jauh lebih cepat jika tidak perlu penghapusan duplikat).

---

### 4. *Window Functions*: Peringkat & Jebakan *Window Frame* (`ROWS` vs `RANGE`)

*Window Function* menghitung nilai lintas sekelompok baris terkait (*window*) tanpa menciutkan jumlah baris hasil seperti `GROUP BY`:

```sql
fungsi() OVER (
    PARTITION BY kolom_kelompok
    ORDER BY kolom_urut
    ROWS|RANGE BETWEEN batas_awal AND batas_akhir
)
```

1. **Fungsi Peringkat (*Ranking Functions*):**
   - `ROW_NUMBER()`: memberi nomor urut unik berurutan tanpa pernah kembar (`1, 2, 3, 4`).
   - `RANK()`: nilai seri mendapat peringkat sama, lalu nomor berikutnya **melompat** sesuai jumlah baris seri (`1, 2, 2, 4`).
   - `DENSE_RANK()`: nilai seri mendapat peringkat sama, lalu nomor berikutnya lanjut **tanpa celah** (`1, 2, 2, 3`).
2. **Perbedaan Kritis `ROWS` vs `RANGE` (*Default Frame*):**
   - Jika Anda menulis `SUM(nominal) OVER (ORDER BY tgl)` **tanpa** menulis klausa frame eksplisit, SQL/PostgreSQL secara default menerapkan:
     **`RANGE BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`**, BUKAN `ROWS`!
   - **`ROWS`** bekerja berdasarkan **posisi baris fisik**: dua baris pada tanggal yang sama dihitung bertahap satu per satu (misal `300` lalu `600`).
   - **`RANGE`** bekerja berdasarkan **nilai logis `ORDER BY`**: semua baris yang memiliki nilai `tgl` sama dianggap satu ***peer group*** yang sama. Karena `CURRENT ROW` pada `RANGE` mencakup seluruh anggota *peer group*-nya, **seluruh baris bertanggal sama mendapat total akumulasi yang sama sekaligus** (`600` dan `600`)!
   - Aturan praktis: selalu tulis `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` secara eksplisit saat menghitung *running total* harian/transaksi jika kolom `ORDER BY` bisa duplikat.

---

### 5. Optimasi Kueri, B-Tree Composite Index, *Covering Index*, *SARGable* & *Partitioning*

#### A. B-Tree *Composite Index* & Aturan *Leftmost Prefix*

Indeks komposit `CREATE INDEX idx_kues ON kuesioner (kode_prov, tahun, status);` menyusun entri secara leksikografis dari kolom paling kiri ke kanan:

- **`WHERE kode_prov = '35' AND tahun = 2025 AND status = 'VALID'`**: memakai ketiga kolom penuh untuk *Index Seek* presisi.
- **`WHERE tahun = 2025 AND status = 'VALID'`**: kolom paling kiri (`kode_prov`) absen → nilai `tahun = 2025` tersebar di seluruh cabang provinsi; B-Tree standar tidak bisa melakukan *seek* (jatuh ke `Seq Scan`).
- **`WHERE kode_prov = '35' AND tahun >= 2023 AND status = 'VALID'`**: operator **range** (`>=`, `>`, `<`, `<=`, `BETWEEN`, `LIKE 'abc%'`) pada `tahun` membuat nilai `status` di dalam rentang tidak lagi kontigu → batas *seek* B-Tree **berhenti di `tahun`**, sedangkan `status = 'VALID'` hanya dievaluasi sebagai filter sekunder!
- **`WHERE kode_prov = '35' AND status = 'VALID'`**: masih bisa memanfaatkan kolom paling kiri (`kode_prov`) untuk menyempitkan slice pohon, lalu menyaring `status` secara residual.

#### B. Mengapa Planner Memilih `Seq Scan` Padahal Indeks Tersedia?

Query optimizer berbasis biaya (*cost-based planner*) membandingkan biaya I/O halaman. Jika suatu nilai predikat memiliki **selektivitas rendah** (misal `'Kawin'` mencakup 62% dari 2 juta baris dan tersebar di hampir semua halaman tabel), `Index Scan` harus membaca halaman B-Tree ditambah jutaan lompatan **random I/O** ke *heap page*. Sebaliknya, **`Seq Scan`** membaca seluruh tabel sekali jalan memakai **sequential I/O** berkecepatan tinggi plus *OS read-ahead*, sehingga jauh lebih cepat! Indeks B-Tree tetap mendukung tipe teks dan `SELECT *`, namun hanya efektif apabila predikat cukup selektif.

#### C. *Covering Index*, `Index-Only Scan` & *Visibility Map* (`Heap Fetches`)

```sql
CREATE INDEX idx_cov ON survei (kode_prov, tahun) INCLUDE (jumlah_penduduk);
```

- Klausa **`INCLUDE`** menyimpan kolom non-kunci (`jumlah_penduduk`) di *leaf page* B-Tree agar kueri `SELECT tahun, SUM(jumlah_penduduk) WHERE kode_prov = '35' GROUP BY tahun` dapat dilayani melalui **`Index Only Scan`** tanpa membaca tabel utama (*heap*).
- **Jebakan `Heap Fetches` Tinggi:** Struktur B-Tree PostgreSQL **tidak menyimpan info transaksi MVCC (`xmin`/`xmax`)**. Mesin bergantung pada **Visibility Map (VM)** untuk mengetahui apakah seluruh baris pada suatu halaman tabel sudah terlihat oleh semua transaksi aktif (**`all-visible`**). Jika banyak `INSERT/UPDATE` terjadi sementara **`VACUUM` / `autovacuum` tertunda**, VM belum bertanda *all-visible* → `Index Only Scan` terpaksa melompat ke heap untuk mengecek visibilitas (**`Heap Fetches` membengkak**) dan kueri tetap lambat! Jalankan `VACUUM` agar VM terbarui dan `Heap Fetches` mendekati nol.

#### D. Predikat *SARGable* (*Search ARGument-able*)

Suatu predikat bersifat **SARGable** apabila mesin basis data dapat membandingkan nilai mentah kolom langsung di dalam struktur indeks B-Tree:
- **Non-SARGable (Gagal Indeks):** `WHERE EXTRACT(YEAR FROM waktu_entri) = 2025 AND COALESCE(kode_petugas, '') = 'P099'` atau `WHERE LOWER(nama) = 'andi'` atau `WHERE nama LIKE '%budi%'`.
- **SARGable (Memakai Indeks B-Tree):**
  ```sql
  WHERE waktu_entri >= '2025-01-01'
    AND waktu_entri <  '2026-01-01'
    AND kode_petugas = 'P099'
  ```
  (Rentang setengah-terbuka `>=` dan `<` memanfaatkan indeks mentah pada `waktu_entri`, dan kesamaan langsung `= 'P099'` otomatis menyingkirkan `NULL` tanpa perlu `COALESCE`).

#### E. *Table Partitioning*, *Partition Pruning* & Spasial PostGIS

- **Partisi Deklaratif PostgreSQL:** `PARTITION BY RANGE (tahun_data)` (deret waktu/angka), `PARTITION BY LIST (kode_prov)` (kategori diskret), atau `PARTITION BY HASH (id_responden)`.
- **Partition Pruning (`enable_partition_pruning = on`):** Melewati partisi yang tidak relevan saat rencana eksekusi maupun runtime.
- **Jebakan Casting Kunci Partisi:** `WHERE tahun_data::text = '2025'` pada kolom kunci `INTEGER` **melumpuhkan *partition pruning*** sehingga seluruh partisi (misal 11 partisi) ikut dipindai! Ubah menjadi `WHERE tahun_data = 2025`. Catatan: `COUNT(*)` dan `COUNT(1)` identik dan sama-sama mendukung *partition pruning*.
- **PostGIS untuk Data Spasial BPS/BIG:** Gunakan indeks spasial **`GiST`** pada kolom `geometry`/`geography`. Gunakan **`ST_Transform(geom, 4326)`** untuk memproyeksikan ulang koordinat secara matematis ke sistem koordinat baku (misal WGS84 / EPSG:4326); **jangan** memakai `ST_SetSRID` pada geometri berproyeksi berbeda karena `ST_SetSRID` hanya menimpa label metadata tanpa menghitung ulang angka koordinat sehingga poligon tetap bergeser!

---

### 6. Transaksi ACID, Isolasi ANSI SQL-92 vs MVCC/SSI, *VACUUM*, *Deadlock* & Backup (`RTO`/`RPO`)

#### A. Prinsip ACID

- **Atomicity:** Seluruh pernyataan dalam transaksi berjalan tuntas atau dibatalkan seluruhnya (*all-or-nothing*, dijaga log *WAL/Undo*).
- **Consistency:** Transaksi membawa basis data dari satu keadaan valid ke keadaan valid lain dengan mematuhi seluruh constraint (`PK`, `FK`, `CHECK`, `UNIQUE`, trigger).
- **Isolation:** Eksekusi transaksi paralel tidak saling mengganggu integritas baca/tulis sesuai level isolasi.
- **Durability:** Setelah `COMMIT` sukses, perubahan bertahan permanen meski terjadi mati listrik (*WAL flush / fsync*).

#### B. Anomali Konkurensi: Matriks ANSI SQL-92 vs Implementasi MVCC/SSI PostgreSQL

- **Dirty Read:** Membaca perubahan data milik transaksi lain yang belum `COMMIT` (bisa di-*rollback*).
- **Non-Repeatable Read:** Membaca ulang baris yang sudah ada dalam transaksi sama menghasilkan nilai berbeda karena transaksi lain sudah meng-`UPDATE`/`DELETE` dan `COMMIT`.
- **Phantom Read:** Mengevaluasi ulang kueri kondisi rentang dalam transaksi sama memunculkan **baris baru** akibat transaksi lain meng-`INSERT` dan `COMMIT`.
- **Lost Update:** Dua transaksi membaca nilai sama lalu menimpa baris sama sehingga pembaruan pertama hilang.
- **Write Skew:** Dua transaksi membaca premis bersama dari snapshot yang sama (misal `COUNT(on_duty) = 2`), lalu memperbarui **baris yang berbeda/disjoint** (T1 ubah `Andi = OFF`, T2 ubah `Budi = OFF`). Keduanya sukses `COMMIT` dan melanggar aturan bisnis (`0 on_duty`)!
  - Di **PostgreSQL `REPEATABLE READ`** (*Snapshot Isolation*), konflik hanya dicek jika dua transaksi menyentuh **baris yang sama** (*first-committer-wins* → sudah mencegah Dirty, Non-Repeatable, Phantom Read, dan Lost Update), **tetapi tetap rentan terhadap Write Skew**!
  - Solusi pencegah *Write Skew* di PostgreSQL: naikkan ke **`SERIALIZABLE`** (**SSI — *Serializable Snapshot Isolation*** yang mendeteksi siklus ketergantungan baca-tulis dan membatalkan satu transaksi dengan `SQLSTATE 40001`), atau gunakan penguncian pesimis eksplisit **`SELECT ... FOR UPDATE`**.

#### C. MVCC, *Dead Tuple*, *Table Bloat* & `VACUUM` vs `VACUUM FULL`

Pada arsitektur **MVCC (*Multi-Version Concurrency Control*)** PostgreSQL, perintah `UPDATE` tidak menimpa baris lama secara *in-place*, melainkan menandai `xmax` pada baris lama (**dead tuple**) dan menulis versi baru (`xmin`). Jika `autovacuum` dimatikan pada tabel berfrekuensi `UPDATE` tinggi, *dead tuple* menumpuk menjadi **table bloat** (misal 2 GB aktif membengkak ke 28 GB) serta mengancam **Transaction ID (XID) wraparound**:

| Aspek | `VACUUM` (Biasa / Autovacuum) | `VACUUM FULL` |
| :--- | :--- | :--- |
| **Mekanisme** | Membersihkan *dead tuple*, menandai ruang bebas di *Free Space Map (FSM)* untuk dipakai ulang, memperbarui *Visibility Map* | Menulis ulang seluruh tabel menjadi berkas baru yang padat bersih lalu menghapus berkas lama |
| **Pengembalian Ruang Disk ke OS** | Umumnya **tidak** menyusutkan file OS (kecuali halaman kosong tepat di ujung akhir berkas) | **Ya**, menyusutkan berkas fisik kembali ke ukuran data aktif |
| **Kunci (*Lock*)** | Berjalan **online** tanpa memblokir `SELECT`, `INSERT`, `UPDATE`, `DELETE` | Mengambil **`ACCESS EXCLUSIVE` lock** yang **memblokir seluruh baca & tulis** selama berjalan |

#### D. *Explicit Locking* & Penanganan *Deadlock*

- `SELECT` biasa di PostgreSQL tidak memasang *row lock* (pembaca tidak memblokir penulis dan sebaliknya berkat MVCC).
- Penguncian baris eksplisit menggunakan `SELECT ... FOR UPDATE`, `FOR SHARE`, ditambah opsi `NOWAIT` (langsung error jika terkunci) atau `SKIP LOCKED` (antrean pekerja).
- **Mekanisme *Deadlock*:** T1 mengunci baris A lalu meminta B, sementara T2 mengunci B lalu meminta A. Setelah menunggu selama `deadlock_timeout` (default 1 detik), detektor PostgreSQL menelusuri ***wait-for graph***, menemukan siklus, dan membatalkan (**abort/rollback**) salah satu transaksi sebagai ***deadlock victim*** (`SQLSTATE 40P01`) agar transaksi satunya lanjut (bukan membatalkan keduanya atau mengeskalasi ke lock tabel).
- **Pencegahan Baku Aplikasi:** **Consistent Lock Ordering** — pastikan seluruh alur kode selalu mengunci kumpulan baris dalam urutan deterministik yang sama (misal urut berdasarkan `id` terkecil ke terbesar).

#### E. Strategi *Backup*, *PITR* & Metrik *Disaster Recovery* (`RTO` / `RPO`)

- **Full Backup:** Salinan lengkap seluruh basis data pada satu titik waktu.
- **Differential Backup:** Menyimpan seluruh perubahan sejak **Full Backup terakhir** (ukuran tumbuh tiap hari hingga Full berikutnya; pemulihan cukup memuat *1 Full terakhir + 1 Differential terakhir*).
- **Incremental Backup:** Menyimpan perubahan sejak **backup terakhir jenis apa pun** (ukuran paling kecil/cepat dibuat; pemulihan butuh *1 Full terakhir + seluruh rantai Incremental berurutan*).
- **WAL Archiving & PITR (*Point-in-Time Recovery*):** Menyimpan log transaksi (*Write-Ahead Log*) secara kontinu agar sistem dapat memutar ulang transaksi (*WAL replay*) sesudah pemulihan backup fisik.
- **RPO (*Recovery Point Objective*):** Batas maksimal data hilang yang ditoleransi; ditentukan oleh interval pengarsipan log/replikasi terdekat (misal arsip WAL per 15 menit berarti RPO maksimal = **15 menit**, bukan jadwal Differential 24 jam).
- **RTO (*Recovery Time Objective*):** Total waktu henti pemulihan (`Waktu Provisi Server + Waktu Restore Backup Fisik + Waktu Replay WAL`).
MD,
            'key_points' => [
                'Normalisasi: 1NF = atomik; 2NF = bebas partial dependency; 3NF = bebas transitive dependency; BCNF = tiap determinan wajib superkey',
                '3NF selalu menjaga Lossless Join dan Dependency Preservation; BCNF menjamin Lossless Join tetapi dapat mengorbankan Dependency Preservation',
                'Lossless Join terjadi hanya bila irisan R1 dan R2 menjadi superkey pada minimal salah satu tabel pecahan (mencegah spurious tuples)',
                'Urutan logis SQL: FROM/JOIN -> WHERE -> GROUP BY -> HAVING -> SELECT -> Window -> DISTINCT -> ORDER BY -> LIMIT',
                'Jebakan 3VL: NOT IN terhadap subquery berisi satu saja nilai NULL selalu mengembalikan 0 baris; gunakan NOT EXISTS sebagai pengganti aman',
                'Filter tabel kanan LEFT JOIN pada WHERE menggugurkan baris tak berpasangan menjadi INNER JOIN; taruh pada ON agar COUNT(col) bernilai 0',
                'Default window frame saat ada ORDER BY adalah RANGE (menjumlahkan seluruh peer group sekaligus); pakai ROWS untuk akumulasi per baris fisik',
                'B-Tree composite index berhenti menyempitkan seek setelah kolom paling kiri absen atau setelah operator range (>=, BETWEEN); hindari fungsi/casting agar SARGable dan Partition Pruning aktif',
                'Covering index (INCLUDE) tetap memicu Heap Fetches tinggi apabila Visibility Map belum all-visible akibat tertundanya VACUUM',
                'PostgreSQL REPEATABLE READ mencegah Dirty/Non-Repeatable/Phantom/Lost Update tetapi rentan Write Skew; cegah dengan SERIALIZABLE (SSI) dan cegah deadlock via consistent lock ordering',
            ],
        ],
        [
            'slug' => 'dmbok-data-warehouse-dan-satu-data',
            'title' => 'DAMA-DMBOK2, Data Warehouse/Lakehouse, NoSQL, Satu Data Indonesia & Privasi',
            'summary_md' => <<<'MD'
Pelajari kerangka tata kelola **DAMA-DMBOK2** (11 *Knowledge Areas*, peran *Data Governance Council*, *Data Steward*, *Data Custodian*, serta 6 Dimensi Kualitas Data & *Data Lineage*), arsitektur **Data Warehouse Kimball & Inmon** (*Conformed Dimensions*, *Drill-Across*, *Surrogate Key*, SCD Type 0–6, 4 jenis *Fact Table*, aditivitas measure, operasi OLAP), basis data modern (**Columnar, Graph Index-Free Adjacency, Time-Series, Wide-Column Cassandra, Data Lakehouse, 4 Gaya MDM**), regulasi **Satu Data Indonesia (Perpres No. 39 Tahun 2019)**, **SIRUSA & GSBPM v5.1**, hingga privasi data mikro (**k-Anonymity, l-Diversity, t-Closeness, Differential Privacy, SDC & UU PDP No. 27 Tahun 2022**).
MD,
            'detail_md' => <<<'MD'
### 1. Tata Kelola Data (DAMA-DMBOK2), Peran & Kualitas Data

#### A. Roda 11 *Knowledge Areas* DAMA-DMBOK2

**Data Governance** berada tepat di pusat roda (*hub*), menyelaraskan pengawasan, kebijakan, dan standar terhadap sepuluh area pengetahuan di sekelilingnya:

1. **Data Governance (Pusat):** Perencanaan, pengawasan, kebijakan, standar, kepatuhan, dan resolusi isu tata kelola lintas unit.
2. **Data Architecture:** Cetak biru model enterprise, integrasi sistem sumber, dan aliran data organisasi.
3. **Data Modeling & Design:** Perancangan model konseptual, logikal, dan fisikal (ERD / Dimensional).
4. **Data Storage & Operations:** Manajemen DBA fisik, performa, tuning, ketersediaan, serta *backup/recovery*.
5. **Data Security:** Klasifikasi kerahasiaan, otentikasi/otorisasi (*Least Privilege*), enkripsi, *masking*, serta audit akses.
6. **Data Integration & Interoperability:** Pipeline ETL/ELT, API pertukaran data, streaming, dan virtualisasi.
7. **Document & Content Management:** Pengelolaan arsip tidak terstruktur, dokumen cetak/digital, serta retensi dokumen.
8. **Reference & Master Data:** Pengelolaan kode referensi standar dan *Golden Record* entitas inti (penduduk, perusahaan, wilayah).
9. **Data Warehousing & Business Intelligence (DW/BI):** Penyediaan repositori analitik historis, OLAP, dan dasbor keputusan.
10. **Metadata:** Kamus data, glosarium bisnis, katalog teknis, serta **Data Lineage** (riwayat asal-usul dan transformasi metrik dari sumber hingga publikasi).
11. **Data Quality:** *Data profiling*, pendefinisian aturan validasi, pemantauan skor kualitas, dan pembersihan (*cleansing*).

> **Jebakan Klasik Pemetaan Audit ke DMBOK2:**
> - Kode wilayah fiktif & duplikasi entitas rumah tangga → pelanggaran **Data Quality** (`Validity`, `Accuracy`, `Uniqueness`).
> - Kolom NIK terbaca tanpa otorisasi/masking atau koneksi DB memakai akun `superuser` → pelanggaran **Data Security**.
> - Tidak bisa melacak asal sumber maupun riwayat rumus transformasi metrik (*data lineage*) → pelanggaran **Metadata**.

#### B. Pembagian Peran Tata Kelola Data

| Peran DMBOK2 | Tanggung Jawab Utama | Contoh Konteks Instansi |
| :--- | :--- | :--- |
| **Data Governance Council (DGC)** | Dewan pengarah eksekutif lintas unit: menetapkan kebijakan tata kelola strategis, menyetujui standar data bersama, dan memutus konflik antar-unit kerja | Rapat pimpinan lintas kedeputian/unit menyepakati struktur kode jabatan baku |
| **Data Steward** | Pengelola domain data sehari-hari pada aspek bisnis-semantik: menjaga definisi glosarium, aturan validasi, dan kualitas domain tertentu | Penanggung jawab definisi, aturan validasi, dan kebersihan domain data kepegawaian atau statistik tertentu |
| **Data Custodian / DBA** | Pengelola infrastruktur teknis tempat data tinggal: manajemen penyimpanan, indeks, enkripsi fisik, hak akses teknis, dan *backup/recovery* | DBA PostgreSQL / pengelola server repositori data |

#### C. Enam Dimensi Kualitas Data, *Profiling* & *Lineage*

1. **Accuracy (*Akurasi*):** Sejauh mana data mencerminkan kondisi objek di dunia nyata secara tepat.
2. **Completeness (*Kelengkapan*):** Persentase elemen/baris wajib yang terisi (tidak hilang/`NULL` tak terduga).
3. **Consistency (*Konsistensi*):** Keselarasan nilai antarkolom dalam satu tabel, antartabel, maupun lintas sistem (misal kode kecamatan sama antara tabel usaha dan tabel peta).
4. **Timeliness (*Ketepatan Waktu*):** Ketersediaan data tepat sesuai jadwal kebutuhan analisis/operasional.
5. **Validity (*Validitas*):** Kepatuhan nilai terhadap format, tipe data, rentang nilai, atau daftar referensi sah (misal kode KBLI/kecamatan resmi).
6. **Uniqueness (*Keunikan*):** Bebas dari duplikasi catatan entitas yang sama pada tingkat granularitas yang ditetapkan.

Aktivitas pendukungnya meliputi **Data Profiling** (inspeksi statistik awal atas distribusi, kardinalitas, nilai ekstrem, dan pola format data mentah sebelum ETL) serta **Data Lineage** (jejak asal-usul hingga transformasi akhir suatu metrik).

---

### 2. Data Warehouse (Inmon & Kimball), SCD (0–6), *Fact Grains* & OLAP

#### A. OLTP vs OLAP / Data Warehouse (Bill Inmon)

Bill Inmon mendefinisikan **Data Warehouse** melalui 4 pilar: **Subject-Oriented** (berorientasi subjek analisis seperti perdagangan/kependudukan, bukan aplikasi transaksi), **Integrated** (penyeragaman kode, satuan, dan skema lintas sumber), **Time-Variant** (menyimpan deret waktu historis tahunan), dan **Non-Volatile** (data yang masuk untuk analisis bersifat stabil/tidak diubah-hapus acak seperti transaksi operasional).

| Dimensi Pembanding | OLTP (*Operasional Harian*) | OLAP / Data Warehouse (*Analitik*) |
| :--- | :--- | :--- |
| **Fokus Penggunaan** | Transaksi atomik real-time (CAPI, entri layanan) | Agregasi historis, tren, komparasi lintas waktu/wilayah |
| **Desain Skema** | Sangat ternormalisasi (**3NF / BCNF**) | Denormalisasi terstruktur (**Star / Snowflake Schema**) |
| **Pola Operasi** | Banyak `INSERT/UPDATE/DELETE` baris kecil + `SELECT` titik | *Bulk load* periodik + `SELECT` pemindaian jutaan baris |
| **Cakupan Waktu** | Kondisi terkini (*current state*) | Histori jangka panjang (*time-variant*) |

#### B. *Star Schema*, *Snowflake*, *Conformed Dimensions* & *Drill-Across*

- **Star Schema:** Satu tabel fakta di tengah terhubung langsung ke tabel-tabel dimensi yang **didenormalisasi** (1 tingkat join). Sangat cepat dibaca kueri BI.
- **Snowflake Schema:** Tabel dimensi dinormalisasi menjadi beberapa sub-dimensi berhierarki (hemat ruang atribut deskriptif, tetapi membutuhkan lebih banyak `JOIN`).
- **Enterprise Data Warehouse Bus Architecture (Kimball):** Berbagai *Data Mart* departemental (misal `Mart_Pendidikan` dan `Mart_Tenaga_Kerja`) disatukan melalui **Conformed Dimensions** (`dim_wilayah`, `dim_waktu`) yang memiliki *surrogate key*, definisi atribut, dan granularitas identik.
- **Larangan *Fact-to-Fact Join* & Solusi *Drill-Across*:** Menggabungkan dua tabel fakta berbeda secara langsung memicu **fan trap / chasm trap** (perkalian baris dan pelambungan angka agregat!). Solusi bakunya adalah **Drill-Across**: mengagregasi setiap tabel fakta secara terpisah sampai pada level *grain* **Conformed Dimension** yang sama, lalu menggabungkan kedua hasil agregasi melalui kunci dimensi yang sepadan.

#### C. *Surrogate Key* vs *Natural Key* & *Junk Dimension*

- Dalam gudang data Kimball, setiap dimensi memiliki **Surrogate Key** (*integer* buatan berurutan di DWH, misal `sk_komoditas`) yang terpisah dari **Natural Key** sistem sumber (misal `kode_hs`).
- Pada dimensi **SCD Type 2**, satu *natural key* (`2701`) memiliki **banyak baris versi** sepanjang waktu. Oleh sebab itu, tabel fakta wajib mereferensikan `sk_komoditas` spesifik versi saat kejadian berlangsung.
- **Jebakan Klasik:** Jika tabel fakta masih men-join ke dimensi memakai `natural key` ditambah `WHERE d.is_current = TRUE`, seluruh fakta tahun 2021 ikut tertimpa kategori terbaru tahun 2024 — secara efektif meruntuhkan SCD Type 2 menjadi Type 1!
- **Junk Dimension:** Teknik menggabungkan banyak kolom *flag* atau indikator berkardinalitas rendah (`is_online`, `status_valid`, `metode_bayar`) ke dalam satu tabel dimensi gabungan kecil agar tabel fakta tidak dipenuhi puluhan kolom *foreign key* kecil.

#### D. *Slowly Changing Dimensions* (SCD Type 0, 1, 2, 3, 4, dan 6)

1. **SCD Type 0 (*Retain Original*):** Nilai atribut tidak pernah diubah setelah pertama kali masuk.
2. **SCD Type 1 (*Overwrite*):** Menimpa langsung nilai lama dengan nilai baru di baris yang sama (histori hilang).
3. **SCD Type 2 (*Add New Row*):** Menutup baris versi lama (`effective_end_date`, `is_current = FALSE`) dan menyisipkan baris versi baru dengan **surrogate key baru** (`is_current = TRUE`). Menyimpan riwayat penuh lintas waktu.
4. **SCD Type 3 (*Add New Column*):** Menambahkan kolom berdampingan di baris yang sama (misal `previous_skala` dan `current_skala`). Hanya mampu melacak riwayat terbatas (biasanya 1 tingkat sebelumnya) tanpa baris versi.
5. **SCD Type 4 (*Mini-Dimension / Outrigger History*):** Khusus mengatasi ***rapidly changing monster dimensions*** (tabel dimensi jutaan baris dengan segelintir atribut yang berubah setiap bulan/minggu). Atribut cepat berubah dipisahkan ke *mini-dimension* tersendiri (berisi kombinasi band/nilai diskret terbatas) yang ditautkan langsung lewat *surrogate key* terpisah di tabel fakta agar dimensi inti tidak membengkak ratusan juta baris.
6. **SCD Type 6 (*Hybrid 1 + 2 + 3*):** Menggabungkan tiga kebutuhan dalam satu tabel dimensi: (a) membuat baris versi baru bertanggal efektif seperti **Type 2**, (b) memperbarui kolom `current_nilai` di seluruh baris milik entitas yang sama seperti **Type 1**, dan (c) menyertakan kolom `previous_nilai` seperti **Type 3** untuk perbandingan langsung satu langkah sebelumnya dalam satu baris tanpa *self-join*.

#### E. Empat Jenis Tabel Fakta, Aditivitas & Operasi OLAP

- **Empat Jenis Tabel Fakta:**
  1. **Transaction Fact Table:** 1 baris per kejadian atomik pada satu titik waktu, bersifat *insert-only*, 1 FK tanggal kejadian.
  2. **Periodic Snapshot Fact Table:** 1 baris per entitas pada interval kalender tetap (harian/bulanan), merekam saldo/posisi di akhir periode.
  3. **Accumulating Snapshot Fact Table:** 1 baris mewakili 1 siklus proses utuh dengan awal dan akhir jelas (misal perjalanan bundel kuesioner lapangan → kabupaten → entri → validasi pusat). Memiliki **banyak FK tanggal milestone** (awalnya kunci `Unknown` lalu di-`UPDATE` bertahap) serta metrik durasi (*lag times*).
  4. **Factless Fact Table:** Menghubungkan dimensi tanpa menyimpan metrik angka sama sekali (mencatat peristiwa seperti kehadiran diklat atau cakupan kelayakan).
  *(Catatan: **Consolidated Fact Table** menggabungkan beberapa proses bisnis yang ber-grain sama ke satu tabel fakta untuk mempercepat analisis).*
- **Tiga Sifat Aditivitas Measure:**
  1. **Fully Additive:** Sah dijumlahkan (`SUM`) di seluruh dimensi (waktu, wilayah, produk) — contoh: `volume_keluar_kg`, `nilai_ekspor`.
  2. **Semi-Additive:** Sah di-`SUM` lintas dimensi non-waktu (wilayah, gudang, komoditas) pada periode yang sama, tetapi **tidak boleh di-`SUM` lintas waktu** — contoh: `stok_akhir_kg`, `jumlah_penduduk`. Gunakan `LAST` atau `AVG` lintas waktu.
  3. **Non-Additive:** **Tidak boleh di-`SUM`** di dimensi mana pun — contoh: `harga_rata_per_kg`, `rasio`, `persentase`. Agregasi wajib dihitung ulang dari pembilang dan penyebut (`SUM(nilai) ÷ SUM(volume)`).
- **Operasi Kubus OLAP:**
  - **Drill-down:** Menuruni hierarki dimensi dari agregat kasar ke level lebih rinci (`Provinsi → Kabupaten`, `Tahun → Kuartal`).
  - **Roll-up:** Menaiki hierarki dimensi ke level agregasi lebih tinggi/kasar (`Bulan → Kuartal → Tahun`).
  - **Slice:** Memotong kubus dengan memilih satu nilai pada **satu** dimensi saja.
  - **Dice:** Menyaring subset nilai pada **dua atau lebih** dimensi sekaligus membentuk subkubus baru.
  - **Pivot (Rotate):** Memutar orientasi sumbu tampilan (menukar dimensi baris menjadi judul kolom atau sebaliknya).
  - **Drill-across:** Menggabungkan metrik dari dua atau lebih tabel fakta berbeda melalui *Conformed Dimensions*.
  - **Drill-through:** Menembus kubus agregat turun langsung ke baris rincian data transaksi sumber di luar kubus.
- **Data Ingestion (PermenPANRB 32/2020):** **Data Crawling** (ekstraksi otomatis halaman web/dokumen), **Data Feeding** (aliran data berkelanjutan dari API/stream), dan **Data Loading** (pemuatan data terstruktur ke repositori target).

---

### 3. Penyimpanan Skala Besar, NoSQL, Data Lakehouse & MDM

#### A. Pemetaan Mesin Penyimpanan Modern

1. **Column-Oriented Database (ClickHouse, Amazon Redshift, BigQuery, Apache Parquet):**
   - Menyimpan nilai setiap kolom secara berurutan di blok disk terpisah.
   - Unggul untuk tabel lebar (misal 90 kolom × 4 miliar baris) yang kuerinya hanya membaca 4 kolom numerik: cukup memindai 4 kolom tersebut (**projection pushdown**), mengeksekusi operasi vektor CPU (**vectorized execution**), serta mencapai kompresi sangat padat karena seluruh data dalam satu blok bertipe homogen (misal *RLE* atau *dictionary encoding*), ditambah *zone maps* (`min-max`) untuk *data skipping*.
   - Kelemahan: tidak efisien untuk `UPDATE`/`DELETE` baris satuan berfrekuensi tinggi.
2. **Graph Database (Neo4j) — *Index-Free Adjacency*:**
   - Setiap simpul (*node*) menyimpan penunjuk (*pointer*) fisik langsung menuju daftar hubungan dan simpul tetangganya.
   - Penelusuran jalur dalam (6–10 *hops*, seperti mendeteksi kepemilikan silang penerima subsidi) berbiaya `O(1)` per lompatan dan hanya bergantung pada derajat subgraf lokal, jauh mengungguli `WITH RECURSIVE` CTE pada RDBMS yang harus menelusuri indeks B-Tree `O(log N)` berulang kali dan mengalami ledakan himpunan antara. Tetap mendukung transaksi ACID penuh.
3. **Time-Series Database (TimescaleDB, InfluxDB):**
   - Dirancang untuk beban tulis kronologis *append-only* berkecepatan tinggi (misal 40.000 titik/detik) melalui: (a) **partisi waktu otomatis (*chunks/hypertables*)**, (b) **kompresi spesifik deret waktu** (**delta-of-delta** untuk stempel waktu dan **Gorilla/XOR** untuk bilangan desimal mengapung hingga ~90% hemat ruang), (c) *continuous aggregates*, dan (d) kebijakan retensi yang menghapus data kedaluwarsa dengan **`DROP` partisi secara instan** tanpa menimbulkan *dead tuple bloat* maupun penguncian `VACUUM FULL`.
4. **Wide-Column Store (Apache Cassandra) — *Partition Key* & Anti-Hotspot:**
   - Pada Cassandra, deklarasi `PRIMARY KEY ((k1, k2), c1, c2)` menempatkan elemen dalam kurung dalam pertama sebagai **Partition Key** (penentu node fisik di *token ring* melalui *consistent hashing*), dan kolom setelahnya sebagai **Clustering Columns** (penentu urutan sortasi di dalam partisi pada disk).
   - **Kasus Hotspot:** Jika `PRIMARY KEY ((kode_prov), waktu_kirim, id_petugas)` dipakai untuk 100 juta log CAPI/hari, hanya ada ~38 nilai provinsi sehingga data Jawa Barat menumpuk masif di satu partisi/node tunggal (**hot partition / unbounded partition growth**).
   - **Perbaikan Baku:** Tambahkan komponen waktu pada *partition key* (**time-bucketing composite partition key**), misal `PRIMARY KEY ((kode_prov, tanggal_hari), waktu_kirim, id_petugas)`. Catatan jebakan: menambah indeks sekunder (2i lokal per node), menukar urutan *clustering column*, menaikkan *Replication Factor*, atau mengganti strategi *compaction* **tidak** memecah ukuran partisi atau menghilangkan *hotspot* di node pemilik kunci!

#### B. Data Lake vs Data Lakehouse

| Aspek | Data Lake Tradisional (Parquet/CSV di Object Storage) | Data Lakehouse (Delta Lake / Apache Iceberg / Apache Hudi) |
| :--- | :--- | :--- |
| **Metadata Transaksi** | Tidak ada; mengandalkan *listing* direktori/folder | Memiliki **Transaction Log & Snapshot Metadata Layer** |
| **Konkurensi Baca–Tulis** | Rawan membaca file parsial saat job Spark sedang menulis | **ACID Snapshot Isolation**: pembaca hanya melihat snapshot yang sudah `COMMIT` |
| **Mutasi Baris (UU PDP)** | Gagal `DELETE/UPDATE` 1 baris tanpa menulis ulang seluruh folder | Mendukung **row-level `DELETE/UPDATE/MERGE`** atomik (termasuk *deletion vectors*) |
| **Fitur Histori Skema** | Tidak ada *versioning* bawaan | Mendukung **Time Travel** (kueri versi lampau) serta *schema enforcement & evolution* |

#### C. Empat Gaya Arsitektur *Master Data Management* (MDM — DAMA-DMBOK2 Bab 10)

| Gaya Arsitektur MDM | Tempat *Golden Record* | Aliran Sinkronisasi | Kapan Dipilih |
| :--- | :--- | :--- | :--- |
| **Registry Style** | Tetap tersebar di aplikasi sumber (hub hanya simpan indeks ID/*XREF*) | Hanya tautan identitas (*read-only federation*) | Aplikasi sumber tidak boleh diubah dan butuh integrasi cepat berbiaya rendah |
| **Consolidation Style** | Hub MDM pusat mengkurasi *Golden Record* | **Satu arah** dari sumber → hub → analitik/BI hilir | Untuk pelaporan/DW terpadu tanpa menulis pembaruan balik ke sistem legacy |
| **Coexistence Style** | Hub MDM pusat **dan** aplikasi sumber sama-sama menyimpan master | **Dua arah** (sumber tetap aktif + perubahan kualitas di hub disinkronkan balik ke sumber) | Aplikasi legacy tetap harus beroperasi aktif sembari menjaga keselarasan master timbal balik |
| **Centralized (Transactional)** | Hub MDM menjadi **satu-satunya** sistem pencipta & pengubah master | Sumber langsung memanggil/merujuk hub pusat | Sistem lama rela melepaskan pengelolaan master lokal secara penuh |

---

### 4. Kebijakan Satu Data Indonesia (Perpres No. 39 Tahun 2019)

**Satu Data Indonesia (SDI)** bertujuan menghasilkan data pemerintah yang akurat, mutakhir, terpadu, dapat dipertanggungjawabkan, serta mudah diakses dan dibagipakaikan antar-instansi pusat dan daerah.

1. **Empat Prinsip Utama SDI (Pasal 3):**
   - **Standar Data (Pasal 4):** Data wajib memenuhi standar yang tersusun atas **5 unsur baku (Pasal 4 ayat 2)**:
     1. **Konsep** (ide yang mendasari data dan tujuan data diproduksi),
     2. **Definisi** (penjelasan tentang data yang memberi batas jelas terhadap data lain),
     3. **Klasifikasi** (penggolongan data secara sistematis ke dalam kelompok atau kategori),
     4. **Ukuran** (unit yang digunakan dalam pengukuran jumlah, kadar, atau cakupan),
     5. **Satuan** (besaran tertentu dalam data yang digunakan sebagai standar untuk mengukur atau menakar keseluruhan).
     *(Catatan ujian: Dua instansi yang sama-sama merilis REST API JSON tetapi memiliki perbedaan definisi luas tanam vs luas baku sawah dan hektare vs meter persegi berarti lolos Interoperabilitas, namun **melanggar Standar Data Pasal 4**).*
   - **Metadata (Pasal 7):** Informasi dalam bentuk struktur dan format yang baku untuk menggambarkan data, menjelaskan sumber, serta memudahkan pencarian.
   - **Interoperabilitas Data (Pasal 9):** Data wajib konsisten dalam **sintaks/bentuk, struktur/skema/komposisi penyajian, serta semantik/artikulasi keterbacaan**, dan disimpan dalam **format terbuka yang mudah dibaca sistem elektronik** (misal JSON, CSV, XML, GeoJSON — **bukan** berkas PDF hasil pemindaian gambar!).
   - **Kode Referensi dan/atau Data Induk (Pasal 10 & Pasal 16):** Wajib dipakai oleh Produsen Data pada **seluruh data** (bukan Data Prioritas saja). Bentuk Kode Referensi/Data Induk beserta **Instansi Pusat yang menjadi Walidata** atas kode tersebut wajib dibahas dan disepakati di **Forum SDI Tingkat Pusat**.
2. **Penyelenggara & Pembagian Peran Pusat vs Daerah:**
   - **Peran Kementerian PPN / Bappenas (Pasal 12, 16, 17, 28, 30):**
     - **Ketua Dewan Pengarah SDI:** Menteri PPN/Kepala Bappenas (Pasal 12).
     - **Koordinator Forum SDI Tingkat Pusat:** Pimpinan Tinggi Madya dari **Kementerian PPN/Bappenas** (Pasal 16 ayat 2).
     - **Sekretariat SDI Tingkat Pusat:** berkedudukan di Kementerian PPN/Bappenas (Pasal 17).
     - **Penetap Data Prioritas & Rencana Aksi SDI:** ditetapkan secara resmi oleh **Menteri PPN/Kepala Bappenas** (Pasal 28 & 30).
   - **Pembina Data Tingkat Pusat (Pasal 13):**
     - **Data Statistik:** **Badan Pusat Statistik (BPS)**
     - **Data Geospasial:** **Badan Informasi Geospasial (BIG)**
     - **Data Keuangan Negara tingkat pusat:** **Kementerian Keuangan**
   - **Pembina Data Tingkat Daerah (Pasal 20):**
     - **Data Statistik Daerah:** **Instansi Vertikal BPS** di provinsi atau kabupaten/kota.
     - **Data Geospasial Daerah:** **Instansi Daerah yang ditugaskan sebagai Pengelola Simpul Jaringan** Pemerintah Daerah dalam Jaringan Informasi Geospasial Nasional (**JIGN**) — *ingat jebakan: bukan instansi vertikal BIG!*
   - **Walidata Daerah, Walidata Pendukung & Produsen Data (Pasal 21–24):**
     - **Walidata Tingkat Daerah (Pasal 21):** Setiap Pemerintah Daerah **hanya memiliki 1 (satu) Instansi Daerah** sebagai Walidata (lazimnya Dinas Kominfo).
     - **Walidata Pendukung (Pasal 22):** Berkedudukan di dalam perangkat daerah (OPD) berdasarkan **penugasan Kepala Daerah** (Gubernur/Bupati/Wali Kota) untuk membantu tugas Walidata daerah.
     - **Produsen Data (Pasal 23–24):** Unit/OPD penghasil data berdasarkan kewenangan tugas dan fungsinya.
3. **Pemeriksaan Data Reguler vs Data Prioritas (Pasal 34–35) & Bagi Pakai Gratis (Pasal 37):**
   - **Pasal 34 (Pemeriksaan Data Reguler):** Walidata memeriksa kesesuaian data yang diserahkan Produsen Data dengan prinsip SDI. Jika belum sesuai, dikembalikan ke Produsen Data untuk diperbaiki; jika sesuai, langsung disebarluaskan.
   - **Pasal 35 (Pemeriksaan Data Prioritas):** Khusus untuk **Data Prioritas**, setelah diperiksa oleh Walidata, hasil pemeriksaan tersebut **disampaikan kepada Pembina Data untuk dilakukan pemeriksaan kembali** sebelum disebarluaskan!
   - **Pasal 37 (Akses Portal SDI Antar-Instansi):** Akses data di Portal Satu Data Indonesia bagi Instansi Pusat dan Instansi Daerah **tidak dipungut biaya (gratis)** dan **tidak memerlukan Nota Kesepahaman (MoU) atau Perjanjian Kerja Sama (PKS)**.
4. **Kewenangan Prakom Ahli Pertama (PermenPANRB 32/2020) & Audit Portal (BSSN 4/2021):**
   - Butir Pengelolaan Data **Prakom Ahli Pertama**: implementasi *data model*, implementasi rancangan layanan akses data, implementasi rancangan integrasi data, implementasi *Business Intelligence*, menyusun taksonomi/arsitektur data, serta *data ingestion* (`crawling`, `feeding`, `loading`) — bukan perumusan kebijakan nasional atau perawatan fisik perangkat server.
   - Audit portal data instansi memadukan pemeriksaan kepatuhan SDI (Pasal 4, 7, 9, 34, 35, 37) dengan kontrol teknis keamanan seperti prinsip **Least Privilege** pada akun koneksi DB aplikasi (dilarang memakai `superuser` bersama).

---

### 5. Metadata Statistik BPS (SIRUSA & Romantik) dan Proses Bisnis UNECE GSBPM v5.1

#### A. Romantik & SIRUSA BPS

- **Romantik BPS:** Aplikasi layanan rekomendasi kegiatan statistik sektoral bagi K/L/D sebelum menyelenggarakan survei/kompilasi produk administrasi.
- **SIRUSA BPS (*Sistem Informasi Rujukan Statistik*):** Mewajibkan tiga paket metadata baku:
  1. **MS-Keg (*Metadata Statistik Kegiatan*):** Mendokumentasikan penyelenggaraan kegiatan secara menyeluruh (identitas kegiatan, penanggung jawab, jadwal, metode pengumpulan, rancangan sampel, pengolahan, diseminasi).
  2. **MS-Var (*Metadata Statistik Variabel*):** Mendokumentasikan definisi, konsep, satuan, tipe data, serta aturan isian setiap pertanyaan/variabel kuesioner.
  3. **MS-Ind (*Metadata Statistik Indikator*):** Mendokumentasikan formula/rumus penghitungan indikator hasil, variabel pembangun, interpretasi, dan tingkat penyajian wilayah.

#### B. UNECE GSBPM (*Generic Statistical Business Process Model*) v5.1

GSBPM v5.1 memetakan siklus produksi statistik resmi ke dalam **8 Fase Berurutan**:

1. **Specify Needs:** Identifikasi kebutuhan informasi, konsultasi pemangku kepentingan, penetapan tujuan keluaran, dan pemeriksaan ketersediaan data.
2. **Design:** Merancang keluaran tabel/indikator, konsep variabel, metode pengumpulan/kuesioner, rancangan kerangka & metode sampling, serta arsitektur alur pemrosesan.
3. **Build:** Membangun instrumen pengumpulan, mengonfigurasi alur kerja, dan **menguji sistem produksi** (**Sub-proses 3.4 *Test production systems*** — seperti menguji coba aplikasi entri CAPI dan validasi logika sebelum petugas turun lapangan).
4. **Collect:** Membentuk kerangka sampel, menyiapkan instrumen/petugas lapangan, dan mengeksekusi pengumpulan data dari responden.
5. **Process:** Mengintegrasikan data, melakukan **pengkodean klasifikasi (5.2 *Classify and code*, misal KBLI)**, meninjau serta memvalidasi anomali **level data mikro/rekaman (5.3 *Review and validate*)**, dan melakukan **penyuntingan serta imputasi nilai hilang (5.4 *Edit and impute*)**.
6. **Analyse:** Menyusun draf tabel/indikator (**6.1 *Prepare draft outputs***), memvalidasi kewajaran **angka agregat/makro lintas waktu/sumber (6.2 *Validate outputs*)**, menginterpretasikan temuan, dan menerapkan **pengendalian kerahasiaan statistik (6.4 *Apply disclosure control*)** sebelum dirilis.
7. **Disseminate:** Memutakhirkan sistem diseminasi, menghasilkan produk publikasi, **merilis tabel akhir beserta metadata penjelasnya ke portal resmi**, dan mengelola akses pengguna.
8. **Evaluate:** Mengumpulkan masukan, mengevaluasi keseluruhan capaian mutu proses bisnis, serta menyusun rencana tindak lanjut perbaikan.

> **Garis Pemisah Favorit Ujian (Phase 5 vs Phase 6 GSBPM):**
> **Fase 5 (`Process`)** bekerja di **level mikro/rekaman** (koding KBLI, cek konsistensi isian antar-pertanyaan dalam kuesioner, edit & imputasi nilai kosong), sedangkan **Fase 6 (`Analyse`)** bekerja di **level output agregat/makro** (cek kewajaran tren makro & penerapan *Statistical Disclosure Control*).

---

### 6. Privasi Data Mikro, *Statistical Disclosure Control* (SDC) & UU PDP

#### A. *Quasi-Identifier*, *k-Anonymity*, *l-Diversity* & *t-Closeness*

1. **Mengapa Menghapus Nama & NIK Tidak Cukup?**
   - Kolom seperti `nama` dan `NIK` adalah *direct identifiers*. Namun gabungan atribut demografis tersisa (`kode_kecamatan`, `tanggal_lahir_lengkap`, `jenis_kelamin`, `pekerjaan`) bertindak sebagai **quasi-identifier** yang sering kali unik bagi satu individu di populasi sehingga rentan terhadap **Linkage Attack** (ditautkan ke daftar pemilih publik). Mengganti kode kecamatan dengan *hash SHA-256 deterministik* juga gagal karena distribusi frekuensinya tetap dapat dipetakan ulang.
2. **`k-Anonymity` (Samarati & Sweeney):**
   - Melalui **generalisasi** (misal `tanggal_lahir` dijadikan kelompok umur 5 tahunan, kecamatan diagregasi ke kabupaten) dan **supresi** (penghapusan sel/baris terpencil), setiap kombinasi nilai *quasi-identifier* muncul identik pada minimal **`k` baris berbeda** (*equivalence class* berukuran ≥ `k`).
3. **Kelemahan `k-Anonymity`: *Homogeneity Attack* & *Background Knowledge Attack*:**
   - Jika seluruh `k` baris di dalam satu *equivalence class* (misal 5 pria usia 50–59 tahun di kode pos tertentu) memiliki nilai **atribut sensitif** yang identik (semuanya `diagnosis = 'Penyakit Kronis Langka'`), penyerang yang tahu targetnya ada di kelompok tersebut langsung memastikan diagnosis target! Ini disebut **Homogeneity Attack**.
4. **`l-Diversity` & `t-Closeness`:**
   - **`l-Diversity` (Machanavajjhala):** Mewajibkan setiap *equivalence class* memiliki minimal **`l` nilai atribut sensitif yang berbeda dan terwakili baik** (menutup *Homogeneity Attack*).
   - **`t-Closeness` (Li):** Memastikan jarak distribusi probabilitas atribut sensitif di tiap *equivalence class* tidak menyimpang melebihi ambang **`t`** terhadap distribusi populasi global (menutup serangan kemiripan nilai maupun *skewness attack*).

#### B. *Differential Privacy* (`ε`-DP) & Teorema Komposisi

- **Mekanisme Laplace:** Menyuntikkan derau acak dengan skala `b = Δf ÷ ε`, di mana `Δf` adalah sensitivitas kueri (misal `Δf = 1` untuk kueri `COUNT`).
- **Dampak Parameter Privasi `ε` (*Epsilon*):**
  - Memperkecil `ε` (misal `1,0 → 0,1`) berarti memperbesar skala derau `b` → **privasi individu makin kuat**, namun **akurasi statistik menurun**.
- **Teorema Komposisi Sekuensial vs Paralel:**
  - **Komposisi Sekuensial:** Mengeksekusi `m` kueri beranggaran masing-masing `ε` pada **dataset yang sama** mengakumulasi total kehilangan privasi menjadi **`m × ε`** (misal 50 kueri × 0,1 = `5,0`). Tanpa mekanisme pelacakan **privacy budget**, penyerang dapat mengulangi kueri sama puluhan kali dan merata-ratakan hasilnya (*noise averaging*) untuk mengeliminasi derau!
  - **Komposisi Paralel:** Total anggaran privasi hanya sebesar `max(εᵢ)` apabila kueri-kueri tersebut dieksekusi pada **partisi baris data yang saling lepas (*disjoint*)**.

#### C. *Statistical Disclosure Control* (SDC) Publikasi Resmi & UU PDP (UU No. 27/2022)

- **Tabel Publikasi Agregat Silang:** Sel berisiko diidentifikasi lewat **Threshold Rule** (jumlah unit responden terlalu sedikit, misal `< 3`) dan **Dominance Rule** (`(n, k)-dominance`, misal 1 atau 2 perusahaan mendominasi mayoritas nilai seperti 92% tenaga kerja sehingga pesaing mudah menghitung angka lawan dengan mengurangkan datanya dari total sel).
  - **Solusi Baku:** **Primary Cell Suppression** (menyembunyikan sel sensitif) **WAJIB diikuti Secondary Cell Suppression** (ikut menyembunyikan sel pendamping lain di baris/kolom agar angka rahasia tidak dapat dihitung balik dari total marginal melalui *differencing*).
- **Data Mikro Ber-Outlier Ekstrem:** Terapkan **Top-Coding** (membatasi nilai pendapatan di atas ambang tertentu sebagai `≥ ambang`) atau pengelompokan ke dalam interval kelas atas yang lebar.
- **Penutupan Siklus Hidup Data (*Purging / Secure Disposal*) & UU No. 27 Tahun 2022 (UU PDP):**
  - Saat subjek data menarik persetujuan dan menuntut penghapusan tanpa kewajiban arsip hukum, Pengendali Data Pribadi tidak cukup melakukan `soft delete` (`is_deleted = true`), *masking* UI, atau menghapus tabel produksi saja.
  - Langkah wajib secara teknis: (1) hentikan pemrosesan aktif, (2) lakukan penghapusan permanen (*hard delete / crypto-shredding*) pada **tabel produksi, replika, tabel staging, data mart, serta indeks pencarian (Elasticsearch/OpenSearch)**, (3) pastikan salinan di *backup* ikut kedaluwarsa sesuai siklus rotasi retensi, dan (4) simpan **jejak audit non-PII** sebagai bukti pemusnahan yang akuntabel.
MD,
            'key_points' => [
                'DAMA-DMBOK2: Data Governance di pusat 11 Knowledge Areas; validitas/duplikasi = Data Quality; NIK/Least Privilege = Data Security; data lineage = Metadata',
                'Peran DMBOK2: Data Governance Council = kebijakan strategis lintas unit; Data Steward = definisi dan kualitas domain harian; Data Custodian/DBA = infrastruktur teknis',
                'SCD Type 4 memisahkan atribut cepat berubah ke Mini-Dimension; SCD Type 6 (1+2+3) gabungkan histori Type 2, kolom current Type 1, dan kolom previous Type 3',
                'Jangan join antar-tabel fakta langsung (fan trap) dan jangan pakai natural key + is_current = TRUE di SCD Type 2; gunakan Conformed Dimension + Drill-Across',
                'Semi-additive (stok akhir) dilarang di-SUM lintas waktu; Non-additive (rasio/harga satuan) dilarang di-SUM di semua dimensi',
                'Columnar unggul pada agregasi sedikit kolom tabel lebar; Graph unggul multi-hop lewat index-free adjacency; Cassandra atasi hotspot via composite partition key time-bucketing',
                'Data Lakehouse menambahkan transaction log ACID di atas Parquet object storage untuk isolasi baca-tulis, Time Travel, dan row-level delete UU PDP',
                'Perpres 39/2019 SDI: Standar Data 5 unsur (Konsep, Definisi, Klasifikasi, Ukuran, Satuan); Bappenas = Ketua Pengarah/Koordinator Forum/Sekretariat/Penetap Data Prioritas; Pasal 37 = akses gratis tanpa MoU',
                'Pembina Daerah: Statistik oleh Instansi Vertikal BPS, Geospasial oleh Pengelola Simpul JIGN; tiap Pemda hanya 1 Walidata Daerah; Data Prioritas wajib diperiksa ulang Pembina Data (Pasal 35)',
                'SIRUSA BPS: MS-Keg, MS-Var, MS-Ind; GSBPM: Process (Fase 5) = edit/imputasi mikro, Analyse (Fase 6) = validasi makro + SDC; k-anonymity rentan Homogeneity Attack (tutup via l-diversity/t-closeness)',
            ],
        ],
        [
            'slug' => 'studi-kasus-sql-trace-locking-dan-sdi',
            'title' => 'Studi Kasus Trace SQL, Normalisasi, Sizing Partisi & Regulasi SDI',
            'summary_md' => <<<'MD'
Kumpulan **worked examples** berstandar soal sulit SKB CAT Pranata Komputer BPS: **trace eksekusi SQL baris demi baris** (`LEFT JOIN` + `WHERE` vs `ON`, `NOT IN (NULL)`, `COUNT/AVG` pada `NULL`, `COALESCE/NULLIF`, `EXISTS` vs `INNER JOIN`, `ROW_NUMBER/RANK/DENSE_RANK`, dan `ROWS` vs `RANGE`), hitungan **Attribute Closure & Dekomposisi BCNF/Lossless**, **perhitungan sizing partisi & indeks B-Tree (GB)**, **kalkulasi RTO/RPO (*Full + Differential + WAL replay*)**, diagnosa **Write Skew / Deadlock / Heap Fetches / Partition Pruning**, serta **penyelesaian konflik lintas instansi SDI, SDC, dan integrasi spasial Wilkerstat/PostGIS**.
MD,
            'detail_md' => <<<'MD'
### Studi Kasus 1 — Trace Eksekusi SQL Baris demi Baris

#### Kasus 1A: `LEFT JOIN` dengan Filter Tabel Kanan pada `WHERE` vs `ON`

Diketahui dua tabel:
- `provinsi(kode_prov, nama)`: `(31, 'DKI'), (32, 'Jabar'), (33, 'Jateng'), (35, 'Jatim')` (4 baris).
- `laporan(id, kode_prov, tahun, status)`: `(1, 31, 2025, 'FINAL'), (2, 32, 2025, 'DRAFT'), (3, 35, 2025, 'FINAL'), (4, 35, 2024, 'FINAL')` (4 baris).

```sql
-- Kueri 1 (Filter di WHERE)
SELECT p.kode_prov, COUNT(l.id) AS jml
FROM provinsi p
LEFT JOIN laporan l ON p.kode_prov = l.kode_prov
WHERE l.tahun = 2025 AND l.status = 'FINAL'
GROUP BY p.kode_prov;

-- Kueri 2 (Filter di ON)
SELECT p.kode_prov, COUNT(l.id) AS jml
FROM provinsi p
LEFT JOIN laporan l ON p.kode_prov = l.kode_prov
  AND l.tahun = 2025 AND l.status = 'FINAL'
GROUP BY p.kode_prov;
```

**Trace Langkah demi Langkah:**
1. **Kueri 1 (`WHERE`):**
   - Hasil sementara pasca-`LEFT JOIN`:
     - `31` ↔ `id=1 (2025, FINAL)`
     - `32` ↔ `id=2 (2025, DRAFT)`
     - `33` ↔ `(NULL, NULL, NULL, NULL)`
     - `35` ↔ `id=3 (2025, FINAL)` dan `id=4 (2024, FINAL)`
   - Evaluasi `WHERE l.tahun = 2025 AND l.status = 'FINAL'`:
     - Baris `32` gugur (`'DRAFT' = 'FINAL'` → `FALSE`).
     - Baris `33` gugur (`NULL = 2025` → `UNKNOWN`).
     - Baris `35 (id=4)` gugur (`2024 = 2025` → `FALSE`).
   - Hasil akhir Kueri 1 (**2 baris**): `(31, 1)` dan `(35, 1)`.
2. **Kueri 2 (`ON`):**
   - Pencocokan `l` disaring terlebih dahulu sebelum dipasangkan ke `p`, sehingga hanya `id=1 (31)` dan `id=3 (35)` yang memenuhi kondisi `ON`.
   - Seluruh 4 baris tabel kiri `provinsi` tetap dipertahankan; `32` dan `33` mendapat `l.id = NULL`.
   - `COUNT(l.id)` mengabaikan `NULL` dan mengembalikan bilangan bulat **`0`** (bukan `NULL`!).
   - Hasil akhir Kueri 2 (**4 baris**): `(31, 1), (32, 0), (33, 0), (35, 1)`.

---

#### Kasus 1B: `NOT IN` dengan `NULL` vs `NOT EXISTS`

Diketahui `petugas(id, nama)`: `(1, 'Andi'), (2, 'Budi'), (3, 'Citra'), (4, 'Dewi')` dan `pelanggaran(id, id_petugas)`: `(10, 2), (11, NULL)`.

```sql
SELECT nama FROM petugas
WHERE id NOT IN (SELECT id_petugas FROM pelanggaran);
```

**Trace Evaluasi Three-Valued Logic:**
- Daftar hasil subquery adalah `(2, NULL)`.
- Ekspresi `id NOT IN (2, NULL)` dijabarkan menjadi `id != 2 AND id != NULL`:
  - `id = 1 (Andi)`: `TRUE AND UNKNOWN` = **`UNKNOWN`** → Ditolak `WHERE`.
  - `id = 2 (Budi)`: `FALSE AND UNKNOWN` = **`FALSE`** → Ditolak `WHERE`.
  - `id = 3 (Citra)`: `TRUE AND UNKNOWN` = **`UNKNOWN`** → Ditolak `WHERE`.
  - `id = 4 (Dewi)`: `TRUE AND UNKNOWN` = **`UNKNOWN`** → Ditolak `WHERE`.
- **Keluaran akhir:** **0 baris (himpunan kosong)**!
- **Bandingkan dengan versi aman `NOT EXISTS`:** `WHERE NOT EXISTS (SELECT 1 FROM pelanggaran pl WHERE pl.id_petugas = petugas.id)` → untuk `id = 1, 3, 4` tidak ada baris yang cocok (`pl.id_petugas = 1` pada `(11, NULL)` bernilai `UNKNOWN`), sehingga `EXISTS` bernilai `FALSE` dan `NOT EXISTS` bernilai **`TRUE`** → mengembalikan **3 baris (`Andi, Citra, Dewi`)**.

---

#### Kasus 1C: Agregat (`COUNT(*)`, `COUNT(col)`, `AVG`) & `HAVING` dengan `NULL`

Tabel `survei_nilai(id, tim, skor)`: `(1, 'A', 80), (2, 'A', NULL), (3, 'A', 100), (4, 'B', 70), (5, 'B', 90), (6, 'C', NULL)`.

```sql
SELECT tim, COUNT(*) AS n_baris, COUNT(skor) AS n_skor, AVG(skor) AS rata
FROM survei_nilai
GROUP BY tim
HAVING AVG(skor) >= 80 OR COUNT(*) = 1;
```

**Trace per Kelompok:**
- **Tim A `(80, NULL, 100)`:** `n_baris = 3`, `n_skor = 2`, `rata = (80 + 100) ÷ 2 = 90`. Uji `HAVING`: `90 >= 80 OR 3 = 1` → `TRUE OR FALSE` = **`TRUE`** (Lolos).
- **Tim B `(70, 90)`:** `n_baris = 2`, `n_skor = 2`, `rata = (70 + 90) ÷ 2 = 80`. Uji `HAVING`: `80 >= 80 OR 2 = 1` → `TRUE OR FALSE` = **`TRUE`** (Lolos).
- **Tim C `(NULL)`:** `n_baris = 1`, `n_skor = 0`, `rata = NULL`. Uji `HAVING`: `NULL >= 80 OR 1 = 1` → `UNKNOWN OR TRUE` = **`TRUE`** (Lolos!).
- **Keluaran akhir:** Ketiga tim tampil: `A (3, 2, 90)`, `B (2, 2, 80)`, `C (1, 0, NULL)`.

---

#### Kasus 1D: `COALESCE`, `NULLIF`, `EXISTS` vs `INNER JOIN`, dan `ROWS` vs `RANGE`

1. **`COALESCE` & `NULLIF`:** Pada tabel `capaian`: `(1, 'Tim A', 80, 100)`, `(2, 'Tim B', 50, 0)`, `(3, 'Tim C', NULL, 50)`, ekspresi `COALESCE(realisasi, 0) * 100 / NULLIF(target, 0)` menghasilkan:
   - `id = 1`: `80 * 100 / 100` = **`80`**
   - `id = 2`: `NULLIF(0, 0)` menghasilkan `NULL`; lalu `5000 / NULL` = **`NULL`** (aman tanpa error *division by zero*)
   - `id = 3`: `COALESCE(NULL, 0)` menjadi `0`; lalu `0 * 100 / 50` = **`0`**.
2. **`INNER JOIN` vs `EXISTS`:** Tabel `kelurahan`: `(1, 'K1'), (2, 'K2'), (3, 'K3')` dan `kejadian_banjir`: `(10, 1, 2025), (11, 1, 2025), (12, 2, 2024), (13, 3, 2025)`.
   - `INNER JOIN ... WHERE b.tahun = 2025` memasangkan `(K1, id 10)`, `(K1, id 11)`, `(K3, id 13)` → `COUNT(*) = 3` (kelurahan K1 terhitung ganda).
   - `WHERE EXISTS (... AND b.tahun = 2025)` menguji tiap kelurahan satu per satu (`K1 = TRUE`, `K2 = FALSE`, `K3 = TRUE`) → `COUNT(*) = 2`.
3. **Window Ranking:** Nilai `('S1', 95), ('S2', 90), ('S3', 90), ('S4', 85)` diurutkan `skor DESC`:

| Kode | Skor | `ROW_NUMBER()` | `RANK()` | `DENSE_RANK()` |
| :--- | :--- | :--- | :--- | :--- |
| `S1` | 95 | 1 | 1 | 1 |
| `S2` | 90 | 2 | 2 | 2 |
| `S3` | 90 | 3 | 2 | 2 |
| `S4` | 85 | 4 | **4** *(lompat)* | **3** *(rapat)* |

4. **Window Frame `ROWS` vs `RANGE` (Default):** Data `transaksi`: `(1, '2025-01-01', 100), (2, '2025-01-02', 200), (3, '2025-01-02', 300), (4, '2025-01-03', 400)`.

| `id` | `tgl` | `nominal` | `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` | `RANGE BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` *(Default)* |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `2025-01-01` | 100 | `100` | `100` |
| 2 | `2025-01-02` | 200 | **`300`** (`100 + 200`) | **`600`** *(peer group `2025-01-02` digabung!)* |
| 3 | `2025-01-02` | 300 | **`600`** (`100 + 200 + 300`) | **`600`** *(seluruh baris tanggal sama bernilai 600)* |
| 4 | `2025-01-03` | 400 | `1000` | `1000` |

---

### Studi Kasus 2 — Hitung *Attribute Closure* (`X⁺`), *Candidate Key* & Dekomposisi BCNF

#### Kasus 2A: Mencari Seluruh *Candidate Key* Minimal

Diketahui relasi `Entri_Dokumen(A, B, C, D, E)` dengan himpunan dependensi fungsional `F = { A → BC, CD → E, B → D, E → A }`.

**Langkah Pengujian *Closure* (`+`):**
1. **Uji atribut tunggal:**
   - **`A⁺`:** Mulai `{A}` → `A → BC` beri `{A, B, C}` → `B → D` beri `{A, B, C, D}` → `CD → E` beri `{A, B, C, D, E}`. Jadi **`{A}`** adalah *Candidate Key*.
   - **`E⁺`:** Mulai `{E}` → `E → A` beri `{E, A}` → turun ke `A⁺` beri `{A, B, C, D, E}`. Jadi **`{E}`** adalah *Candidate Key*.
   - `B⁺ = {B, D}` (bukan kunci); `C⁺ = {C}` (bukan kunci); `D⁺ = {D}` (bukan kunci).
2. **Uji pasangan dari sisa atribut `{B, C, D}` (apa pun yang memuat `A` atau `E` pasti tidak minimal!):**
   - **`{B, C}⁺`:** Mulai `{B, C}` → `B → D` beri `{B, C, D}` → `CD → E` beri `{B, C, D, E}` → `E → A` beri `{A, B, C, D, E}`. Karena `B⁺` maupun `C⁺` tidak lengkap, **`{B, C}`** adalah *Candidate Key*.
   - **`{C, D}⁺`:** Mulai `{C, D}` → `CD → E` beri `{C, D, E}` → `E → A` beri `{A, C, D, E}` → `A → BC` beri `{A, B, C, D, E}`. Karena `C⁺` maupun `D⁺` tidak lengkap, **`{C, D}`** adalah *Candidate Key*.
   - `{B, D}⁺ = {B, D}` (gagal membuka `C, E, A`).
3. **Kesimpulan:** Himpunan lengkap *Candidate Key* minimal ada **4**: **`{A}`, `{E}`, `{B, C}`, dan `{C, D}`**. (Opsi seperti `{A, B}` atau `{D, E}` salah karena hanya *superkey* tidak minimal).

#### Kasus 2B: Uji 3NF vs BCNF serta *Lossless Join* vs *Dependency Preservation*

- **Relasi `Penugasan(id_petugas, kode_wilayah, kode_kegiatan)`** memiliki `F = { id_petugas → kode_kegiatan, (kode_wilayah, kode_kegiatan) → id_petugas }`:
  - *Candidate Keys*: `(kode_wilayah, kode_kegiatan)` dan `(kode_wilayah, id_petugas)`.
  - **Status 3NF:** Terpenuhi, karena seluruh atribut termasuk *prime attribute*.
  - **Status BCNF:** Dilanggar oleh `id_petugas → kode_kegiatan`, karena `id_petugas` tidak bisa menentukan `kode_wilayah` (bukan *superkey*).
  - **Dekomposisi ke `R₁(id_petugas, kode_kegiatan)` & `R₂(id_petugas, kode_wilayah)`:**
    - Uji *Lossless Join*: `R₁ ∩ R₂ = {id_petugas}`, dan `id_petugas → R₁` (`id_petugas, kode_kegiatan`) berlaku → **Lossless Join terpenuhi**.
    - Uji *Dependency Preservation*: FD `(kode_wilayah, kode_kegiatan) → id_petugas` membutuhkan kedua tabel sekaligus untuk dicek → **Dependency Preservation hilang**.
- **Deteksi *Lossy Join*:** Jika `Alokasi_Survei(id_tim, kode_prov, kode_sektor)` (`id_tim → kode_prov`, `kode_sektor → kode_prov`) dipecah menjadi `T₁(id_tim, kode_prov)` dan `T₂(kode_prov, kode_sektor)`, maka `T₁ ∩ T₂ = {kode_prov}` **bukan *superkey*** di `T₁` (1 provinsi banyak tim) maupun di `T₂` (1 provinsi banyak sektor) → rekonstruksi `NATURAL JOIN` bersifat **lossy join** dan menciptakan **spurious tuples**.

---

### Studi Kasus 3 — Perhitungan Sizing Partisi & B-Tree Index (GB)

**Skenario:** Tabel `log_validasi` menampung `100.000.000` baris selama `10 bulan` dengan distribusi merata. Ukuran fisik rata-rata 1 baris heap (termasuk tuple header dan alignment) adalah `200 byte`. Setiap partisi dilengkapi `2` indeks B-Tree yang masing-masing berukuran rata-rata `40 byte` per entri baris (sudah termasuk *page overhead*). Asumsikan basis desimal `1 GB = 1.000.000.000 byte`.

**Rumus & Kalkulasi Bertahap:**

1. **Jumlah baris per partisi bulanan:**
   `100.000.000 baris ÷ 10 bulan = 10.000.000 baris / partisi`
2. **Total ukuran per baris (heap + seluruh indeks):**
   `200 byte + (2 × 40 byte) = 200 + 80 = 280 byte / baris`
3. **Total kapasitas 1 partisi bulanan (byte):**
   `10.000.000 × 280 byte = 2.800.000.000 byte`
   *(Rincian: `2.000.000.000 byte` heap data + `800.000.000 byte` untuk dua indeks B-Tree)*
4. **Konversi ke Gigabyte (`1 GB = 10⁹ byte`):**
   `2.800.000.000 ÷ 1.000.000.000 = 2,8 GB per partisi`
   *(Akumulasi seluruh tabel 10 bulan = `10 × 2,8 GB = 28,0 GB`)*

> **Waspada Jebakan Satuan:**
> - Jangan melupakan indeks (menjawab `2,0 GB`) atau hanya menghitung satu indeks (`2,4 GB`).
> - Jangan tertukar antara ukuran **1 partisi** (`2,8 GB`) dan **total 10 bulan** (`28,0 GB`).
> - Bila soal lain menyatakan basis biner `1 GiB = 1.073.741.824 byte (2³⁰)`, bagi total byte dengan `2³⁰` (`2,8 × 10⁹ ÷ 1.073.741.824 ≈ 2,61 GiB`).

---

### Studi Kasus 4 — Kalkulasi RTO & RPO Disaster Recovery (*Full + Differential + WAL*)

**Skenario:**
- **Full Backup:** setiap **Minggu 00.00** (ukuran `400 GB`)
- **Differential Backup:** setiap **Senin 00.00** (ukuran `50 GB`)
- **Pengarsipan WAL:** setiap **15 menit**, laju pertumbuhan WAL = `2 GB/jam`
- **Kecepatan infrastruktur:** Restore backup = `200 MB/detik`, Replay WAL = `100 MB/detik` (`1 GB = 1.000 MB`), waktu provisi server baru = `10 menit`
- **Waktu kerusakan total:** **Selasa 12.00** (tepat **36 jam** setelah Differential Backup Senin 00.00)

```text
Minggu 00.00            Senin 00.00                             Selasa 12.00 (CRASH!)
  [Full 400 GB] ──24j──► [Diff 50 GB] ─────── 36 jam WAL ──────► [Arsip WAL tiap 15 mnt]
                                         (72 GB perlu di-replay)
```

**Perhitungan Bertahap:**

1. **Provisi server baru:** `10 menit`.
2. **Restore Full + Differential Backup terakhir:**
   - Total data dipulihkan = `400 GB + 50 GB = 450 GB = 450.000 MB`.
   - Waktu restore = `450.000 MB ÷ 200 MB/detik = 2.250 detik = 37,5 menit`.
3. **Replay WAL sejak Differential terakhir (Senin 00.00 → Selasa 12.00 = 36 jam):**
   - *Catatan kritis:* Karena kita memakai Differential Senin 00.00, log Minggu–Senin (24 jam) **tidak perlu** di-replay! Yang diputar ulang hanyalah 36 jam sejak Senin 00.00.
   - Ukuran WAL = `36 jam × 2 GB/jam = 72 GB = 72.000 MB`.
   - Waktu replay = `72.000 MB ÷ 100 MB/detik = 720 detik = 12 menit`.
4. **Total RTO Aktual:**
   `10 menit + 37,5 menit + 12 menit = 59,5 menit`.
5. **Batas RPO Maksimal:**
   Karena transaksi dikirim ke arsip WAL eksternal setiap **15 menit**, data maksimal yang berisiko hilang antara arsip terakhir dan kegagalan mendadak adalah **15 menit** (bukan 24 jam jadwal Differential!).

---

### Studi Kasus 5 — Diagnosa Konkurensi (*Write Skew*, *Deadlock*), *Heap Fetches* & *Partition Pruning*

1. **Kasus *Write Skew* pada Jadwal Piket Sensus (`REPEATABLE READ`):**
   - Invarian aturan bisnis: minimal 1 dari 2 pengawas (`Andi`, `Budi`) harus berstatus `'ON_DUTY'`. Awalnya keduanya `'ON_DUTY'`.
   - `T1` membaca snapshot (`COUNT = 2`), lalu `UPDATE jadwal SET status = 'OFF' WHERE nama = 'Andi'`.
   - Secara paralel sebelum `T1` commit, `T2` juga membaca snapshot awal (`COUNT = 2`), lalu `UPDATE jadwal SET status = 'OFF' WHERE nama = 'Budi'`.
   - Karena `T1` dan `T2` memodifikasi **baris yang berbeda (*disjoint*)**, `REPEATABLE READ` (Snapshot Isolation) PostgreSQL meloloskan kedua `COMMIT` → tersisa **0** pengawas `'ON_DUTY'`!
   - **Perbaikan:** Jalankan transaksi pada level isolasi **`SERIALIZABLE`** agar SSI mendeteksi konflik baca-tulis dan membatalkan salah satu transaksi (`SQLSTATE 40001`), atau kunci himpunan baris bersama dengan `SELECT ... FOR UPDATE`.
2. **Kasus *Deadlock* (`id = 3501` vs `id = 3502`):**
   - `T1` mengunci baris `3501` dan menunggu `3502`; `T2` mengunci `3502` dan menunggu `3501`.
   - Setelah `deadlock_timeout`, PostgreSQL memeriksa *wait-for graph* dan membatalkan satu ***deadlock victim*** (`SQLSTATE 40P01`).
   - **Perbaikan aplikasi:** Terapkan **consistent lock ordering** (selalu urutkan daftar `id` secara menaik di semua modul sebelum mengeksekusi `UPDATE` atau `SELECT ... FOR UPDATE`).
3. **Kasus `Index-Only Scan` Lambat & Kegagalan *Partition Pruning*:**
   - `EXPLAIN (ANALYZE, BUFFERS)` menunjukkan `Index Only Scan` namun `Heap Fetches: 450000` → penyebab: halaman heap belum ditandai **`all-visible`** di **Visibility Map** karena `VACUUM` tertunda → solusi: jalankan `VACUUM` dan setel `autovacuum` lebih responsif.
   - `EXPLAIN SELECT COUNT(*) FROM fakta_penduduk WHERE tahun_data::text = '2025';` memindai seluruh 11 partisi → penyebab: casting `::text` pada kunci partisi `INTEGER` melumpuhkan *partition pruning* → solusi: ubah menjadi `WHERE tahun_data = 2025`.

---

### Studi Kasus 6 — Konflik Lintas Instansi SDI, Privasi SDC & Integrasi Wilkerstat/PostGIS

#### Kasus 6A: Audit Portal Satu Data Provinsi & Konflik Antar-Instansi

Sebuah audit menemukan empat pelanggaran serentak pada portal daerah plus konflik skema antar-instansi:
1. **OPD menayangkan langsung dataset tanpa verifikasi Walidata:** Melanggar **Pasal 34 Perpres 39/2019** (Walidata daerah tunggal, misal Diskominfo, wajib memeriksa kesesuaian prinsip SDI sebelum publikasi; khusus **Data Prioritas** wajib dikirim ke **Pembina Data** untuk diperiksa ulang sesuai **Pasal 35**).
2. **Dataset CSV tanpa kamus variabel dan menggunakan definisi/satuan berbeda meski sudah REST API JSON:** Melanggar prinsip **Standar Data (Pasal 4: 5 unsur Konsep, Definisi, Klasifikasi, Ukuran, Satuan)** serta prinsip **Metadata (Pasal 7)** (di statistik BPS wajib melengkapi `MS-Keg`, `MS-Var`, `MS-Ind` di **SIRUSA**).
3. **Koneksi backend portal ke PostgreSQL memakai akun `superuser` bersama:** Melanggar prinsip keamanan **Least Privilege** (DMBOK *Data Security* & Perban BSSN 4/2021) karena memaksimalkan dampak bila kredensial bocor atau terjadi *SQL Injection*.
4. **Berkas diunggah berupa PDF hasil scan cetak serta OPD peminta diwajibkan bayar biaya pemeliharaan dan meneken MoU:** Melanggar **Pasal 9** (wajib format terbuka terbaca mesin) dan **Pasal 37** (pertukaran data melalui Portal SDI antar-instansi pemerintah **bebas biaya dan tanpa MoU/PKS**).

#### Kasus 6B: Integrasi Spasial-Statistik Wilkerstat SLS & PostGIS

**Masalah:** Menautkan direktori usaha dari Produsen Data dengan poligon batas Satuan Lingkungan Setempat (SLS) di PostgreSQL/PostGIS: (a) sebagian poligon bergeser karena beda proyeksi koordinat lokal, (b) kode SLS tabel peta `10 digit` sedangkan tabel usaha `12 digit`.
- **Solusi Teknis & Regulasi:**
  1. **Proyeksi Ulang Geospasial:** Panggil **`ST_Transform(geom, 4326)`** untuk mengonversi koordinat ke sistem referensi baku nasional (**WGS84 / EPSG:4326**) sesuai standar Pembina Data Geospasial (**BIG**), lalu pasang indeks spasial **GiST**. (*Larangan keras:* jangan memakai `ST_SetSRID` yang sekadar menimpa label tanpa mengubah angka koordinat!).
  2. **Penyelarasan Kode Referensi:** Petakan perbedaan `10 digit` vs `12 digit` menggunakan **tabel jembatan Kode Referensi wilkerstat/administrasi baku** yang disepakati di **Forum SDI Pusat** (Pasal 10 & 16 Perpres 39/2019) — jangan memotong dua digit kanan secara acak atau mencocokkan nama jalan teks bebas!

#### Kasus 6C: Penyelesaian Cepat Privasi SDC & *Privacy Budget* (`ε`-DP)

- **Sel Tabel Publikasi Dominan:** Pada sel `Tenaga Kerja Tambang Logam Kecamatan X` yang hanya diisi `2` perusahaan dengan satu perusahaan menguasai `92%` tenaga kerja → melanggar *threshold rule* (`< 3` responden) dan *dominance rule*. Terapkan **Primary Cell Suppression** pada sel sensitif **disertai Secondary Cell Suppression** pada sel pendamping lain di baris/kolom sama (agar pesaing tidak bisa menghitung balik nilai tersembunyi dari total marginal!). Untuk data mikro berpendapatan ekstrem atas, terapkan **Top-Coding**.
- **Kebocoran *Differential Privacy*:** Admin menurunkan `ε` dari `1,0 → 0,1` (skala derau Laplace `b = Δf ÷ ε` membesar 10 kali lipat sehingga privasi per kueri lebih kuat dengan akurasi lebih rendah), tetapi mengizinkan peneliti menjalankan `50` kueri berulang tanpa *budget tracker* → berdasarkan **Sequential Composition**, total kebocoran privasi melonjak menjadi `50 × 0,1 = 5,0`, dan penyerang dapat merata-ratakan hasil ke-50 kueri (*noise averaging*) untuk menyingkap nilai asli!
MD,
            'key_points' => [
                'Trace LEFT JOIN: syarat tabel kanan di WHERE membuang baris NULL menjadi INNER JOIN; syarat di ON mempertahankan semua baris kiri dengan COUNT(col) = 0',
                'Trace 3VL: x NOT IN (2, NULL) -> x != 2 AND x != NULL -> UNKNOWN untuk seluruh baris yang lolos != 2 -> menghasilkan 0 baris; HAVING (NULL >= 80 OR COUNT(*) = 1) -> UNKNOWN OR TRUE -> TRUE',
                'Trace Window: RANK memberi lompatan celah (1, 2, 2, 4) sedangkan DENSE_RANK rapat (1, 2, 2, 3); default RANGE menjumlahkan seluruh peer group bernilai ORDER BY sama sekaligus',
                'Hitung Candidate Key via Attribute Closure X+: uji completeness (X+ = seluruh atribut) dan minimality (tidak ada proper subset yang juga superkey)',
                'Uji Lossless Join: irisan R1 dan R2 wajib menjadi superkey pada R1 atau R2; jika tidak, NATURAL JOIN menciptakan spurious tuples (lossy join)',
                'Rumus Sizing Partisi: (Total Baris / Jumlah Partisi) x (Byte Heap Baris + Jumlah Indeks x Byte Entri Indeks), lalu bagi 10^9 untuk GB desimal',
                'Rumus RTO & RPO: RTO = Provisi + Restore(Full + Diff Terakhir) + Replay WAL sejak Diff terakhir; RPO ditentukan interval arsip WAL paling rapat (misal 15 menit)',
                'Write Skew lolos di REPEATABLE READ karena menyentuh baris berbeda; hentikan dengan SERIALIZABLE (SSI) dan hentikan deadlock via consistent lock ordering',
                'Integrasi PostGIS & Wilkerstat: wajib ST_Transform ke SRID baku BIG + indeks GiST + tabel pemetaan Kode Referensi Forum SDI (jangan ST_SetSRID atau potong digit acak)',
                'SDC & DP: sel dominan wajib Primary + Secondary Cell Suppression; kueri berulang pada dataset sama menghabiskan anggaran privasi sekuensial sebesar m x epsilon',
            ],
        ],
    ],
    'links' => [
        ['title' => 'Modul 04 Pengelolaan Data V.5.0 — Pusdiklat BPS (Scribd)', 'url' => 'https://id.scribd.com/document/921641222/04-Modul-Pengelolaan-Data-V-5-0-1', 'desc' => 'Modul resmi Pusdiklat BPS mengenai arsitektur data, basis data, integrasi, dan BI Pranata Komputer.'],
        ['title' => 'Modul Pengelolaan Data Prakom BPS (Scribd)', 'url' => 'https://id.scribd.com/document/675212892/Modul-Pengelolaan-Data-Terampil', 'desc' => 'Modul pendukung teknis operasi, manipulasi, dan keamanan basis data Prakom.'],
        ['title' => 'PDF Modul Sistem Basis Data (ERD & SQL) — Nusa Mandiri', 'url' => 'https://repository.nusamandiri.ac.id/repo/files/235768/download/Modul-Sistem-Basis-Data.pdf', 'desc' => 'PDF langsung membahas model data relasional, ERD, DDL/DML SQL, dan manajemen basis data.'],
        ['title' => 'PDF Modul Sistem Basis Data (Normalisasi 1NF–3NF) — UHAMKA', 'url' => 'http://repository.uhamka.ac.id/id/eprint/8258/1/Modul%20Sistem%20Basis%20Data%20dan%20Surat%20tugas%20mengajar.pdf', 'desc' => 'PDF ringkas praktik perancangan ERD dan langkah normalisasi tabel.'],
        ['title' => 'Pustaka UT — MSIM4206 Basis Data (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4206-TM.pdf', 'desc' => 'Tinjauan mata kuliah Basis Data Universitas Terbuka (ERD, normalisasi, transaksi, basis data terdistribusi).'],
        ['title' => 'JDIH BPK — Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia', 'url' => 'https://peraturan.bpk.go.id/Details/108813/perpres-no-39-tahun-2019', 'desc' => 'Payung hukum tata kelola data pemerintah, peran BPS sebagai Pembina Data Statistik, dan 4 prinsip SDI.'],
        ['title' => 'PostgreSQL Official Documentation', 'url' => 'https://www.postgresql.org/docs/current/', 'desc' => 'Referensi resmi SQL, indexing, concurrency control (MVCC), dan backup/PITR.'],
        ['title' => 'DAMA International — DMBOK Reference', 'url' => 'https://dama.org/learning-resources/dama-data-management-body-of-knowledge-dmbok/', 'desc' => 'Standar industri 11 area pengetahuan manajemen data (Data Management Body of Knowledge).'],
    ],
];
