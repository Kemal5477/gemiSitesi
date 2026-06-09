<?php 

require_once "config.php";

$hata_mesaji="";
$basari_mesaji="";

$gemiadi=$_POST['gemiadi'];
$gemitonaji=$_POST['gemitonaji'];
$gemituru=$_POST['gemituru'];
$gemibayrak=$_POST['gemibayrak'];
$gemitarih=$_POST['gemitarih'];
$sql_uyumlu_tarih = date("Y-m-d", strtotime($gemitarih));

$sql="INSERT INTO gemi (gemi_adi,gemi_tonaj,gemi_turu,gemi_bayrak,gemi_gelis_tarihi) VALUES ('$gemiadi','$gemitonaji','$gemituru','$gemibayrak','$sql_uyumlu_tarih')";

$cevap = mysqli_query( $db,$sql);


if(!$cevap) {
    header("Location: kayitformu.php?durum=hata");
    exit;
} else {
    header("Location: kayitformu.php?durum=basari");
    exit;
}

mysqli_close($db);

?>