# KOMP JAYA - Sistem Desain & Arsitektur UI (Tailwind CSS)

Dokumen ini menjelaskan sistem desain baru yang diimplementasikan pada proyek e-commerce **KOMP JAYA** menggunakan **Tailwind CSS**. Seluruh tampilan (views) telah dikonversi dari stylesheet kustom ke utility-first CSS.

---

## 🎨 Skema Warna & Tema

Tema utama yang diterapkan adalah **Sleek Dark Mode** dengan sentuhan warna aksen biru cerah (`primary`) untuk memberikan kesan modern, profesional, dan premium.

| Token Warna | Nilai Hex | Penggunaan Utama | Class Tailwind Kustom |
|---|---|---|---|
| **Primary** | `#3f88c5` | Aksen aktif, tombol utama, tautan penting | `bg-primary`, `text-primary` |
| **Primary Dark** | `#2e6fa8` | Aksen ketika hover pada tombol/elemen aktif | `hover:bg-primary-dark` |
| **Brand BG** | `#2a2b2a` | Latar belakang dasar halaman | `bg-brand-bg` |
| **Brand Secondary**| `#323232` | Latar belakang kartu (cards), sidebar, & navbar | `bg-brand-secondary` |
| **Brand Input** | `#202020` | Latar belakang field input, dropdown, & textarea | `bg-brand-input` |
| **Brand Mute** | `#c8c8c8` | Warna teks sekunder / deskripsi / label redup | `text-brand-mute` |
| **Brand Inverted** | `#0d0d0d` | Warna gelap kontras tinggi (jika diperlukan) | `text-brand-inverted` |

---

## 📐 Konfigurasi Tailwind & Global Styles

Tailwind diintegrasikan menggunakan CDN Play yang dikonfigurasi langsung pada `<head>` di [header.php](file:///mnt/Documents/code/php/ahg/uas/src/views/components/ui/header.php):

```html
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: {
                        DEFAULT: '#3f88c5',
                        dark: '#2e6fa8',
                    },
                    brand: {
                        bg: '#2a2b2a',
                        secondary: '#323232',
                        input: '#202020',
                        mute: '#c8c8c8',
                        inverted: '#0d0d0d',
                    }
                }
            }
        }
    }
</script>
```

### Gaya Element Global (`@layer base`)
Beberapa elemen dasar didefinisikan secara global agar konsisten di seluruh halaman:
- **Body**: Menggunakan warna dasar `bg-brand-bg`, teks `text-white`, tinggi minimum halaman `min-h-screen`, dan font bawaan sans-serif.
- **Form Controls** (`input`, `select`, `textarea`): Menggunakan warna `bg-brand-input`, sudut melengkung `rounded`, padding, ukuran font dasar, transisi focus, dan ring penunjuk focus biru.

---

## 🖥️ Layout & Responsivitas

- **Container Halaman**: Menggunakan `max-w-[67rem] mx-auto px-5 w-full` untuk membatasi lebar maksimal konten di layar lebar dan memberi padding responsif di layar kecil.
- **Grids & Columns**:
  - Halaman Katalog / Cari: Grid responsif `grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4`.
  - Halaman Produk / Transaksi: Tata letak kolom ganda dengan sidebar `grid-cols-1 lg:grid-cols-[1fr_360px] gap-6` (otomatis bertumpuk menjadi kolom tunggal pada layar mobile).
- **Navigation Bar**: Desktop layout yang fleksibel dan bersih yang secara otomatis melipat menu pencarian dan tombol daftar/masuk menjadi kolom vertikal di perangkat seluler (`flex-col md:flex-row`).

---

## 📂 Daftar Halaman yang Telah Dimigrasi

Semua file berikut telah sepenuhnya dikonversi menggunakan Tailwind CSS utilities:

1. **Komponen Inti**:
   - [header.php](file:///mnt/Documents/code/php/ahg/uas/src/views/components/ui/header.php) - Navbar responsif, konfigurasi tema, input pencarian, tombol autentikasi.
   - [footer.php](file:///mnt/Documents/code/php/ahg/uas/src/views/components/ui/footer.php) - Footer modern dengan info hak cipta terpusat.
2. **Halaman Publik**:
   - [home.php](file:///mnt/Documents/code/php/ahg/uas/src/views/home.php) - Hero section, banner, dan daftar katalog kategori produk.
   - [browse.php](file:///mnt/Documents/code/php/ahg/uas/src/views/browse.php) - Halaman jelajah produk lengkap dengan sidebar filter kategori, slider harga, rating filter, opsi sortir, grid produk, dan pagination.
   - [view-product.php](file:///mnt/Documents/code/php/ahg/uas/src/views/view-product.php) - Galeri gambar detail produk, detail spesifikasi, pemilih kuantitas, tombol aksi, dan produk serupa.
   - [404.php](file:///mnt/Documents/code/php/ahg/uas/src/views/404.php) - Halaman error 404 terpusat dengan tombol kembali ke beranda.
3. **Autentikasi**:
   - [login.php](file:///mnt/Documents/code/php/ahg/uas/src/views/login.php) - Kartu login minimalis terpusat dengan validasi modern.
   - [register.php](file:///mnt/Documents/code/php/ahg/uas/src/views/register.php) - Form registrasi lengkap dengan validasi kecocokan password real-time.
4. **Halaman Pelanggan (`my/`)**:
   - [profile.php](file:///mnt/Documents/code/php/ahg/uas/src/views/my/profile.php) - Dasbor ringkasan pelanggan, status transaksi berjalan, preview keranjang belanja, dan tabel riwayat belanja.
   - [chekout.php](file:///mnt/Documents/code/php/ahg/uas/src/views/my/chekout.php) - Rincian alamat pengiriman, opsi metode pembayaran, catatan pesanan, dan perhitungan harga final di sidebar.
   - [payment.php](file:///mnt/Documents/code/php/ahg/uas/src/views/my/payment.php) - Status keberhasilan transaksi, rincian transfer bank, item dibeli, detail invoice ringkas, dan tracker proses pesanan.
   - [transaction.php](file:///mnt/Documents/code/php/ahg/uas/src/views/my/transaction.php) - Daftar riwayat pesanan dengan layout tabel desktop yang kaya info dan kartu mobile yang responsif.
   - [transaction-detail.php](file:///mnt/Documents/code/php/ahg/uas/src/views/my/transaction-detail.php) - Garis waktu (timeline) pelacakan pengiriman barang yang cantik, alamat lengkap tujuan, dan ringkasan harga pembayaran.

---

## ✨ Elemen Desain Unggulan

1. **Card Hover Effects**: Kartu katalog dan produk memiliki transisi naik halus `hover:-translate-y-1` disertai peningkatan bayangan `hover:shadow-xl` dan border warna aksen yang hidup `hover:border-primary/50`.
2. **Product Overlays**: Pada halaman jelajah, hover pada kartu produk memunculkan overlay gelap transparan dengan tombol cepat masukkan ke keranjang belanja dan wishlist.
3. **Step & Timeline Indicators**: Garis waktu proses pesanan dirancang menggunakan garis vertikal dan lingkaran ikon penunjuk status (`completed`, `active`, `pending`) yang responsif dan sangat informatif.
4. **Badge & Status**: Status pesanan dan diskon produk menggunakan kontras warna redup (opacity background 20%) dengan teks berwarna cerah (seperti `bg-emerald-500/20 text-emerald-400 border-emerald-500/30`) untuk menjaga estetika gelap yang konsisten.
