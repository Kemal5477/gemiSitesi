<?php 
session_start(); 

if (!(isset($_SESSION["kullanici_girdi"]) && $_SESSION["kullanici_girdi"] == "evet")) {
   header("Location: login.php");
   exit;
} 

require_once "config.php";

$sql = "SELECT * FROM gemi ORDER BY gemi_id DESC";
$cevap = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gemi Güncelleme Listesi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="anaSayfaSekil.css">
</head>
<body class="hepsi">

    <div style="width: 90%; max-width: 1000px; margin: 20px auto; padding: 20px;">
        
        <h1 class="has-text-info is-size-1 has-text-weight-medium text-center mb-5">GEMİ GÜNCELLEME MENÜSÜ</h1>

        <?php
        if (isset($_GET['durum']) && $_GET['durum'] == 'guncelleme_basari') {
            echo '<div class="notification is-success" style="width: 100%; max-width: 600px; margin: 10px auto;">Gemi kayıtları başarıyla güncellendi!</div>';
        } elseif (isset($_GET['durum']) && $_GET['durum'] == 'guncelleme_hata') {
            echo '<div class="notification is-danger" style="width: 100%; max-width: 600px; margin: 10px auto;">Hata oluştu, güncelleme başarısız!</div>';
        }
        ?>
        
        <div class="mb-4">
            <a href="menu.php" class="button is-link is-outlined">← Menüye Dön</a>
        </div>

        <table class="table is-bordered is-striped is-narrow is-hoverable is-fullwidth">
            <thead>
                <tr class="has-background-dark">
                    <th class="has-text-warning">ID</th>
                    <th class="has-text-warning">Gemi Adı</th>
                    <th class="has-text-warning">Tonaj</th>
                    <th class="has-text-warning">Gemi Türü</th>
                    <th class="has-text-warning">Bayrak</th>
                    <th class="has-text-warning">Geliş Tarihi</th>
                    <th class="has-text-warning">İşlemler</th> 
                </tr>
            </thead>
            <tbody>
                
                <?php
                while ($satir = mysqli_fetch_assoc($cevap)) {
                    echo "<tr>";
                    echo "<td>" . $satir['gemi_id'] . "</td>";
                    echo "<td><strong>" . $satir['gemi_adi'] . "</strong></td>";
                    echo "<td>" . $satir['gemi_tonaj'] . "</td>";
                    echo "<td>" . $satir['gemi_turu'] . "</td>";
                    echo "<td>" . $satir['gemi_bayrak'] . "</td>";
                    
                    $turkce_tarih = date("d.m.Y", strtotime($satir['gemi_gelis_tarihi']));
                    echo "<td>" . $turkce_tarih . "</td>";
                    
                    // MAVİ GÜNCELLEME BUTONU KÖPRÜSÜ:
                    echo "<td> <a href='guncelleformu.php?id=" . $satir['gemi_id'] . "' class='button is-link is-small is-rounded'>Güncelle</a> </td>";
                    
                    echo "</tr>";
                }
                ?>
                
            </tbody>
        </table>
    </div>

<?php mysqli_close($db); ?>
</body>
</html>