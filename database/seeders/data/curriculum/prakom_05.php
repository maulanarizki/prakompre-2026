<?php

return [
    'code' => 'PRAKOM-05',
    'slug' => 'infrastruktur-ti',
    'category' => 'inti',
    'title' => '5. Infrastruktur TI',
    'short_label' => 'Infrastruktur TI',
    'priority_weight' => 16,
    'focus_phase' => 'skb_cat',
    'sort_order' => 5,
    'summary_md' => <<<'MD'
## Peta Konsep Infrastruktur TI (Jaringan, Server, Data Center, Cloud & SPBE)

Domain **Infrastruktur TI** memadukan dua modul utama Pusdiklat BPS (**Sistem Jaringan Komputer** dan **Manajemen Infrastruktur TI** / *MSIM4304*) dengan standar industri jaringan-cloud serta regulasi **SPBE Nasional** (**Perpres No. 95/2018**, **Perpres No. 132/2022**, dan **Peraturan BSSN No. 4/2021**). Dalam ujian SKB CAT Pranata Komputer Ahli Pertama (kisi-kisi MenPANRB `B/5457/2024`), soal tidak hanya menguji hafalan port atau definisi OSI, melainkan **analisis arsitektur, perhitungan biner/kapasitas presisi, keamanan berlapis, dan diagnostik troubleshooting CLI**.

### Arsitektur Infrastruktur Jaringan, Data Center & SPBE

Aliran lalu lintas layanan publik instansi (seperti portal sensus atau API Satu Data) melintasi lapisan infrastruktur berikut secara berurutan:

```text
[Pengguna / Kantor Cabang]
   ├─► SD-WAN Hybrid (ZTP + Dynamic Path Selection + Local Breakout via IPsec)
   ├─► ZTNA (NIST 800-207): Control Plane (PE + PA) ──► Data Plane (PEP per-aplikasi)
   └─► BGP Anycast PoP (Jakarta / Surabaya / Medan / Makassar) -> Mitigasi DDoS & DNS cepat
          │
          ▼
[Perimeter & Edge Keamanan — Zona DMZ]
   ├─► NGFW (L3-L7 App-ID & IPS) ──► Load Balancer L7 (NGINX/HAProxy + TLS Termination) + WAF
   └─► Integrasi Nasional (Perpres 95/2018 & 132/2022):
         Jaringan Intra Instansi ◄──► Jaringan Intra Pemerintah (JIP) ◄──► SPLP (API Gateway/ESB) ◄──► PDN
          │
          ▼
[Jaringan Data Center & Switching Kampus]
   ├─► Core / Distribution: LACP (802.3ad flow-hash), VRRP + Object Tracking, OSPF (RefBW >= 10 Gbps)
   └─► Access Layer 2: VLAN (802.1Q, Native VLAN cocok), RSTP (802.1w), DHCP Snooping + DAI
          │
          ▼
[Compute, Storage & Observability]
   ├─► Compute: Hypervisor Type 1 / HCI / MicroVM / Kubernetes (Deployment, StatefulSet, DaemonSet)
   ├─► Storage: NAS (SMB/NFS) │ SAN iSCSI (Dedicated VLAN >=10G, MTU 9000, MPIO) │ Object (S3) │ RAID
   └─► Platform: Immutable IaC (CI/CD), HA Patroni/Raft (Kuorum floor(N/2)+1 + STONITH), OpenTelemetry
```

---

### Tabel Komparasi Jebakan CAT

#### 1. Model OSI (7 Layer) vs TCP/IP (4 Layer) & Protokol/Port Wajib Hafal

| Layer OSI | Layer TCP/IP | PDU | Perangkat / Konsep Kunci | Protokol & Port Default (Jebakan CAT) |
| :--- | :--- | :--- | :--- | :--- |
| **L7 Application** | **Application** | Data | HTTP API, DNS, DHCP, Monitoring | HTTP (`80/TCP`), HTTPS (`443/TCP`), SSH (`22/TCP`), FTP (`20/21 TCP`), SMTP (`25/TCP`), DNS (`53 UDP` query / `TCP` zone transfer & respons besar), DHCP (`67/68 UDP`), SNMP (`161/162 UDP`), NTP (`123 UDP`), LDAPS (`636/TCP`) |
| **L6 Presentation** | **Application** | Data | Enkripsi TLS, encoding JSON/UTF-8, kompresi | TLS 1.3 (`1-RTT` aman vs `0-RTT` rentan *replay attack* pada `POST`) |
| **L5 Session** | **Application** | Data | Pemeliharaan sesi dialog & sinkronisasi | RPC, sesi autentikasi aplikasi |
| **L4 Transport** | **Transport** | **Segment** (TCP) / Datagram (UDP) | End-to-end delivery, port, flow & congestion control | **TCP** (andal, *3-way handshake* `SYN → SYN-ACK → ACK`, PostgreSQL `5432`, BGP `179`) vs **UDP** (*best-effort*, latensi rendah: VoIP, DHCP, DNS, SNMP) |
| **L3 Network** | **Internet** | **Packet** | IPv4/IPv6, **Router**, NAT, Routing, Fragmentasi | IPv4 (`32-bit`), IPv6 (`128-bit`), ICMP (`ping`/`traceroute`), IPSec, OSPF (IGP), BGP (EGP) |
| **L2 Data Link** | **Network Access** | **Frame** | **Switch L2**, Bridge, MAC (`48-bit`), VLAN `802.1Q` | ARP (IPv4 → MAC), NDP (IPv6 via ICMPv6), STP (`802.1D`), RSTP (`802.1w`), LACP (`802.3ad`) |
| **L1 Physical** | **Network Access** | **Bit** | Kabel, SFP, **Hub**, **Repeater**, sinyal listrik/cahaya | UTP Cat6 (maks `100 m`), Fiber SMF (`> 2 km`) vs MMF (pendek) |

#### 2. Switching Layer 2: STP (IEEE 802.1D) vs RSTP (IEEE 802.1w)

| Aspek | STP Klasik (`IEEE 802.1D`) | RSTP (`IEEE 802.1w`) |
| :--- | :--- | :--- |
| **Pemilihan Root Bridge** | **Bridge ID (BID) terkecil** (`Priority` terkecil dahulu, tie-breaker `MAC Address` terkecil) | Sama: BID terkecil (`Priority` default `32768`; nilai lebih rendah lebih diutamakan) |
| **Status Port Root Bridge** | Semua port aktif adalah **Designated Port (Forwarding)** | Sama: semua port aktif adalah **Designated Port (Forwarding)** |
| **Kecepatan Konvergensi** | Lambat (`30–50 detik`), menunggu timer pasif `Max Age` (`20s`) + `Listening` (`15s`) + `Learning` (`15s`) | Sangat cepat (**< 2 detik / sub-detik**) lewat jabat tangan aktif **Proposal–Agreement** |
| **Peran Port Cadangan** | Hanya Root Port, Designated Port, Non-Designated (Blocking) | Menambah **Alternate Port** (cadangan Root Port) & **Backup Port** (cadangan Designated Port) siap pakai |
| **Port States** | `Disabled`, `Blocking`, `Listening`, `Learning`, `Forwarding` | Diringkas menjadi `Discarding`, `Learning`, `Forwarding` |

#### 3. Routing Layer 3: OSPF (IGP) vs BGP (EGP)

| Aspek | OSPF (`RFC 2328`) | BGP-4 (`RFC 4271`) |
| :--- | :--- | :--- |
| **Kategori & Algoritma** | **IGP** (*Link-State*), membangun peta **LSDB** dan menghitung jalur terpendek dengan **Dijkstra (SPF)** | **EGP** (*Path-Vector* antar-AS), memilih rute terbaik lewat kebijakan berurutan (*Best Path Selection*) |
| **Metrik / Atribut Utama** | `Cost = Reference Bandwidth / Interface Bandwidth` (min `1`). **Jebakan:** Default `10^8` (`100 Mbps`) membulatkan `1 Gbps` dan `100 Mbps` sama-sama jadi cost `1` → wajib naikkan ke `10000` (`10 Gbps`) | Urutan seleksi: `Weight` → **`Local Preference`** (tertinggi menang; sebar di iBGP untuk atur **outbound**) → Locally Originated → **`AS-Path`** (terpendek menang) → Origin → **`MED`** (terkecil menang; atur **inbound** dari tetangga) |
| **Administrative Distance** | `110` | eBGP = `20`, iBGP = `200` (ingat: **LPM mengalahkan AD!**) |
| **Koordinasi / Stabilitas** | Segmen multi-access memilih **DR & BDR** secara **non-preemptive**; `priority 0` = *ineligible* (selamanya DROTHER) | Sesi peering TCP port `179`; **BGP Anycast (`RFC 4786`)** menyiarkan prefix identik dari banyak PoP |

#### 4. Storage Enterprise: NAS vs SAN (iSCSI/FC) vs Object Storage (S3)

| Tipe Storage | Level Akses & Protokol | Karakteristik Utama | Beban Kerja Ideal |
| :--- | :--- | :--- | :--- |
| **NAS** | **File-level** (`SMB/CIFS`, `NFSv3/v4`) | File locking, hierarki direktori & izin POSIX/ACL terpusat | Folder berbagi dokumen kerja ratusan klien Windows/Linux |
| **SAN** | **Block-level** (`Fibre Channel`, `iSCSI RFC 7143`) | Akses blok LUN mentah berlatensi sub-milidetik; **wajib** untuk Live Migration VM | Basis data OLTP (PostgreSQL/Oracle), *tablespace* transaksi ber-IOPS tinggi |
| **Object Storage** | **Object-level** (`HTTP/HTTPS REST API` kompatibel `S3`) | Ruang datar (*flat*) dengan metadata objek, skalabilitas multi-petabyte, tanpa file locking POSIX | Arsip puluhan juta citra satelit, PDF survei, aset statis & backup |

> **Jebakan CAT iSCSI SAN:** Jangan jalankan iSCSI di VLAN pengguna ber-MTU `1500` atau mengandalkan LACP semata. Praktik standar produksi: **VLAN/switch terdedikasi ≥ 10 GbE + Jumbo Frames (`MTU 9000`) + MPIO di dua NIC/subnet terpisah + autentikasi CHAP**.

#### 5. Tingkat RAID: Kapasitas, Toleransi Rusak & Write Penalty

| Level RAID | Teknik | Min. Disk | Kapasitas Usable (`N` disk @ `C`) | Toleransi Kegagalan | Write Penalty (`WP`) | Catatan Penting CAT |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **RAID 0** | Striping | `2` | `N × C` (`100%`) | **0 disk** (1 rusak = data musnah) | `1` | Cepat tetapi **tanpa redundansi**; dilarang untuk data produksi kritis |
| **RAID 1** | Mirroring | `2` | `(N / 2) × C` (`50%` pada 2 disk) | `1` disk | `2` | Sederhana, baca cepat, 50% kapasitas untuk cermin |
| **RAID 5** | Striping + Single Parity | `3` | `(N - 1) × C` | **1 disk** | **4** | Read-modify-write berat; beban IOPS tulis membengkak `4×` |
| **RAID 6** | Striping + Double Parity | `4` | `(N - 2) × C` | **2 disk sekaligus** | **6** | Tahan 2 disk mati saat rebuild, penalti tulis tertinggi (`6×`) |
| **RAID 10 (1+0)** | Mirror lalu Stripe | `4` (genap) | `(N / 2) × C` (`50%`) | Min `1` disk per pasang mirror | **2** | Pilihan utama **DB OLTP**: performa tulis kencang & rebuild cepat |

#### 6. Virtualisasi, Container & Kubernetes (Workloads & Probes)

| Komponen | Mekanisme / Fungsi Inti | Jebakan Ujian SKB CAT |
| :--- | :--- | :--- |
| **Hypervisor Type 1 vs Type 2** | **Type 1** (*bare-metal*: KVM, ESXi, Hyper-V, Proxmox) langsung di atas hardware; **Type 2** (*hosted*: VirtualBox) di atas OS host | Produksi data center wajib Type 1 (efisiensi & isolasi tinggi) |
| **VM / MicroVM vs Container** | **Container** berbagi **kernel host** (isolasi via *Namespaces* + kuota via *cgroups*); **VM/MicroVM** punya kernel tamu terpisah | Kode peneliti eksternal tak tepercaya **dilarang** berbagi host Docker langsung dengan layanan inti karena risiko *kernel exploit / container escape* |
| **HCI vs Three-Tier** | **HCI** menyatukan komputasi + hypervisor + *Software-Defined Storage* (disk lokal via Ethernet, *scale-out* linier); **Three-Tier** memisahkan Server – FC Switch – SAN Array | HCI ringkas untuk klaster mulai 3 node; Three-Tier unggul saat CPU & kapasitas disk harus tumbuh terpisah secara independen |
| **K8s Workloads** | **`Deployment`** (stateless API, autoscaling); **`StatefulSet`** (DB terdistribusi, hostname `db-0` & `PVC` unik melekat); **`DaemonSet`** (tepat 1 pod/node untuk agen log/monitoring) | Memakai `Deployment` untuk DB klaster membuat identitas/volume tidak stabil; memakai `Job/CronJob` hanya untuk tugas batch berhenti |
| **K8s Probes** | **`StartupProbe`** (lindungi booting lambat); **`ReadinessProbe`** (atur masuknya trafik Service); **`LivenessProbe`** (deteksi deadlock → restart pod) | Memasang `LivenessProbe` `initialDelaySeconds: 10` pada app Java yang butuh `45 detik` booting tanpa `StartupProbe` langsung memicu **`CrashLoopBackOff`** |

#### 7. Shared Responsibility Model Cloud (NIST SP 800-145)

| Lapisan Tanggung Jawab | On-Premises | IaaS (VM) | PaaS (Managed DB) | SaaS (Web App) |
| :--- | :--- | :--- | :--- | :--- |
| **Data, Klasifikasi & IAM/Kredensial** | Pelanggan | **Pelanggan** | **Pelanggan** | **Pelanggan** |
| **Konfigurasi Akses / Firewall / Whitelist IP** | Pelanggan | **Pelanggan** | **Pelanggan** | Pelanggan (pengaturan akses) |
| **Kode Aplikasi & Runtime** | Pelanggan | Pelanggan | Pelanggan (app) / Penyedia (runtime DB) | Penyedia |
| **Guest OS & Penambalan Kernel** | Pelanggan | **Pelanggan** | Penyedia | Penyedia |
| **Hypervisor, Jaringan Fisik & Gedung DC** | Pelanggan | Penyedia | Penyedia | Penyedia |

> **Jebakan CAT Cloud:** Pada layanan PaaS (*Managed PostgreSQL*), jika admin instansi membuka aturan firewall ke `0.0.0.0/0` lalu kredensial bocor, itu **100% tanggung jawab pelanggan** (bukan penyedia cloud!).

#### 8. Ekosistem Infrastruktur SPBE (Perpres 95/2018 & 132/2022) & ZTNA vs VPN

| Komponen / Model | Peran Teknis & Mandat Regulasi | Pembeda Kunci |
| :--- | :--- | :--- |
| **Jaringan Intra Instansi** | Jaringan tertutup internal satu instansi (menghubungkan pusat–provinsi–kab/kota dalam satu lembaga) | Internal **satu instansi** (bukan lintas kementerian) |
| **Jaringan Intra Pemerintah (JIP)** | Tulang punggung jaringan tertutup nasional terjamin keamanannya (Perpres 95/2018 Pasal 29–31) | Menghubungkan **antar-Jaringan Intra Instansi, PDN, dan SPLP** |
| **SPLP** | *Sistem Penghubung Layanan Pemerintah* (Perpres 95/2018 Pasal 32–33) | Bertindak sebagai **National API Gateway / Service Bus** menggantikan integrasi *point-to-point* (bukan gudang penyalin tabel mentah DB!) |
| **PDN & Pusat Komputasi** | Konsolidasi infrastruktur komputasi nasional (Perpres 95/2018 & 132/2022) | Instansi wajib memakai PDN, mengoptimalkan DC eksisting/Pusat Komputasi, dan **dilarang membangun gedung DC baru tanpa izin menteri** |
| **VPN Konvensional vs ZTNA (`NIST SP 800-207`)** | **VPN** memberi rute L3 ke seluruh subnet/VLAN setelah login MFA (*implicit network trust*). **ZTNA** memisahkan **Control Plane** (`Policy Engine` + `Policy Administrator`) & **Data Plane** (`Policy Enforcement Point / PEP`) | ZTNA mengevaluasi identitas + *device posture* terus-menerus dan hanya membuka terowongan terenkripsi **per-aplikasi spesifik** |

---

### Cheat-Sheet Biner CIDR, VLSM, Fragmentasi, BDP, PUE, RAID IOPS & IPv6

- **Tabel Cepat Subnetting IPv4 (`/22` s.d. `/30`):**
  - `/22` (`255.255.252.0`) = `1.024` total IP (`1.022` host valid), blok oktet-3 = `4`.
  - `/23` (`255.255.254.0`) = `512` total IP (`510` host valid), blok oktet-3 = `2`.
  - `/24` (`255.255.255.0`) = `256` total IP (`254` host valid), blok oktet-4 = `256`.
  - `/25` (`255.255.255.128`) = `128` total IP (`126` host valid), blok = `128`.
  - `/26` (`255.255.255.192`) = `64` total IP (`62` host valid), blok = `64` ← **Jebakan:** `63` host tidak muat `/26`!
  - `/27` (`255.255.255.224`) = `32` total IP (`30` host valid), blok = `32`.
  - `/28` (`255.255.255.240`) = `16` total IP (`14` host valid), blok = `16`.
  - `/29` (`255.255.255.248`) = `8` total IP (`6` host valid), blok = `8`.
  - `/30` (`255.255.255.252`) = `4` total IP (`2` host valid), blok = `4` (*point-to-point*).
- **IP Private (`RFC 1918`):** `10.0.0.0/8`, `172.16.0.0/12` (`172.16.0.0`–`172.31.255.255`), `192.168.0.0/16`.
- **VLSM & Supernetting:** Urutkan alokasi VLSM dari **host terbanyak → tersedikit** (`2^h - 2 >= host`). Untuk **Route Summarization**, ubah oktet pembeda ke biner 8-bit, ambil bit paling kiri yang identik sebagai panjang prefix, dan pastikan network dasar kelipatan `2^n`.
- **Longest-Prefix Match (LPM, `RFC 1812`):** Saat forwarding paket, router mutlak memilih rute yang cocok dengan **panjang prefix terpanjang**, mengalahkan Administrative Distance maupun Metric antar-prefix berbeda.
- **IPv4 Fragmentation (`RFC 791`):**
  - `Max_Payload_Fragmen = floor((MTU - 20) / 8) × 8` (wajib kelipatan `8` byte!).
  - `Ukuran_Total_Fragmen = Payload + 20` • `Fragment_Offset = Byte_Mulai_Payload / 8` • `MF = 1` (masih berlanjut), `MF = 0` (fragmen akhir).
- **Bandwidth-Delay Product & TCP Window (`RFC 7323`):**
  - `BDP (byte) = (Bandwidth_bps × RTT_detik) / 8`
  - `Max_Throughput_1_Aliran (bps) = (Receive_Window_byte × 8) / RTT_detik` (tanpa Window Scaling mentok di `64 KB = 65.536 byte`).
- **RAID Backend IOPS:** `Backend_IOPS = Read_IOPS + (Write_IOPS × Write_Penalty)`.
- **Data Center PUE & Thermal (`ISO/IEC 30134-2`):**
  - `PUE = Total_Facility_Power / IT_Load` → `IT_Load = Total_Power / PUE` → `Non_IT = Total_Power - IT_Load`.
  - `Beban_Panas (BTU/jam) = IT_Load (kW) × 3.412`.
- **Availability Seri–Paralel:**
  - Paralel: `A_par = 1 - ∏(1 - A_i)` • Seri: `A_total = ∏ A_i` • Downtime/tahun = `(1 - A_total) × 525.600 menit`.
- **IPv6 (`RFC 4291` & `RFC 5952`):**
  - Panjang `128-bit`; kompresi kanonik: huruf kecil, buang *leading zero* saja, `::` maksimal **1 kali** pada deretan nol terpanjang **paling kiri**.
  - `Modified EUI-64`: sisipkan `fffe` di tengah MAC `48-bit`, lalu **XOR byte pertama dengan `0x02`** (balik bit ke-7 U/L), gabungkan dengan `fe80::/64`.
  - Prefix kunci: `fe80::/10` (Link-Local), `fc00::/7` (ULA), `2001:db8::/32` (Dokumentasi `RFC 3849`), `ff00::/8` (Multicast).

---

### Checklist Troubleshooting Lapis Jaringan & Linux

1. **Pendekatan Bottom-Up OSI (`L1 → L7`):** Cek kabel/SFP/link up (`L1`) → MAC, VLAN/Native VLAN, STP, ARP/NDP (`L2`) → IP, subnet mask, gateway, tabel routing/LPM, NAT (`L3`) → status soket/port TCP, firewall stateful (`L4`) → DNS, sertifikat TLS, HTTP/WAF (`L7`).
2. **Matriks Gejala Diagnostik Cepat:**
   - `traceroute` menampilkan `*` atau latensi melonjak **hanya di hop tengah**, sedangkan hop berikutnya & tujuan akhir tetap cepat (`~2 ms`) → **ICMP rate-limiting di control-plane** hop tersebut (forwarding plane sehat!).
   - `dig` menghasilkan `SERVFAIL` di semua resolver, tetapi `dig +cd` langsung `NOERROR` beserta IP → **Kegagalan validasi DNSSEC** (`RRSIG` kedaluwarsa, `DS` mismatch, atau jam sistem meleset); beda dengan `NXDOMAIN` (domain/record tidak ada) dan `REFUSED` (blokir ACL rekursi).
   - `ss -tan` menumpuk ribuan **`CLOSE_WAIT`** → peer jauh sudah kirim `FIN`, **bug aplikasi lokal lupa memanggil `close()`** (*socket leak*); beda dengan `TIME_WAIT` (normal tunggu `2×MSL`) dan `SYN_RECV` (*SYN Flood*).
   - `No space left on device` padahal `df -h` baru terpakai 42% → cek **`df -i`** (**Inode habis 100%** karena jutaan file kecil) atau cek `lsof +L1` (file sudah dihapus namun masih ditahan proses).
   - `journalctl` mencatat `Result: oom-kill` (`status=9/KILL`) padahal `free -h` sisa 12 GB → batas **cgroups** layanan (`MemoryMax` di systemd / `limits.memory` di K8s) terlampaui; naikkan batas lalu `systemctl daemon-reload` + `restart`.
   - `curl -v https://...` gagal `unable to get local issuer certificate`, sementara `curl -k` berhasil `200 OK` dan browser Chrome terlihat normal → server hanya memasang *leaf certificate* tanpa rantai **Intermediate CA (`fullchain.pem`)**.
   - Direktori kolaborasi Linux (`/srv/data_tim`): **`chmod 3770`** = SetGID (`2`, waris grup direktori) + Sticky Bit (`1`, cegah hapus file milik rekan segrup) + `rwxrwx---` (`770`).
MD,
    'subtopics' => [
        [
            'slug' => 'jaringan-komputer-osi-tcpip-subnetting',
            'title' => 'Model OSI & TCP/IP, Switching L2, Routing L3, IPv6 & Keamanan Jaringan',
            'summary_md' => <<<'MD'
Menguasai pemetaan **7 Layer OSI ↔ 4 Layer TCP/IP**, protokol transport & kongesti TCP/TLS 1.3, pengalamatan **IPv4 CIDR/VLSM/Route Summarization**, mekanisme **Switching Layer 2** (STP/RSTP, 802.1Q Native VLAN, DHCP Snooping + DAI, LACP), **Routing Layer 3** (OSPF cost & DR/BDR, BGP multihoming, **Longest-Prefix Match**, fragmentasi IPv4), **IPv6** (kompresi RFC 5952, Modified EUI-64, NDP/SLAAC), hingga keamanan berlapis & modern networking (**NGFW vs WAF**, **SD-WAN**, **ZTNA NIST 800-207**, **VRRP tracking**, dan **BGP Anycast**).
MD,
            'detail_md' => <<<'MD'
### 1. Model Referensi OSI vs TCP/IP, Media Fisik & Protokol Inti

Dalam arsitektur jaringan komputer, data aplikasi dibungkus bertahap (*encapsulation*) dari atas ke bawah menjadi **PDU (Protocol Data Unit)**: `Data (L7–L5) → Segment (L4 TCP) / Datagram (L4 UDP) → Packet (L3 IP) → Frame (L2 Ethernet/802.1Q) → Bit (L1)`.

1. **Media Transmisi Fisik (Layer 1):**
   - **UTP Cat6 / Twisted Pair:** Jarak maksimum satu segmen kabel Ethernet sesuai standar TIA/EIA adalah **100 meter** sebelum sinyal mengalami atenuasi parah.
   - **Fiber Optik Single-Mode (SMF) vs Multi-Mode (MMF):** Untuk tulang punggung antar-gedung berjarak jauh (`> 2 km`), wajib memakai **SMF** (inti sempit ~9 mikrometer, sinar laser tunggal, dispersi modal sangat kecil) dibanding MMF yang hanya efektif untuk jarak pendek di dalam gedung/antar-rak.
   - **Keamanan Nirkabel (Wi-Fi):** Standar enkripsi mutakhir untuk perkantoran adalah **WPA3** (atau WPA2-Enterprise berbasis 802.1X/RADIUS), menggantikan WEP dan WPA-TKIP lama yang sudah patah.
2. **Perbedaan TCP vs UDP & Mekanisme Transport (`RFC 9293`, `RFC 5681`, `RFC 7323`):**
   - **TCP (*Connection-Oriented*):** Membuka koneksi lewat **3-Way Handshake** (`SYN → SYN-ACK → ACK`), menjamin urutan paket, melakukan *flow control* (via `Receive Window / rwnd`), dan *congestion control* (via `cwnd`). Cocok untuk HTTP/HTTPS, SSH, SMTP, transfer berkas, dan transaksi basis data.
   - **UDP (*Connectionless*):** Tanpa jabat tangan dan tanpa pengiriman ulang otomatis, overhead header hanya 8 byte (vs 20 byte TCP), sehingga latensi rendah. Cocok untuk **DNS query (`53/UDP`)**, **DHCP (`67/68 UDP`)**, **SNMP (`161/162 UDP`)**, NTP (`123/UDP`), VoIP, dan streaming real-time.
   - **TCP Congestion Control (`RFC 5681`):**
     - **Fast Retransmit + Fast Recovery:** Jika pengirim menerima **3 Duplicate ACK** berturut-turut untuk nomor urut yang sama sebelum timer *Retransmission Timeout (RTO)* habis, pengirim langsung mengirim ulang segmen yang hilang dan memangkas `ssthresh` serta `cwnd` menjadi **separuhnya** (`cwnd / 2`), bukan menjatuhkannya ke `1 MSS`.
     - **Slow Start (`RTO Timeout`):** Jika timer RTO benar-benar kedaluwarsa (atau pada TCP Tahoe lama), `cwnd` dijatuhkan kembali ke `1 MSS` lalu naik eksponensial hingga `ssthresh`.
     - **TCP Zero Window:** Masalah *flow control* (bukan packet loss) ketika buffer aplikasi penerima penuh sehingga penerima mengiklankan `rwnd = 0`.
   - **Bandwidth-Delay Product (BDP) & TCP Window Scaling (`RFC 7323`):** Ukuran window standar di header TCP 16-bit dibatasi maksimal `65.535 byte` (`64 KB`). Pada tautan berkecepatan tinggi berlatensi menengah-tinggi (*Long Fat Network*, mis. 1 Gbps dengan RTT 40 ms), satu aliran TCP tanpa **TCP Window Scaling** akan mentok jauh di bawah kapasitas pipa karena pengirim wajib berhenti menunggu ACK setiap mengirim 64 KB.
3. **Protokol Aplikasi Kunci: DHCP (DORA), DNS, NAT, dan TLS 1.3 (`RFC 8446`):**
   - **DHCP (`RFC 2131`, UDP 67 server / 68 klien):** Proses empat tahap **DORA**: `Discover` (broadcast klien) → `Offer` (tawaran IP dari server) → `Request` (konfirmasi pilihan klien) → `Acknowledge` (pengesahan lease).
   - **DNS (`RFC 1035`) & DNSSEC (`RFC 4035`):** Tipe record wajib: `A` (nama → IPv4), `AAAA` (nama → IPv6), `MX` (server penerima email), `CNAME` (alias ke domain lain), `NS` (nameserver otoritatif), `PTR` (reverse IP → nama), `TXT` (SPF/DKIM/verifikasi). Pesan galat peramban `DNS_PROBE_FINISHED_NXDOMAIN` menandakan nama domain tidak ditemukan/gagal di-resolve oleh DNS. **DNSSEC** menambahkan integritas kriptografis melalui `RRSIG`, `DNSKEY`, dan `DS` di parent zone.
   - **NAT / PAT vs DNS:** NAT menerjemahkan IP privat (`RFC 1918`) menjadi IP publik (atau sebaliknya) di router/firewall; DNS menerjemahkan nama domain menjadi alamat IP.
   - **TLS 1.3 (`RFC 8446`):** Memangkas handshake penuh menjadi **1-RTT** (lebih cepat dari TLS 1.2 yang butuh 2-RTT) serta menghapus cipher lemah (SHA-1, RC4, RSA key transport statis). Fitur opsional **0-RTT (Early Data)** mengizinkan pengiriman data HTTP langsung di paket pertama memakai tiket PSK sebelumnya, tetapi **tidak memiliki perlindungan anti-replay** (`RFC 8446 Section 8`). Oleh karena itu, **0-RTT hanya aman untuk permintaan idempoten (`GET/HEAD`) dan dilarang keras pada endpoint transaksi seperti `POST /api/kuesioner/submit`** karena penyerang dapat menangkap dan mengirim ulang payload `POST` tersebut berkali-kali.

---

### 2. Pengalamatan IPv4, CIDR, VLSM & Route Summarization

- **Blok IP Private (`RFC 1918`):** `10.0.0.0/8` (Kelas A), `172.16.0.0/12` (`172.16.0.0` s.d. `172.31.255.255`, Kelas B), dan `192.168.0.0/16` (Kelas C). Alamat ini tidak dirutekan langsung di internet publik tanpa NAT.
- **Rumus Cepat Subnetting:** Jika panjang prefix adalah `/p`, maka jumlah bit host adalah `h = 32 - p`.
  - Total alamat dalam satu blok = `2^h`.
  - Jumlah host valid yang dapat dipasang ke perangkat = `2^h - 2` (dikurangi 1 Network ID dan 1 Broadcast ID; pengecualian khusus `/31` pada link P2P `RFC 3021`).
  - Ukuran blok (*block size*) pada oktet tempat prefix memotong = `256 - nilai_oktet_mask`.
- **Kaidah VLSM (Variable Length Subnet Mask, `RFC 1878`):**
  1. Urutkan seluruh kebutuhan segmen dari **jumlah host valid terbesar ke terkecil**.
  2. Untuk tiap segmen, cari bit `h` terkecil sehingga `2^h - 2 >= kebutuhan_host`. (Contoh jebakan CAT: `63 host` tidak muat di `/26` karena `2^6 - 2 = 62 < 63`, sehingga wajib naik ke `/25`!).
  3. Mulai subnet berikutnya tepat setelah alamat Broadcast subnet sebelumnya, selalu selaras (*aligned*) dengan kelipatan ukuran blok masing-masing.
- **Kaidah Route Summarization / Supernetting (`RFC 4632`):**
  - Meringkas beberapa prefix bertetangga tidak boleh sekadar menghitung jumlah `/24` (misal mengira 4 buah `/24` pasti jadi `/22`), melainkan harus mengubah oktet yang berubah menjadi **biner 8-bit**, mencari berapa banyak bit paling kiri yang **100% identik** di seluruh subnet, menetapkan bit sisanya menjadi `0` sebagai alamat jaringan dasar, dan memastikan alamat dasar merupakan **kelipatan eksak dari ukuran blok `2^n`**.

---

### 3. Switching Layer 2 & Hardening Jaringan LAN

#### A. Spanning Tree Protocol (`IEEE 802.1D`) vs RSTP (`IEEE 802.1w`)
Dua switch yang terhubung membentuk jalur melingkar (*loop*) tanpa kendali L2 akan langsung melumpuhkan jaringan lewat **Broadcast Storm** (karena frame Ethernet tidak punya field TTL seperti IP) dan ketidakstabilan tabel MAC.
- **Mekanisme Pemilihan Root Bridge (STP & RSTP):**
  1. Seluruh switch bertukar frame **BPDU** berisi **Bridge ID (BID)** sepanjang 8 byte = `Bridge Priority (2 byte, termasuk Extended System ID VLAN)` + `MAC Address (6 byte)`.
  2. Switch dengan **Bridge ID terkecil** menang sebagai **Root Bridge** (nilai priority *lebih rendah* menang, misal `4096` mengalahkan default `32768`; jika seri, **MAC Address terkecil** yang menang).
  3. **Kondisi Port:** Seluruh port aktif milik Root Bridge berperan sebagai **Designated Port** dalam status **Forwarding** (Root Bridge tidak pernah memblokir port-nya sendiri). Switch non-root memilih tepat satu **Root Port** dengan path cost terkecil menuju Root Bridge, lalu memblokir sisi redundan berbiaya lebih tinggi agar bebas loop.
- **Mengapa RSTP (`802.1w`) Menggantikan STP (`802.1D`):**
  - STP klasik menunggu timer pasif `Max Age` (`20 detik`) + `Listening` (`15 detik`) + `Learning` (`15 detik`), menyebabkan putus koneksi **30–50 detik** saat failover uplink.
  - **RSTP** memangkas konvergensi menjadi **< 2 detik (sub-detik)** melalui dua inovasi: (1) negosiasi sinkron aktif **Proposal–Agreement** pada tautan *point-to-point* antarswitch tanpa menunggu timer pasif, dan (2) peran port cadangan yang sudah dihitung sebelumnya (**Alternate Port** sebagai cadangan cepat Root Port, dan **Backup Port** sebagai cadangan Designated Port), sementara status Blocking/Listening/Disabled disatukan menjadi **Discarding**.

#### B. VLAN (`IEEE 802.1Q`), Native VLAN Mismatch & VLAN Hopping
- **VLAN** memisahkan satu switch fisik menjadi beberapa **broadcast domain** logis terisolasi. Pada kabel **trunk 802.1Q**, switch menyisipkan tag header 4 byte berisi **VLAN ID (VID)** pada frame yang melintas.
- **Bahaya Native VLAN Mismatch:** Dalam standar `802.1Q`, frame milik **Native VLAN** dikirim melewati trunk **tanpa tag (*untagged*)** (default pada banyak vendor adalah VLAN 1). Jika Switch Core memakai Native VLAN `99` sedangkan Switch Lantai 2 masih memakai default VLAN `1`, maka frame *untagged* dari VLAN `99` di Core akan diterima dan dimasukkan ke broadcast domain VLAN `1` oleh switch tetangga! Akibatnya terjadi **kebocoran trafik antar-VLAN** dan terbukanya serangan **VLAN Hopping (Double Tagging)** apabila penyerang berada pada Native VLAN default.
- **Praktik Terbaik:** Native VLAN di kedua ujung trunk wajib identik, dipindahkan dari VLAN `1` ke VLAN khusus tak terpakai, dan daftar `allowed vlan` di trunk dibatasi seperlunya.

#### C. Hardening Switch Akses L2 & Link Aggregation (`LACP 802.3ad`)
- **DHCP Snooping + Dynamic ARP Inspection (DAI):**
  - *Masalah:* Pegawai/tamu mencolokkan router Wi-Fi pribadi (*rogue DHCP server*) ke port dinding atau melancarkan **ARP Spoofing / Poisoning** (mengirim balasan ARP palsu untuk membelokkan trafik gateway ke mesin penyerang).
  - *Solusi Duet L2:* **DHCP Snooping** membagi port menjadi *trusted* (hanya uplink/port server DHCP resmi) dan *untrusted* (semua port klien), membuang pesan `DHCP Offer/ACK` dari port *untrusted*, sekaligus mencatat pasangan sah (`MAC – IP – VLAN – Port`) ke **DHCP Snooping Binding Table**. Selanjutnya, **DAI** memeriksa setiap paket ARP di port *untrusted* terhadap tabel binding tersebut sehingga ARP palsu langsung dibuang.
  - *Jangan tertukar:* `PortFast` + `BPDU Guard` dipasang di port akses pengguna (bukan port trunk!) untuk mempercepat link naik dan mematikan port jika ada switch ilegal mengirim BPDU; `Port Security` membatasi jumlah alamat MAC per port tetapi tidak memvalidasi isi pesan DHCP atau ARP; `IGMP Snooping` mengatur multicast; `Storm Control` membatasi laju banjir broadcast/multicast/unknown-unicast.
- **LACP (`IEEE 802.3ad / 802.1AX`):** Menggabungkan beberapa kabel fisik menjadi satu tautan logis (*Port-Channel* aktif-aktif; di mata STP dianggap satu antarmuka tunggal). Switch mendistribusikan frame menggunakan **per-flow hashing** (berdasar kombinasi Src/Dst MAC, IP, atau Port L4) agar paket dalam satu sesi TCP tidak sampai di luar urutan (*out-of-order*). **Konsekuensi penting:** Pada `2 × 1 Gbps` LACP, **satu aliran TCP tunggal tetap mentok di 1 Gbps** (satu kabel fisik), sedangkan agregat 2 Gbps baru dinikmati saat banyak aliran paralel berjalan bersamaan.

---

### 4. Routing Layer 3, Protokol Dinamis & IPv4 Fragmentation

1. **OSPF (`RFC 2328`) — Reference Bandwidth & DR/BDR Election:**
   - OSPF menghitung biaya tautan dengan rumus `Cost = Reference Bandwidth / Interface Bandwidth` (nilai minimum `1`, dibulatkan ke integer). Karena nilai default `reference-bandwidth` bawaan lama adalah `100 Mbps` (`10^8 bps`), tautan `100 Mbps` bernilai `100/100 = 1` dan tautan `1 Gbps` (`100/1000 = 0,1`) ikut dibulatkan ke `1`! Akibatnya OSPF menganggap jalur 100 Mbps dan 1 Gbps berbiaya setara lalu melakukan ECMP keliru. Perbaikan wajib pada jaringan modern: naikkan `auto-cost reference-bandwidth` secara konsisten di semua router menjadi minimal **`10000` (10 Gbps)** atau **`100000` (100 Gbps)**.
   - **DR/BDR Election:** Pada segmen Ethernet multi-access, pemilihan *Designated Router (DR)* dan *Backup Designated Router (BDR)* bersifat **non-preemptive**. Jika DR (mis. prioritas 200) mati, BDR (prioritas 100) otomatis naik menjadi DR dan DROTHER berprioritas tertinggi berikutnya (mis. prioritas 1) naik menjadi BDR. Ketika router lama hidup kembali, ia tetap menjadi DROTHER selama DR aktif masih hidup. Router berprioritas **`0`** tidak pernah boleh dipilih menjadi DR maupun BDR (*ineligible*).
2. **BGP (`RFC 4271`) — Multihoming Outbound vs Inbound Control:**
   - BGP adalah *Path-Vector* (EGP) yang mengatur rute antar-Autonomous System (AS). Untuk **mengendalikan jalur keluar (*outbound*)** seluruh router internal di dalam AS kita (misal memprioritaskan keluar lewat ISP-A dibanding ISP-B), naikkan atribut **`Local Preference`** (default 100; **nilai tertinggi menang**, disebar ke seluruh router iBGP dalam satu AS tetapi tidak keluar AS).
   - Sebaliknya, untuk memengaruhi **jalur masuk (*inbound*)** dari luar AS, gunakan **`AS-Path Prepending`** (memperpanjang daftar AS pada jalur cadangan karena AS-Path **terpendek** yang menang) atau **`MED` (Multi-Exit Discriminator)** (nilai **terkecil** menang di antara tautan menuju AS tetangga yang sama).
3. **Longest-Prefix Match (LPM, `RFC 1812`) vs Administrative Distance (AD) & Metric:**
   - **Administrative Distance** (`Connected 0 < Static 1 < eBGP 20 < OSPF 110 < RIP 120 < iBGP 200`) **hanya** digunakan router saat memilih protokol sumber terbaik untuk *prefix yang persis sama* ketika dimasukkan ke RIB.
   - Saat router benar-benar meneruskan paket (*packet forwarding*), aturan mutlaknya adalah **Longest-Prefix Match (LPM)**: entri routing yang cocok dengan alamat tujuan dan memiliki **subnet mask terpanjang** selalu menang, tanpa peduli AD maupun Metric! Misalnya `/20` dari RIP (AD 120) akan mengalahkan `/19` dari BGP (AD 20) maupun `0.0.0.0/0` Static (AD 1) selama IP tujuan tercakup dalam `/20`.
4. **IPv4 Fragmentation (`RFC 791`):**
   - Jika router harus memecah paket IPv4 ber-flag `DF = 0` karena ukuran paket melebihi MTU link keluar, tiap fragmen membawa header IPv4 (standar `20 byte`) dan **panjang payload setiap fragmen kecuali fragmen terakhir wajib habis dibagi 8 byte** (karena field `Fragment Offset` di header IPv4 hanya memiliki 13 bit yang mengukur posisi awal data dalam kelipatan **8 byte**).
   - Fragmen non-terakhir memiliki flag **More Fragments (`MF`) = 1**, sedangkan fragmen terakhir memiliki **`MF = 0`**. Jika `DF = 1` dan paket terlalu besar, router membuang paket dan mengirim pesan `ICMP Fragmentation Needed` (dasar kerja *Path MTU Discovery*).

---

### 5. Pengalamatan IPv6 Modern, Modified EUI-64, NDP & SLAAC

- **Format & Aturan Kompresi Kanonik (`RFC 5952`):**
  1. Alamat IPv6 sepanjang **128-bit** ditulis sebagai 8 kelompok heksadesimal 16-bit (`hextet`) dipisahkan titik dua.
  2. Wajib memakai **huruf kecil** (`a`–`f`).
  3. Hapus seluruh **nol di depan (*leading zero*)** pada tiap kelompok (mis. `0db8` → `db8`, `0a00` → `a00`, `0000` → `0`). **Dilarang** menghapus nol di belakang (`0a00` tidak boleh menjadi `a`).
  4. Gunakan simbol **`::`** **paling banyak satu kali** untuk memadatkan deretan blok `0` terpanjang. Jika terdapat dua deretan blok `0` yang sama panjangnya, `RFC 5952` mewajibkan mengompresi **deretan paling kiri**. Jangan mengompresi satu blok `0` tunggal dengan `::`.
- **Jenis Alamat Kunci IPv6:**
  - `fe80::/10` — **Link-Local Address**: otomatis terbentuk di setiap antarmuka aktif, hanya berlaku dalam satu segmen link lokal, tidak pernah dirutekan ke luar router.
  - `fc00::/7` (umumnya `fd00::/8`) — **Unique Local Address (ULA)**: ruang alamat privat internal setara RFC 1918, tidak dirutekan di internet publik.
  - `2001:db8::/32` — **Documentation Prefix (`RFC 3849`)**: khusus untuk contoh buku/log/dokumentasi, bukan IP produksi publik.
  - `2000::/3` — **Global Unicast Address (GUA)**: IP publik yang dapat dirutekan di internet.
  - `ff00::/8` — **Multicast**: menggantikan peran broadcast (IPv6 **tidak memiliki alamat broadcast**!).
- **Modified EUI-64 (`RFC 4291 Appendix A`):** Mengonversi MAC Address 48-bit menjadi Interface ID 64-bit secara deterministik:
  1. Belah MAC menjadi dua blok 24-bit dan sisipkan **`FF:FE`** di tengah.
  2. **Balik bit ke-7** (*Universal/Local bit*, yaitu bit bernilai `2` pada byte pertama) dengan operasi **XOR `0x02`**.
  3. Gabungkan dengan prefix `fe80::/64` (atau prefix `/64` dari RA) dan tulis sesuai `RFC 5952`.
- **NDP (`RFC 4861`) & SLAAC (`RFC 4862`):**
  - **Neighbor Discovery Protocol (NDP)** berbasis pesan **ICMPv6** menggantikan ARP IPv4 dan melaksanakan **Duplicate Address Detection (DAD)** memakai alamat *solicited-node multicast* (`ff02::1:ffxx:xxxx`).
  - Konfigurasi flag pada pesan **Router Advertisement (RA)** menentukan cara klien memperoleh IPv6 & parameter jaringan:
    - **`M = 0, O = 0` (SLAAC Murni):** Klien membentuk IPv6 sendiri dari prefix `/64` RA; info DNS hanya ada jika RA menyertakan opsi RDNSS.
    - **`M = 0, O = 1` (SLAAC + Stateless DHCPv6):** Klien membentuk IPv6 sendiri lewat SLAAC, tetapi menghubungi server DHCPv6 **khusus** untuk mengambil opsi lain seperti alamat DNS server & search domain.
    - **`M = 1, O = 0` atau `O = 1` (Stateful DHCPv6):** Klien mengambil IPv6 maupun konfigurasi lain langsung dari server DHCPv6.

---

### 6. Keamanan Jaringan Berlapis, SD-WAN, ZTNA, VRRP & BGP Anycast

1. **Firewall Perimeter, IDS/IPS, NGFW vs WAF & DMZ:**
   - **Stateless Packet Filter:** Hanya mengecek header L3/L4 statis per paket tanpa melacak status sesi.
   - **Stateful Firewall:** Menyimpan tabel state sesi TCP/UDP sehingga otomatis mengizinkan paket balasan dari koneksi sah yang dimulai dari dalam.
   - **IDS vs IPS:** **IDS** bersifat *pasif* (memantau salinan trafik/SPAN dan mengirim alert); **IPS** berada *inline* dan aktif memutus/memblokir paket berbahaya.
   - **NGFW vs WAF (`NIST SP 800-41 Rev. 1`):** **NGFW** menambahkan kesadaran aplikasi (*App-ID*) dan IPS jaringan umum, tetapi tetap buta terhadap isi payload HTTP/JSON terenkripsi di dalam TLS apabila beroperasi dalam mode *passthrough*. Untuk menangkal serangan aplikasi web seperti **SQL Injection** atau **XSS** di balik HTTPS, wajib menempatkan **WAF (Web Application Firewall)** setelah atau bersama **TLS Termination** pada reverse proxy/load balancer di zona **DMZ** (terpisah dari segmen LAN internal dan basis data).
2. **SDN, SD-WAN (`MEF 70`) vs MPLS Tradisional:**
   - **SDN** memisahkan *Control Plane* (terpusat & terprogram) dari *Data Plane* (forwarding perangkat).
   - **SD-WAN** membawa konsep SDN ke jaringan WAN ratusan kantor cabang: bersifat *transport-agnostic* (menggabungkan MPLS, fiber broadband, dan LTE dalam mode aktif-aktif), dilengkapi **Zero-Touch Provisioning (ZTP)**, **Application-Aware Dynamic Path Selection** (memindahkan trafik kritis secara real-time berdasarkan pengukuran *latency, jitter,* dan *packet loss*), mendukung **Direct/Local Internet Breakout** langsung ke cloud (menghindari *backhaul* lambat ke kantor pusat), serta otomatis mengamankan jalur publik dengan overlay terenkripsi **IPsec**.
3. **Zero Trust Network Access (`NIST SP 800-207`) vs VPN Konvensional:**
   - Berbeda dari VPN remote konvensional yang memberi rute Layer 3 penuh ke subnet internal setelah login MFA, ZTNA meniadakan kepercayaan implisit berbasis lokasi jaringan dan memisahkan dua bidang tegas:
     - **Control Plane (`Policy Engine` + `Policy Administrator`):** Memverifikasi identitas, postur keamanan perangkat (*patch, enkripsi disk, EDR*), dan konteks risiko secara kontinu per sesi sebelum menerbitkan token akses.
     - **Data Plane (`Policy Enforcement Point / PEP`):** Menegakkan kebijakan dengan hanya membuka kanal terenkripsi terisolasi (**per-aplikasi spesifik**, bukan per-subnet), lalu memutus sesi seketika jika postur perangkat menurun.
4. **VRRP v3 (`RFC 5798`) & Pencegahan Blackhole dengan Object Tracking:**
   - Protokol FHRP (seperti VRRP) membuat dua router berbagi satu Virtual IP gateway LAN (R-Utama prioritas 150 sebagai Master, R-Cadangan prioritas 100 sebagai Backup; VRRP bersifat **preemptive** secara default).
   - **Jebakan Blackhole:** Jika kabel **uplink WAN** di R-Utama putus tetapi port LAN-nya tetap menyala, R-Utama tetap mengirim *VRRP Advertisement* ke LAN sehingga R-Cadangan tidak mengambil alih, dan seluruh trafik pegawai masuk ke R-Utama lalu terbuang (**blackhole**). Solusi wajib: konfigurasi **Object Tracking / IP SLA** pada uplink WAN untuk otomatis menurunkan prioritas VRRP R-Utama (mis. dari 150 dikurangi 60 menjadi 90 `< 100`) agar R-Cadangan segera mengambil alih peran Master.
5. **BGP Anycast (`RFC 4786`) untuk Layanan Publik & DNS:**
   - Pada arsitektur **Anycast**, beberapa node *Point of Presence (PoP)* yang tersebar secara geografis mengonfigurasikan alamat IP yang sama dan **mengiklankan blok prefix IP yang identik via BGP**. Routing internet otomatis mengarahkan tiap pengguna ke **satu PoP terdekat secara topologis** (*one-to-nearest*), memangkas latensi sekaligus memecah dan menyerap serangan DDoS di lokasi terdekat sumber serangan. Sangat ideal untuk layanan *stateless* singkat seperti **DNS (`53/UDP`)**.
MD,
            'key_points' => [
                'PDU berurutan: Data (L7-L5) -> Segment (L4 TCP) -> Packet (L3 IP) -> Frame (L2 MAC/VLAN) -> Bit (L1)',
                'STP/RSTP: Root Bridge dipilih dari Bridge ID terkecil (Priority terendah dulu, lalu MAC terendah); semua port Root Bridge = Designated Forwarding',
                'RSTP (802.1w) konvergen < 2 detik lewat negosiasi Proposal-Agreement + Alternate/Backup Port (menggantikan tunggu pasif 30-50 detik STP 802.1D)',
                'Native VLAN 802.1Q dikirim untagged: mismatch Native VLAN di trunk membocorkan trafik lintas VLAN & memicu VLAN Hopping',
                'Hardening L2: DHCP Snooping (trusted vs untrusted) + Dynamic ARP Inspection (DAI) mencegah Rogue DHCP & ARP Spoofing',
                'LACP (802.3ad) memakai per-flow hashing: total agregat naik untuk banyak koneksi, tapi satu aliran TCP mentok di kecepatan 1 link fisik',
                'OSPF default reference-bandwidth 100 Mbps (10^8) menyamakan cost 100M dan 1G (=1) -> wajib naikkan ke >= 10000; pemilihan DR/BDR bersifat non-preemptive',
                'Routing forwarding mutlak mengikuti Longest-Prefix Match (LPM), yang selalu mengalahkan Administrative Distance & Metric antar-prefix berbeda',
                'BGP outbound di dalam AS dikendalikan menaikkan Local Preference (tertinggi menang); inbound dari AS lain lewat AS-Path Prepending atau MED (terkecil menang)',
                'IPv6 Modified EUI-64 = sisip FFFE di tengah MAC + balik bit ke-7 (XOR 0x02 byte ke-1); RA M=0, O=1 = SLAAC + Stateless DHCPv6',
            ],
        ],
        [
            'slug' => 'data-center-server-virtualisasi-cloud',
            'title' => 'Data Center (Tier, PUE & Cooling), Storage RAID, Virtualisasi/Kubernetes, Linux & Cloud SPBE',
            'summary_md' => <<<'MD'
Membahas infrastruktur fisik dan cloud modern secara menyeluruh: klasifikasi **Data Center Uptime Tier I–IV**, efisiensi **PUE** & pendinginan **Hot/Cold Aisle Containment**, arsitektur **NAS vs SAN (iSCSI MTU 9000 + MPIO) vs Object S3**, perhitungan kapasitas & **Write Penalty RAID 0/1/5/6/10**, **HCI vs Three-Tier**, **Hypervisor Type 1 vs Container vs Kubernetes Workloads & Probes**, **Load Balancer L4 vs L7**, **Immutable IaC**, administrasi **Linux (`chmod`, `cgroups v2`, `df -i`, `ss`)**, **Observability (OpenTelemetry Tracing)**, hingga arsitektur **Cloud NIST SP 800-145** & **Infrastruktur SPBE (PDN, JIP, SPLP, PerBSSN 4/2021, Raft Quorum & DRP)**.
MD,
            'detail_md' => <<<'MD'
### 1. Standar Data Center (Uptime Tier I–IV), Kelistrikan & Thermal Efficiency

#### A. Uptime Institute Tier Classification & Reliabilitas
| Tier | Nama Klasifikasi | Jalur Daya & Pendingin | Kemampuan Pemeliharaan | Ketersediaan (SLA) | Perkiraan Downtime/Thn |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Tier I** | *Basic Capacity* | Jalur tunggal, tanpa redundansi | Harus mematikan sistem saat perbaikan terencana | `99,671%` | ~`28,8 jam` |
| **Tier II** | *Redundant Capacity Components* | Jalur distribusi tunggal + komponen redundan (`N+1`) | Tetap perlu downtime saat pemeliharaan jalur distribusi | `99,741%` | ~`22,7 jam` |
| **Tier III** | ***Concurrently Maintainable*** | Jalur ganda aktif–pasif (`N+1`) | Pemeliharaan/penggantian setiap komponen & jalur **tanpa downtime** | **`99,982%`** | ~`1,6 jam` |
| **Tier IV** | ***Fault Tolerant*** | Jalur ganda aktif–aktif terisolasi fisik (`2N` / `2N+1`) | Tahan **kegagalan tunggal tak terduga** di jalur mana pun tanpa henti | **`99,995%`** | ~`26,3 menit` |

- **Kelistrikan Rak Server:** **UPS (Uninterruptible Power Supply)** menjaga suplai daya bersih tanpa jeda mili-detik lewat baterai saat listrik PLN padam sebelum generator (genset) mengambil alih via *Automatic Transfer Switch (ATS)*; **PDU (Power Distribution Unit)** mendistribusikan dan memantau arus daya ke tiap server di dalam rak (idealnya jalur ganda A+B pada server dual-PSU).
- **Perhitungan Availability Seri vs Paralel:**
  - Komponen **seri** (termasuk perangkat tunggal tanpa cadangan = *Single Point of Failure / SPOF*): `A_seri = A₁ × A₂ × ... × Aₙ`.
  - Komponen **paralel aktif-aktif** (sistem tetap jalan selama minimal 1 unit hidup): `A_paralel = 1 - (1 - A₁) × (1 - A₂) × ... × (1 - Aₙ)`.
  - Total downtime tahunan (basis 365 hari = `525.600 menit`): `(1 - A_total) × 525.600 menit`.

#### B. Pendinginan Data Center & Efisiensi PUE (`ISO/IEC 30134-2` & `ASHRAE TC 9.9`)
- **Hot Aisle / Cold Aisle Containment:** Rak server disusun saling berhadapan muka-ke-muka (*Cold Aisle* tempat udara dingin masuk dari depan server) dan belakang-ke-belakang (*Hot Aisle* tempat udara panas dibuang dari belakang server), lalu ditutup (*containment*) dengan panel/pintu agar udara panas buangan tidak bercampur kembali dengan udara dingin suplai CRAC (*recirculation / bypass*).
- **Power Usage Effectiveness (PUE):**
  - Rumus: **`PUE = Total Facility Power / IT Equipment Power`** (nilai ideal teoretis = `1,0`; praktik efisien modern `1,2`–`1,5`).
  - Artinya pada `PUE = 1,4`, setiap `1,0 kW` beban komputasi TI membutuhkan `0,4 kW` tambahan untuk chiller/CRAC, rugi-rugi UPS/PDU, dan pencahayaan (`Total = 1,4 kW`).
  - **Konversi Beban Panas (Thermal Load):** Seluruh daya listrik yang masuk ke peralatan TI dilepaskan menjadi panas di ruang server dengan faktor **`1 kW = 3.412 BTU/jam`**. Pastikan mengalikan `3.412` dengan **`IT Load`** (bukan `Total Facility Power`!).

---

### 2. Arsitektur Penyimpanan Enterprise, iSCSI SAN & RAID

#### A. NAS vs SAN vs Object Storage & Media Fisik
- **NAS (*Network Attached Storage* — SMB/CIFS, NFSv3/v4):** Penyimpanan berbasis **file (*file-level*)** yang mengelola sistem berkas terpusat lengkap dengan *file locking* dan hak akses POSIX/ACL. Ideal untuk folder kerja bersama lintas ratusan klien Windows dan Linux.
- **SAN (*Storage Area Network* — Fibre Channel, iSCSI):** Penyimpanan berbasis **blok (*block-level* / LUN)** dengan latensi sub-milidetik untuk sistem operasi server (server memformat sendiri filesystem-nya di atas LUN). Wajib untuk **basis data transaksional ber-IOPS tinggi (PostgreSQL/Oracle)** dan sebagai *shared storage* bagi **Live Migration VM** (vMotion / KVM live migration) tanpa downtime. Memasang satu LUN block SAN secara bersamaan ke ratusan klien biasa tanpa *clustered filesystem* (seperti GFS2/OCFS2) akan merusak metadata disk!
- **Object Storage (`S3`-compatible):** Menyimpan data tidak terstruktur sebagai objek datar lengkap dengan ID unik dan metadata melalui **HTTP/HTTPS REST API**, tanpa batas hierarki direktori POSIX. Ideal untuk puluhan juta citra satelit, PDF survei berskala petabyte, dan arsip backup.
- **SSD NVMe (PCIe) vs HDD Mekanis (SAS/SATA):** SSD NVMe terhubung langsung ke jalur PCIe tanpa antrean SATA/SAS tradisional, menghasilkan puluhan–ratusan ribu IOPS dengan latensi mikrodetik sehingga jauh lebih unggul untuk beban OLTP/index basis data dibanding HDD mekanis.

#### B. Praktik Terbaik Implementasi iSCSI SAN (`RFC 7143`)
Saat instansi membangun SAN berkinerja tinggi di atas infrastruktur Ethernet tanpa membeli switch/HBA Fibre Channel khusus (ingat: perangkat Ethernet dan port Fibre Channel murni **tidak kompatibel** tanpa gateway khusus), desain produksi iSCSI yang wajib diterapkan adalah:
1. **Isolasi Jaringan:** VLAN atau switch Ethernet terdedikasi minimal **10 Gbps** (terpisah total dari jaringan pengguna/kantor).
2. **Jumbo Frames (`MTU 9000`):** Diaktifkan *end-to-end* pada NIC server, port switch, dan controller storage untuk menekan overhead pemrosesan paket TCP/IP saat memindahkan blok data besar.
3. **MPIO (*Multipath I/O*) pada Dua NIC & Dua Subnet Terpisah:** Menyediakan failover aktif serta load balancing per-permintaan I/O (lebih unggul dari LACP karena LACP membatasi satu sesi TCP iSCSI ke satu kabel fisik saja), ditambah autentikasi mutual **CHAP**.

#### C. Perhitungan Kapasitas & Write Penalty RAID (`0 / 1 / 5 / 6 / 10`)
Setiap operasi penulisan pada RAID paritas memicu siklus baca–hitung paritas–tulis ulang yang disebut **Write Penalty (WP)**:
- **RAID 0 (min. 2 disk):** Kapasitas `N × C`, tahan `0` disk, `WP = 1`.
- **RAID 1 (min. 2 disk):** Kapasitas `(N/2) × C`, tahan `1` disk, **`WP = 2`** (tulis ke 2 cermin).
- **RAID 5 (min. 3 disk):** Kapasitas `(N - 1) × C`, tahan `1` disk, **`WP = 4`** (Read Data lama + Read Parity lama + Write Data baru + Write Parity baru).
- **RAID 6 (min. 4 disk):** Kapasitas `(N - 2) × C`, tahan **`2` disk sekaligus**, **`WP = 6`** (2 baca + 2 tulis blok data & dua paritas P+Q).
- **RAID 10 / 1+0 (min. 4 disk genap):** Kapasitas `(N/2) × C`, tahan minimal `1` disk per pasangan mirror, **`WP = 2`**.

**Rumus Wajib Ukuran Array & Bottleneck IOPS:**
`Backend_Disk_IOPS = Read_IOPS_OS + (Write_IOPS_OS × Write_Penalty)`
Jika `Backend_Disk_IOPS > (Jumlah_Disk × Max_IOPS_Per_Disk)`, storage mengalami saturasi/bottleneck!

---

### 3. Virtualisasi, HCI, Container, Kubernetes & Rilis Modern

1. **Hypervisor Type 1 vs Type 2 & HCI vs Three-Tier:**
   - **Type 1 (*Bare-metal*):** KVM, VMware ESXi, Microsoft Hyper-V, Proxmox VE — berjalan langsung di atas perangkat keras fisik. **Type 2 (*Hosted*):** VirtualBox, VMware Workstation — berjalan di atas OS host desktop.
   - **HCI (*Hyperconverged Infrastructure*, mis. Proxmox Ceph / vSAN / Nutanix) vs Three-Tier Tradisional:** HCI menyatukan komputasi, hypervisor, dan disk lokal tiap server menjadi pool **Software-Defined Storage (SDS)** terdistribusi lewat Ethernet (replikasi data antar-node menjaga ketersediaan bila satu node mati), sangat ringkas dan mudah diskalakan linier mulai 3 node. Sebaliknya, **Three-Tier** (Compute – FC Switch – SAN Array) lebih kompleks dan mahal di awal, tetapi unggul jika organisasi perlu menskalakan kapasitas disk secara independen tanpa menambah node/lisensi CPU.
2. **Keamanan Isolasi Container vs VM (`NIST SP 800-190`):**
   - **Container (Docker/containerd)** membungkus proses di *user space* memakai *Linux Namespaces* dan pembatasan kuota *cgroups* (CPU, RAM, I/O), tetapi **berbagi satu kernel host Linux yang sama**. Jika kode peneliti eksternal yang tidak tepercaya berhasil mengeksploitasi kerentanan kernel (*container escape*), seluruh container lain di host itu terancam! Beban kerja *multi-tenant* berisiko wajib dipisah memakai **Hypervisor Type 1 (VM penuh)** atau **MicroVM** (mis. Firecracker/Kata Containers) agar setiap penyewa memiliki kernel terisolasi.
3. **Orkestrasi Kubernetes (Pod, Service, Ingress, Controllers & Probes):**
   - **Pod** adalah unit komputasi terkecil di K8s; **Service Discovery** menyediakan IP stabil & DNS internal (ClusterIP); **Ingress Controller** memetakan trafik HTTP/HTTPS L7 dari luar ke Service internal.
   - **Memilih Workload Controller:**
     - **`Deployment`:** Untuk aplikasi *stateless* (REST API gateway, frontend web) dengan *rolling update* & autoscaling horizontal mulus.
     - **`StatefulSet`:** Untuk aplikasi *stateful* (klaster basis data terdistribusi, broker pesan) yang membutuhkan identitas jaringan persisten terurut (`db-0`, `db-1`, `db-2`), startup/shutdown berurutan, dan keterikatan `PersistentVolumeClaim (PVC)` unik per replika.
     - **`DaemonSet`:** Memastikan tepat **1 pod berjalan pada setiap worker node** (standar untuk agen pengumpul log seperti Fluent Bit atau node monitoring agent).
     - **`Job / CronJob`:** Tugas batch yang berjalan hingga selesai lalu berhenti (atau terjadwal berkala).
   - **Tiga Jenis Health Probe:**
     - **`Startup Probe`:** Melindungi aplikasi lambat booting (mis. Java/AI memuat model 45 detik); selama Startup Probe berjalan, Liveness & Readiness ditahan. Tanpa Startup Probe, memasang Liveness Probe dengan `initialDelaySeconds: 10` langsung membunuh dan me-restart pod berulang-ulang ke status **`CrashLoopBackOff`**.
     - **`Readiness Probe`:** Mengatur apakah pod boleh menerima trafik Service; jika gagal, IP pod dicabut sementara dari daftar endpoint Service **tanpa me-restart kontainer**.
     - **`Liveness Probe`:** Mendeteksi kondisi *deadlock* aplikasi yang hidup tetapi macet; jika gagal berulang, kubelet **me-restart kontainer**.
4. **Load Balancing L4 vs L7, Progressive Delivery & Immutable IaC:**
   - **Load Balancer L4 (IPVS / DSR)** hanya melihat IP & Port TCP/UDP tanpa mendekripsi TLS, sehingga tidak dapat membaca URL Path atau Cookie HTTP. Untuk mengarahkan `/api/statistik/*` ke analitik vs `/assets/*` ke statis atau menyisipkan *session cookie*, wajib menggunakan **Load Balancer Layer 7** (NGINX, HAProxy, Envoy) disertai **TLS Termination**.
   - **Strategi Rilis:** **`Canary`** memindahkan sebagian kecil trafik nyata bertahap (`5% → 25% → 50% → 100%`) lewat *weighted traffic splitting* Ingress/Service Mesh; **`Blue-Green`** mengalihkan saklar `100%` instan antar dua lingkungan paralel (rollback instan); **`Rolling Update`** mengganti pod bergiliran tanpa *weighted traffic control*; **`Recreate`** mematikan seluruh versi lama dulu (*ada downtime*); **`Shadow Traffic`** menyalin trafik secara pasif ke backend baru tanpa mengembalikan respons ke pengguna.
   - **Immutable Infrastructure + IaC (Terraform/Ansible/Packer):** Melarang perubahan manual via SSH (*configuration drift / snowflake servers*). Setiap patch atau ubahan ditulis ke kode IaC, membangun *image* baru lewat CI/CD, lalu mengganti instance lama dengan instance dari *image* baru.

---

### 4. Administrasi Sistem Operasi Linux & Observability Modern

1. **Izin Berkas & Special Permission Bits (`chmod`):**
   - Izin dasar: `Read (4)`, `Write (2)`, `Execute (1)` untuk *Owner*, *Group*, dan *Others* (mis. `chmod 750 deploy.sh` → Owner `rwx`, Group `r-x`, Others `---`).
   - Digit oktal ke-4 paling depan (**Special Bits**): **`SetUID = 4`**, **`SetGID = 2`**, **`Sticky Bit = 1`**.
   - **Pada direktori kerja kolaborasi** (mis. `/srv/data_tim` milik `root:tim_analis` dengan `rwxrwx---`):
     - **`SetGID (2)`** memaksa seluruh berkas baru otomatis **mewarisi kepemilikan grup direktori** (`tim_analis`), bukan grup primer si pembuat file.
     - **`Sticky Bit (1)`** mencegah anggota grup saling menghapus atau mengganti nama berkas milik rekan lain (hanya pemilik berkas/direktori/root yang boleh menghapus).
     - Maka kombinasi keduanya menghasilkan **`chmod 3770 /srv/data_tim`** (`2 + 1 = 3`, tampilan atribut `drwxrws--T`).
2. **Memori, Swap, Load Average & systemd cgroups v2:**
   - **Swap Space:** Ruang disk cadangan ketika RAM fisik tertekan atau halaman memori jarang aktif perlu dipindahkan.
   - **Load Average:** Nilai rata-rata jumlah proses yang sedang berjalan (*running*) atau mengantre CPU/I/O tak terinterupsi (`D`). Jika server **2 core CPU** mencatat `Load Average = 8.50`, artinya antrean beban mencapai **> 4× kapasitas core** (server sangat terbebani / CPU-I/O bottleneck).
   - **cgroups v2 & systemd `oom-kill`:** `systemd` mengisolasi tiap layanan dalam cgroup terpisah. Jika `journalctl` mencatat `"Result: oom-kill"` dan `"status=9/KILL"` padahal `free -h` menunjukkan RAM host masih tersisa 12 GB, berarti layanan menabrak batas keras **`MemoryMax`** (misal `512M` dengan `MemorySwapMax=0`) di berkas unit `.service`. Setelah menaikkan `MemoryMax`, wajib menjalankan `systemctl daemon-reload` lalu `systemctl restart <nama-service>` (tidak perlu reboot server!).
3. **Sistem Berkas (`df -h` vs `df -i`) & Soket TCP (`ss -tan`):**
   - **Kehabisan Inode:** Setiap berkas/direktori pada `ext4`/`XFS` membutuhkan 1 inode metadata. Jika jutaan file kecil (seperti file sesi/cache/spool) menghabiskan 100% kuota inode, sistem memunculkan galat **`No space left on device`** meski `df -h` menunjukkan gigabyte masih kosong → periksa dengan **`df -i`** (atau `lsof +L1` untuk berkas terhapus yang masih ditahan proses).
   - **TCP State Machine via `ss -tan` (`RFC 9293`):**
     - **`CLOSE_WAIT`** menumpuk ribuan pada satu proses aplikasi = peer jauh sudah mengirim `FIN` (dan kernel lokal membalas `ACK`), tetapi **kode aplikasi lokal lalai memanggil `close()`** (*socket / file descriptor leak*).
     - **`TIME_WAIT`** = penutupan aktif normal yang menahan port sementara selama `2 × MSL` agar paket nyasar dari sesi lama tidak merusak koneksi baru.
     - **`SYN_RECV`** menumpuk = indikasi serangan **SYN Flood** (half-open connection).
     - **`SYN_SENT`** menumpuk = paket inisiasi koneksi keluar terblokir/dibuang jaringan atau firewall.
4. **Tiga Pilar Observability, SNMP & Strategi Backup:**
   - **Metrics** (Prometheus / SNMPv3 UDP `161` query & `162` trap + IPMI hardware): metrik numerik agregat deret waktu (CPU, RAM, RPS).
   - **Logs** (ELK / Grafana Loki): catatan peristiwa diskret per kejadian.
   - **Distributed Tracing** (OpenTelemetry + Jaeger/Tempo): menyisipkan **`Trace ID`** unik dari gateway hingga kueri SQL untuk memecah tiap tahapan menjadi **`Span`**. Saat metrik CPU/RAM di bawah 35% dan semua log Nginx berstatus `200 OK` namun pemuatan form butuh 8 detik, hanya **Distributed Tracing** yang dapat langsung menunjuk di span layanan/antrean/kueri mana waktu 8 detik habis.
   - **Backup:** *Full Backup* (salin semua data, restore paling cepat); *Incremental Backup* (hanya perubahan sejak backup terakhir apa pun, backup tercepat, restore butuh rantai lengkap); *Differential Backup* (perubahan sejak *Full Backup* terakhir).

---

### 5. Cloud Computing (NIST SP 800-145), SPBE Nasional & Database HA/DRP

1. **Cloud Computing (`NIST SP 800-145`):**
   - **5 Karakteristik Esensial:** *On-demand self-service*, *Broad network access*, *Resource pooling*, *Rapid elasticity*, dan *Measured service*.
   - **4 Model Deployment:** *Public Cloud*, *Private Cloud*, *Community Cloud*, dan **Hybrid Cloud** (misal menyimpan data mikro sensitif di pusat data internal/PDN sambil meledakkan komputasi sementara ke public cloud saat beban puncak sensus nasional).
   - **3 Model Layanan & Shared Responsibility:** **IaaS** (pelanggan bertanggung jawab atas *Guest OS/kernel patching*, firewall OS, aplikasi, IAM, data), **PaaS** (penyedia mengelola OS & mesin database, tetapi **pelanggan tetap bertanggung jawab penuh atas aturan firewall/whitelist IP seperti `0.0.0.0/0`, kredensial/IAM, dan data**), dan **SaaS** (pelanggan mengelola pengguna, konfigurasi, dan data).
2. **Arsitektur Infrastruktur SPBE Nasional (`Perpres 95/2018`, `Perpres 132/2022` & `PerBSSN 4/2021`):**
   - **Pusat Data Nasional (PDN) & Pusat Komputasi:** Instansi Pusat dan Pemda wajib menggunakan PDN serta mengoptimalkan pusat data eksisting/Pusat Komputasi, dan **dilarang membangun pusat data fisik baru tanpa persetujuan menteri** terkait untuk mencegah silo & duplikasi belanja infrastruktur.
   - **Jaringan Intra Instansi vs Jaringan Intra Pemerintah (JIP):** *Jaringan Intra Instansi* menghubungkan simpul internal satu lembaga (misal pusat–provinsi–kab/kota BPS), sedangkan **JIP** adalah jaringan tertutup terjamin keamanannya yang menghubungkan **antar-Jaringan Intra Instansi, PDN, dan SPLP**.
   - **Sistem Penghubung Layanan Pemerintah (SPLP):** Perangkat integrasi standar (layaknya *National API Gateway / Enterprise Service Bus*) untuk pertukaran data dan layanan antar-instansi melalui JIP, menggantikan koneksi *point-to-point* yang kusut (SPLP memediasi API, bukan menggabungkan tabel mentah database semua kementerian).
   - **Standar Keamanan Infrastruktur SPBE (`Peraturan BSSN No. 4 Tahun 2021`):** Mewajibkan **segmentasi jaringan sesuai klasifikasi informasi**, **kanal komunikasi terenkripsi bersertifikat elektronik**, **autentikasi saling (*mutual authentication*) antar-penghubung layanan**, serta **pencatatan log audit terpusat yang terlindungi**.
3. **Database High Availability (Patroni / Raft) & Disaster Recovery Planning (`NIST SP 800-34`):**
   - **Kuorum Konsensus (`floor(N / 2) + 1`) & Anti Split-Brain:** Klaster `2` node atau jumlah node genap (`4` node) sangat berbahaya saat terjadi putus link (*network partition*), karena tidak ada sisi yang mencapai kuorum mayoritas—atau berisiko **Split-Brain** (dua Primary menulis bersamaan). Rancangan wajib memakai **jumlah node ganjil** (minimal **3 node**, atau 2 node DB + **1 node witness/arbiter** ringan di zona ketiga) serta dilengkapi mekanisme **Fencing / STONITH** (*Shoot The Other Node In The Head*) guna memutus node terisolasi secara aman.
   - **Replikasi Sinkron vs Asinkron (RPO vs Latensi):**
     - **Sinkron (`RPO = 0`):** Transaksi `commit` di server primer wajib menunggu konfirmasi tulis dari server DRC. Pada jarak jauh (mis. Jakarta–Surabaya ~780 km dengan `RTT ~ 15 ms`), penalti `>= 15 ms` per transaksi tulis akan meruntuhkan throughput aplikasi entri sensus bervolume tulis tinggi. Cocok untuk klaster metro jarak dekat (`RTT < 1–2 ms`).
     - **Asinkron (`RPO > 0` kecil):** `commit` selesai lokal tanpa menunggu DRC, menjaga performa aplikasi tetap gesit pada koneksi jarak jauh lintas pulau dengan kompromi potensi kehilangan sedikit transaksi mutakhir bila bencana mendadak.
   - **CDN (Content Delivery Network):** Meng-cache aset statis/infografis publikasi di server edge terdekat pengguna guna memangkas latensi dan melindungi origin server saat lonjakan ratusan ribu pengakses serentak.
MD,
            'key_points' => [
                'Data Center Tier III = Concurrently Maintainable (99,982%, aktif-pasif, rawat tanpa downtime); Tier IV = Fault Tolerant (99,995%, aktif-aktif 2N+1)',
                'PUE = Total Facility Power / IT Equipment Power; IT Load = Total / PUE; Beban Panas (BTU/jam) = IT Load (kW) x 3.412',
                'NAS (SMB/NFS) = file-level; SAN (FC/iSCSI VLAN terdedikasi >=10G, MTU 9000, MPIO) = block-level DB/Live Migration; Object S3 = REST API skala petabyte',
                'Write Penalty RAID: RAID 1/10 = 2, RAID 5 = 4, RAID 6 = 6; Backend IOPS = Read + (Write x Penalty); RAID 6 tahan 2 disk rusak sekaligus',
                'Container berbagi kernel host (rentan container escape untuk kode tak tepercaya); beban multi-tenant ketat gunakan Hypervisor Type 1 / microVM',
                'Kubernetes: Deployment (stateless), StatefulSet (DB beridentitas & PVC tetap), DaemonSet (1 pod/node); StartupProbe mencegah CrashLoopBackOff app booting lambat',
                'Linux: chmod 3770 (SetGID 2 + Sticky Bit 1); cgroups MemoryMax terlampaui memicu oom-kill meski free -h lega; df -i cek inode habis; CLOSE_WAIT menumpuk = app lupa close()',
                'Observability Tracing (OpenTelemetry Trace ID + Span) melacak bottleneck latensi terdistribusi saat CPU/RAM rendah dan log Nginx 200 OK',
                'SPBE (Perpres 95/2018 & 132/2022): PDN (dilarang bangun DC baru tanpa izin menteri), JIP (antar-instansi/PDN/SPLP), SPLP (API Gateway), PerBSSN 4/2021',
                'HA DB: kuorum floor(N/2)+1 wajib ganjil (3 node atau 2+1 witness) + STONITH cegah Split-Brain; jarak jauh (780 km) pilih replikasi Asinkron demi throughput tulis',
            ],
        ],
        [
            'slug' => 'studi-kasus-vlsm-lpm-raid-dan-troubleshooting',
            'title' => 'Studi Kasus VLSM, Route Summarization, LPM, RAID IOPS & Diagnostik Linux/TCP',
            'summary_md' => <<<'MD'
Kumpulan *worked examples* langkah demi langkah bertipe soal analisis tingkat lanjut SKB CAT: **perhitungan VLSM dengan jebakan `2^h - 2`**, **Route Summarization biner**, **trace tabel routing Longest-Prefix Match**, **IPv4 Fragmentation kelipatan 8 byte**, **Backend IOPS RAID 5 vs RAID 10**, **audit PUE & konversi BTU/jam**, **Availability seri–paralel**, **Bandwidth-Delay Product (BDP) & TLS 1.3 0-RTT**, serta **4 skenario diagnostik CLI (`traceroute`, `dig DNSSEC`, `df -i`, `curl TLS`)**.
MD,
            'detail_md' => <<<'MD'
### 1. Worked Example: Subnetting VLSM & Jebakan `63 Host` (`172.20.16.0/22`)

**Skenario:** Kantor BPS menerima blok `172.20.16.0/22` untuk dibagi menggunakan metode **VLSM** secara berurutan dari kebutuhan host valid terbesar:
1. Unit Pengolahan: `200 host`
2. Unit Diseminasi: `100 host`
3. Unit Aplikasi Server: `63 host`
4. Unit Manajemen OOB: `25 host`

**Langkah Penyelesaian:**
- **Kapasitas Awal Blok `/22`:** Bit host `h = 32 - 22 = 10` → Total alamat IP = `2^10 = 1.024` IP (`172.20.16.0` s.d. `172.20.19.255`).
- **Alokasi 1 — Unit Pengolahan (`200 host`):**
  - Uji `h = 8` → `2^8 - 2 = 254 >= 200` (jika `h = 7`, hanya `126`, tidak cukup). Prefix = `32 - 8 = /24` (`256` IP).
  - Subnet: **`172.20.16.0/24`** (rentang `172.20.16.0` – `172.20.16.255`; valid `.1` – `.254`).
- **Alokasi 2 — Unit Diseminasi (`100 host`):**
  - Uji `h = 7` → `2^7 - 2 = 126 >= 100`. Prefix = `32 - 7 = /25` (`128` IP).
  - Subnet: **`172.20.17.0/25`** (rentang `172.20.17.0` – `172.20.17.127`; valid `.1` – `.126`).
- **Alokasi 3 — Unit Aplikasi Server (`63 host` — JEBAKAN KLASIK!):**
  - Jangan terjebak memilih `/26`! Prefix `/26` (`h = 6`) memiliki `2^6 = 64` total IP, tetapi dikurangi Network ID dan Broadcast ID hanya tersisa **`2^6 - 2 = 62` host valid** (`62 < 63`, kurang 1 alamat IP!).
  - Maka wajib menggunakan `h = 7` (`/25`, `128` IP, `126` host valid).
  - Subnet: **`172.20.17.128/25`** (rentang `172.20.17.128` – `172.20.17.255`; valid `.129` – `.254`).
- **Alokasi 4 — Unit Manajemen OOB (`25 host`):**
  - Uji `h = 5` → `2^5 - 2 = 30 >= 25`. Prefix = `32 - 5 = /27` (`32` IP).
  - Subnet: **`172.20.18.0/27`** (rentang `172.20.18.0` – `172.20.18.31`; valid `.1` – `.30`).
- **Total Terpakai & Sisa IP:**
  - Terpakai = `256 + 128 + 128 + 32 = 544` alamat IP.
  - Sisa belum terpakai = `1.024 - 544` = **`480 alamat IP`** (`172.20.18.32` s.d. `172.20.19.255`).

---

### 2. Worked Example: Route Summarization Biner (`10.64.26..29.0/24 → /21`)

**Skenario:** Router distribusi menerima 4 rute cabang: `10.64.26.0/24`, `10.64.27.0/24`, `10.64.28.0/24`, dan `10.64.29.0/24`. Tentukan tepat **satu** *summary route* paling spesifik yang mencakup keempatnya.

**Langkah Penyelesaian:**
1. Dua oktet pertama seluruh rute sudah identik (`10.64.` = `16 bit` awal sama).
2. Ubah oktet ketiga masing-masing rute menjadi biner 8-bit:
   ```text
   26 = 0 0 0 1 1 │ 0 1 0
   27 = 0 0 0 1 1 │ 0 1 1
   28 = 0 0 0 1 1 │ 1 0 0
   29 = 0 0 0 1 1 │ 1 0 1
        ─────────┴──────
        5 bit sama│ bit ke-6 mulai berbeda (0 pada 26-27, 1 pada 28-29)
   ```
3. Panjang prefix total = `16 + 5` = **`/21`** (`255.255.248.0`, blok oktet ketiga `256 - 248 = 8`).
4. Set bit ke-6 s.d. ke-8 menjadi `0`: `0001 1000` = **`24`**.
5. **Hasil Akhir:** **`10.64.24.0/21`** (`255.255.248.0`), mencakup `10.64.24.0` s.d. `10.64.31.255`.
6. **Mengapa Jebakan `10.64.26.0/22` Salah?** Meski jumlahnya kebetulan 4 buah `/24`, angka `26` **bukan kelipatan 4**, sehingga `10.64.26.0/22` bukan alamat network valid (secara biner `.24.0/22` mencakup `.24–.27` saja, sementara `.28.0/22` mencakup `.28–.31` saja). Sedangkan `10.64.16.0/20` terlalu lebar (16 blok `/24`) sehingga tidak paling spesifik.

---

### 3. Worked Example: Trace Tabel Routing — Longest-Prefix Match (LPM)

**Skenario:** Router memiliki tabel routing berikut dan menerima paket menuju **`10.40.172.55`**:

| Entri Prefix | Next-Hop | Sumber (AD / Metric) | Rentang Oktet ke-3 | Cocok dgn `172`? | Panjang Prefix |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `0.0.0.0/0` | `203.0.113.1` | Static (`AD 1, M 0`) | Semua (`0–255`) | Ya | `0 bit` |
| `10.40.0.0/16` | `192.168.1.2` | OSPF (`AD 110, M 10`) | `0–255` | Ya | `16 bit` |
| `10.40.128.0/17` | `192.168.1.3` | OSPF (`AD 110, M 20`) | `128–255` | Ya | `17 bit` |
| `10.40.160.0/19` | `192.168.1.4` | BGP (`AD 20, M 100`) | `160–191` (blok `32`) | Ya | `19 bit` |
| `10.40.160.0/20` | `192.168.1.5` | RIP (`AD 120, M 4`) | `160–175` (blok `16`) | **Ya** | **`20 bit` (Pemenang)** |
| `10.40.176.0/21` | `192.168.1.6` | OSPF (`AD 110, M 5`) | `176–183` (blok `8`) | **TIDAK** (`172 < 176`) | `21 bit` (Gugur) |

**Kesimpulan:** Paket dikirim ke **`192.168.1.5`** (`/20`). Meskipun berasal dari protokol **RIP (`AD 120`)** yang nilai AD-nya paling buruk, **Longest-Prefix Match (`/20`)** mutlak mengalahkan BGP (`/19`, `AD 20`), OSPF (`/17`, `AD 110`), dan Static Default (`/0`, `AD 1`). Entri `/21` gugur karena tujuannya berada di luar rentang `.176–.183`.

---

### 4. Worked Example: IPv4 Fragmentation (`RFC 791`)

**Skenario:** Paket IPv4 total **`3.400 byte`** (`20 byte` header standar + `3.380 byte` payload), flag `DF = 0`, melintasi tautan WAN ber-**MTU `1.400 byte`**. Hitung jumlah fragmen, ukuran total tiap fragmen, `MF`, dan `Fragment Offset` fragmen akhir.

**Langkah Penyelesaian:**
1. Ruang payload maksimum pada MTU `1.400 byte` = `1.400 - 20 = 1.380 byte`.
2. **Aturan Kelipatan 8 Byte:** Cek `1.380 ÷ 8 = 172,5` (tidak bulat!). Ambil kelipatan 8 terbesar `<= 1.380`: `172 × 8` = **`1.376 byte`**.
3. Ukuran total setiap fragmen penuh = `1.376 + 20 (header)` = **`1.396 byte`**.
4. Pecah payload `3.380 byte`:
   - **Fragmen 1:** Payload `1.376 B`, Ukuran Total = **`1.396 byte`**, `MF = 1`, `Offset = 0 / 8` = **`0`**.
   - **Fragmen 2:** Payload `1.376 B`, Ukuran Total = **`1.396 byte`**, `MF = 1`, `Offset = 1.376 / 8` = **`172`**.
   - **Fragmen 3 (Terakhir):** Sisa payload = `3.380 - (1.376 + 1.376) = 628 B` (fragmen akhir tidak wajib kelipatan 8), Ukuran Total = `628 + 20` = **`648 byte`**, **`MF = 0`**, `Offset = 2.752 / 8` = **`344`**.
5. **Hasil:** **`3 fragmen`** (`1.396`, `1.396`, `648 byte`) dengan Offset fragmen akhir = **`344` (`MF = 0`)**. *(Jebakan umum: lupa membagi 2.752 dengan 8 atau memakai payload 1.380 sehingga tidak habis dibagi 8).*

---

### 5. Worked Example: Backend IOPS & Kapasitas RAID 5 vs RAID 10

**Skenario:** Array `8 SSD @ 1 TB`, masing-masing maks `10.000 IOPS` → **batas mentah array = `8 × 10.000 = 80.000 IOPS`**. Beban aplikasi dari OS = **`50.000 IOPS`** (`60% Read`, `40% Write`). Bandingkan **RAID 10** (`WP = 2`) dan **RAID 5** (`WP = 4`).

**Langkah Penyelesaian:**
1. Pecah beban OS:
   - `Read_IOPS = 0,60 × 50.000 = 30.000 IOPS`
   - `Write_IOPS = 0,40 × 50.000 = 20.000 IOPS`
2. **Evaluasi RAID 10 (`WP = 2`):**
   - Kapasitas usable = `(8 / 2) × 1 TB` = **`4 TB`**.
   - `Backend_IOPS = 30.000 + (20.000 × 2) = 30.000 + 40.000` = **`70.000 IOPS`** (`<= 80.000` → **LULUS / AMAN**).
3. **Evaluasi RAID 5 (`WP = 4`):**
   - Kapasitas usable = `(8 - 1) × 1 TB` = **`7 TB`**.
   - `Backend_IOPS = 30.000 + (20.000 × 4) = 30.000 + 80.000` = **`110.000 IOPS`** (`> 80.000` → **OVERLOAD / BOTTLENECK**).

---

### 6. Worked Example: PUE, Beban Panas (BTU/jam) & Availability Seri–Paralel

#### A. Audit Energi PUE & Kapasitas Pendinginan
**Skenario:** Total Facility Power = **`180 kW`**, `PUE = 1,50`, konversi `1 kW = 3.412 BTU/jam`.
- `IT Load = Total Facility Power / PUE = 180 / 1,50` = **`120 kW`**.
- `Daya Non-TI (Cooling, UPS/PDU loss, dll.) = 180 - 120` = **`60 kW`**.
- `Beban Panas TI = IT Load × 3.412 = 120 × 3.412` = **`409.440 BTU/jam`**. *(Jebakan: jangan kalikan `3.412` dengan `180 kW`!).*

#### B. Ketersediaan Sistem Seri–Paralel & Efek SPOF
**Skenario:** 1 unit Core Router tunggal (`99,9%` = `0,999`) dihubungkan seri ke klaster 2 unit Web Server paralel aktif-aktif (masing-masing `99,0%` = `0,99`). Basis 1 tahun = `525.600 menit`.
1. **Subsistem Paralel (2 Web Server):**
   `A_web = 1 - (1 - 0,99) × (1 - 0,99) = 1 - (0,01 × 0,01) = 1 - 0,0001 = 0,9999` (`99,99%`).
2. **Gabungan Seri dengan Core Router (SPOF):**
   `A_total = 0,999 × 0,9999 = 0,9989001` ≈ **`99,89%`**.
3. **Estimasi Downtime Tahunan:**
   `(1 - 0,9989001) × 525.600 = 0,0010999 × 525.600 = 578,11` ≈ **`578 menit/tahun`** (`~9,64 jam`). Perhatikan bagaimana satu perangkat seri tunggal (`Core Router 99,9%`) menghancurkan ketersediaan klaster server paralel `99,99%`!

---

### 7. Worked Example: Bandwidth-Delay Product (BDP) & TLS 1.3 0-RTT

**Skenario:** Tautan WAN **`1 Gbps`** (`1.000.000.000 bps`), **`RTT = 40 ms` (`0,040 detik`)**, `0% packet loss`. TCP Window Scaling (`RFC 7323`) nonaktif sehingga jendela tertahan di **`64 KB` (`65.536 byte`)**.

1. **Throughput Maksimum 1 Aliran TCP:**
   - Ubah jendela ke bit: `65.536 byte × 8 = 524.288 bit`.
   - `Throughput = 524.288 bit / 0,040 detik = 13.107.200 bps` ≈ **`13,11 Mbps`** (pipa 1 Gbps hanya terpakai 1,3%!).
2. **Bandwidth-Delay Product (Ukuran Jendela Minimum agar Link Penuh):**
   - `BDP = (1.000.000.000 bps × 0,040 detik) / 8` = `40.000.000 / 8` = **`5.000.000 byte (5 MB)`**.
   - *(Jebakan umum: lupa mengalikan/membagi `8` bit-per-byte, atau memakai half-RTT `20 ms`).*
3. **Kapan TLS 1.3 `0-RTT` (`RFC 8446`) Boleh vs Dilarang:**
   - Diperbolehkan hanya untuk permintaan aman & idempoten (seperti `GET`/`HEAD` aset statis), sedangkan **dilarang** untuk permintaan pengubah state (`POST`, `PUT`, transaksi entri survei) karena data `0-RTT` rentan di-replay penyerang pasif.

---

### 8. Worked Example: 4 Skenario Diagnostik CLI & Troubleshooting Operasional

#### Skenario A — `traceroute`: Lonjakan Latensi & `*` di Hop Tengah
```text
Hop 1: 192.168.10.1   0.8 ms   0.7 ms   0.9 ms
Hop 2: 10.50.1.1      2.1 ms  15.4 ms   *
Hop 3: 10.50.2.2      1.9 ms   2.0 ms   1.8 ms
Hop 4: 10.90.10.50    2.4 ms   2.3 ms   2.5 ms
```
- **Diagnosis:** **Bukan packet loss 33% di kabel!** Aturan emas NANOG: gangguan *data plane* nyata pada Hop 2 pasti terbawa (terpropagasi) ke Hop 3 dan Hop 4. Karena Hop 3 (`~1,9 ms`) dan Hop 4 tujuan akhir (`~2,4 ms`) normal stabil tanpa loss, router Hop 2 meneruskan paket secara sehat lewat ASIC *forwarding plane*, namun CPU *control-plane*-nya menerapkan **ICMP Rate-Limiting / Control-Plane Policing** terhadap pembangkitan balasan `ICMP Time Exceeded`.

#### Skenario B — `dig` Berurutan: Membedah Kegagalan DNSSEC
```text
1) dig @10.1.1.10 survey.bps.go.id     -> status: SERVFAIL, ANSWER: 0
2) dig @8.8.8.8 survey.bps.go.id       -> status: SERVFAIL, ANSWER: 0
3) dig +cd @8.8.8.8 survey.bps.go.id   -> status: NOERROR,  ANSWER: 1 (A 103.10.22.15)
```
- **Diagnosis:** Flag **`+cd` (*Checking Disabled*)** menonaktifkan validasi tanda tangan kriptografis DNSSEC pada resolver. Karena query normal ke resolver internal maupun publik sama-sama `SERVFAIL` dan langsung berubah menjadi `NOERROR` beserta alamat IP ketika `+cd` diaktifkan, akar masalah pastinya adalah **kegagalan validasi DNSSEC** (seperti `RRSIG` kedaluwarsa, ketidakcocokan `DS` record di parent zone `.go.id` dengan `DNSKEY` lokal, atau jam sistem meleset). *Catatan pembanding:* Record tidak ada mengembalikan `NXDOMAIN`; blokir ACL rekursi mengembalikan `REFUSED`; firewall memutus port 53 menyebabkan `connection timed out`.

#### Skenario C — `df -h` Lega (42%) tetapi Galat `"No space left on device"`
- **Diagnosis:** Jalankan **`df -i`**. Pada sistem berkas Linux (`ext4`/`XFS`), jutaan berkas sangat kecil (mis. file sesi PHP yang gagal dibersihkan cron atau tumpukan spool email) dapat menghabiskan **100% kuota Inode (`IUse%`)** sehingga kernel menolak pembuatan file baru (`ENOSPC`) walau kapasitas blok gigabyte di `df -h` masih menyisakan puluhan GB. (Jika `df -i` juga lega sementara `df -h` penuh oleh file yang sudah di-`rm` namun masih dibuka proses aktif, cek memakai `lsof +L1` dan restart daemon pemegang berkas tersebut).

#### Skenario D — `curl -v https://...` Gagal tetapi Chrome Normal & `curl -k` Sukses `200 OK`
```text
SSL certificate problem: unable to get local issuer certificate
```
- **Diagnosis & Solusi:** Server Nginx/Apache hanya memasang sertifikat *leaf* tanpa menyertakan rantai **Intermediate CA** (`fullchain.pem`). Peramban desktop seperti Chrome menyamarkan kesalahan ini dengan mengunduh Intermediate CA otomatis melalui ekstensi *AIA (Authority Information Access)* atau cache lokal, sedangkan pustaka CLI (`curl`, Python `requests`, Go) menolaknya. **Perbaikan sah:** gabungkan *leaf* + *Intermediate CA* menjadi berkas **`fullchain.pem`** pada konfigurasi server TLS (**dilarang** memakai `curl -k` / `--insecure` di produksi karena membuka serangan MitM!). *Pembanding:* Error nama host tak cocok di SAN berbunyi `no alternative certificate subject name matches target host name`; sertifikat kedaluwarsa berbunyi `certificate has expired`.

#### Skenario Tambahan Cepat — `ss -tan` & `systemd cgroups`
- **Ribuan `CLOSE_WAIT` di `ss -tan`:** Peer jauh telah mengirim `FIN`, tetapi **kode aplikasi lokal lupa menutup soket (`close()`)** akibat kurang blok `finally`/`with` atau ketiadaan timeout (periksa kebocoran file descriptor/HTTP client).
- **`Result: oom-kill` + `status=9/KILL` di `journalctl` saat `free -h` lega:** Proses melewati batas **`MemoryMax`** cgroups v2 pada berkas unit systemd; naikkan batas/perbaiki memory leak kode, lalu jalankan `systemctl daemon-reload` dan `systemctl restart <service>`.
MD,
            'key_points' => [
                'VLSM: selalu urutkan dari host terbanyak ke terkecil dan uji 2^h - 2 >= host; kebutuhan 63 host tidak muat di /26 (62 valid), wajib naik ke /25',
                'Route Summarization: konversi oktet ke biner 8-bit, cari bit paling kiri yang identik, pastikan alamat network dasar kelipatan blok 2^n (10.64.26..29.0/24 -> 10.64.24.0/21)',
                'Longest-Prefix Match (LPM): pada forwarding tabel routing, prefix cocok terpanjang (/20) selalu mengalahkan BGP (/19 AD 20) maupun Static Default (/0 AD 1)',
                'IPv4 Fragmentation (RFC 791): payload tiap fragmen non-akhir wajib kelipatan 8 byte <= (MTU - 20), tiap fragmen ditambah header 20 byte, Offset = byte_awal / 8, akhir MF = 0',
                'RAID IOPS: hitung Read + (Write x Penalty); pada 8 SSD @ 10k IOPS dan beban 50k (60R/40W), RAID 10 = 70k IOPS (lulus) vs RAID 5 = 110k IOPS (overload)',
                'Thermal & PUE: IT Load = Total / PUE; Non-IT = Total - IT Load; Beban Panas (BTU/jam) = IT Load (kW) x 3.412',
                'TCP BDP: Max Throughput = (Window_byte x 8) / RTT_s; BDP = (Bandwidth_bps x RTT_s) / 8 (1 Gbps x 40 ms = 5 MB, jauh melampaui batas 64 KB tanpa Window Scaling)',
                'traceroute: timeout (*) atau lonjakan ms hanya di hop tengah lalu normal di hop akhir = ICMP rate-limiting control-plane, bukan gangguan lintasan data',
                'dig SERVFAIL normal + NOERROR dengan +cd = kegagalan validasi DNSSEC; No space left on device saat df -h lega = cek df -i (inode habis 100%)',
                'curl unable to get local issuer certificate saat Chrome normal & curl -k 200 OK = Intermediate CA chain hilang di server (deploy fullchain.pem, jangan curl -k)',
            ],
        ],
    ],
    'links' => [
        ['title' => 'Modul 2.3 Manajemen Infrastruktur TI — Pusdiklat BPS Prakom (Scribd)', 'url' => 'https://www.scribd.com/document/685741792/2-3-Manajemen-Infrastruktur-TI', 'desc' => 'Modul resmi Pusdiklat BPS untuk manajemen server, penyimpanan, jaringan, dan ruang peladen.'],
        ['title' => 'PDF Modul Model OSI dan TCP/IP — SPADA UGM', 'url' => 'https://lmsspada.kemdiktisaintek.go.id/pluginfile.php/28639/mod_resource/content/1/Model%20OSI%20dan%20TCPIP.pdf', 'desc' => 'Modul PDF langsung membahas 7 lapisan OSI dan protokol TCP/IP secara sistematis.'],
        ['title' => 'PDF Buku Jaringan Komputer Dasar (IPv4 & Subnetting) — UNP Kediri', 'url' => 'https://repository.unpkediri.ac.id/2380/1/55201_0708028704_Buku%20Jaringan%20Komputer%20Dasar.pdf', 'desc' => 'PDF lengkap contoh perhitungan subnetting CIDR, routing dasar, dan topologi jaringan.'],
        ['title' => 'PDF Suplemen Modul Jaringan Komputer — UNIKOM', 'url' => 'https://repository.unikom.ac.id/32370/1/Suplemen%20II%20-%20Modul%20Jaringan%20Komputer.pdf', 'desc' => 'PDF suplemen modul perkuliahan jaringan komputer dan enkapsulasi paket.'],
        ['title' => 'Pustaka UT — MSIM4304 Dasar Infrastruktur TI (PDF)', 'url' => 'https://pustaka.ut.ac.id/lib/wp-content/uploads/pdfmk/MSIM4304-TM.pdf', 'desc' => 'Tinjauan mata kuliah UT tentang perangkat keras, OS, virtualisasi, jaringan, dan layanan infrastruktur.'],
        ['title' => 'Kubernetes Official Documentation', 'url' => 'https://kubernetes.io/docs/home/', 'desc' => 'Referensi orkestrasi container modern, arsitektur Pod/Node, dan layanan cloud-native.'],
        ['title' => 'IETF RFC Editor — Internet Standards', 'url' => 'https://www.rfc-editor.org/', 'desc' => 'Indeks standar protokol internet resmi (TCP/IP, RFC 1918, DNS, HTTP, TLS).'],
    ],
];
