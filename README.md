# 🍩 Happy Donut — Website Toko Donut Online

> Website e-commerce sederhana untuk toko donut online dengan fitur pemesanan, login, dan checkout.

[![Live Demo](https://img.shields.io/badge/🌐_Live_Demo-GitHub_Pages-blue?style=for-the-badge)](https://veldans.github.io/happy-donut/)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)

---

## 📋 Deskripsi

**Happy Donut** adalah website toko donut online yang memungkinkan pelanggan untuk melihat katalog produk, memilih donut favorit, dan melakukan checkout. Website ini dibangun menggunakan PHP Native dengan database MySQL.

## ✨ Fitur

| Fitur | Deskripsi |
|-------|-----------|
| 🏠 **Halaman Beranda** | Landing page dengan tagline "Happy Your Life" |
| 🍩 **Katalog Produk** | Menampilkan daftar donut dengan gambar dan harga |
| 🛒 **Checkout** | Proses pemesanan dengan pilihan jumlah |
| 🔐 **Login & Register** | Sistem autentikasi pengguna |
| 📱 **Responsive** | Tampilan responsif menggunakan font Poppins |

## 🍩 Menu Produk

| Produk | Harga |
|--------|-------|
| Donut Manis | Rp 10.000 |
| Donut Coklat | Rp 10.000 |
| Donut Keju | Rp 12.000 |
| Donut Kacang | Rp 12.000 |
| Donut Stroberi | Rp 15.000 |

## 🔧 Teknologi

- **Backend:** PHP Native
- **Database:** MySQL
- **Frontend:** HTML, CSS (Poppins Font)
- **Server:** Apache (XAMPP)

## 🚀 Instalasi & Menjalankan

### Prasyarat
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
- Web Browser

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/veldans/happy-donut.git

# 2. Pindahkan ke folder htdocs XAMPP
# Letakkan di: C:/xampp/htdocs/happy_donut

# 3. Buat database
# Buka phpMyAdmin → Buat database "happydonut"
# Import file SQL (jika ada)

# 4. Jalankan
# Buka browser → http://localhost/happy_donut/happy_donut
```

## 📁 Struktur Project

```
happy_donut/
├── happy_donut/
│   ├── assets/
│   │   ├── images/          # Gambar produk donut
│   │   ├── style.css        # Style utama
│   │   ├── style_product.css # Style halaman produk
│   │   └── style_checkout.css # Style halaman checkout
│   ├── header.php           # Header & navigasi
│   ├── footer.php           # Footer
│   ├── index.php            # Halaman beranda
│   ├── product.php          # Katalog produk
│   ├── checkout.php         # Halaman checkout
│   ├── proses_checkout.php  # Proses pemesanan
│   ├── login.php            # Halaman login
│   ├── register.php         # Halaman register
│   ├── logout.php           # Proses logout
│   ├── db.php               # Konfigurasi database
│   └── style.css            # Style tambahan
└── .gitignore
```

## 👤 Author

**Zidan Aljuhdy**
- GitHub: [@veldans](https://github.com/veldans)
- Email: zidanaljuhdy10@gmail.com

---

<p align="center">
  <i>🍩 Dengan Happy Donut, Semua Senang! 🍩</i><br>
  <strong>© 2026 Zidan Aljuhdy</strong>
</p>
