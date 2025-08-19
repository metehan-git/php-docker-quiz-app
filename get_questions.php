<?php
header('Content-Type: application/json');

include 'db_connect.php';

$sql = "SELECT soru_metni, cevap_a, cevap_b, cevap_c, cevap_d, dogru_cevap FROM sorular";
$result = $conn->query($sql);

$sorular = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $sorular[] = array(
            'soruMetni' => $row['soru_metni'],
            'cevapSecenekleri' => array(
                'a' => $row['cevap_a'],
                'b' => $row['cevap_b'],
                'c' => $row['cevap_c'],
                'd' => $row['cevap_d']
            ),
            'dogruCevap' => $row['dogru_cevap']
        );
    }
}

// Veritabanı bağlantısını kapat
$conn->close();

echo json_encode($sorular);
?>