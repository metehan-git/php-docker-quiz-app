<?php
$servername = "db";
$username = "root";
$password = "";
$dbname = "quiz_db";

// Veritabanı bağlantısını oluştur
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}
// echo "Veritabanına başarıyla bağlanıldı"; // Başarılı bağlantıyı test etmek için kullanabilirsiniz.
?>