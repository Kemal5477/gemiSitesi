<?php 
session_start(); 

if (!(isset($_SESSION["kullanici_girdi"]) && $_SESSION["kullanici_girdi"] == "evet")) {
   header("Location: login.php");
   exit;
} 


session_unset();//değişkenleri temizle

session_destroy();//oturumu kapat

header("Location: login.php");
exit;

?>