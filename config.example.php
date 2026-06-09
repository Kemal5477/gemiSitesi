<?php
// Bu dosyayi kopyalayip adini "config.php" yapin ve kendi bilgilerinizi girin.

$db_host = "localhost"; 
$db_user = "KULLANICI_ADINIZI_BURAYA_YAZIN";
$db_pass = "SIFRENIZI_BURAYA_YAZIN";
$db_name = "VERITABANI_ADINIZI_BURAYA_YAZIN";

$db = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if(mysqli_connect_errno()) {
    echo "Veritabani baglantisi kurulamadi: " . mysqli_connect_error();
    exit();
}

mysqli_set_charset($db, "utf8mb4");
?>