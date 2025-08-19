<?php
include 'db_connect.php';

$message = "";

// Silme isteği geldiğinde
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // SQL sorgusu
    $sql_delete = "DELETE FROM sorular WHERE id = ?";
    
    // Prepared statement kullanma
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $delete_id);

    if ($stmt_delete->execute()) {
        $message = "Soru başarıyla silindi";
    } else {
        $message = "Silme hatası: " . $stmt_delete->error;
    }

    $stmt_delete->close();
    
    // Silme işleminden sonra sayfayı yeniden yönlendir (GET parametresini temizlemek için)
    header("Location: admin.php");
    exit();
}

// Form gönderildiğinde (yeni soru ekleme)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $soru_metni = $_POST['soru_metni'];
    $cevap_a = $_POST['cevap_a'];
    $cevap_b = $_POST['cevap_b'];
    $cevap_c = $_POST['cevap_c'];
    $cevap_d = $_POST['cevap_d'];
    $dogru_cevap = $_POST['dogru_cevap'];

    // SQL sorgusu
    $sql = "INSERT INTO sorular (soru_metni, cevap_a, cevap_b, cevap_c, cevap_d, dogru_cevap) VALUES (?, ?, ?, ?, ?, ?)";
    
    // Prepared statement kullanma
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $soru_metni, $cevap_a, $cevap_b, $cevap_c, $cevap_d, $dogru_cevap);

    if ($stmt->execute()) {
        $message = "Yeni soru başarıyla eklendi";
    } else {
        $message = "Hata: " . $stmt->error;
    }

    $stmt->close();
    
    // Ekleme işleminden sonra sayfayı yeniden yönlendir (POST verisini temizlemek için)
    header("Location: admin.php");
    exit();
}

// Mevcut soruları çekme
$sql_select = "SELECT id, soru_metni, cevap_a, cevap_b, cevap_c, cevap_d, dogru_cevap FROM sorular";
$result = $conn->query($sql_select);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" />
    <style>
        .container { margin-top: 20px; }
        .question-list { margin-top: 40px; }
        .question-item { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; position: relative; } /* position: relative ekle */
        .delete-button { 
            position: absolute; 
            top: 10px; 
            right: 10px; 
            color: red; /* Silme butonu rengi */
            cursor: pointer;
            text-decoration: none; /* Link alt çizgisini kaldır */
            font-size: 1.2rem; /* İkon boyutunu artır */
        }
        .delete-button:hover { /* Hover efekti */
            color: darkred;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Yeni Soru Ekle</h2>
        <?php if ($message): ?>
            <div class="alert <?php echo (strpos($message, 'Hata') !== false) ? 'alert-danger' : 'alert-success'; ?>" role="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form action="admin.php" method="post">
            <div class="mb-3">
                <label for="soru_metni" class="form-label">Soru Metni</label>
                <textarea class="form-control" id="soru_metni" name="soru_metni" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="cevap_a" class="form-label">A) Cevabı</label>
                <input type="text" class="form-control" id="cevap_a" name="cevap_a" required>
            </div>
            <div class="mb-3">
                <label for="cevap_b" class="form-label">B) Cevabı</label>
                <input type="text" class="form-control" id="cevap_b" name="cevap_b" required>
            </div>
            <div class="mb-3">
                <label for="cevap_c" class="form-label">C) Cevabı</label>
                <input type="text" class="form-control" id="cevap_c" name="cevap_c" required>
            </div>
            <div class="mb-3">
                <label for="cevap_d" class="form-label">D) Cevabı</label>
                <input type="text" class="form-control" id="cevap_d" name="cevap_d" required>
            </div>
            <div class="mb-3">
                <label for="dogru_cevap" class="form-label">Doğru Cevap (a, b, c, d)</label>
                <input type="text" class="form-control" id="dogru_cevap" name="dogru_cevap" maxlength="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Soruyu Ekle</button>
        </form>

        <div class="question-list">
            <h2>Mevcut Sorular</h2>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='question-item'>";
                    // Silme butonu
                    echo '<a href="admin.php?delete_id=' . $row['id'] . '" class="delete-button" onclick="return confirm(\'Bu soruyu silmek istediğinizden emin misiniz?\');"><i class="bi bi-trash"></i> Sil</a>'; // İkonun yanına " Sil" yazısı eklendi
                    echo "<p><strong>Soru:</strong> " . $row["soru_metni"]. "</p>";
                    echo "<p><strong>A)</strong> " . $row["cevap_a"]. "</p>";
                    echo "<p><strong>B)</strong> " . $row["cevap_b"]. "</p>";
                    echo "<p><strong>C)</strong> " . $row["cevap_c"]. "</p>";
                    echo "<p><strong>D)</strong> " . $row["cevap_d"]. "</p>";
                    echo "<p><strong>Doğru Cevap:</strong> " . strtoupper($row["dogru_cevap"]). "</p>";
                    // Düzenleme butonu buraya eklenebilir
                    echo "</div>";
                }
            } else {
                echo "<p>Henüz eklenmiş soru bulunmamaktadır.</p>";
            }
            ?>
        </div>
    </div>

    <?php
    // Veritabanı bağlantısını kapat
    $conn->close();
    ?>
</body>
</html>
