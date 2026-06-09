<?php 
session_start(); 

if (!(isset($_SESSION["kullanici_girdi"]) && $_SESSION["kullanici_girdi"] == "evet")) 
{
   header("Location: login.php");
   exit;
} 

require_once "config.php";


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: silmelistesi.php"); 
    exit;
}


$silinecek_id = $_GET['id'];


$sql = "DELETE FROM gemi WHERE gemi_id = " . $silinecek_id;


$cevap = mysqli_query($db, $sql);


mysqli_close($db);

if ($cevap) {
    header("Location: silmelistesi.php?durum=silme_basari");
    exit;
} else {
    header("Location: silmelistesi.php?durum=silme_hata");
    exit;
}
?>