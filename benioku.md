# Quiz App

Bu proje, kullanıcıların interaktif bir arayüz üzerinden soruları yanıtlayabileceği, Docker ile konteynerize edilmiş basit bir web tabanlı test (quiz) uygulamasıdır. Proje, soru ekleme ve silme işlemlerinin yapılabildiği bir admin paneli de içermektedir.

## Table of Contents (İçindekiler)

- [Proje Özellikleri](#proje-özellikleri)
- [Kullanılan Teknolojiler](#kullanılan-teknolojiler)
- [Mimari ve Kod Yapısı](#mimari-ve-kod-yapısı)
- [Kurulum ve Çalıştırma](#kurulum-ve-çalıştırma)
- [API Uç Noktaları](#api-uç-noktaları)
- [Temel Bileşenler ve İş Mantığı](#temel-bileşenler-ve-i̇ş-mantığı)
- [Yapılandırma](#yapılandırma)
- [Veritabanı Yapısı](#veritabanı-yapısı)
- [Geliştirici Rehberi](#geliştirici-rehberi)
- [Lisans](#lisans)

## Proje Özellikleri

- **İnteraktif Quiz Arayüzü**: Kullanıcı dostu bir arayüzde soruları yanıtlama.
- **Zamanlayıcı**: Her soru için geri sayım sayacı.
- **Skor Takibi**: Test sonrasında doğru ve yanlış cevap sayısını gösteren sonuç ekranı.
- **Admin Paneli**: Web arayüzü üzerinden kolayca soru ekleme ve silme.
- **Dinamik Soru Yükleme**: Sorular veritabanından asenkron olarak çekilir.
- **Konteynerize Yapı**: Docker ve Docker Compose sayesinde kolay kurulum ve taşınabilirlik.

## Kullanılan Teknolojiler

- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript (ES5 Prototip tabanlı)
- **Veritabanı**: MySQL 5.7
- **Web Sunucusu**: Apache
- **Konteynerizasyon**: Docker, Docker Compose
- **Kütüphaneler**: Bootstrap (Admin paneli ve ikonlar için)

## Mimari ve Kod Yapısı

### Mimari Yaklaşım

Proje, **Monolith** bir mimari yaklaşımla geliştirilmiştir. Frontend ve Backend katmanları mantıksal olarak ayrı dosyalarda yönetilmektedir ancak aynı proje çatısı altında çalışmaktadır. Tam anlamıyla bir MVC (Model-View-Controller) deseni uygulanmamıştır.

### Kod Stili

- **PHP**: Prosedürel bir yaklaşım benimsenmiştir. Güvenlik için `prepared statement`'lar kullanılmaktadır.
- **JavaScript**: Modern `class` yapısı yerine ES5 standardında `constructor function` ve `prototype` tabanlı nesne yönelimli programlama kullanılmıştır.

### Dizin Yapısı

```
.
├── Dockerfile
├── README.md
├── admin.php
├── css/
│   └── style.css
├── database.sql
├── db_connect.php
├── docker-compose.yml
├── get_questions.php
├── index.html
└── js/
    ├── app.js
    ├── quiz.js
    ├── soru.js
    └── ui.js
```

- `css/`: Uygulamanın stil dosyalarını içerir.
- `js/`: Frontend JavaScript kodlarını barındırır.
- `admin.php`: Soru ekleme/silme admin paneli.
- `database.sql`: Veritabanı şeması ve başlangıç verileri.
- `db_connect.php`: Veritabanı bağlantı scripti.
- `docker-compose.yml`: Docker servislerinin tanımı.
- `Dockerfile`: Projenin Docker imajını oluşturan talimatlar.
- `get_questions.php`: Soruları JSON formatında sunan API ucu.
- `index.html`: Ana quiz uygulaması sayfası.

## Kurulum ve Çalıştırma

Projeyi yerel makinenizde çalıştırmak için aşağıdaki adımları izleyin.

### Gereksinimler

- [Docker](https://www.docker.com/get-started)
- [Docker Compose](https://docs.docker.com/compose/install/)

### Adımlar

1.  **Projeyi klonlayın veya indirin.**

2.  **Docker konteynerlerini başlatın:**
    Projenin ana dizininde aşağıdaki komutu çalıştırın.
    ```bash
    docker-compose up -d
    ```

3.  **Uygulamaya Erişin:**
    - **Quiz Arayüzü**: `http://localhost`
    - **Admin Paneli**: `http://localhost/admin.php`

    > **Önemli Not:** Quizi başlatabilmek için önce `admin.php` sayfasından soru eklemelisiniz.

4.  **Uygulamayı Durdurma:**
    ```bash
    docker-compose down
    ```

## API Uç Noktaları

- **`GET /get_questions.php`**
  - **Açıklama**: Veritabanındaki tüm soruları JSON formatında döndürür.
  - **Örnek Yanıt**:
    ```json
    [
        {
            "soruMetni": "Türkiye'nin başkenti neresidir?",
            "cevapSecenekleri": { "a": "Ankara", "b": "İstanbul", "c": "İzmir", "d": "Bursa" },
            "dogruCevap": "a"
        }
    ]
    ```

## Temel Bileşenler ve İş Mantığı

### Ana Modüller ve Akış

1.  Kullanıcı `index.html` sayfasını açar ve "Start Quiz" butonuna tıklar.
2.  `app.js`, `fetch` ile `get_questions.php`'den soruları çeker.
3.  Gelen JSON verisi ile `Soru` ve `Quiz` nesneleri oluşturulur.
4.  `ui.js` kullanılarak arayüz güncellenir ve ilk soru gösterilir.
5.  Kullanıcı cevap verdiğinde, `app.js` içindeki `optionSelected` fonksiyonu cevabı kontrol eder.
6.  Tüm sorular bittiğinde sonuç ekranı gösterilir.
7.  `admin.php` sayfası, veritabanına doğrudan soru ekleme ve silme imkanı tanır.

### Veri Modelleri

- **Veritabanı**: `sorular` tablosu (`id`, `soru_metni`, cevaplar, `dogru_cevap`).
- **JavaScript**: `Soru(soruMetni, cevapSecenekleri, dogruCevap)` ve `Quiz(sorular)` nesneleri istemci tarafında veriyi yönetir.

## Yapılandırma

- **`docker-compose.yml`**: `web` ve `db` servislerini, port yönlendirmelerini, volume'leri ve veritabanı için çevre değişkenlerini (`MYSQL_DATABASE` vb.) tanımlar.
- **`Dockerfile`**: `php:apache` imajını temel alır, `mysqli` PHP eklentisini kurar ve proje dosyalarını konteyner içine kopyalar.
- **`db_connect.php`**: Veritabanı bağlantı bilgilerini içerir. Docker ağı sayesinde `$servername` olarak `db` kullanılır.

## Veritabanı Yapısı

Uygulama, `quiz_db` adında bir veritabanı ve `sorular` adında bir tablo kullanır. `database.sql` dosyası, konteyner ilk kez başlatıldığında bu yapıyı ve örnek soruları otomatik olarak oluşturur.

```sql
CREATE TABLE sorular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    soru_metni TEXT NOT NULL,
    cevap_a VARCHAR(255) NOT NULL,
    cevap_b VARCHAR(255) NOT NULL,
    cevap_c VARCHAR(255) NOT NULL,
    cevap_d VARCHAR(255) NOT NULL,
    dogru_cevap VARCHAR(1) NOT NULL
);
```

## Geliştirici Rehberi

### Değişiklik Yaparken Dikkat Edilmesi Gerekenler

- **Kod Standardı**: JavaScript kodu ES5 standardındadır. Yeni eklenecek kodların bu yapıya uygun olması önemlidir.
- **Güvenlik**: Veritabanı sorgularında SQL enjeksiyonunu önlemek için `prepared statement` kullanımı zorunludur.
- **Docker Bağımlılığı**: Yeni bir PHP eklentisi gibi sunucu taraflı bir bağımlılık eklenirse, `Dockerfile` güncellenmelidir.
- **Veritabanı Değişiklikleri**: Veritabanı şeması değişirse, `database.sql` güncellenmeli ve konteynerler yeniden oluşturulmalıdır (`docker-compose down && docker-compose up -d --build`).

### Esnek Olan Kısımlar

- Arayüz (`index.html`, `css/style.css`) tamamen değiştirilebilir.
- Quiz mantığı (`js` dosyaları) yeni özellikler eklenerek geliştirilebilir.
- Admin paneli (`admin.php`) daha kullanıcı dostu ve işlevsel hale getirilebilir.

## Lisans

Bu proje [MIT Lisansı](https://opensource.org/licenses/MIT) ile lisanslanmıştır.