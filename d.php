<?php
$host = 'localhost';
$db   = 'ozyukselcom_terwd';
$user = 'ozyukselcom_ozyukselcom_terwd';
$pass = ')cLP!FkgY_ZJ';
$charset = 'utf8';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
     $pdo = new PDO($dsn, $user, $pass);
     echo "✅ Bağlantı Başarılı!<br><br>";
     
     // Sunucudaki diğer veritabanlarını görmeye çalışalım
     echo "<b>Veritabanı Listesi:</b><br>";
     $stmt = $pdo->query("SHOW DATABASES");
     while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
         echo "📂 " . $row['Database'] . "<br>";
     }
} catch (\PDOException $e) {
     echo "❌ Hata: " . $e->getMessage();
}
?>
