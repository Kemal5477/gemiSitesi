<?php

session_start(); 

if (!(isset($_SESSION["kullanici_girdi"]) && $_SESSION["kullanici_girdi"] == "evet")) 
{
   header("Location: login.php");
   exit;
} 

?>


<!DOCTYPE html>
<html>
    <head>
         <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title></title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
        <link rel="stylesheet" href="anaSayfaSekil.css">
        <link rel="stylesheet" href="menu.css">
        <style>
            .cikis{
                margin-top:20px;
            }

        </style>
    </head>
    <body class="hepsi">
        <div>
         <div class="has-text-info is-size-1 has-text-weight-medium">Hoşgeldiniz, Sn. <span class=has-text-warning has-text-weight-medium><?php echo $_SESSION["kullanici_adi"]; ?></span></div>
        <h1 class="has-text-danger is-size-2">MENÜ</h1>
        <ul>
        <li><a href="kayitformu.php" class="button is-primary"> Yeni Gemi Kaydı Gir </a>
        <li><a href="listele.php" class="button is-success" > Gemi Kayıtlarını Listele </a>
        <li><a href="silmelistesi.php" class="button is-danger"> Gemi Kaydı Sil </a>
        <li><a href="guncellelistesi.php" class="button is-light"> Gemi Kaydını Güncelle </a>
        <li class="cikis"><a href="cikisyap.php" class="button is-danger">Çıkış Yap</a>
        <ul>
       </div>
    </body>
</html>