# Forum Liberum

Forum Liberum adalah platform forum berbasis Laravel yang dirancang khusus untuk para pecinta buku dan cerita. Platform ini menyediakan ruang bebas dan terbuka untuk berbagi pandangan, berdiskusi, dan mengeksplorasi makna di balik lembar demi lembar bacaan.

## Fitur Utama

### 🎯 Kategori dan Genre
- **Fiksi**: Novel, Cerpen, Puisi, Dongeng, Komik, Drama, Thriller, Romantis, Horor
- **Non-Fiksi**: Biografi, Buku Ilmiah, Karya Ilmiah, Ensiklopedia, Kamus, Atlas, Buku Pendidikan

### 📱 Media Support
- **Gambar**: Upload dan tampilkan gambar (PNG, JPG, GIF hingga 10MB)
- **Video**: Upload dan putar video (MP4, AVI, MOV hingga 50MB)
- **Text**: Postingan teks biasa tanpa media

### 💬 Interaksi Sosial
- **Like**: Berikan like pada postingan dan komentar
- **Komentar**: Berikan komentar pada postingan
- **View Count**: Melihat jumlah kunjungan postingan
- **Popular Posts**: Postingan populer berdasarkan likes dan komentar

### 🔍 Pencarian dan Navigasi
- **Search Bar**: Cari postingan berdasarkan judul atau konten
- **Sidebar Navigation**: Navigasi mudah ke kategori dan fitur
- **Breadcrumb**: Navigasi breadcrumb untuk kategori

## Struktur Aplikasi

### Database Schema

#### Categories Table
```sql
- id (Primary Key)
- name (String)
- slug (String, Unique)
- description (Text, Nullable)
- parent_id (Foreign Key, Nullable)
- type (String: main, fiksi, non_fiksi, sub)
- icon (String, Nullable)
- timestamps
```

#### Threads Table
```sql
- id (Primary Key)
- title (String)
- body (Text)
- slug (String, Unique)
- media_type (String: image, video, null)
- media_path (String, Nullable)
- author_id (Foreign Key)
- category_id (Foreign Key)
- likes_count (Integer, Default: 0)
- replies_count (Integer, Default: 0)
- views_count (Integer, Default: 0)
- is_featured (Boolean, Default: false)
- timestamps
```

### File Structure

```
resources/
├── views/
│   ├── layouts/
│   │   └── liberum.blade.php          # Layout utama forum
│   ├── components/
│   │   └── liberum-layout.blade.php   # Component layout
│   ├── home/
│   │   └── index.blade.php            # Halaman beranda
│   └── threads/
│       ├── create.blade.php           # Form buat postingan
│       ├── show.blade.php             # Detail postingan
│       ├── popular.blade.php          # Postingan populer
│       └── category.blade.php         # Postingan per kategori
```

## Instalasi dan Setup

### Prerequisites
- PHP 8.0 atau lebih tinggi
- Composer
- MySQL/PostgreSQL
- Node.js & NPM (untuk asset compilation)

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd liberum
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   ```bash
   # Edit .env file dengan konfigurasi database
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=liberum_forum
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Storage Setup**
   ```bash
   php artisan storage:link
   ```

7. **Compile Assets**
   ```bash
   npm run dev
   ```

8. **Start Server**
   ```bash
   php artisan serve
   ```

## Penggunaan

### Membuat Postingan Baru
1. Login ke akun Anda
2. Klik tombol "Buat Postingan Baru" di beranda
3. Isi judul, pilih kategori, dan tulis konten
4. Upload media (opsional): gambar atau video
5. Klik "Publikasikan"

### Menjelajahi Kategori
1. Gunakan sidebar kiri untuk melihat kategori
2. Klik pada kategori "Fiksi" atau "Non-Fiksi" untuk melihat sub-kategori
3. Pilih sub-kategori untuk melihat semua postingan dalam kategori tersebut

### Mencari Postingan
1. Gunakan search bar di navbar atas
2. Ketik kata kunci yang ingin dicari
3. Hasil pencarian akan menampilkan postingan yang relevan

### Berinteraksi dengan Postingan
1. **Like**: Klik tombol like untuk memberikan like
2. **Komentar**: Scroll ke bawah postingan dan tulis komentar
3. **Share**: Bagikan link postingan ke media sosial

## API Endpoints

### Threads
- `GET /` - Beranda dengan postingan terbaru
- `GET /threads/create` - Form buat postingan baru
- `POST /threads` - Simpan postingan baru
- `GET /threads/{category}/{thread}` - Detail postingan
- `POST /threads/{thread}/like` - Like/unlike postingan

### Categories
- `GET /category/{category}` - Postingan dalam kategori tertentu
- `GET /popular` - Postingan populer

### Replies
- `POST /replies` - Tambah komentar
- `POST /replies/{reply}/like` - Like/unlike komentar

## Teknologi yang Digunakan

- **Backend**: Laravel 8
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Jetstream
- **File Storage**: Laravel Storage
- **Icons**: Heroicons

## Kontribusi

1. Fork repository
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## Kontak

- **Email**: [your-email@example.com]
- **Website**: [https://liberum-forum.com]

---

**Forum Liberum** - Tempat para pecinta buku berbagi cerita dan diskusi 📚✨ 