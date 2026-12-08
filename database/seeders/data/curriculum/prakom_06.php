<?php

return [
    'code' => 'PRAKOM-06',
    'slug' => 'sistem-informasi-dan-multimedia',
    'category' => 'inti',
    'title' => '6. Sistem Informasi dan Multimedia',
    'short_label' => 'SI & Multimedia',
    'priority_weight' => 16,
    'focus_phase' => 'skb_cat',
    'sort_order' => 6,
    'summary_md' => <<<'MD'
## Ringkasan Eksekutif Domain 6: Sistem Informasi dan Multimedia

Domain **PRAKOM-06 (`6. Sistem Informasi dan Multimedia`)** memiliki bobot prioritas **16%** pada kisi-kisi SKB Pranata Komputer Ahli Pertama (`KepmenPANRB / B/5457/2024` & `PermenPANRB 32/2020`). Klaster ini menguji kemampuan teknis inti seorang Pranata Komputer dalam merancang, memodelkan, menguji, mengamankan, dan merilis aplikasi sistem informasi instansi (termasuk **Aplikasi Khusus SPBE** dan sistem pengumpulan data lapangan **CAPI**), sekaligus mengolah aset **multimedia digital** serta membangun **Sistem Informasi Geografis (SIG / WebGIS)** statistik nasional yang patuh **Satu Data Indonesia (Perpres 39/2019)** dan standar aksesibilitas **WCAG 2.1 Level AA**.

---

## Peta Kompetensi SI, Web Security, Multimedia & GIS Prakom BPS

| Pilar Kompetensi | Fokus Teknis Inti yang Diujikan | Implementasi Nyata di Ekosistem BPS & SPBE |
| :--- | :--- | :--- |
| **1. Rekayasa Perangkat Lunak & Arsitektur** | SDLC (Waterfall, V-Model, Spiral, Scrum, DevOps), strategi rilis (Blue-Green, Canary, A/B), UML 2.5.1, SOLID (SRP/OCP/LSP/ISP/DIP), Design Patterns, HTTP Semantics & Caching, Monolit Modular vs Mikroservis (Saga, Outbox, Circuit Breaker, Rate Limit). | Aplikasi Khusus survei BPS (terintegrasi Aplikasi Umum via SPLP & Jaringan Intra Pemerintah), API CAPI *offline-first* tahan retry, portal diseminasi bebas *Cache Stampede*. |
| **2. Pengujian, Kualitas & Keamanan Web** | White-box McCabe `V(G)`, Black-box EP & 2-value BVA, ISO/IEC 25010 (8 karakteristik & sub-karakteristik), CORS preflight, Cookie `HttpOnly/Secure/SameSite`, OWASP Top 10 (IDOR/BOLA, SQLi/XSS+CSP `nonce`, Deserialization, SSRF, SCA), JWT, WCAG 2.1 AA & ARIA. | Quality & Security Gate CI/CD DevSecOps sebelum rilis portal data nasional, SSO lintas subdomain BPS, audit aksesibilitas tabel indikator publik & WebGIS. |
| **3. Multimedia Digital & Kompresi** | Grafis Raster vs Vektor, Lossless vs Lossy, model warna RGB/RGBA/YUV 4:2:2/4:2:0, AVIF/WebP vs JPEG/PNG/GIF/BMP, PCM Audio bitrate & file size, Teorema Nyquist–Shannon & *aliasing*, Video I/P/B-frame, Open vs Closed GOP, H.265/AV1 vs H.264, Core Web Vitals (`LCP/INP/CLS`). | Video sosialisasi sensus & tutorial streaming adaptif HLS/DASH, kompresi foto/rekaman CAPI di sinyal 3G/4G terpencil, infografis web berlatar transparan ber-`srcset`. |
| **4. SIG / WebGIS, Regulasi & JF Prakom** | Proyeksi EPSG:4326 vs EPSG:3857 vs Multi-Zona UTM (46–54) vs Equal-Area / PostGIS Geodesik, Geoprocessing (`Dissolve`, `Clip`, `Spatial Join`, `Union`, `Erase`, `Buffer`), Topologi (`Must Not Overlap/Gaps`), Shapefile vs GeoJSON vs MVT, OGC (`WMS/WMTS/WFS/WCS`), Perpres 95/2018 Pasal 37, Perpres 39/2019 (SDI), PermenPANRB 32/2020. | Peta kerja Blok Sensus & 83.000 poligon desa interaktif via Vector Tiles, validasi batas wilayah bebas *sliver* dengan Kode Referensi baku & metadata *lineage*. |

---

## Tabel Komparasi Jebakan CAT (Pembeda Konsep Berdekatan)

### 1. Metodologi SDLC & Pemeliharaan Perangkat Lunak
| Model / Konsep | Ciri Kunci Penentu Jawaban | Kapan Dipilih & Jebakan CAT |
| :--- | :--- | :--- |
| **Waterfall** | Sekuensial satu arah; fase pengujian berada sebagai satu fase tunggal di hilir setelah *coding* selesai. | Cocok untuk kebutuhan statis & sederhana; **jebakan**: bila soal menekankan *pasangan 1-lawan-1 setiap level desain dengan rencana tes sejak awal*, itu **V-Model**, bukan Waterfall. |
| **V-Model** | Simetris antara sisi kiri (**Verification**: Requirements → System → Architecture → Module Design) dan sisi kanan (**Validation**: Acceptance ↔ System ↔ Integration ↔ Unit Test). | Proyek regulasi hukum/audit dengan kontrak final terkunci sejak awal yang mewajibkan keterlacakan rancangan ke rencana uji di tiap jenjang. |
| **Spiral (Boehm)** | Iteratif–inkremental yang dipandu **analisis & mitigasi risiko** di setiap putaran 4 kuadran. | Proyek besar berketidakpastian/risiko tinggi dengan prototipe bertahap; bukan untuk kontrak regulasi kaku tanpa perubahan lingkup. |
| **Scrum (Agile)** | *Sprint* pendek 1–4 minggu; peran **Product Owner** (kelola *Product Backlog*), **Scrum Master**, **Dev Team**; upacara *Planning, Daily, Review, Retrospective*. | Kebutuhan dinamis berkembang dari umpan balik pengguna (*Sprint Review* mendemokan *Increment*). |
| **DevOps & CI/CD** | Otomatisasi *build, test (SAST/SCA/unit/regression), security gate,* dan *deployment* lintas tim Dev dan Ops. | Menekan risiko *deployment* manual & menjaga kepatuhan kualitas sebelum rilis ke produksi. |
| **Maintenance IEEE** | **Corrective** (perbaiki *bug*), **Adaptive** (sesuaikan OS/regulasi baru), **Perfective** (tingkatkan fitur/performa), **Preventive** (*refactoring* cegah *bug* masa depan). | Jangan tertukar antara **Adaptive** (perubahan lingkungan eksternal) dan **Preventive** (perbaikan internal kode agar tetap mudah dipelihara). |

### 2. Strategi Rilis Modern (Progressive Delivery)
| Strategi Rilis | Mekanisme Trafik & Infrastruktur | Tujuan Utama, Rollback & Jebakan CAT |
| :--- | :--- | :--- |
| **Blue-Green Deployment** | **2 klaster identik terpisah** (*Blue* aktif, *Green* siaga); uji asap penuh di *Green* sebelum router membalik **100% trafik instan**; biaya komputasi sementara 2× lipat. | Syarat utama: *zero-downtime*, verifikasi penuh sebelum trafik masuk, **instant rollback** dalam hitungan detik. |
| **Canary Release** | Trafik dialirkan **bertahap** (mis. `5% → 25% → 100%`) ke versi baru sambil memantau telemetri *error rate*, CPU, & latensi `p95/p99`. | **Release engineering** untuk meredam *blast radius* kegagalan teknis sebelum *rollout* penuh. |
| **A/B Testing** | Membagi segmen/kohort pengguna untuk membandingkan **2 varian fitur (A vs B)** di lapisan produk/UX. | Mengukur **hipotesis bisnis/konversi** (bukan keandalan teknis CPU/*rollback*); sering ditukar terbalik dengan Canary di soal CAT! |
| **Rolling Update** | Mengganti *pod/instance* lama satu per satu di klaster aktif tanpa menggandakan infrastruktur. | Versi lama & baru hidup bersamaan sementara; **rollback tidak instan** dan tidak ada klaster terisolasi pra-trafik. |
| **Shadow Traffic** | Menyalin request produksi secara asinkron ke klaster baru **tanpa membalas respons ke klien**. | Uji beban/perilaku diam-diam; bukan strategi *switchover* rilis produksi. |
| **Recreate** | Matikan seluruh *instance* lama dulu, baru nyalakan versi baru. | **Pasti ada downtime**; langsung eliminasi bila soal mensyaratkan *zero-downtime*. |

### 3. Notasi Kritis UML 2.5.1
| Diagram / Elemen | Simbol & Arah Panah Baku | Makna & Jebakan Terbesar di Soal |
| :--- | :--- | :--- |
| **Use Case `<<include>>`** | Garis putus-putus + panah terbuka dari **Base → Included**. | Sub-proses **wajib** selalu dipanggil (mis. `KirimKuesioner` `-->` `CekKelengkapanIsian`). |
| **Use Case `<<extend>>`** | Garis putus-putus + panah terbuka dari **Extension → Base**. | Perilaku **opsional/kondisional** pada *extension point* (arah panah **dari tambahan ke utama**, sering dibalik di soal!). |
| **Actor Generalization** | Garis penuh + segitiga kosong dari **Anak → Induk**. | Pewarisan kemampuan aktor (mis. `Supervisor` → `Enumerator`); jangan tertukar dengan `<<include>>`. |
| **Aggregation vs Composition** | Aggregation: **wajik putih**; Composition: **wajik hitam penuh** (di sisi induk). | **Aggregation** (`0..1` ↔ `0..*`): bagian tetap hidup mandiri saat induk dihapus. **Composition** (`1` ↔ `1..*`): bagian mati bersama induk & sisi induk **maksimal `1`**. |
| **Sequence Diagram** | **Sinkron**: garis penuh + panah padat penuh. **Asinkron**: garis penuh + panah terbuka. **Reply**: garis putus-putus + panah terbuka. | Percabangan `if-else` memakai *combined fragment* **`alt`** (`[valid]` & `[else]`); **`opt`** hanya `if` tunggal tanpa `else`; `par` = paralel; `loop` = ulang; `X` di *lifeline* = kehancuran objek. |
| **State Machine vs Activity** | State transisi: `event [guard] / action`; di dalam state: `entry /`, `do /`, `exit /`. | **State Machine** memodelkan siklus status **1 objek**; **Activity** memodelkan alur kerja lintas aktor (*swimlane*, *fork/join*). Jangan menaruh `do /` sebagai panah transisi atau `exit /` untuk aksi saat masuk! |
| **Component / Deployment / Package** | **Component**: modul dengan *lollipop* (`provided`) & *socket* (`required`). **Deployment**: artefak pada **Node** fisik/eksekusi. **Package**: pengelompokan *namespace* (`«import»`). | Ketiganya termasuk **Structural Diagrams**; jangan tukar *node* infrastruktur (Deployment) dengan *socket/lollipop* modul (Component) atau struktur *namespace* (Package). |

### 4. Prinsip SOLID & Design Patterns
| Konsep | Inti Mekanisme | Gejala Pelanggaran / Pembeda Utama |
| :--- | :--- | :--- |
| **LSP (Liskov Substitution)** | Subkelas harus dapat menggantikan kelas induk tanpa merusak kontrak perilaku. | **Gejala**: subkelas melempar `UnsupportedOperationException`, menelan aksi diam-diam (*no-op*), atau klien dipaksa mengecek `instanceof`. **Solusi**: pisahkan kontrak baca vs tulis. |
| **ISP (Interface Segregation)** | Klien tidak boleh dipaksa bergantung pada metode antarmuka yang tidak dipakainya. | **Gejala**: *fat interface* yang memaksa implementor menulis method kosong `return null`. **Solusi**: pecah menjadi beberapa antarmuka kecil kohesif. |
| **DIP (Dependency Inversion)** | Modul domain tingkat tinggi & detail I/O tingkat rendah sama-sama bergantung pada **abstraksi (interface)** milik domain. | **Gejala**: `new MysqlRepository()` atau pemanggilan `static` di dalam Service. **Solusi**: *Constructor Dependency Injection* berbasis *interface*. |
| **Strategy vs Factory** | **Strategy** (*Behavioral*): menukar algoritma ekspor/proses via komposisi di *runtime*. **Factory** (*Creational*): mengenkapsulasi penciptaan objeknya. | Bedakan Strategy dari **State** (berubah otomatis ikut status internal), **Template Method** (pewarisan statis), dan **Decorator** (membungkus berlapis). |
| **Observer** | Relasi *publish–subscribe* satu-ke-banyak (*Event & Listener*) agar pemancar kejadian tidak terikat pada pemroses hilir. | Satu perubahan status memicu log audit + hapus cache + email secara *decoupled* (bukan *Proxy* atau *Singleton*). |
| **Repository** | Mengabstraksikan mekanisme persistensi/kueri ORM/SQL di balik antarmuka koleksi domain agar mudah di-*mock* saat *unit test*. | Bedakan dari **Active Record** (kueri menempel di model), **DTO** (wadah data pasif), dan **Service Locator** (registri statis anti-pattern). |

### 5. Sub-Karakteristik ISO/IEC 25010 (SQuaRE)
| Karakteristik Utama | Sub-Karakteristik yang Sering Diujikan | Pembeda Konteks Kasus |
| :--- | :--- | :--- |
| **Reliability** | **Fault Tolerance** vs **Recoverability** vs *Availability* vs *Maturity*. | Tetap jalan normal saat 1 node rusak = **Fault Tolerance**; pulihkan data transaksi & kembali online pasca padam total = **Recoverability**. |
| **Maintainability** | **Analysability** vs **Modularity** / **Modifiability** vs *Reusability* vs *Testability*. | Susah melacak akar *bug* 4 hari = rendah **Analysability**; ubah modul A merusak modul B = rendah **Modularity & Modifiability**. |
| **Portability** | **Adaptability** vs **Installability** vs *Replaceability*. | Pindah OS CentOS ke Ubuntu Cloud tanpa ubah kode inti = **Adaptability**; kemudahan pasang/lepas kontainer = **Installability**. |
| **Compatibility** | **Co-existence** vs **Interoperability**. | Jalan berdampingan di 1 klaster Kubernetes tanpa konflik port/RAM = **Co-existence**; bertukar data lintas sistem = **Interoperability**. |
| **Performance / Usability / Security** | *Time Behaviour, Resource Utilization, Capacity*; *Learnability, Operability, Accessibility*; *Confidentiality, Integrity, Non-repudiation*. | Jangan tertukar dengan *Maintainability*: metrik CPU/waktu respons = **Performance Efficiency**; kemudahan pakai oleh pengguna akhir = **Usability**. |

### 6. Monolit Modular vs Mikroservis & Ketahanan Terdistribusi
| Pola / Arsitektur | Fungsi & Cara Kerja | Jebakan & Anti-Pattern |
| :--- | :--- | :--- |
| **Monolit Modular** | Satu unit deployment dengan modul terisolasi berbatas *interface* jelas (tanpa lintas JOIN tabel internal modul lain). | Pilihan terbaik tim kecil (mis. 5 orang) & domain labil sebelum memecah ke mikroservis. |
| **Mikroservis & Anti-Pattern** | Layanan otonom dengan pola **Database-per-Service**. | Memecah prematur di tim kecil atau memakai **Shared Database** melahirkan ***Distributed Monolith*** (terikat erat sekaligus menanggung latensi jaringan). |
| **Saga + Transactional Outbox** | Konsistensi lintas mikroservis tanpa 2PC: tiap layanan menjalankan **transaksi lokal**, bila gagal menjalankan **compensating transaction** mundur; event ditulis ke tabel **Outbox** dalam transaksi lokal yang sama. | Mengirim pesan ke broker *sebelum* `commit` lokal memicu *phantom event* (*dual-write problem*); JOIN/`SERIALIZABLE` lintas DB merusak otonomi layanan. |
| **Circuit Breaker vs Rate Limiting** | **Circuit Breaker** (`Closed → Open → Half-Open`): melindungi pemanggil dengan *fail-fast* + *fallback* saat hilir macet agar bebas *cascading failure*. **Rate Limiting** (*Token Bucket / Sliding Window*): membatasi laju request masuk (`429`) di hulu. | Retry cepat tanpa *backoff + jitter* memicu *retry storm*; memperpanjang *timeout* ke 60 detik menguras *thread pool*. |

### 7. Multimedia Digital & Kompresi Modern
| Aspek Multimedia | Perbandingan Kunci | Catatan Jebakan Ujian |
| :--- | :--- | :--- |
| **Raster vs Vector** | **Raster** (`AVIF, WebP, PNG, JPEG, GIF, BMP, TIFF`): matriks piksel, pecah saat di-zoom ekstrem. **Vector** (`SVG, EPS, AI`): koordinat matematis, tajam segala skala. | Foto lapangan/drone pakai **AVIF/WebP/JPEG**; ikon peta/logo/grafik tajam pakai **SVG** (jangan bungkus foto fotografi ke SVG!). |
| **Lossless vs Lossy** | **Lossless** (`PNG, FLAC, ZIP`, *RLE, Huffman, LZW*): data 100% utuh. **Lossy** (`JPEG, MP3, AAC, Opus, H.264/H.265/AV1`, *DCT, psikoakustik*): reduksi ukuran ekstrem. | **AVIF & WebP** mendukung kompresi *lossy/lossless* **sekaligus kanal transparansi (*alpha*)** — JPEG standar tidak mendukung *alpha*; GIF mentok 256 warna. |
| **Model Warna & Subsampling** | **RGB 24-bit** (`3 B/px`), **RGBA 32-bit** (`4 B/px`), **YUV 4:2:2** (`2 B/px`, hemat `33,3%`), **YUV 4:2:0** (`1,5 B/px` / `12 bpp`, hemat `50%`). | Pada YUV 4:2:0, blok `2×2` (4 piksel) menyimpan `4 Y + 1 Cb + 1 Cr = 6 byte` (`6 ÷ 4 = 1,5 B/px`). Jangan tertukar `1,5 B/px` (4:2:0) dengan `2 B/px` (4:2:2)! |
| **Video Codec & GOP** | **I-Frame** (keyframe mandiri), **P-Frame** (prediksi maju), **B-Frame** (prediksi dua arah). **H.264** (*Macroblock* `16×16`) vs **H.265/HEVC & AV1** (*CTU* adaptif hingga `64×64`, hemat bitrate `35–50%`). | GOP panjang (300 frame / 10 detik) + **Open GOP** membuat *seek/scrubbing* lambat & segmen terpotong rusak. Streaming HLS/DASH wajib **Closed GOP ~2 detik** (`60 frame` pada `30 fps`). |

### 8. SIG / GIS, Proyeksi & Standar OGC
| Komponen Spasial | Perbandingan Kunci | Jebakan & Pilihan Benar |
| :--- | :--- | :--- |
| **CRS & Proyeksi** | **WGS 84 (`EPSG:4326`)**: geografis derajat (`lon, lat`). **Web Mercator (`EPSG:3857`)**: konformal untuk ubin web, **mendistorsi luas**! **UTM**: meter, zona `6°` (Indonesia = **9 zona: 46–54**). **Equal-Area / Geodesik**: setara luas. | **Dilarang** hitung luas wilayah Indonesia pakai `EPSG:3857`, `EPSG:4326` (derajat²), atau memaksa seluruh RI masuk 1 zona `UTM 48S`. Pakai **Equal-Area**, **zona UTM lokal masing-masing**, atau **PostGIS `ST_Area(geom::geography)`**. |
| **Layanan OGC** | **WMS/WMTS**: gambar raster / ubin prarender cepat. **WFS / WFS-T**: fitur vektor mentah + atribut + edit transaksional. **WCS**: nilai piksel raster mentah ilmiah (DEM/citra). | Jangan kirim `83.000` poligon via WFS GeoJSON ke browser (DOM *crash*) dan jangan pakai WCS untuk poligon interaktif — gunakan **Vector Tiles (`MVT/PBF`)**! |
| **Format Berkas Spasial** | **ESRI Shapefile**: wajib minimal `.shp` (geometri) + `.shx` (indeks posisi) + `.dbf` (atribut), plus `.prj` (definisi CRS). **GeoJSON (RFC 7946)**: 1 file teks UTF-8, default WGS 84 (`CRS84`), dukung poligon berlubang & properti JSON. | Hilangnya `.shx` menggagalkan pembacaan fitur; hilangnya `.prj` menghilangkan informasi CRS (bukan merusak `.dbf`!). |

---

## Cheat-Sheet Rumus & Angka Wajib Hafal

1. **White-Box Cyclomatic Complexity (McCabe):**
   - `V(G) = P + 1` (jumlah simpul predikat keputusan tunggal `P` + 1) atau `V(G) = E - N + 2` (`Edge - Node + 2`).
   - **Yang dihitung sebagai predikat (`P`):** setiap `if`, `else if`, `while`, `for`, `case`.
   - **Yang bernilai `0`:** `else`, `endif`, `endwhile`, `return`.
2. **Black-Box EP & 2-Value BVA:**
   - **EP:** jumlah semua partisi **valid + invalid terpisah** (partisi `< 0` dan `> 100` tidak boleh digabung menjadi satu!).
   - **2-Value BVA:** `2 × (jumlah garis batas antar-partisi bersebelahan)`, yaitu nilai tepat di kiri dan tepat di kanan tiap batas (jika muncul angka sama, hitung uniknya).
   - **3-Value BVA:** 3 titik per batas (`batas - 1`, `batas`, `batas + 1` setelah deduplikasi).
3. **Audio Digital PCM (Uncompressed / WAV):**
   - `Bitrate (bps) = sample_rate (Hz) × bit_depth (bit) × channels`
   - `Ukuran (byte) = (Bitrate / 8) × durasi (detik) = sample_rate × (bit_depth / 8) × channels × durasi`
   - Patokan: CD `44.100 Hz × 16-bit × 2 = 1.411,2 kbps`; Studio `48.000 Hz × 24-bit × 2 = 2.304 kbps` (`288.000 B/s` = `17,28 MB/menit`).
4. **Teorema Sampling Nyquist–Shannon & Aliasing:**
   - Batas Frekuensi Nyquist: `f_N = fs / 2`; Syarat bebas aliasing: `fs ≥ 2 × f_max` (+ pasang *low-pass anti-aliasing filter*).
   - Jika `f > f_N` tanpa filter: `f_alias = |f - k × fs|` dengan memilih `k` bilangan bulat agar `0 ≤ f_alias ≤ fs / 2`.
5. **Memori Frame Video Mentah (8-bit per komponen):**
   - Full HD `1920 × 1080 = 2.073.600 piksel`.
   - `RGB 24-bit = 3 B/px` (`6.220.800 B`) | `RGBA 32-bit = 4 B/px` (`8.294.400 B`).
   - `YUV 4:2:2 = 2 B/px` (`4.147.200 B`, hemat `33,3%`) | `YUV 4:2:0 = 1,5 B/px` (`3.110.400 B`, hemat **`50%`** vs RGB 24-bit).
6. **WCAG 2.1 Level AA Kontras & Angka Kunci Keamanan/Media:**
   - Teks normal (`< 18pt / 24px` reguler atau `< 14pt / ~18,67px` bold): **`≥ 4,5 : 1`** (**tanpa pembulatan**, `4,48:1` **GAGAL**).
   - Teks besar (`≥ 24px` reguler atau `≥ 18,67px` bold): **`≥ 3,0 : 1`** | Komponen UI & grafis non-teks (SC 1.4.11): **`≥ 3,0 : 1`** | Level AAA SC 1.4.6: `7,0 : 1`.
   - Umur JWT Access Token ideal: **`5–15 menit`** (+ Refresh Token Rotation) | Closed GOP HLS/DASH: **`2 detik`** (`60 frame` @ `30 fps`) | Indonesia UTM: **9 zona (`46–54`)**, lebar `6°`/zona, faktor skala meridian `0,9996`.

---

## Panduan Jawab Studi Kasus Arsitektur WebGIS & Offline-First

Saat menghadapi soal rancangan sistem terpadu lintas domain (portal WebGIS nasional maupun aplikasi survei lapangan CAPI), evaluasi setiap opsi menggunakan **4 saringan berurutan** berikut:

1. **Saringan Skalabilitas Klien & Visualisasi Peta/Media:**
   - Peta puluhan ribu poligon (mis. 83.000 desa): **tolak** pengiriman WFS/GeoJSON/TopoJSON mentah sekaligus maupun WMS statis tanpa interaksi; **pilih Vector Tiles (`MVT/PBF`) + ikon `SVG`**.
   - Foto lapangan / aset web: **pilih `AVIF/WebP`** (dengan `srcset` dan dimensi eksplisit guna cegah CLS; jangan pasang `loading="lazy"` pada gambar *hero above-the-fold* agar LCP cepat). Untuk CAPI *offline-first* mobile: kompres lokal ke **WebP/JPEG** + audio **AAC/Opus** (tolak WAV PCM / PNG mentah 24-bit / video 4K).
2. **Saringan Ketahanan Jaringan & Persistensi Offline:**
   - Simpan draf lapangan pada **SQLite / IndexedDB** persisten (tolak `sessionStorage` yang hilang saat tab ditutup).
   - Sinkronisasi `POST` di sinyal putus-nyambung wajib membawa **UUID + `Idempotency-Key`** (tolak `POST` polos maupun penyalahgunaan `GET` / `Cache-Control: immutable`).
3. **Saringan Presisi Geodetik & Kepatuhan Satu Data (Perpres 39/2019):**
   - Hitung luas lintas zona Indonesia memakai **PostGIS `ST_Area(geom::geography)`** atau proyeksi **Equal-Area** (tolak `EPSG:3857`, `EPSG:4326` planar, atau satu zona UTM tunggal).
   - Wajib validasi topologi **`Must Not Overlap` & `Must Not Have Gaps`**, koordinat standar **WGS 84**, **Kode Referensi wilayah baku** (tolak nama teks bebas/kode lokal), serta **Metadata** (*lineage* pemekaran) sesuai pembinaan **BPS (statistik)** dan **BIG (geospasial)** lewat Walidata.
4. **Saringan Keamanan & Aksesibilitas Wajib (OWASP + WCAG 2.1 AA):**
   - Pastikan kontrol interaktif memakai HTML natif (`<button>`), dialog modal punya `Escape` + pemulihan fokus, status AJAX memakai `aria-live="polite"`, kontras teks normal `≥ 4,5:1`, serta disediakan tabel data alternatif terstruktur bagi pengguna pembaca layar.
MD,
    'subtopics' => [
        [
            'slug' => 'sdlc-uml-arsitektur-aplikasi-dan-qa',
            'title' => 'SDLC & Rilis Modern, UML 2.5.1, SOLID, API/Mikroservis, QA ISO 25010, Keamanan Web & SPBE',
            'summary_md' => <<<'MD'
Mengupas tuntas rekayasa sistem informasi modern untuk **SKB Prakom Ahli Pertama**: pemilihan **SDLC & strategi rilis CI/CD** (*V-Model, Spiral, Scrum, Blue-Green, Canary, A/B*), semantik presisi **UML 2.5.1** (*Class, Use Case, Sequence, State Machine, Component/Deployment/Package*), prinsip **SOLID (LSP/ISP/DIP)** dan **Design Patterns**, semantik **HTTP RFC 9110/9111** & ketahanan mikroservis (*Cache Stampede, Monolit Modular, Circuit Breaker, Saga + Outbox*), pengujian **McCabe `V(G)` / ISTQB EP–BVA / ISO 25010**, mitigasi **CORS, Cookie `SameSite`, OWASP Top 10, JWT**, standar **WCAG 2.1 AA**, hingga aturan **Aplikasi Khusus SPBE Pasal 37 Perpres 95/2018**.
MD,
            'detail_md' => <<<'MD'
### 1. Metodologi SDLC, Pemeliharaan & Strategi Rilis Modern

#### A. Pemilihan Model SDLC Sesuai Karakteristik Proyek
- **Waterfall Klasik:** Alur sekuensial (*Requirement → Design → Implementation → Verification → Maintenance*) di mana pengujian berdiri sebagai fase tunggal di hilir setelah pengkodean selesai. Hanya cocok bagi proyek sederhana dengan kebutuhan yang stabil dan tidak menuntut verifikasi rancangan per jenjang sejak dini.
- **V-Model (*Verification and Validation*):** Memperluas alur sekuensial dengan **memasangkan secara simetris 1-lawan-1** setiap dokumen definisi/desain di sisi kiri dengan rencana pengujiannya di sisi kanan sebelum pengkodean dimulai:
  - *Requirements Specification* ↔ *Acceptance Testing (UAT)*
  - *System Design* ↔ *System Testing*
  - *Architecture Design* ↔ *Integration Testing*
  - *Module Design* ↔ *Unit Testing*
  - **Kapan dipilih:** Sistem tata naskah/jejak audit regulasi hukum yang persyaratannya sudah final dan terkunci sejak awal kontrak serta menuntut keterlacakan verifikasi di setiap jenjang.
- **Spiral Model (Barry Boehm):** Menggabungkan pendekatan iteratif dan prototipe dengan **analisis serta mitigasi risiko eksplisit pada setiap putaran** (empat kuadran: penetapan objektif/alternatif, identifikasi & mitigasi risiko, pengembangan & verifikasi, serta evaluasi/perencanaan putaran berikutnya). Ideal untuk proyek inovatif berisiko teknis/kebutuhan tinggi.
- **Prototyping & RAD (*Rapid Application Development*):** Menekankan pembangunan cepat komponen/prototipe antarmuka untuk memperjelas kebutuhan pengguna dengan dokumentasi ringkas; kurang sesuai untuk sistem audit regulasi yang rancangan rincinya wajib terkunci di awal.
- **Agile / Scrum:** Pengembangan iteratif–inkremental dalam **Sprint** (1–4 minggu) untuk kebutuhan dinamis yang berkembang:
  - **Peran:** *Product Owner* (memaksimalkan nilai produk & menyusun prioritas *Product Backlog*), *Scrum Master* (fasilitator & penghilang hambatan proses), *Development Team* (lintas fungsi yang membangun *Increment* "Done").
  - **Artefak & Upacara:** *Product Backlog*, *Sprint Backlog*, *Increment*; serta *Sprint Planning*, *Daily Scrum*, *Sprint Review* (mendemokan *Increment* ke pemangku kepentingan untuk umpan balik), dan *Sprint Retrospective* (evaluasi perbaikan proses tim).
- **DevOps, CI/CD & Quality/Security Gates:** Menyatukan tim *Development* dan *Operations* lewat integrasi otomatis kode, pengujian berjenjang, serta pemindaian keamanan sebelum rilis:
  - **SAST (*Static Application Security Testing*):** memindai kerentanan pada kode sumber internal aplikasi (mis. injeksi atau `unserialize()`).
  - **SCA (*Software Composition Analysis*):** memindai pustaka/dependensi pihak ketiga untuk mendeteksi CVE/RCE kritis.
  - **DAST (*Dynamic Application Security Testing*):** menguji aplikasi yang sedang berjalan dari sisi eksternal.

#### B. Pemeliharaan Perangkat Lunak (IEEE/ISO) & Manajemen Utang Teknis
- **4 Kategori Pemeliharaan Standar:**
  1. **Corrective:** memperbaiki *bug*/kesalahan yang ditemukan setelah aplikasi beroperasi.
  2. **Adaptive:** menyesuaikan perangkat lunak agar tetap bekerja saat lingkungan eksternal berubah (migrasi OS, versi PHP/DB baru, regulasi baru).
  3. **Perfective:** menyempurnakan kinerja, *maintainability*, atau menambah/meningkatkan fitur sesuai permintaan pengguna.
  4. **Preventive:** *refactoring* proaktif atau pembersihan kode sebelum menimbulkan gangguan di masa depan.
- **Technical Debt (Utang Teknis):** Konsekuensi jangka panjang (penurunan *maintainability* dan meningkatnya biaya perubahan) akibat mengambil jalan pintas desain demi mengejar tenggat rilis cepat.
- **Feature Flags (Feature Toggles):** Sakelar konfigurasi *runtime* untuk menyalakan/mematikan fitur secara dinamis tanpa *deploy* ulang, memisahkan proses *deployment* kode dari *release* fitur ke pengguna.

#### C. Komparasi Strategi Rilis Modern
- **Blue-Green Deployment:** Memelihara dua lingkungan produksi yang terpisah dan identik (**Blue** aktif melayani publik, **Green** memuat versi baru). Tim menjalankan *smoke test* penuh pada *Green* sebelum membalik rute *load balancer/router* 100% secara instan (**zero-downtime**). Bila terjadi insiden pasca-rilis, **rollback instan** dilakukan dalam hitungan detik dengan mengarahkan rute kembali ke *Blue*, dengan imbalan biaya komputasi ganda sementara selama rilis.
- **Canary Deployment:** Mengalirkan sebagian kecil trafik produksi secara bertahap (mis. `5% → 25% → 50% → 100%`) ke versi rilis baru sambil mengevaluasi telemetri teknis (*error rate*, latensi `p95/p99`, konsumsi CPU/RAM) untuk membatasi dampak kerusakan (*blast radius*).
- **A/B Testing:** Eksperimen produk berbasis hipotesis di lapisan aplikasi/gateway untuk membagi segmen atau kohort pengguna ke dua varian fitur (A vs B) dan mengukur **dampak metrik bisnis/konversi** (mis. tingkat unduhan data atau penyelesaian formulir), **bukan** strategi mitigasi risiko infrastruktur rilis seperti Canary.
- **Rolling Update:** Mengganti *instance/pod* lama satu per satu di dalam klaster yang sama; hemat infrastruktur tetapi menyebabkan versi lama dan baru berjalan bersamaan serta *rollback* tidak bersifat instan.
- **Shadow Traffic (*Mirroring*):** Menggandakan permintaan produksi secara asinkron ke lingkungan baru untuk uji beban diam-diam tanpa mengirimkan respons klaster bayangan kembali ke klien.
- **Recreate Deployment:** Menghentikan seluruh versi lama sebelum menyalakan versi baru — pasti menghasilkan *downtime*.

---

### 2. Pemodelan UML 2.5.1 Spesifik (14 Diagram & Aturan Notasi)

Standar **OMG UML 2.5.1** membagi 14 diagram menjadi dua kelompok besar:
- **Structural Diagrams (Statis):** *Class, Object, Component, Composite Structure, Deployment, Package, Profile*.
- **Behavioral Diagrams (Dinamis):** *Use Case, Activity, State Machine, Sequence, Communication, Interaction Overview, Timing*.

#### A. Class Diagram: Relasi Kepemilikan & Multiplisitas
- **Association:** hubungan struktural umum antar kelas.
- **Dependency (garis putus-putus + panah terbuka):** ketergantungan sementara (mis. memakai kelas lain sebagai parameter metode).
- **Generalization (garis penuh + segitiga kosong menunjuk ke induk):** pewarisan (*is-a*).
- **Realization (garis putus-putus + segitiga kosong menunjuk ke *interface*):** implementasi kontrak antarmuka oleh kelas.
- **Aggregation (simbol wajik putih/kosong di sisi induk):** hubungan *has-a* **lemah**; objek bagian dapat tetap eksis dan berpindah bila objek induk dihapus. Contoh: `WilayahKerja (0..1)` ◇── `PetugasPencacah (0..*)` (petugas tetap hidup dan dapat dimutasi bila wilayah kerja dimekarkan/dihapus).
- **Composition (simbol wajik hitam penuh di sisi induk):** hubungan *has-a* **kuat** (*lifecycle dependency*); bagian tidak memiliki siklus hidup mandiri dan ikut musnah saat induk dihapus. Aturan ketat UML: **multiplisitas sisi induk Composition maksimal `1`** (kepemilikan eksklusif satu induk), misalnya `Kuesioner (1)` ◆── `BlokPertanyaan (1..*)`.

#### B. Use Case Diagram: Generalization, `<<include>>`, dan `<<extend>>`
- **Actor / Use Case Generalization:** garis penuh berujung segitiga kosong **dari anak ke induk** (mis. `Supervisor ──▷ Enumerator` berarti Supervisor mewarisi seluruh kemampuan Use Case Enumerator ditambah Use Case khusus seperti `ValidasiData`).
- **`<<include>>` (Wajib):** garis putus-putus berpanah terbuka **dari Base Use Case → Included Use Case** (mis. `KirimKuesioner` `..>` `CekKelengkapanIsian` dengan stereotipe `<<include>>`) karena setiap eksekusi *base* wajib menjalankan sub-proses tersebut.
- **`<<extend>>` (Opsional/Kondisional):** garis putus-putus berpanah terbuka **dari Extension Use Case → Base Use Case** (mis. `UnggahFotoAnomali` `..>` `KirimKuesioner` dengan stereotipe `<<extend>>`) karena fitur tambahan hanya disisipkan saat syarat pada *extension point* terpenuhi.

#### C. Sequence Diagram: Jenis Panah Pesan & Combined Fragments
- **Synchronous Call:** garis penuh dengan kepala **panah segitiga terisi padat** (pemanggil menunggu hasil sebelum melanjutkan eksekusi).
- **Asynchronous Call:** garis penuh dengan kepala **panah terbuka** (*fire-and-forget*, seperti mengirim log audit ke *message broker* tanpa memblokir pemanggil).
- **Reply / Return Message:** garis putus-putus dengan kepala **panah terbuka** ke *lifeline* pemanggil.
- **Destruction Occurrence:** tanda silang **`X`** di ujung bawah *lifeline* menandakan objek dihancurkan di memori.
- **Combined Fragments:**
  - **`alt` (*Alternatives*):** percabangan `if – else` eksklusif memakai penjaga kondisi, misalnya `[valid]` dan `[else]`.
  - **`opt` (*Optional*):** satu blok `if` tunggal bersyarat tanpa cabang `else`.
  - **`loop`:** perulangan eksekusi blok pesan.
  - **`par`:** eksekusi beberapa blok secara paralel bersamaan.
  - **`critical`:** wilayah eksekusi atomik pada skenario *concurrency*.

#### D. State Machine Diagram vs Activity Diagram (dan DFD Non-UML)
- **State Machine Diagram:** memodelkan siklus hidup perubahan status internal **satu entitas objek**.
  - **Sintaks baku label panah transisi:** `trigger-event [guard-condition] / effect-action` (contoh: `ajukanFinalisasi [kelengkapan == 100] / catatAuditTrail()`). Guard wajib berada di dalam kurung siku `[...]`, dan *effect* merupakan aksi atomik sesaat ketika transisi terjadi.
  - **Kompartemen internal State:** `entry / aksi()` (selalu dijalankan tiap kali masuk ke state dari transisi mana pun), `do / aktivitas()` (aktivitas berkelanjutan selama berada di state), `exit / aksi()` (dijalankan saat keluar dari state).
- **Activity Diagram:** memodelkan alur proses bisnis atau logika kerja lintas aktor menggunakan *swimlane*, titik keputusan (*decision/merge*), serta percabangan paralel (*fork/join*).
- **Kontras dengan DFD (*Data Flow Diagram*):** DFD bukan bagian dari UML, melainkan pemodelan terstruktur aliran data dengan 4 simbol dasar: *External Entity* (Terminator), *Process*, *Data Store*, dan *Data Flow*.

#### E. Component, Deployment & Package Diagram
- **Component Diagram:** memodelkan komponen/modul perangkat lunak modular (*replaceable*) beserta kontrak antar-komponen menggunakan simbol **lollipop** (*provided interface*) dan **socket** (*required interface*) melalui *port*.
- **Deployment Diagram:** memetakan artefak fisik hasil *build* (berkas `.jar`, kontainer Docker, paket aplikasi) ke **Node** (*device* perangkat keras atau *execution environment* seperti VM, server web, Kubernetes *pod*, maupun browser) beserta jalur komunikasi jaringan.
- **Package Diagram:** mengorganisasikan elemen UML ke dalam grup *namespace* (`package`) dan memvisualisasikan dependensi antar-paket (`«import»`, `«access»`, `«merge»`) guna mencegah ketergantungan melingkar (*cyclic dependency*).

---

### 3. Prinsip Desain SOLID, MVC & Design Patterns

#### A. Prinsip SOLID & Arsitektur Berlapis (MVC)
1. **SRP (*Single Responsibility Principle*):** Satu kelas atau modul seharusnya hanya memiliki satu tanggung jawab dan satu alasan untuk berubah. Dalam **MVC** Laravel, *Controller* yang sehat hanya menerima HTTP request, memanggil validasi/layanan bisnis, dan mengembalikan respons — bukan menumpuk SQL mentah dan rendering di satu tempat.
2. **OCP (*Open/Closed Principle*):** Entitas perangkat lunak harus terbuka untuk perluasan (*extension*) perilaku baru melalui abstraksi, namun tertutup untuk modifikasi kode stabil yang sudah ada.
3. **LSP (*Liskov Substitution Principle*):** Setiap subkelas harus dapat menggantikan kelas induknya di mana pun tanpa mematahkan kebenaran program atau melanggar *precondition/postcondition* kontrak induk. Jika `ArsipStatistikReadOnly` mewarisi `KoleksiDataset` lalu melempar `TidakDidukungException` atau menelan operasi `simpanPerubahan()` diam-diam (*no-op*), atau jika kode klien terpaksa mengecek `instanceof`, **LSP dilanggar**. Perbaikannya adalah memecah hierarki menjadi antarmuka terpisah (`KoleksiTerbaca` dan `KoleksiTulis`).
4. **ISP (*Interface Segregation Principle*):** Klien tidak boleh dipaksa bergantung pada metode di dalam antarmuka yang tidak digunakannya. *Fat interface* seperti `PemrosesMedia` (4 metode wajib) yang memaksa `PengolahDokumenTeks` menulis `return null` pada metode video/peta harus dipecah menjadi antarmuka kecil yang kohesif (`MetadataExtractor`, `ImageCompressor`, `VideoTranscoder`, `MapTiler`).
5. **DIP (*Dependency Inversion Principle*):** Modul bisnis tingkat tinggi tidak boleh bergantung pada modul I/O tingkat rendah (mis. melakukan `new MysqlRekapRepository()` di dalam Service atau memanggil metode `static`); keduanya harus bergantung pada **abstraksi (*interface*) yang dimiliki lapisan domain**, lalu detail MySQL, PostgreSQL, atau S3 disuntikkan via **Constructor Dependency Injection** (*Laravel Service Container*) agar implementasi mudah ditukar dan dipalsukan (*mock/fake*) saat *unit test*.

#### B. Design Patterns Penting (GoF & Martin Fowler)
- **Strategy Pattern (*Behavioral*) + Factory Method (*Creational*):** *Strategy* membungkus variasi algoritma (mis. `CsvExporter`, `ParquetExporter`, `GeoJsonExporter`) di balik satu antarmuka seragam sehingga konteks menukar perilaku saat *runtime* lewat komposisi tanpa blok `if-else` raksasa; *Factory Method / Simple Factory* mengenkapsulasi pembuatan instans konkretnya.
  - *Pembeda jebakan:* **State Pattern** mengubah perilaku otomatis berdasarkan perubahan *state* internal objek itu sendiri; **Template Method** mengandalkan pewarisan kelas abstrak (*compile-time*); **Decorator** membungkus objek secara berlapis untuk menambah tanggung jawab; **Bridge** memisahkan hierarki abstraksi dan implementasi; **Adapter** menjembatani antarmuka pihak ketiga yang tidak kompatibel; **Facade** menyediakan satu pintu masuk sederhana atas subsistem kompleks; **Proxy** mengontrol akses, *lazy loading*, atau *caching*; **Singleton** membatasi instans kelas hanya satu di memori.
- **Observer Pattern (*Behavioral* / Event–Listener):** Mendefinisikan ketergantungan satu-ke-banyak sehingga ketika satu *Subject* berubah status (mis. `KecamatanDifinalisasi`), banyak *Observer/Listener* (log audit, hapus cache Redis, kirim surel notifikasi) bereaksi otomatis secara independen tanpa *hardcoding* ketergantungan di *Service* sumber.
- **Repository Pattern (*Martin Fowler PoEAA*):** Menengahi lapisan domain/bisnis dan *data mapping* dengan antarmuka koleksi terstruktur untuk menyembunyikan detail ORM Eloquent, *raw SQL*, maupun kueri spasial sehingga unit test dapat memakai *In-Memory/Fake Repository*.
  - *Pembeda jebakan:* **Active Record** menggabungkan logika persistensi/SQL langsung pada kelas model tabel; **DTO (*Data Transfer Object*)** hanya objek pasif pembawa data antar-lapisan tanpa kueri; **Service Locator** adalah registri statis global yang menyembunyikan dependensi (*anti-pattern*).

---

### 4. API, HTTP Semantics, Caching & Resiliensi Mikroservis

#### A. Semantik HTTP (RFC 9110), REST vs GraphQL vs gRPC & SSR vs SPA
- **Safe Methods:** tidak mengubah sumber daya di server (pencatatan log akses server tidak membatalkan sifat *safe*), yaitu `GET`, `HEAD`, dan `OPTIONS`.
- **Idempotent Methods:** mengeksekusi permintaan identik sebanyak N kali menghasilkan **state akhir sumber daya di server yang sama** seperti eksekusi 1 kali:
  - **`GET`, `PUT` (penggantian penuh sumber daya ke state target), dan `DELETE`** bersifat **Idempotent**. Catatan penting ujian: `DELETE` tetap idempoten meskipun panggilan pertama mengembalikan `200/204` dan panggilan kedua mengembalikan `404 Not Found` — idempotensi dinilai dari *state akhir server*, bukan kode responsnya!
  - **`POST`** bersifat **Non-Safe & Non-Idempotent** (pengulangan saat sinyal terputus menciptakan entri duplikat kecuali klien menyertakan **UUID + header `Idempotency-Key`** yang dilacak server).
  - **`PATCH`** tidak dijamin idempoten: pembaruan nilai absolut (`{"status": "aktif"}`) bersifat idempoten, sedangkan operasi relatif (`{"op": "increment", "delta": 1}`) akan menambah nilai berulang kali saat *retry*.
- **Kode Status HTTP Penting:** `200 OK`, `201 Created`, `204 No Content`, `304 Not Modified`, `400 Bad Request`, `401 Unauthorized` (belum terautentikasi), `403 Forbidden` (sudah login tetapi tidak berhak/otorisasi ditolak), `404 Not Found`, `422 Unprocessable Content` (gagal validasi input), `429 Too Many Requests` (kena *Rate Limiting*), `500 Internal Server Error`.
- **Perbandingan Gaya API & Rendering Web:**
  - **REST:** berbasis sumber daya HTTP & JSON, memanfaatkan caching HTTP standar. **GraphQL:** satu endpoint fleksibel agar klien memilih persis *field* yang diperlukan (atasi *over/under-fetching*). **gRPC:** berbasis HTTP/2 dan **Protocol Buffers (Protobuf)** biner berkinerja sangat tinggi untuk komunikasi internal antar-mikroservis.
  - **SSR (*Server-Side Rendering*) vs SPA (*Single Page Application*):** SSR merender HTML utuh di server sehingga halaman awal tampil cepat (*LCP* baik) dan ramah indeks mesin pencari (SEO) untuk portal publik pemerintah, sementara SPA mengandalkan eksekusi JavaScript penuh di klien.

#### B. HTTP Caching (RFC 9111) & Mitigasi Cache Stampede
- **Header `Cache-Control` (Jebakan `no-cache` vs `no-store` vs `private`):**
  - Aset statis abadi ber-*content-hash* (mis. `publikasi-8f92a.pdf`): **`public, max-age=31536000, immutable`** — CDN dan browser boleh menyimpan hingga 1 tahun penuh tanpa validasi ulang sia-sia karena perubahan isi menghasilkan nama hash baru.
  - Endpoint API JSON personal terautentikasi: **`private, no-cache`** — `private` melarang keras CDN/*shared cache* menyimpan respons lintas pengguna, sedangkan `no-cache` tetap mengizinkan browser pribadi menyimpan salinan lokal namun **wajib memvalidasi ulang** ke origin memakai `If-None-Match` (`ETag`) sebelum dipakai (`304 Not Modified`).
  - **`no-store`:** melarang penyimpanan salinan di mana pun (baik CDN maupun disk browser), sehingga memblokir penghematan `304 Not Modified`.
- **Kegagalan Cache di Trafik Puncak:**
  - **Cache Stampede (*Thundering Herd*):** Kunci populer berakhir TTL-nya secara serempak saat trafik tinggi, menyebabkan ribuan permintaan mengalami *cache miss* bersamaan dan menghantam basis data sekaligus. **Mitigasi:** kunci **mutex / *singleflight*** per kunci (hanya 1 pekerja menghitung ulang ke DB), **`stale-while-revalidate`** (sajikan data sedikit usang sembari diperbarui asinkron), serta **pre-warming / probabilistic early expiration**.
  - **Pembeda:** *Cache Penetration* (kueri atas ID yang memang tidak pernah ada di cache maupun DB → mitigasi **Bloom Filter** atau cache nilai kosong); *Cache Eviction Thrashing* (RAM penuh menyebabkan LFU/LRU terus menggusur data aktif); *Write-Through / Write-Behind* (pola sinkronisasi tulis baru ke cache/DB).

#### C. Monolit Modular, Mikroservis, Circuit Breaker & Saga
- **Monolit Modular vs Premature Microservices (*MonolithFirst*):** Bagi tim kecil (mis. 5 pengembang) dan batas domain (*bounded context*) yang masih labil, memecah langsung menjadi belasan mikroservis menciptakan beban observabilitas terdistribusi, latensi jaringan, serta risiko ***Distributed Monolith*** (terikat erat akibat pemotongan domain keliru atau pemakaian **Shared Database**, tetapi menanggung seluruh biaya kegagalan terdistribusi). Mulailah dengan **Monolit Modular** (satu unit deployment dengan modul terisolasi berbatas antarmuka jelas — **dilarang** kueri JOIN langsung menembus tabel internal modul lain!) lalu pisahkan layanan secara selektif saat skala menuntut.
- **Circuit Breaker vs Rate Limiting:**
  - **Circuit Breaker:** Dipasang di sisi pemanggil untuk mencegah **cascading failure** ketika layanan hilir macet/lambat. Memiliki 3 status: **`Closed`** (normal) → melewati ambang kegagalan masuk **`Open`** (*fail-fast* mengembalikan galat cepat atau data *fallback* tanpa menyumbat *thread pool*) → setelah jeda masuk **`Half-Open`** (menguji sebagian permintaan untuk memulihkan ke `Closed`). Pasangkan dengan *timeout* ketat dan *retry* ber-**exponential backoff + jitter** (bukan *retry* membabi-buta yang memicu *retry storm*).
  - **Rate Limiting:** Dipasang di gerbang API untuk membatasi laju maksimum request per klien/IP per detik (algoritma *Token Bucket* atau *Sliding Window*, membalas `429 Too Many Requests`). Berbeda pula dari *Sticky Session* (mengikat sesi ke 1 node), *Dead Letter Queue* (menampung pesan antrean gagal), *Load Balancer*, dan *Service Discovery*.
- **Saga Pattern & Transactional Outbox:** Pada arsitektur **Database-per-Service** di mana *Two-Phase Commit (2PC)* dilarang karena penguncian panjang, konsistensi lintas layanan dikelola lewat **Saga** (*Choreography* berbasis event atau *Orchestration* berbasis koordinator): setiap langkah adalah **transaksi lokal** di DB masing-masing, dan kegagalan pada langkah hilir memicu **compensating transaction** mundur untuk membatalkan langkah sebelumnya (*eventual consistency*). Agar penulisan tabel bisnis dan penerbitan event ke *message broker* atomik (mengatasi *dual-write problem* / *phantom event*), terapkan **Transactional Outbox Pattern** (simpan event ke tabel `outbox` pada transaksi DB lokal yang sama, lalu *relay* meneruskannya ke broker).

---

### 5. Pengujian Perangkat Lunak (QA) & Standar Mutu ISO/IEC 25010

- **Tingkatan & Jenis Pengujian:** Urutan standar **Unit Testing → Integration Testing → System Testing → User Acceptance Testing (UAT)**. Pada UAT dikenal **Alpha Testing** (pengujian di lingkungan/internal pengembang) vs **Beta Testing** (pengujian oleh pengguna akhir nyata di lingkungan produksi/eksternal). **Regression Testing** wajib dijalankan ulang setiap ada perbaikan *bug* atau fitur baru untuk memastikan fungsi lama tidak ikut rusak.
- **White-Box Testing (Basis Path McCabe):** Menguji jalur logika internal kode sumber. Kompleksitas Siklomatik dihitung dengan `V(G) = P + 1` (simpul predikat keputusan tunggal `P`) atau `V(G) = E - N + 2` (pada Control Flow Graph). Hitung `if`, `else if`, `while`, `for`, `case` sebagai predikat; `else`, `endif`, `endwhile`, `return` **tidak** menambah `P`. Nilai `V(G)` menunjukkan jumlah **jalur independen minimum** untuk mencapai cakupan cabang penuh.
- **Black-Box Testing (ISTQB CTFL v4.0):** Menguji perilaku input–output sesuai spesifikasi tanpa melihat kode:
  - **Equivalence Partitioning (EP):** Membagi domain masukan menjadi kelas partisi valid dan kelas partisi **tidak valid yang terpisah** (partisi `< 0` dan `> 100` adalah dua kelas invalid terpisah, tidak boleh digabung!), lalu menguji minimal 1 wakil tiap partisi.
  - **Boundary Value Analysis (BVA):** Menguji tepat di perbatasan antar-partisi untuk menangkap kesalahan operator (`<` vs `<=`). **2-value BVA** menguji 2 nilai tepat di kiri dan kanan setiap garis batas partisi; **3-value BVA** menguji 3 nilai per batas (`batas - 1`, `batas`, `batas + 1` unik).
- **ISO/IEC 25010:2011 (SQuaRE) — 8 Karakteristik Kualitas Produk:**
  1. **Functional Suitability:** *Functional Completeness, Functional Correctness, Functional Appropriateness*.
  2. **Performance Efficiency:** *Time Behaviour* (kecepatan respons), *Resource Utilization* (CPU/RAM), *Capacity* (batas beban maksimal).
  3. **Compatibility:** **Co-existence** (berjalan berdampingan bersama aplikasi lain pada lingkungan/klaster yang sama tanpa konflik port atau sumber daya) & **Interoperability** (kemampuan dua sistem saling bertukar dan memakai informasi).
  4. **Usability:** *Appropriateness Recognizability, Learnability, Operability, User Error Protection, UI Aesthetics, Accessibility*.
  5. **Reliability:** *Maturity* (andal bebas cacat di operasi normal), *Availability* (kesiapan akses), **Fault Tolerance** (tetap beroperasi normal meski sebagian node/komponen gagal), dan **Recoverability** (memulihkan data terdampak dan kembali beroperasi pasca tumbang sesuai RTO/RPO).
  6. **Security:** *Confidentiality, Integrity, Non-repudiation, Accountability, Authenticity*.
  7. **Maintainability:** **Modularity** (pemisahan komponen meminimalkan dampak perubahan), *Reusability*, **Analysability** (kemudahan mendiagnosis akar cacat atau dampak perubahan kode), **Modifiability** (mudah diubah tanpa memicu *regression*), dan *Testability*.
  8. **Portability:** **Adaptability** (kemudahan migrasi lintas OS/cloud/DB tanpa mengubah kode inti), **Installability** (kemudahan pemasangan/pelepasan via paket/kontainer), dan *Replaceability*.

---

### 6. Keamanan Aplikasi Web (CORS, Cookie, OWASP, JWT) & Aksesibilitas WCAG 2.1

#### A. CORS Preflight (`OPTIONS`) & Keamanan Cookie Sesi
- **CORS (WHATWG Fetch):** Ketika frontend SPA (mis. `https://portal.instansi.go.id`) memanggil API lintas origin (`https://api.instansi.go.id`) memakai metode non-simple (`PUT`/`DELETE`), custom header (`Authorization`), dan `credentials: 'include'`, browser mengirim permintaan **preflight `OPTIONS`** lebih dulu.
  - **Larangan Mutlak:** Bila `Access-Control-Allow-Credentials: true` aktif, server **dilarang keras** membalas `Access-Control-Allow-Origin: *`! Server wajib membalas **origin spesifik** dari *allowlist* (`Access-Control-Allow-Origin: https://portal.instansi.go.id`) + header **`Vary: Origin`**.
  - Preflight wajib dijawab status **`200` atau `204`** (mengembalikan `302 Redirect` membuat preflight gagal total!) disertai `Access-Control-Allow-Methods` (`PUT, ...`) dan `Access-Control-Allow-Headers` (`Authorization, Content-Type`). Kebijakan CORS ditegakkan dari **header respons HTTP server API**, bukan tag meta HTML klien.
- **Atribut Cookie (RFC 6265bis):**
  - **`HttpOnly`:** menutup akses `document.cookie` dari JavaScript untuk mencegah pencurian token oleh XSS.
  - **`Secure`:** memastikan cookie hanya melintas di atas HTTPS terenkripsi.
  - **`SameSite=Lax` (direkomendasikan untuk portal/SSO):** mengizinkan cookie terkirim pada navigasi aman `GET` tingkat atas (klik tautan dari webmail atau pengalihan SSO ke dasbor), namun memblokir pengiriman cookie pada `POST`, `<iframe>`, atau `fetch` lintas situs (mitigasi CSRF).
  - *Jebakan atribut lain:* `SameSite=Strict` memblokir cookie pada klik pertama tautan eksternal dari email meski sudah memakai `Domain=...`; `SameSite=None` **wajib** berpasangan dengan `Secure` atau akan ditolak browser; prefiks nama **`__Host-`** melarang atribut `Domain` sehingga tidak bisa dipakai berbagi sesi lintas subdomain; `sessionStorage` hilang saat membuka tab baru dari tautan email.

#### B. Kerentanan Kritis OWASP Top 10 & JWT Security
- **OWASP A01 Broken Access Control — IDOR / API1 BOLA:** Terjadi ketika pengguna yang sudah terautentikasi sah (`auth` aktif) cukup mengganti ID objek di URL/parameter (mis. `/api/v1/dokumen-responden/8492`) lalu berhasil mengakses data milik tenant/kabupaten lain. **Mitigasi wajib:** pengecekan otorisasi kepemilikan dan cakupan wilayah di **sisi server** pada level objek (*Policy / scope query*), bukan penyembunyian tombol UI atau encoding Base64.
- **OWASP A03 Injection (SQLi & Stored/Reflected/DOM XSS + CSP):**
  - SQL Injection ditangkal dengan **Prepared Statements / Parameterized Queries**.
  - **Stored XSS** (payload tersimpan di DB, mis. atribut `onerror` pada gambar di forum) harus ditangkal secara berlapis dengan **contextual HTML output escaping** (atau sanitasi DOM *allowlist*) serta **Content-Security-Policy (CSP)** HTTP header tanpa `'unsafe-inline'`. Keberadaan `'unsafe-inline'` pada `script-src` langsung melumpuhkan CSP karena tetap mengizinkan skrip sebaris maupun *inline event handler*; ganti dengan **cryptographic `nonce-<random>`** per-request (atau SHA-256 hash) dan pertahankan `default-src 'self'`.
- **CSRF & SSRF (A10):** *CSRF* ditangkal dengan token CSRF unik per sesi + `SameSite=Lax`; *SSRF* (memaksa server memanggil IP privat/`169.254.169.254` dari input URL) ditangkal dengan *allowlist* domain tujuan dan blokir rentang IP internal.
- **OWASP A08 Insecure Deserialization:** Memanggil `unserialize()` (PHP), `pickle.loads()` (Python), atau `ObjectInputStream` (Java) atas data cookie/payload klien memungkinkan penyerang merangkai **POP gadget chain** ke metode ajaib (`__wakeup()`, `__destruct()`) hingga **Remote Code Execution (RCE)** — membungkusnya dengan `try-catch` atau mengganti Base64 ke hex **tidak** menghentikannya! **Mitigasi permanen:** hentikan deserialisasi objek biner/native, ganti ke format data murni **JSON (`json_decode`)**, dan bubuhkan **HMAC** untuk validitas integritas (atau simpan state di sisi server).
- **JWT Best Current Practices (RFC 8725):**
  1. **Mitigasi *Algorithm Confusion* (`alg: none` & RS256→HS256 memakai kunci publik):** Server verifikator **wajib mengunci daftar putih (*whitelist*) `alg`** yang diizinkan (mis. hanya `RS256`) dan tidak pernah memercayai nilai header `alg` dari token masuk.
  2. **Mitigasi *Delayed Revocation*:** Token JWT *stateless* berumur 7 hari tetap valid meskipun akun pegawai sudah dinonaktifkan admin (menghapus `localStorage` di JS juga tidak mencabut token yang sudah disalin atau saat logout tidak diklik). Solusinya: perpendek umur **Access Token (`5–15 menit`)** + terapkan **Refresh Token Rotation** yang statusnya dilacak di sisi server (Redis/DB) atau daftar pencabutan.

#### C. Aksesibilitas Web WCAG 2.1 Level AA & WAI-ARIA
- **4 Prinsip POUR:** *Perceivable, Operable, Understandable, Robust*.
- **Kontras Warna (SC 1.4.3 & SC 1.4.11):**
  - **Teks Normal** (`< 18pt / 24px` reguler atau `< 14pt / ~18,67px` bold): minimal **`4,5 : 1`** (**W3C melarang pembulatan ke atas** — nilai `4,48:1` dinyatakan **GAGAL**!).
  - **Teks Besar** (`≥ 18pt / 24px` reguler atau `≥ 14pt / ~18,67px` bold): minimal **`3,0 : 1`**.
  - **Komponen UI & Grafis Non-Teks (SC 1.4.11, baru di WCAG 2.1):** *border* kotak input aktif, ikon aksi bermakna, dan elemen grafik minimal **`3,0 : 1`**. (Ambang `7,0 : 1` berlaku untuk teks normal pada **Level AAA** SC 1.4.6).
- **Navigasi Keyboard & WAI-ARIA:**
  - **Aturan Pertama ARIA (*First Rule of ARIA Use*):** Jangan memakai ARIA apabila elemen HTML semantik natif sudah tersedia! Gunakan `<button>` natif alih-alih `<div onclick tabindex="0">` (atau `<a>` tanpa `href` / `role="presentation"`), sehingga semantik tombol, fokus Tab, dan aktivasi `Enter`/`Space` bekerja otomatis.
  - **SC 2.1.2 No Keyboard Trap:** Jendela modal wajib dapat ditutup lewat keyboard (`Escape` atau tombol tutup yang dapat difokuskan via `Tab`) serta **mengembalikan fokus ke elemen pemicu asal** saat ditutup (bukan memindahkan ke `<body>` atau `<h1>` atau memakai `tabindex` positif).
  - **SC 4.1.3 Status Messages:** Pembaruan hasil filter dinamis/AJAX (mis. jumlah desa terpilih) diumumkan otomatis ke *screen reader* dengan **`aria-live="polite"`** tanpa merebut fokus atau memotong ucapan secara agresif seperti `assertive` (jangan pakai `aria-hidden` atau atribut `title`).

---

### 7. Tata Kelola SPBE Aplikasi Khusus & Kewenangan Prakom Ahli Pertama

- **Integrasi Aplikasi Khusus SPBE (Perpres 95/2018 & Perpres 132/2022):** Dalam keterpaduan 6 Domain Arsitektur SPBE (*Proses Bisnis, Data & Informasi, Infrastruktur, Aplikasi, Keamanan, Layanan*), instansi hanya membangun **Aplikasi Khusus** untuk fungsi spesifiknya (mis. survei sektoral/statistik), wajib memakai **Aplikasi Umum** untuk fungsi generik (kearsipan/SRIKANDI, kepegawaian, SSO), serta mempertukarkan data melalui API standar lewat **Penghubung Layanan Pemerintah (SPLP)** di atas **Jaringan Intra Pemerintah** dengan kontrol **Keamanan SPBE** (dilarang replikasi DB langsung atau membuat aplikasi silo).
- **Syarat Kumulatif Pengecualian Aplikasi Sejenis (Pasal 37 ayat 1–3 Perpres 95/2018 & Clearance SPBE):** Apabila Aplikasi Umum nasional telah ditetapkan, instansi hanya diizinkan tetap mengoperasikan/mengembangkan aplikasi sejenis jika memenuhi **seluruh 4 syarat kumulatif**:
  1. **Sudah mengoperasikan** aplikasi sejenis **sebelum** Aplikasi Umum ditetapkan (aplikasi baru setelah penetapan dilarang!);
  2. Menyusun **kajian biaya dan manfaat**;
  3. Menyesuaikan pengembangan aplikasi dengan **proses bisnis dan fungsi pada Aplikasi Umum**;
  4. Mendapatkan **pertimbangan Menteri Kominfo** (dikawal dalam mekanisme evaluasi/*clearance* belanja TIK SPBE lintas PANRB, Kominfo, dan Bappenas).
- **Butir Kegiatan Sub-Unsur Sistem Informasi — Prakom Ahli Pertama (`PermenPANRB 32/2020`, Gol. III/a–III/b):** Merancang sistem informasi, membuat program aplikasi sistem informasi, mengembangkan/meremajakan program aplikasi, menyusun dokumentasi pengembangan, menyiapkan data uji serta melakukan uji coba sistem informasi, dan menyusun petunjuk operasional program aplikasi (berbeda dengan entri data rutin di tingkat pelaksana maupun perumusan kebijakan/investasi strategis di jenjang Madya/Utama).
MD,
            'key_points' => [
                'V-Model memetakan 1-lawan-1 tiap level desain ke rencana uji sejak awal; Spiral berfokus analisis risiko tiap putaran',
                'Blue-Green = 2 klaster identik, zero-downtime & instant rollback; Canary = rollout bertahap cek error/latensi; A/B = eksperimen konversi UX',
                'UML: Aggregation (wajik putih, bagian hidup mandiri) vs Composition (wajik hitam, induk maks 1); <<include>> base->wajib; <<extend>> tambahan->base',
                'Sequence UML: sinkron = panah padat penuh; asinkron = panah terbuka; reply = putus-putus; if-else = combined fragment alt',
                'State Machine UML: transisi memakai format event [guard] / action; aksi masuk state menggunakan entry / (bukan exit / atau do /)',
                'SOLID: LSP dilanggar jika subkelas melempar exception/cek instanceof; ISP pecah fat interface; DIP injeksi interface di domain; Repository pisah kueri DB',
                'HTTP & Cache: DELETE/PUT idempoten dari state akhir server; POST butuh Idempotency-Key; private, no-cache melarang CDN tapi izinkan ETag browser',
                'Mikroservis: tim kecil mulai Monolit Modular (cegah Distributed Monolith); Circuit Breaker (Closed/Open/Half-Open) + Saga & Transactional Outbox',
                'McCabe V(G) = P + 1 (if/else if/while/for/case dihitung; else/endif = 0); 2-value BVA menguji 2 nilai tepat kiri & kanan setiap batas partisi',
                'Keamanan & WCAG: Allow-Credentials true larang Allow-Origin *; SameSite=Lax + HttpOnly + Secure; hapus unsafe-inline CSP & unserialize(); teks normal >= 4,5:1 tanpa pembulatan; SPBE Pasal 37 wajib 4 syarat kumulatif',
            ],
        ],
        [
            'slug' => 'sistem-multimedia-kompresi-dan-gis',
            'title' => 'Sistem Multimedia (Citra, Audio, Video, Kompresi Modern) & SIG/GIS Standar OGC BPS',
            'summary_md' => <<<'MD'
Membahas tuntas representasi & optimasi **multimedia digital** (**Raster vs Vector**, **Lossless vs Lossy**, **RGB/RGBA vs YUV 4:2:2 & 4:2:0**, **AVIF/WebP** ber-*alpha channel*, rumus **PCM Bitrate & File Size**, **Teorema Sampling Nyquist–Shannon & *aliasing***, **I/P/B-Frame**, **Closed vs Open GOP**, **H.265/HEVC CTU 64×64 & AV1**) serta fondasi **SIG/GIS & WebGIS BPS** (proyeksi **EPSG:4326 vs EPSG:3857 vs 9 zona UTM 46–54 vs Equal-Area/PostGIS Geodesik**, operasi **`Dissolve, Clip, Spatial Join, Union, Erase, Buffer`**, topologi **`Must Not Overlap` & `Must Not Have Gaps`**, **Shapefile vs GeoJSON vs Vector Tiles MVT**, layanan **OGC WMS/WMTS/WFS/WCS**, **Satu Data Indonesia Perpres 39/2019**, dan **PermenPANRB 32/2020 Area TI Khusus**).
MD,
            'detail_md' => <<<'MD'
### 1. Representasi Citra Digital, Warna & Format Web Modern

#### A. Grafis Raster vs Vektor & Model Warna
- **Grafis Raster (*Bitmap*):** Tersusun dari grid piksel terikat resolusi (`AVIF, WebP, PNG, JPEG, GIF, BMP, TIFF`). Keunggulan untuk foto/citra kompleks, namun pecah (*pixelated*) jika diperbesar melampaui resolusi asli. Teknik **Anti-Aliasing** memadukan gradasi warna di tepi garis diagonal atau huruf pada citra raster agar tampak halus tidak bergerigi (*jagged*).
- **Grafis Vektor:** Tersusun dari persamaan matematis titik, kurva Bezier, dan poligon (`SVG, EPS, AI`). Tetap tajam pada segala skala pembesaran dan ukuran file kecil untuk logo, ikon peta, maupun ilustrasi geometris (namun tidak cocok membungkus foto fotografi berdetail tinggi).
- **Model Warna:**
  - **RGB (*Red, Green, Blue*):** Model **aditif** (cahaya memancar) untuk monitor, ponsel, dan WebGIS.
  - **CMYK (*Cyan, Magenta, Yellow, Key/Black*):** Model **subtraktif** (tinta menyerap cahaya) untuk percetakan fisik publikasi.
  - **YUV / YCbCr:** Memisahkan informasi kecerahan (**Luminansi `Y`**) dari informasi warna (**Krominansi `Cb` & `Cr`**). Karena mata manusia jauh lebih peka terhadap detail intensitas cahaya (`Y`) daripada resolusi warna (`Cb/Cr`), sinyal warna dapat dipangkas melalui **Chroma Subsampling** tanpa menurunkan mutu visual secara mencolok.

#### B. Chroma Subsampling & Memori Frame Mentah (*Uncompressed*)
Untuk komponen **8-bit per kanal** pada resolusi contoh Full HD `1920 × 1080 = 2.073.600 piksel`:
- **RGB 24-bit:** `3 kanal × 1 byte = 3 byte/piksel` → `2.073.600 × 3 = 6.220.800 byte`.
- **RGBA 32-bit:** `4 kanal (R, G, B, Alpha) = 4 byte/piksel` → `2.073.600 × 4 = 8.294.400 byte`.
- **YUV 4:4:4:** Tidak ada pengurangan warna (`1 Y + 1 Cb + 1 Cr = 3 byte/piksel`).
- **YUV 4:2:2:** Setiap 2 piksel horizontal berbagi 1 `Cb` dan 1 `Cr` → `(2 + 1 + 1) / 2 = 2 byte/piksel` (`16 bpp`) → `4.147.200 byte` (**hemat `33,3%`** terhadap RGB 24-bit).
- **YUV 4:2:0 (Standar ITU-R BT.709, H.264/HEVC, Video Web):** Setiap blok **`2 × 2` (4 piksel)** menyimpan 4 sampel `Y`, tetapi hanya berbagi **1 sampel `Cb` dan 1 sampel `Cr`** → `(4 + 1 + 1) / 4 = 6 / 4 = 1,5 byte/piksel` (**12 bpp**) → `3.110.400 byte` (**hemat tepat `50%`** dibandingkan RGB 24-bit!).

#### C. Pemilihan Format Citra Web Modern & Core Web Vitals
| Format Citra | Jenis Kompresi | Dukungan Transparansi (*Alpha*) | Kegunaan Optimal & Jebakan CAT |
| :--- | :--- | :--- | :--- |
| **AVIF** | *Lossy* & *Lossless* (berbasis intra-frame AV1) | **Ya** (plus warna 10/12-bit HDR) | Format web paling hemat (sering `30–50%` lebih kecil daripada JPEG/WebP pada mutu setara) untuk foto resolusi tinggi maupun infografis transparan di seluler 3G/4G. |
| **WebP** | *Lossy* & *Lossless* (berbasis VP8/VP8L) | **Ya** | Pengganti serbaguna JPEG & PNG yang jauh lebih ringkas dengan dukungan browser universal. |
| **JPEG** | *Lossy* (transformasi DCT) | **Tidak** | Foto tanpa transparansi; **salah** dipilih bila soal mensyaratkan latar belakang transparan. |
| **PNG** | *Lossless* (DEFLATE) | **Ya** | Tangkapan layar teks tajam / arsip nir-rugi; terlalu boros untuk foto drone di jaringan seluler lambat. |
| **GIF** | *Lossless* LZW (**maks 256 warna**) | Ya (1-bit biner) | Buruk untuk foto atau infografis penuh gradien warna karena muncul *color banding*. |
| **BMP / TIFF** | Umumnya tak terkompresi / sangat besar | Opsional | Terlalu boros bandwidth & tidak ramah penyajian web seluler. |

- **Integrasi Core Web Vitals pada Aset Gambar:** Gunakan atribut responsif `srcset`/`sizes` serta atribut dimensi eksplisit (`width` dan `height`) agar browser menyisihkan ruang sebelum gambar termuat (**mencegah CLS / *Cumulative Layout Shift***). **Jangan** memasang `loading="lazy"` pada gambar utama *hero above-the-fold* karena akan menunda pemuatan dan memperburuk **LCP (*Largest Contentful Paint*)**, serta jaga responsivitas UI untuk **INP (*Interaction to Next Paint*)**.

---

### 2. Audio Digital, Teorema Nyquist–Shannon & Animasi

#### A. Kalkulasi Audio Digital PCM (*Uncompressed / WAV*)
Kualitas audio digital **PCM (*Pulse Code Modulation*)** ditentukan oleh tiga parameter utama:
1. **Sampling Rate (`fs`):** frekuensi pencuplikan sinyal analog per detik dalam Hertz (`44.100 Hz` untuk CD Audio; `48.000 Hz` untuk video & studio).
2. **Bit Depth:** ketelitian kuantisasi amplitudo tiap sampel (`16-bit` = `65.536` tingkat; `24-bit` = `16,7 juta` tingkat, menentukan rentang dinamis).
3. **Channels:** jumlah kanal suara (`1` = Mono; `2` = Stereo).

- **Rumus Wajib:**
  - `Bitrate (bit/detik) = fs × bit_depth × channels`
  - `Laju Byte (byte/detik) = Bitrate / 8 = fs × (bit_depth / 8) × channels`
  - `Ukuran File Mentah (byte) = Laju Byte × durasi (detik)`
  - *Perhatian satuan ujian:* `1 MB` desimal = `1.000.000 byte` (`10^6`), sedangkan `1 MiB` biner = `1.048.576 byte` (`2^20`). Cek apakah opsi soal memakai basis desimal!

#### B. Teorema Sampling Nyquist–Shannon & Pelipatan Frekuensi (*Aliasing*)
- **Batas Frekuensi Nyquist (`f_N`):** Setengah dari laju pencuplikan (`f_N = fs / 2`).
- **Syarat Rekonstruksi Akurat:** Agar sinyal analog berfrekuensi maksimum `f_max` dapat direkonstruksi sempurna tanpa kehilangan bentuk gelombang, laju sampling wajib memenuhi **`fs ≥ 2 × f_max`**, dan sinyal analog harus melewati **low-pass anti-aliasing filter** sebelum masuk konverter ADC guna membuang komponen frekuensi di atas `f_N`.
- **Menghitung Frekuensi Palsu (*Alias*):** Jika sinyal berfrekuensi `f > f_N` masuk langsung ke ADC tanpa filter anti-aliasing, spektrum frekuensi akan **terlipat (*folding*)** ke dalam zona Nyquist pertama `[0, fs / 2]` dan muncul sebagai nada palsu berfrekuensi rendah:
  - `f_alias = |f - k × fs|` dengan memilih bilangan bulat `k` sedemikian sehingga `0 ≤ f_alias ≤ fs / 2`.
  - Contoh kunci: bila `f = 14 kHz` dicuplik pada `fs = 20 kHz`, maka `f_N = 10 kHz` dan `f_alias = |14 - 1 × 20| = 6 kHz` (bukan `14 - 10 = 4 kHz`!).

#### C. Prinsip Dasar Animasi Multimedia
- **Keyframe & Tweening (*In-betweening*):** Desainer menentukan posisi/atribut utama pada titik kunci (*keyframe* awal dan akhir), lalu sistem menghitung otomatis *frame* perantara di antaranya (mis. CSS `@keyframes` atau animasi 2D).
- **12 Prinsip Animasi (Disney) dalam Motion Graphics & UI Modern:** Mencakup *Squash and Stretch* (elastisitas volume), *Anticipation* (gerak awalan sebelum aksi utama), *Slow In and Slow Out / Easing* (percepatan-perlambatan alami), *Follow Through and Overlapping Action*, *Arcs*, serta *Timing*.

---

### 3. Kompresi Data, Video Coding (GOP, I/P/B-Frame) & Codec Modern

#### A. Kompresi Lossless vs Lossy
- **Kompresi Lossless:** Merekonstruksi data 100% identik bit-demi-bit dengan aslinya (wajib untuk teks, kode program, arsip tabel statistik, dan citra medis). Contoh algoritma: **RLE (*Run-Length Encoding*)**, **Huffman Coding**, **LZW**, **DEFLATE**; format: `PNG, FLAC, ZIP, Gzip`.
- **Kompresi Lossy:** Membuang komponen sinyal yang kurang sensitif bagi persepsi indra manusia demi mengecilkan ukuran file secara drastis. Contoh teknik: **DCT (*Discrete Cosine Transform*)** pada `JPEG`, **model psikoakustik** pada `MP3/AAC/Opus`, serta **prediksi temporal antar-frame** pada video `H.264/H.265/AV1`.

#### B. Anatomi Video: I/P/B-Frame & Closed vs Open GOP
- **I-Frame (*Intra-coded / IDR Keyframe*):** Dikompresi secara mandiri hanya dari piksel di dalam frame itu sendiri tanpa merujuk frame lain; menjadi titik jangkar wajib untuk *seek/scrubbing* dan pemotongan segmen.
- **P-Frame (*Predicted*):** Hanya menyimpan perubahan/vektor gerakan dari frame referensi sebelumnya.
- **B-Frame (*Bi-predictive*):** Merujuk frame sebelum sekaligus sesudahnya — menghasilkan rasio kompresi tertinggi, namun meningkatkan dependensi *decoding*.
- **Masalah GOP Panjang & Open GOP:** Jika video `30 fps` memakai `GOP = 300 frame`, maka `I-Frame` hanya muncul tiap **`10 detik`**. Akibatnya, saat pengguna menggeser *timeline* (*scrubbing*), decoder wajib mundur ke *I-Frame* hingga 10 detik sebelumnya dan mendekode ratusan *P/B-Frame* sebelum menampilkan target — memicu jeda berdetik-detik. Selain itu, **Open GOP** mengizinkan *B-Frame* di awal suatu GOP merujuk *frame* dari GOP sebelumnya sehingga pemotongan video tanpa *re-encoding* atau pergantian kualitas HLS/DASH menimbulkan artefak piksel pecah.
- **Praktik Baku Streaming HLS/DASH:** Atur **Closed GOP** (setiap GOP mandiri tidak merujuk ke luar batasnya) berinterval pendek sekitar **`2 detik`** (yaitu **`60 frame`** pada `30 fps`), tidak diatasi hanya dengan mengubah *CBR ↔ VBR* atau *remuxing* MP4 ke WebM.

#### C. Evolusi Codec Video: H.264/AVC vs H.265/HEVC & AV1
- **H.264 / AVC:** Membagi gambar dalam unit blok tetap maksimal **`16 × 16` piksel (*Macroblock*)**; kompatibel luas tetapi kurang hemat pada resolusi 4K.
- **H.265 / HEVC & AOMedia AV1:** Memperluas unit pemrosesan menjadi struktur adaptif lebih besar (**Coding Tree Unit / CTU hingga `64 × 64` piksel** pada HEVC dan *superblock* hingga `128 × 128` pada AV1) disertai mode prediksi intra dan kompensasi gerak yang jauh lebih presisi. Hasilnya: **bitrate berkurang `35% hingga 50%`** daripada H.264 pada kualitas visual 4K setara, dengan kompensasi beban komputasi *encoding* yang lebih tinggi. (Kontras dengan **MJPEG** yang mengompresi tiap frame independen tanpa kompresi temporal sehingga ukurannya raksasa, dan **MPEG-2** generasi DVD lawas).

---

### 4. Sistem Informasi Geografis (SIG / GIS), Standar OGC & Satu Data Indonesia

#### A. Model Data & Sistem Referensi Koordinat (CRS / EPSG)
- **Model Data Spasial:**
  - **Vektor:** Fitur diskrit berupa **Titik (*Point*)**, **Garis (*Line/Polyline*)**, dan **Area (*Polygon / MultiPolygon*)** — contoh: lokasi bangunan/rumah tangga, jaringan jalan/sungai, batas Blok Sensus/Desa.
  - **Raster:** Grid sel/piksel kontinu — contoh: citra satelit, Model Elevasi Digital (*DEM*), peta lereng (`GeoTIFF`).
- **Komparasi CRS & Jebakan Perhitungan Luas Indonesia:**
  1. **WGS 84 (`EPSG:4326`):** Sistem koordinat geografis menggunakan satuan **derajat lintang dan bujur**. Tidak dapat dikalikan langsung secara planar (`Δlat × Δlon`) untuk menghitung luas karena jarak fisik `1°` bujur menyusut sebesar `cos φ` dari ekuator ke kutub.
  2. **Web Mercator (`EPSG:3857`):** Proyeksi silinder **konformal** (menjaga sudut lokal untuk navigasi ubin peta web) di atas model bumi bulat (*sphere*), tetapi menghasilkan **distorsi luas yang makin membesar menjauhi ekuator**. Dilarang keras untuk perhitungan luas statistik resmi!
  3. **UTM (*Universal Transverse Mercator*):** Memproyeksikan ellipsoid WGS 84 ke bidang datar meter dalam 60 zona global selebar masing-masing **`6°` bujur** dengan faktor skala `0,9996` di meridian tengah. Wilayah Indonesia membentang dari `95° BT` hingga `141° BT` (`~46°`), mencakup **9 zona UTM (Zona 46 sampai Zona 54, Utara & Selatan)**. Memaksa seluruh provinsi Indonesia ke satu zona tunggal (mis. `UTM 48S` di `105° BT`) akan merusak skala dan luas Indonesia Timur secara ekstrem.
  4. **Solusi Perhitungan Luas Akurat Nasional:** Gunakan proyeksi **Equal-Area** (setara luas, seperti *Albers Equal-Area Conic* / *Cylindrical Equal-Area*), **atau** hitung masing-masing wilayah pada **zona UTM lokalnya sendiri**, **atau** gunakan kalkulasi **geodesik di atas ellipsoid WGS 84** (contoh di PostGIS: `ST_Area(geom::geography)`).

#### B. Operasi Geoprocessing Vektor & Validasi Topologi
- **`Dissolve`:** Melebur/menggabungkan poligon-poligon yang berbagi nilai atribut pengelompok sama (mis. Blok Sensus → Kecamatan berdasarkan `kode_kecamatan`) sekaligus mengagregasi atribut numerik (`SUM(jumlah_penduduk)`).
- **`Clip`:** Bekerja seperti "pemotong kue" (*cookie cutter*) — memotong fitur layer target (mis. `Jalan Provinsi`) mengikuti batas luar poligon pemotong (`Kabupaten X`) **tanpa** menyalin atribut pemotong ke output.
- **`Intersect`:** Memotong geometri pada area irisan **sekaligus menggabungkan/menyalin tabel atribut dari kedua layer**.
- **`Union`:** Menggabungkan seluruh geometri dan atribut dari dua layer poligon (termasuk area di luar irisan) menjadi pecahan poligon baru; berbahaya dipakai untuk menumpuk dua versi peta batas desa karena dapat menggandakan agregasi penduduk.
- **`Erase` (*Difference*):** Menghapus bagian fitur yang berada di *dalam* poligon pemotong (kebalikan dari `Clip`).
- **`Spatial Join`:** Menempelkan/menggabungkan kolom atribut dari satu layer ke layer lain berdasarkan predikat relasi lokasi (`within`, `intersects`, `contains`) sembari mempertahankan geometri layer target (mis. menempelkan `kode_zona_banjir` ke titik `Bangunan`).
- **`Buffer` & `Merge`:** *Buffer* membuat poligon zona penyangga berjarak radius tertentu; *Merge* menumpuk dataset sejenis menjadi satu layer tanpa melebur batas internal berdasarkan kesamaan atribut. *Douglas-Peucker Simplification* meringkas verteks garis/poligon, namun jika tidak menjaga batas bersama (*topology-preserving*), dapat menciptakan celah maupun tumpang tindih baru.
- **Aturan Topologi Batas Wilayah (*Planar Partition*):**
  - **`Must Not Overlap`:** Tidak boleh ada dua poligon desa saling menindih (mencegah satu rumah tangga/penduduk terhitung ganda saat *Spatial Join*).
  - **`Must Not Have Gaps`:** Tidak boleh ada celah sempit tak bertuan (*sliver*) di antara batas desa bertetangga.
  - (`Must Be Covered By Feature Class` hanya mengecek apakah layer tercakup oleh poligon induk yang lebih besar, tidak mencegah *overlap/gap* antar-desa).

#### C. Format Berkas Spasial & Standar Layanan WebGIS OGC
- **ESRI Shapefile (Multi-File):** Tersusun atas minimal **3 berkas wajib** (`batas.shp` = data geometri murni; `batas.shx` = indeks posisi *offset* untuk *random access* — jika hilang pembacaan fitur gagal; `batas.dbf` = tabel atribut dBase IV) plus **`batas.prj`** (definisi WKT Sistem Referensi Koordinat — jika hilang CRS tidak diketahui apakah derajat WGS 84 atau meter UTM!). Gaya pewarnaan disimpan di file terpisah seperti `.qml`/`.sld`.
- **GeoJSON (IETF RFC 7946):** Satu berkas teks JSON UTF-8 (*single-file*) berisi geometri (`Point, LineString, Polygon` berlubang/*interior ring*, `MultiPolygon`) dan `properties` atribut, memakai sistem koordinat standar **WGS 84 (`CRS84`, urutan `[lon, lat]`)** tanpa butuh file sampingan. Ideal untuk API ringan, namun mengirim puluhan ribu poligon sekaligus lewat WFS GeoJSON akan membekukan browser.
- **Vector Tiles (`MVT / PBF`) & TopoJSON:** *Vector Tiles* memotong data vektor menjadi ubin berukuran kecil per tingkat zoom dan *viewport* layar sehingga portal WebGIS nasional dengan 83.000 poligon desa tetap ringan di ponsel.
- **Standar Layanan OGC (*Open Geospatial Consortium*):**
  - **WMS (*Web Map Service* — `GetMap`, `GetFeatureInfo`) & WMTS (*Web Map Tile Service*):** Server merender peta menjadi **gambar raster atau ubin prarender cepat** (*read-only*) untuk visualisasi jutaan fitur di browser tanpa mentransfer geometri mentah.
  - **WFS (*Web Feature Service* — `GetFeature`) & WFS-T (*Transactional* — `Transaction`):** Mengirimkan **fitur vektor mentah lengkap beserta atributnya** (GML/GeoJSON) serta mendukung penyuntingan **Insert, Update, dan Delete** langsung dari klien SIG (seperti QGIS) ke server basis data spasial pada varian **WFS-T**.
  - **WCS (*Web Coverage Service*):** Mengunduh nilai **raster mentah ilmiah** per piksel (elevasi DEM, citra satelit multispektral) untuk diolah secara kuantitatif, bukan gambar latar atau poligon vektor.
  - **CSW (*Catalogue Service for the Web*):** Pencarian katalog metadata geospasial (`ISO 19115`). **WPS (*Web Processing Service*):** Eksekusi proses/algoritma geoprocessing jarak jauh.

#### D. Tata Kelola Satu Data Indonesia (Perpres 39/2019) & Area TI Khusus (PermenPANRB 32/2020)
- **Perpres No. 39 Tahun 2019 tentang Satu Data Indonesia (SDI):**
  - **4 Prinsip SDI:** (1) Memenuhi **Standar Data**, (2) Memiliki **Metadata** baku, (3) Memenuhi kaidah **Interoperabilitas** (terbaca mesin via API/layanan standar terbuka), (4) Menggunakan **Kode Referensi dan/atau Data Induk** yang disepakati (mis. kode wilayah administrasi baku agar nama desa yang berubah/dimekarkan tidak gagal saat di-*join*, dengan riwayat pemekaran dicatat pada elemen *lineage* Metadata).
  - **Pembagian Kewenangan:** **BPS** = **Pembina Data Statistik** nasional; **BIG (*Badan Informasi Geospasial*)** = **Pembina Data Geospasial** nasional; **Produsen Data** = instansi penghasil data sesuai standar; **Walidata** (mis. Dinas Kominfo daerah / unit walidata K/L) = **memeriksa** kepatuhan standar & metadata lalu menyebarluaskan ke **Portal Satu Data Indonesia**; **Forum Satu Data** = wadah koordinasi kebijakan & penetapan daftar data.
- **PermenPANRB No. 32 Tahun 2020 — Sub-Unsur Area TI Khusus (Spasial & Multimedia):**
  - **Jenjang Keterampilan (Terampil/Mahir):** mengerjakan tugas bertingkat **"sederhana"** (peta tematik sederhana, *editing* data spasial sederhana, membuat/menyunting objek multimedia sederhana).
  - **Jenjang Keahlian — Ahli Pertama (Gol. III/a–III/b):**
    - *Spasial:* Menyusun **definisi sistem proyeksi** untuk data spasial, membuat **peta tematik rinci**, melakukan **pengolahan data atribut dan spasial rinci**.
    - *Multimedia:* Mengoperasikan *tools* untuk membuat **storyboard**, membuat **flowchart** pemrograman multimedia, melakukan *editing* objek multimedia **kompleks**, membuat objek multimedia **kompleks**, membuat *prototype* **kompleks**, dan membuat program multimedia **kompleks**.
MD,
            'key_points' => [
                'RGBA 32-bit = 4 B/px; RGB 24-bit = 3 B/px; YUV 4:2:2 = 2 B/px (hemat 33,3%); YUV 4:2:0 = 1,5 B/px / 12 bpp (hemat 50% vs RGB 24-bit)',
                'AVIF dan WebP mendukung kompresi tinggi sekaligus kanal alpha transparan (tidak dimiliki JPEG); GIF terbatas 256 warna',
                'PCM Audio: Bitrate = fs x bit_depth x channels; Ukuran (byte) = (Bitrate / 8) x durasi (detik)',
                'Nyquist-Shannon: f_N = fs / 2; wajib fs >= 2 x f_max + anti-aliasing LPF; jika f > f_N, f_alias = |f - k x fs| <= fs / 2',
                'Video streaming HLS/DASH gunakan Closed GOP pendek ~2 detik (60 frame @ 30 fps) agar seek cepat dan potongan tidak rusak',
                'H.265/HEVC (CTU hingga 64x64) dan AV1 menekan bitrate 35-50% dibanding H.264 (Macroblock 16x16) pada kualitas 4K setara',
                'CRS: jangan hitung luas pakai EPSG:3857 (distorsi luas), EPSG:4326 (derajat), atau 1 UTM; Indonesia = 9 zona UTM (46-54) — pakai Equal-Area / PostGIS geography',
                'Geoprocessing: Dissolve = lebur poligon berdasar atribut; Clip = potong tanpa salin atribut; Spatial Join = tempel atribut via lokasi; batas desa wajib Must Not Overlap & Must Not Have Gaps',
                'Shapefile wajib .shp + .shx (indeks) + .dbf (atribut) + .prj (CRS); OGC: WMS/WMTS = gambar/ubin, WFS/WFS-T = vektor+edit, WCS = raster mentah ilmiah',
                'SDI (Perpres 39/2019): 4 prinsip (Standar, Metadata, Interoperabilitas, Kode Referensi); BPS Pembina Statistik, BIG Pembina Geospasial; Area TI Khusus Ahli Pertama kerjakan level rinci/kompleks',
            ],
        ],
        [
            'slug' => 'studi-kasus-whitebox-owasp-multimedia-dan-webgis',
            'title' => 'Studi Kasus White-Box, Keamanan Web, Multimedia Bitrate & WebGIS BPS',
            'summary_md' => <<<'MD'
Kumpulan **8 *Worked Examples* langkah demi langkah** untuk menaklukkan soal hitungan, *troubleshooting*, dan perancangan arsitektur terpadu pada SKB Prakom CAT: menghitung **`V(G)` McCabe**, jumlah test case **EP & 2-value BVA**, diagnosa **CORS preflight & Cookie `SameSite`**, kalkulasi **Audio PCM** & **Aliasing Nyquist**, perhitungan memori **RGB vs RGBA vs YUV 4:2:0**, *trace* alur **Geoprocessing SIG**, hingga cetak biru **Portal WebGIS 83.000 Desa & CAPI Offline-First BPS**.
MD,
            'detail_md' => <<<'MD'
### Studi Kasus 1: Menghitung Cyclomatic Complexity `V(G)` pada Pseudocode Bersarang

**Skenario:** Tentukan nilai *Cyclomatic Complexity* `V(G)` dan jumlah minimum jalur independen (*Basis Path Testing*) untuk modul validasi klasifikasi penduduk berikut:

```text
 1. baca data_responden
 2. if (usia < 15) then
 3.     tandai_belum_produktif()
 4. else if (usia <= 64) then
 5.     while (baris < total_baris) do
 6.         if (status_kerja == 1) then
 7.             hitung_indeks()
 8.         endif
 9.         baris = baris + 1
10.     endwhile
11. else
12.     tandai_lansia()
13. endif
14. return ringkasan
```

**Langkah Penyelesaian:**
1. **Identifikasi setiap simpul predikat keputusan tunggal (`P`):**
   - Baris 2: `if (usia < 15)` → **P1** (2 cabang: `< 15` vs `≥ 15`)
   - Baris 4: `else if (usia <= 64)` → **P2** (2 cabang: `≤ 64` vs `> 64`)
   - Baris 5: `while (baris < total_baris)` → **P3** (2 cabang: masuk loop vs keluar loop)
   - Baris 6: `if (status_kerja == 1)` → **P4** (2 cabang: `== 1` vs `!= 1`)
2. **Abaikan kata kunci non-keputusan:** Baris 11 `else` (hanyalah jalur *false* milik P2), baris 8/13 `endif`, baris 10 `endwhile`, dan baris 14 `return` **bernilai `0`**.
3. **Hitung dengan kedua rumus McCabe:**
   - Cara cepat predikat: `V(G) = P + 1 = 4 + 1 = 5`.
   - Verifikasi via *Control Flow Graph* (10 simpul utama & 13 sisi berarah): `V(G) = E - N + 2 = 13 - 10 + 2 = 5`.
4. **Lima jalur independen minimum yang wajib diuji:**
   - Jalur 1: `1 → 2(T) → 3 → 14` (usia `< 15`)
   - Jalur 2: `1 → 2(F) → 4(F) → 12 → 14` (usia `> 64`)
   - Jalur 3: `1 → 2(F) → 4(T) → 5(F) → 14` (`15 ≤ usia ≤ 64`, `total_baris = 0`)
   - Jalur 4: `1 → 2(F) → 4(T) → 5(T) → 6(F) → 9 → 5(F) → 14` (masuk loop, `status_kerja != 1`)
   - Jalur 5: `1 → 2(F) → 4(T) → 5(T) → 6(T) → 7 → 9 → 5(F) → 14` (masuk loop, `status_kerja == 1`)

> **Jebakan CAT:** Menghitung `else` sebagai predikat (`6`), mengabaikan `else if` (`4`), atau mengurang-kurangi jumlah baris kode (`14 - 7 = 7`) adalah jebakan pengecoh paling sering muncul!

---

### Studi Kasus 2: Menghitung Test Case EP dan 2-Value BVA (3 Partisi Rentang)

**Skenario:** Input integer `persentase_capaian` hanya menerima rentang valid `0` s.d. `100` dengan 3 kategori: **Rendah (`0–49`)**, **Sedang (`50–79`)**, **Tinggi (`80–100`)**, dan menolak nilai `< 0` maupun `> 100`. Hitung test case minimum untuk cakupan 100% **Equivalence Partitioning (EP)** dan **2-Value Boundary Value Analysis (BVA)**!

**Langkah Penyelesaian:**
1. **Equivalence Partitioning (EP) — Total 5 Partisi:**
   - Partisi Invalid Bawah: `(< 0)` → wakil mis. `-5`
   - Partisi Valid 1 (Rendah): `(0..49)` → wakil mis. `25`
   - Partisi Valid 2 (Sedang): `(50..79)` → wakil mis. `65`
   - Partisi Valid 3 (Tinggi): `(80..100)` → wakil mis. `90`
   - Partisi Invalid Atas: `(> 100)` → wakil mis. `105`
   - *Aturan kritis:* Dua partisi invalid terpisah oleh rentang valid sehingga **tidak boleh digabung** → minimum **5 test case**.
2. **2-Value Boundary Value Analysis (BVA) — Total 8 Nilai Batas:**
   - Batas 1 `(< 0) | (0..49)` → **`-1, 0`**
   - Batas 2 `(0..49) | (50..79)` → **`49, 50`**
   - Batas 3 `(50..79) | (80..100)` → **`79, 80`**
   - Batas 4 `(80..100) | (> 100)` → **`100, 101`**
   - Total = `4 garis batas × 2 titik =` **8 test case unik** (`{-1, 0, 49, 50, 79, 80, 100, 101}`).
3. **Pembanding Jebakan (3-Value BVA):** Menguji `batas - 1`, `batas`, `batas + 1` di 4 batas menghasilkan `{-1, 0, 1}`, `{48, 49, 50, 51}`, `{78, 79, 80, 81}`, `{99, 100, 101}` = **14 titik unik** (bukan 12 karena titik `49` & `50` serta `79` & `80` bersebelahan langsung).

---

### Studi Kasus 3: Diagnosa Error CORS Preflight & Cookie `SameSite` pada SSO

**Skenario A (CORS Preflight Diblokir):** Frontend SPA di `https://portal.instansi.go.id` memanggil `PUT https://api.instansi.go.id/v1/survei` membawa header `Authorization: Bearer ...` dan opsi `credentials: 'include'`. Server membalas `Access-Control-Allow-Origin: *` bersama `Access-Control-Allow-Credentials: true`, tetapi browser memblokirnya pada fase preflight `OPTIONS`.
- **Diagnosa Akar Masalah:**
  1. Permintaan memakai metode non-simple (`PUT`) dan *custom header* (`Authorization`), memicu browser mengirim `OPTIONS` lebih dulu.
  2. Spesifikasi **WHATWG Fetch / CORS** melarang keras pasangan `Access-Control-Allow-Credentials: true` dengan wildcard `Access-Control-Allow-Origin: *` demi mencegah situs mana pun membaca respons berkredensial.
- **Konfigurasi Header HTTP Perbaikan pada Server API (Status `204` atau `200`, bukan `302`!):**
```http
HTTP/1.1 204 No Content
Access-Control-Allow-Origin: https://portal.instansi.go.id
Access-Control-Allow-Credentials: true
Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS
Access-Control-Allow-Headers: Authorization, Content-Type
Vary: Origin
```

**Skenario B (Cookie SSO Gagal dari Tautan Email):** Pengguna login di `auth.bps-daerah.go.id` lalu dialihkan ke `survei.bps-daerah.go.id`. Saat mengklik tautan resmi dari webmail eksternal ke dasbor, pengguna ditolak pada klik pertama.
- **Diagnosa & Solusi:**
  - Penyebab: atribut **`SameSite=Strict`** menahan browser mengirim cookie pada navigasi lintas situs (*cross-site*) sekalipun memakai `Domain=bps-daerah.go.id`.
  - Solusi tepat: **`SameSite=Lax; HttpOnly; Secure`** (atas HTTPS). `SameSite=Lax` mengizinkan navigasi aman `GET` tingkat atas dari klik tautan eksternal, tetapi tetap memblokir serangan CSRF `POST`/`<iframe>`/`fetch` lintas situs; `HttpOnly` melindungi dari pencurian `document.cookie` oleh XSS; `Secure` mewajibkan kanal HTTPS.
  - *Checklist Cepat Audit Keamanan Tambahan:* Cegah **IDOR/BOLA** dengan cek otorisasi pemilik/wilayah di backend; cegah **Stored XSS** dengan HTML escaping + CSP `script-src 'self' 'nonce-...'` tanpa `'unsafe-inline'`; ganti `unserialize()` PHP ke **`json_decode()` + HMAC**; kunci *whitelist* `alg` pada verifikator **JWT** + Access Token `5–15 menit` + **Refresh Token Rotation**.

---

### Studi Kasus 4: Kalkulasi Bitrate & Ukuran File Audio PCM Mentah

**Skenario:** Rekaman narasi audio sosialisasi sensus **PCM / WAV** berdurasi tepat **5 menit** memiliki spesifikasi **`48.000 Hz`**, **`24-bit`**, dan **`2 channel (Stereo)`**. Hitung *bitrate* serta total ukuran berkas mentahnya dalam **MB desimal** (`1 MB = 1.000.000 byte`)!

**Langkah Penyelesaian:**
1. **Konversi durasi ke detik:** `5 menit × 60 detik = 300 detik`.
2. **Hitung Bitrate PCM:**
   `Bitrate = 48.000 × 24 × 2 = 2.304.000 bit/detik = 2.304 kbps`
3. **Hitung Byte per detik:**
   `2.304.000 bit/detik ÷ 8 bit/byte = 288.000 byte/detik`
   *(cara cek silang: `48.000 sampel/detik × 3 byte/sampel × 2 channel = 288.000 byte/detik`)*
4. **Hitung Total Ukuran 300 detik:**
   `288.000 byte/detik × 300 detik = 86.400.000 byte = 86,4 MB` *(atau dalam biner `86.400.000 ÷ 1.048.576 ≈ 82,4 MiB`)*.

- **Peta Kesalahan Pengecoh Umum:**
  - Lupa `× 2` Stereo (menghitung Mono) → `1.152 kbps` / `43,2 MB`.
  - Keliru memakai `16-bit` → `1.536 kbps` / `57,6 MB`.
  - Lupa mengalikan 5 menit (hanya `60 detik`) → `2.304 kbps` / `17,28 MB`.

---

### Studi Kasus 5: Batas Frekuensi Nyquist & Frekuensi Aliasing ADC

**Skenario:** Sinyal audio analog mengandung nada murni berfrekuensi **`f = 14 kHz`** dan dicuplik langsung oleh ADC pada laju pencuplikan **`fs = 20 kHz`** tanpa memasang *low-pass anti-aliasing filter*. Tentukan batas frekuensi Nyquist dan frekuensi sinyal palsu (*alias*) yang terekam!

**Langkah Penyelesaian:**
1. **Hitung Batas Nyquist (`f_N`):**
   `f_N = fs / 2 = 20 kHz / 2 = 10 kHz`
2. **Evaluasi Syarat Nyquist:**
   Karena `f = 14 kHz > f_N = 10 kHz` dan tidak ada *anti-aliasing filter*, sinyal **mengalami pelipatan (*aliasing*)** — tidak dapat direkonstruksi sebagai `14 kHz`.
3. **Hitung Frekuensi Alias di Zona Nyquist Pertama `[0, 10 kHz]`:**
   `f_alias = |f - k × fs| = |14 kHz - 1 × 20 kHz| = |-6 kHz| = 6 kHz`
   *(atau rumus cermin terhadap `f_N`: `f_N - (f - f_N) = 10 - (14 - 10) = 6 kHz`)*.
- **Jebakan CAT:** Mengurangkan langsung `14 - 10 = 4 kHz` adalah **keliru**; `4 kHz` meleset `2 kHz` dari hasil pencerminan spektrum yang benar (`6 kHz`).

---

### Studi Kasus 6: Memori Frame Video Mentah (RGB vs RGBA vs YUV 4:2:0) & GOP

**Skenario:** Bandingkan ukuran tepat **satu frame mentah 8-bit/komponen** pada resolusi **Full HD (`1920 × 1080`)** untuk format **RGB 24-bit**, **RGBA 32-bit**, dan **YUV 4:2:0**, serta hitung persentase penghematan YUV 4:2:0 terhadap RGB 24-bit!

**Langkah Penyelesaian:**
1. **Total piksel per frame:** `1920 × 1080 = 2.073.600 piksel`.
2. **RGB 24-bit (`3 byte/piksel`):**
   `2.073.600 × 3 = 6.220.800 byte` (`≈ 6,22 MB`)
3. **RGBA 32-bit (`4 byte/piksel`):**
   `2.073.600 × 4 = 8.294.400 byte` (`≈ 8,29 MB`)
4. **YUV 4:2:0 (`1,5 byte/piksel` / `12 bpp`):**
   Setiap blok `2 × 2` (`4 piksel`) menyimpan `4 byte Y + 1 byte Cb + 1 byte Cr = 6 byte`, sehingga rata-rata `6 ÷ 4 = 1,5 byte/piksel`:
   `2.073.600 × 1,5 = 3.110.400 byte` (`≈ 3,11 MB`)
   *(Bandingkan dengan **YUV 4:2:2** yang memakai `2 byte/piksel` = `4.147.200 byte`, hanya hemat `33,3%`!)*.
5. **Persentase Penghematan YUV 4:2:0 terhadap RGB 24-bit:**
   `(6.220.800 - 3.110.400) ÷ 6.220.800 × 100% = 50%`.
6. **Diagnosa Streaming GOP:** Jika video `30 fps` tersebut disandi memakai `Open GOP 300 frame` (`10 detik` per keyframe) lalu *scrubbing* lambat dan potongan segmen pecah, ubah menjadi **Closed GOP `60 frame` (`2 detik`)** dan pertimbangkan **H.265/HEVC (CTU `64×64`)** atau **AV1** untuk menekan bitrate `35–50%` pada resolusi 4K.

---

### Studi Kasus 7: Trace Alur Geoprocessing SIG & Validasi Topologi Peta Wilayah

**Skenario:** Untuk menyiapkan peta kerja Kabupaten X di BPS, analis harus: (1) menggabungkan poligon Blok Sensus berdasar kolom `kode_kecamatan` sambil menjumlahkan `jumlah_penduduk`; (2) memotong jaringan Jalan Provinsi tepat di dalam batas Kabupaten X tanpa menyalin atribut poligon kabupaten ke tabel jalan; (3) menempelkan `kode_zona_banjir` ke layer titik Bangunan berdasarkan lokasi. Selain itu, ditemukan tumpang tindih, celah antar-desa, dan perbedaan ejaan akibat pemekaran wilayah.

**Trace Urutan Kerja & Penyelesaian:**
1. **Langkah 1 → `Dissolve`:** Input = layer *Polygon* Blok Sensus; *Dissolve field* = `kode_kecamatan`; *Statistics field* = `SUM(jumlah_penduduk)`. Hasil = 1 poligon utuh per kecamatan dengan total penduduk teragregasi.
2. **Langkah 2 → `Clip`:** Input layer = *Line* Jalan Provinsi; *Clip/Overlay layer* = *Polygon* Kabupaten X. Mengapa bukan `Intersect` atau `Erase`? Karena `Intersect` ikut menyalin kolom atribut poligon Kabupaten X ke jalan, sedangkan `Erase` justru menghapus jalan di dalam kabupaten!
3. **Langkah 3 → `Spatial Join`:** *Target layer* = *Point* Bangunan (mempertahankan geometri titik); *Join layer* = *Polygon* Zona Banjir; predikat spasial = `intersects` / `within`.
4. **Pembersihan Topologi & Standar Satu Data:** Tegakkan aturan planar **`Must Not Overlap`** (cegah penghitungan ganda saat *Spatial Join*) dan **`Must Not Have Gaps`** (hilangkan *sliver* tak bertuan), seragamkan identitas memakai **Kode Referensi Wilayah baku** (bukan *fuzzy string* nama desa), serta catat riwayat pemekaran wilayah pada **Metadata (*lineage*)** alih-alih menghapus arsip historis.

---

### Studi Kasus 8: Cetak Biru Arsitektur Portal WebGIS 83.000 Desa & CAPI Offline-First BPS

#### Bagian 8A — Portal WebGIS Publik Peta Kesejahteraan Nusantara (83.000 Poligon Desa)
- **Penyajian Peta & Ikon:** Gunakan **Vector Tiles (`MVT / PBF`)** (seperti MapLibre GL + server ubin) agar browser hanya memuat ubin sesuai *viewport* dan tingkat zoom, disertai ikon berformat vektor **SVG** agar tajam di segala resolusi. *Hindari* mengirim 83.000 poligon via WFS GeoJSON atau satu file TopoJSON penuh ke DOM, maupun WMS raster tanpa interaktivitas desa.
- **Perhitungan Luas Real-Time Geodetik:** Hitung di backend memakai **PostGIS `ST_Area(geom::geography)`** (geodesik di atas ellipsoid WGS 84) atau proyeksi **Equal-Area**, sehingga akurat melintasi **9 zona UTM Indonesia (`46–54`)** tanpa distorsi `EPSG:3857` atau kesalahan `EPSG:4326` derajat².
- **Multimedia & Core Web Vitals:** Sajikan foto lapangan dalam **AVIF / WebP** memakai `srcset` dan dimensi eksplisit `width/height` (mencegah **CLS**); jangan beri `loading="lazy"` pada foto utama *hero* agar **LCP** optimal.
- **Aksesibilitas WCAG 2.1 Level AA:** Pastikan kontras teks normal `≥ 4,5:1` (tanpa pembulatan) dan border input/ikon `≥ 3,0:1`, gunakan `<button>` natif (Aturan Pertama ARIA), tangani tombol `Escape` + pemulihan fokus keluar modal, pasang `aria-live="polite"` pada counter hasil filter, dan lengkapi peta dengan tabel data HTML terstruktur.
- **Performa & Ketahanan Layanan:** Terapkan `Cache-Control: public, max-age=31536000, immutable` untuk aset ber-hash, kunci *singleflight/stale-while-revalidate* untuk mencegah *Cache Stampede*, serta **Circuit Breaker + Rate Limiting** di API Gateway.

#### Bagian 8B — Sistem Pengumpulan Data Lapangan Offline-First (CAPI) & Integrasi Satu Data
- **Persistensi & Idempotensi Offline:** Simpan draf kuesioner, titik GPS, foto, dan suara di basis data lokal persisten (**SQLite / IndexedDB**, bukan `sessionStorage`). Saat aplikasi melakukan *retry* unggah otomatis di sinyal putus-nyambung, kirimkan **`UUID` + header `Idempotency-Key`** pada permintaan `POST` agar server API menolak duplikasi entri responden.
- **Efisiensi Bandwidth Seluler Terpencil:** Lakukan *pre-compression* di perangkat sebelum unggah: foto ke **WebP/JPEG** resolusi wajar dan rekaman wawancara ke **AAC / Opus** (memangkas payload `> 85%` dibanding `PNG 24-bit` atau `WAV PCM 48 kHz` mentah).
- **Kepatuhan Satu Data (Perpres 39/2019) & SPBE (Perpres 95/2018):** Rekam koordinat dalam **WGS 84 (`EPSG:4326`)**, validasi **Kode Referensi Wilayah** baku dan **Metadata** sejak *ingestion* (memenuhi standar pembinaan **BPS** dan **BIG** untuk dipublikasikan Walidata), pakai **Aplikasi Umum** untuk fungsi SSO/kearsipan, dan hubungkan pertukaran API antar-instansi melalui **Penghubung Layanan Pemerintah (SPLP)** di atas **Jaringan Intra Pemerintah**.
MD,
            'key_points' => [
                'Kasus V(G): identifikasi hanya if / else if / while / for / case sebagai predikat P lalu hitung P + 1; else, endif, dan return bernilai 0',
                'Kasus EP & BVA: pisahkan partisi invalid bawah dan atas (total 5 partisi EP), lalu uji 2 nilai di tiap garis batas partisi (4 batas x 2 = 8 titik unik 2-value BVA)',
                'Kasus CORS: Allow-Credentials true melarang Allow-Origin *; jawab preflight OPTIONS dengan status 200/204, origin spesifik, Vary: Origin, dan daftar Methods/Headers',
                'Kasus Cookie SSO: ganti SameSite=Strict ke SameSite=Lax + HttpOnly + Secure agar tautan email eksternal berfungsi sambil tetap memblokir CSRF POST/iframe',
                'Kasus Audio PCM: 48 kHz x 24-bit x 2 channel = 2.304 kbps (288.000 B/s); durasi 5 menit (300 s) menghasilkan 86.400.000 byte (86,4 MB)',
                'Kasus Nyquist: pada fs = 20 kHz, f_N = 10 kHz; sinyal f = 14 kHz tanpa LPF memicu alias pada |14 - 20| = 6 kHz (bukan 14 - 10 = 4 kHz)',
                'Kasus Video Frame Full HD (2.073.600 px): RGB = 6.220.800 B, RGBA = 8.294.400 B, YUV 4:2:0 (1,5 B/px) = 3.110.400 B (hemat 50% terhadap RGB 24-bit)',
                'Kasus Geoprocessing: gabung Blok Sensus = Dissolve; potong jalan tanpa salin atribut = Clip; tempel zona banjir ke bangunan = Spatial Join; cegah overlap & gap',
                'Arsitektur WebGIS 83.000 Desa: Vector Tiles (MVT/PBF) + SVG + AVIF/WebP ber-srcset + PostGIS ST_Area(geography) + WCAG AA (kontras >= 4,5:1 & tabel alternatif)',
                'Arsitektur CAPI Offline-First: SQLite/IndexedDB + UUID/Idempotency-Key + kompresi WebP/Opus + validasi WGS 84, Kode Referensi & Metadata SDI (Perpres 39/2019)',
            ],
        ],
    ],
    'links' => [
        ['title' => 'Modul 08 Area TI Khusus (Multimedia & Spasial) — Pusdiklat BPS (Scribd)', 'url' => 'https://id.scribd.com/document/750854120/Modul-08-Area-TI-Khusus-Keterampilan', 'desc' => 'Modul resmi Pusdiklat BPS membahas pengolahan data spasial, multimedia, dan area TI khusus.'],
        ['title' => 'PDF Modul Rekayasa Perangkat Lunak (SDLC & UML) — UIN Malang', 'url' => 'http://repository.uin-malang.ac.id/15247/1/15247.pdf', 'desc' => 'PDF modul praktikum RPL mengenai siklus hidup pengembangan sistem dan pemodelan UML.'],
        ['title' => 'PDF Modul Analisa & Perancangan Sistem — UNPAM', 'url' => 'https://repository.unpam.ac.id/10007/1/TPL0282_ANALISA%20DAN%20PERANCANGAN%20SISTEM.pdf', 'desc' => 'PDF lengkap konsep analisis kebutuhan, DFD, ERD, dan tahapan SDLC.'],
        ['title' => 'PDF Ebook Dasar-Dasar Rekayasa Perangkat Lunak — Unitomo', 'url' => 'http://repository.unitomo.ac.id/3449/1/Ebook%20Dasar-Dasar%20Rekayasa%20Perangkat%20Lunak.pdf', 'desc' => 'PDF buku ajar pemodelan berorientasi objek, Use Case, dan perancangan perangkat lunak.'],
        ['title' => 'PDF Modul Praktikum Sistem Multimedia — Kalbis', 'url' => 'https://repository.kalbis.ac.id/bitstream/123456789/775/1/2.%20Modul%20Praktikum%20SI2103%20Sistem%20Multimedia.pdf', 'desc' => 'PDF panduan praktik komponen teks, citra, audio, video, dan animasi multimedia.'],
        ['title' => 'Pustaka UT — MSIM4309 Pemrograman Berbasis Web (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4309-TM.pdf', 'desc' => 'Tinjauan mata kuliah UT tentang arsitektur web client-server dan integrasi basis data.'],
        ['title' => 'OWASP Top 10 Web Application Security Risks', 'url' => 'https://owasp.org/projects/top-ten', 'desc' => 'Referensi resmi 10 risiko keamanan aplikasi web paling kritis dan mitigasinya.'],
        ['title' => 'MDN Web Docs — Web Development Reference', 'url' => 'https://developer.mozilla.org/en-US/docs/Web', 'desc' => 'Referensi standar HTML, CSS, JavaScript, HTTP, REST API, dan Web APIs.'],
        ['title' => 'QGIS Official User Manual (GIS & Spasial)', 'url' => 'https://docs.qgis.org/3.44/en/docs/user_manual/', 'desc' => 'Dokumentasi teknis pengolahan data vektor/raster, CRS/EPSG, dan pemetaan digital.'],
    ],
];
