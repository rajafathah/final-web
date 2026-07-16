# Global Supply Chain Risk Intelligence Platform

Platform monitoring risiko rantai pasok global real-time berbasis Multi-API dan analitik data terdistribusi menggunakan **Laravel 11**, **MySQL**, **Leaflet.js**, dan **Chart.js**.

---

## 📌 Deskripsi Platform

**Global Supply Chain Risk Intelligence Platform** adalah sistem analitik canggih yang dirancang untuk membantu importir, manajer logistik, dan analis bisnis dalam memantau, memprediksi, dan mengelola risiko pengiriman barang antarnegara. Sistem ini mengintegrasikan data cuaca ekstrem, fluktuasi ekonomi makro, stabilitas mata uang valuta asing, dan sentimen berita geopolitik secara langsung melalui pemanggilan Multi-API eksternal secara paralel.

Platform melakukan pemrosesan data secara lokal menggunakan mesin analisis sentimen berbasis leksikon (*lexicon-based sentiment analysis*) dan melakukan penilaian risiko terbobot (*Weighted Risk Model*) guna mengklasifikasikan status risiko negara secara akurat (Low, Medium, High Risk).

---

## 🚀 Fitur Utama

1.  **Global Country Dashboard**: Menampilkan ringkasan data ekonomi makro (PDB, Laju Inflasi) dan cuaca pelabuhan secara terpadu.
2.  **Peta Risiko Spasial & Port Locator**: Visualisasi geospatial interaktif menggunakan **Leaflet.js** dan basemap **CartoDB Positron** untuk menampilkan titik pelabuhan laut global dan indikator radius risiko negara.
3.  **Country Comparison Engine**: Membandingkan status risiko dan metrik ekonomi makro dua negara berbeda secara berdampingan secara real-time.
4.  **Watchlist & Favorite Monitoring**: Memungkinkan pengguna untuk menandai negara penting guna dipantau secara khusus pada bilah navigasi (sidebar).
5.  **News Sentiment Intelligence (Lexicon PHP)**: Menarik berita logistik secara real-time dari **GNews API**, menganalisis sentimen artikel berita secara lokal, dan menyimpan hasilnya sementara di basis data.
6.  **Visualisasi Tren Multi-Grafik**: Mengintegrasikan **Chart.js** untuk merender diagram garis tren ekonomi, diagram batang komponen risiko, dan diagram lingkaran sentimen berita.
7.  **Admin CRUD Console**: Panel khusus administrator untuk melakukan manajemen dataset pelabuhan dan artikel analisis logistik.

---

## 🛠️ Arsitektur Teknologi

*   **Backend Framework**: Laravel 11.x (PHP 8.3+)
*   **Database**: MySQL 8.x / MariaDB
*   **Frontend Styling**: Bootstrap 5.x & Bootstrap Icons
*   **Geospatial Library**: Leaflet.js 1.9 (OpenStreetMap Tiles)
*   **Data Visualization**: Chart.js 4.x
*   **Integrasi API Eksternal**:
    *   **Open-Meteo API** (Suhu, curah hujan, angin badai)
    *   **World Bank API** (Data PDB nominal, laju inflasi historis, populasi)
    *   **REST Countries API** (Nama resmi, wilayah, mata uang, bendera)
    *   **ExchangeRate API** (Kurs valuta asing real-time)
    *   **GNews API** (Berita logistik, perdagangan, dan ekonomi global)

---

## 🔬 Penjelasan Rumus & Algoritma Analitis

### 1. Lexicon-Based Sentiment Analysis
Mesin analisis sentimen lokal bekerja secara independen di backend PHP untuk menghitung kecenderungan emosi berita logistik tanpa menggunakan API berbayar:
*   **Preprocessing**: Teks dibersihkan dari tanda baca menggunakan regex `/[^\w\s]/u` dan dikonversi menjadi huruf kecil (*case-insensitive*).
*   **Lexicon Cache**: Kamus kata positif (`positive_words`) dan negatif (`negative_words`) diambil dari database dan di-cache selama 24 jam untuk kecepatan pemrosesan data.
*   **Formulasi Sentimen Dinamis**:
    *   Jika jumlah kecocokan kata positif dan negatif seimbang ($positiveScore = $negativeScore$): Persentase netral ditetapkan sebesar 50%, positif 25%, dan negatif 25% (Label: `Neutral`).
    *   Jika tidak seimbang, porsi persentase netral dihitung secara dinamis sesuai margin kedekatan nilai skor positif dan negatif:
        $$\text{Neutral \%} = \left(1.0 - \frac{|Positive - Negative|}{Positive + Negative}\right) \times 50.0\%$$
        Sisa persentase 100% kemudian dialokasikan secara proporsional kepada porsi positif dan negatif untuk transisi sentimen yang sangat halus.

### 2. Weighted Risk Model
Total indeks skor risiko negara (skala 0 - 100) dihitung secara matematis menggunakan rumus bobot terdistribusi:
$$\text{Skor Risiko} = (\text{Weather} \times 0.3) + (\text{Inflation} \times 0.2) + (\text{News Sentiment} \times 0.4) + (\text{Currency} \times 0.1)$$

*   **Weather Risk (30%)**: Rata-rata empat komponen cuaca pelabuhan (suhu ekstrem, curah hujan terhadap batas 50mm, kecepatan angin terhadap batas 60km/jam, dan peta keparahan WMO codes).
*   **Inflation Risk (20%)**: Skala inflasi 0% - 20% dikonversi ke risiko 0 - 100. Nilai inflasi di luar rentang tersebut (hiperinflasi) dinilai sebagai risiko maksimal (100) dan deflasi dinilai sebagai risiko sedang (50).
*   **Political & News Risk (40%)**: Diambil langsung dari persentase sentimen negatif berita yang baru dianalisis.
*   **Currency Risk (10%)**: Stabilitas mata uang global yang diambil berdasarkan volatilitas forex terhadap USD.

**Klasifikasi Tingkat Risiko:**
*   🟢 **Low Risk**: Skor total < 35
*   🟡 **Medium Risk**: Skor total 35 - 65
*   🔴 **High Risk**: Skor total > 65

---

## ⚙️ Langkah Cepat Instalasi Lokal

1.  **Clone Repositori**:
    ```bash
    git clone https://github.com/USERNAME/REPO_NAME.git
    cd REPO_NAME
    ```
2.  **Instal Dependensi**:
    ```bash
    composer install
    npm install
    ```
3.  **Konfigurasi File Environment**:
    Salin berkas `.env.example` menjadi `.env` dan konfigurasikan koneksi database MySQL Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=risk_intelligence_db
    DB_USERNAME=root
    DB_PASSWORD=
    
    GNEWS_API_KEY=Kunci_API_GNews_Anda
    ```
4.  **Generate Application Key & Database Preparation**:
    ```bash
    php artisan key:generate
    php artisan migrate --seed
    ```
5.  **Jalankan Local Development Server**:
    ```bash
    php artisan serve
    ```
    Akses dashboard di browser Anda di alamat: **`http://127.0.0.1:8000`**
