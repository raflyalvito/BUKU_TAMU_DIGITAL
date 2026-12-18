# Product Requirements Document — Buku Tamu Digital PCJL Site BGP

| Atribut | Nilai |
| --- | --- |
| Produk | Sistem Informasi Buku Tamu Digital Terintegrasi Berbasis QR Code |
| Organisasi | PetroChina International Jabung Ltd — Site BGP |
| Status | Selaras dengan implementasi aplikasi saat ini |
| Versi | 1.0 |
| Bahasa antarmuka | Indonesia |

## 1. Ringkasan produk

Sistem ini menggantikan pencatatan buku tamu fisik dengan registrasi mandiri berbasis web dan QR Code. Satu data kunjungan dipakai lintas titik keamanan: Main Gate menangani check-out akhir, sedangkan Pos Area Operasional memverifikasi hak masuk ke area operasi dan mencatat keluarnya tamu dari zona tersebut.

QR Code hanya membawa token acak unik (`PCJL-` diikuti 16 karakter), bukan data pribadi. Data identitas tetap ditampilkan kepada petugas setelah token dicari di sistem.

## 2. Sasaran dan batasan

### Sasaran

- Mempercepat pendaftaran dan pencatatan kunjungan.
- Menjaga jejak verifikasi serta check-out berdasarkan petugas dan waktu.
- Memisahkan kewenangan Main Gate, Pos Area Operasional, dan Administrator.
- Memberi laporan kunjungan yang dapat disaring dan diekspor ke Excel.

### Di luar cakupan saat ini

- Undangan atau pra-persetujuan oleh host.
- Notifikasi email, WhatsApp, atau SMS.
- Unggah dokumen/identitas maupun integrasi perangkat akses fisik.
- Penghapusan data tamu/kunjungan melalui antarmuka.
- Halaman log aktivitas administrator. Tabel modelnya tersedia, tetapi tidak ada pencatatan atau halaman UI aktif.

## 3. Peran pengguna dan hak akses

| Peran | Akses utama | Batasan |
| --- | --- | --- |
| Tamu publik | Mendaftar, melihat Visitor Pass, mengunduh QR PNG, mencetak pass | Tidak memiliki akun dan tidak dapat melihat data kunjungan lain |
| Petugas Main Gate | Beranda, daftar/riwayat/detail tamu, pemindaian QR, check-out final | Tidak dapat memverifikasi masuk operasional, mencatat keluar operasional, atau membuka portal admin |
| Petugas Area Operasional | Beranda, daftar/riwayat/detail tamu, pemindaian QR, pengalihan tujuan, verifikasi, check-out operasional | Tidak dapat melakukan check-out final atau membuka portal admin |
| Administrator | Dashboard rekap, laporan/detail/ekspor CSV, kelola pengguna dan pos | Tidak dapat membuka portal petugas |

Semua halaman internal mensyaratkan autentikasi dan akun aktif. Petugas juga ditolak saat login apabila pos penugasannya tidak aktif.

## 4. Alur bisnis inti

```text
Tamu mengisi formulir + setuju pemrosesan data
                  │
                  ▼
Sistem membuat data tamu, kunjungan status Terdaftar, dan token QR acak
                  │
        ┌─────────┴──────────────────────────┐
        ▼                                    ▼
Office / Camp                       Area Operasional
        │                                    │
        │                         Petugas Operasional memindai QR
        │                                    │
        │                      ┌─────────────┴──────────────┐
        │                      ▼                            ▼
        │                Disetujui                      Ditolak
        │                      │                            │
        │        Catat keluar Area Operasional              Selesai alur
        │                      │
        └──────────► Main Gate memindai dan check-out final ◄┘
                               │
                               ▼
                         Status Selesai
```

### 4.1 Pendaftaran dan Visitor Pass

1. Tamu membuka `/` dan mengisi nama, instansi, nomor identitas, nomor HP, tujuan, pihak yang dituju, area tujuan, serta tanggal kunjungan.
2. Tamu wajib menyetujui pengolahan data pribadi.
3. Tanggal kunjungan minimal hari ini. Area yang tersedia: **Office**, **Camp**, dan **Area Operasional**.
4. Sistem membuat satu baris `tamu` dan satu baris `kunjungan` dalam transaksi database, dengan status awal **Terdaftar**.
5. Sistem menampilkan Visitor Pass berisi QR, kode kunjungan, detail tujuan, dan status. Pass dapat diunduh sebagai PNG atau dicetak.

### 4.2 Aturan masa berlaku QR

- QR dapat diverifikasi di Pos Area Operasional hanya pada tanggal kunjungan.
- QR sebelum tanggal kunjungan diberi kondisi **belum berlaku**.
- QR setelah tanggal kunjungan diberi kondisi **kedaluwarsa**.
- Masa berlaku tidak membatasi tampilan pass; pembatasan diterapkan saat proses verifikasi.

### 4.3 Verifikasi Area Operasional

1. Petugas Area Operasional memindai QR melalui kamera browser atau memasukkan kode secara manual.
2. Sistem mencari token dan menampilkan data tamu untuk dicocokkan dengan identitas fisik.
3. Hanya kunjungan berstatus **Terdaftar**, tujuan **Area Operasional**, dan berlaku hari ini yang dapat diverifikasi.
4. Petugas memilih **Disetujui** atau **Ditolak**.
5. Penolakan wajib memiliki catatan/alasan. Persetujuan dapat memiliki catatan opsional.
6. Sistem membuat catatan `verifikasi` yang menyimpan petugas, pos, keputusan, catatan, dan waktu; lalu memperbarui status kunjungan.
7. Kunjungan yang sudah diverifikasi tidak dapat diverifikasi ulang.

### 4.4 Pengalihan Office/Camp ke Area Operasional

Petugas Area Operasional dapat mengalihkan kunjungan Office atau Camp menjadi Area Operasional apabila:

- status masih **Terdaftar**;
- tanggal kunjungan adalah hari ini; dan
- tujuan saat ini belum Area Operasional.

Sistem menyimpan tujuan lama pada `area_awal`, memperbarui `area_tujuan` menjadi Area Operasional, serta dapat menyimpan `catatan_pengalihan`. Setelah itu kunjungan mengikuti alur verifikasi Area Operasional.

### 4.5 Check-out dua tahap

| Tahap | Pelaksana | Syarat | Dampak |
| --- | --- | --- | --- |
| Keluar Area Operasional | Petugas Area Operasional | Tujuan Area Operasional, status Disetujui, belum pernah dicatat keluar | Menyimpan waktu dan petugas keluar operasional; status tetap Disetujui |
| Check-out final | Petugas Main Gate | Status Terdaftar atau Disetujui | Mengubah status menjadi Selesai serta menyimpan waktu dan petugas selesai |

Untuk tamu Area Operasional yang sudah Disetujui namun melewati Main Gate tanpa tahap keluar operasional, Main Gate tetap dapat menyelesaikan kunjungan. Sistem mengisi `waktu_keluar_operasional` dengan waktu check-out final, tanpa mengisi petugas keluar operasional. Hal ini merupakan pencatatan penyesuaian, bukan verifikasi operasional baru.

Kunjungan berstatus **Ditolak** atau **Selesai** tidak dapat di-check-out kembali.

## 5. Kebutuhan fungsional

| ID | Kebutuhan |
| --- | --- |
| FR-01 | Sistem menyediakan formulir registrasi publik dan memvalidasi seluruh isian wajib. |
| FR-02 | Sistem menyimpan persetujuan pengolahan data pribadi pada setiap kunjungan. |
| FR-03 | Sistem menghasilkan kode QR unik tanpa PII dan menampilkan Visitor Pass. |
| FR-04 | Petugas dapat mencari kunjungan melalui pemindaian kamera atau kode manual. |
| FR-05 | Sistem mengevaluasi QR tidak dikenal, belum berlaku, kedaluwarsa, sudah ditolak, sudah selesai, dan kondisi proses berikutnya berdasarkan peran petugas. |
| FR-06 | Hanya Petugas Area Operasional yang dapat menyetujui/menolak akses ke Area Operasional. |
| FR-07 | Penolakan wajib menyertakan catatan; hasil verifikasi bersifat satu kali. |
| FR-08 | Petugas Area Operasional dapat mencatat keluar zona operasional untuk kunjungan yang disetujui. |
| FR-09 | Hanya Petugas Main Gate yang dapat melakukan check-out final. |
| FR-10 | Petugas dapat melihat daftar, detail, dan riwayat kunjungan dengan filter/pencarian. |
| FR-11 | Administrator dapat melihat rekap, laporan berfilter, detail kunjungan, dan ekspor Excel. |
| FR-12 | Administrator dapat menambah, mengubah, dan mengaktifkan/nonaktifkan akun pengguna serta pos. |
| FR-13 | Sistem menolak login akun nonaktif atau petugas yang posnya nonaktif. |

## 6. Status kunjungan dan transisi

| Status | Makna | Transisi yang diizinkan |
| --- | --- | --- |
| Terdaftar | Pendaftaran selesai; belum ada keputusan operasional | Disetujui, Ditolak, Selesai |
| Disetujui | Diizinkan memasuki Area Operasional | Selesai; dapat dicatat keluar operasional tanpa mengubah status |
| Ditolak | Ditolak di Pos Area Operasional | Terminal |
| Selesai | Check-out final di Main Gate berhasil | Terminal |

Office dan Camp tidak memerlukan verifikasi operasional. Namun keduanya dapat berubah menjadi Area Operasional melalui pengalihan yang memenuhi aturan pada bagian 4.4.

## 7. Data utama

| Entitas | Data penting |
| --- | --- |
| Tamu | nama, instansi, nomor identitas, nomor HP |
| Kunjungan | token QR, tujuan, area tujuan/awal, pihak dituju, tanggal, status, persetujuan data, waktu daftar, keluar operasional, dan selesai |
| Verifikasi | kunjungan, pos, petugas, keputusan, catatan, waktu |
| Pos | nama, jenis (Main Gate atau Area Operasional), keterangan, status aktif |
| Pengguna | nama, username, kata sandi ter-hash, peran, pos penugasan, status aktif |

## 8. Laporan dan ekspor

Administrator dapat menyaring laporan berdasarkan rentang tanggal (default: awal bulan hingga hari ini), status, area tujuan, dan kata kunci. File Excel memuat identitas tamu, detail kunjungan, status, data verifikasi terakhir, data pengalihan, waktu keluar operasional, dan waktu check-out final. File diberi judul, informasi periode, header berwarna, filter kolom, pembekuan header, serta lebar kolom yang disesuaikan untuk keterbacaan.

## 9. Kebutuhan nonfungsional

- **Keamanan:** autentikasi berbasis sesi Laravel, CSRF pada form, kata sandi ter-hash, dan pembatasan middleware per peran/pos.
- **Privasi:** token QR tidak menyertakan nama atau nomor identitas; persetujuan data diperlukan sebelum pendaftaran diproses.
- **Responsif:** antarmuka mendukung tampilan mobile dan desktop; pemindaian kamera bergantung pada izin kamera browser dan konteks aman (`https` atau localhost).
- **Audit operasional:** verifikasi dan kedua tahap check-out menyimpan waktu serta petugas yang bertanggung jawab.
- **Keluaran:** ekspor CSV menggunakan UTF-8 BOM agar kompatibel dengan aplikasi spreadsheet umum.

## 10. Kriteria penerimaan ringkas

1. Pendaftaran valid menghasilkan QR unik dan status Terdaftar; pendaftaran tanpa persetujuan ditolak.
2. QR Area Operasional yang valid dapat Disetujui atau Ditolak hanya oleh petugas yang sesuai; penolakan tanpa alasan gagal.
3. QR Office/Camp tidak dapat diverifikasi operasional sebelum dialihkan.
4. Check-out operasional tidak mengubah status Disetujui; check-out Main Gate mengubahnya menjadi Selesai.
5. Main Gate dapat menyelesaikan kunjungan Area Operasional yang tahap keluar operasionalnya terlewat, dengan penyesuaian waktu sesuai aturan.
6. Administrator dapat mengelola pengguna/pos dan mengunduh laporan CSV.
7. Batasan peran dan status akun/pos diterapkan pada seluruh endpoint internal.

