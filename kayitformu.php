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
        <link rel="stylesheet" href="kayitformu.css">

    </head>
    <body class="hepsi">
        <div class="has-text-info is-size-1 has-text-weight-medium">GEMİ BİLGİLERİ</div>
        <div id="js-uyari-kutusu" class="notification is-danger" style="display: none; width: 100%; max-width: 500px; margin: 10px auto;"></div>
         <form action="kaydet.php" method="POST" id="gemiFormu">

        <?php
if (isset($_GET['durum'])) {
    if ($_GET['durum'] == 'basari') {
        echo '<div class="notification is-success">Verileriniz Başarıyla Kaydedildi!</div>';
    } elseif ($_GET['durum'] == 'hata') {
        echo '<div class="notification is-danger">Hata oluştu!</div>';
    }
}
?>

            <div class="kayit">
            <label class="has-text-warning is-size-4">Gemi Adı:</label>
            <input type="text" name="gemiadi" id="gemiadi" class="input" maxlength="100" placeholder="Örn: TR-102">
            </div>

            <div class="kayit">
            <label class="has-text-warning is-size-4">Geminin Tonajı:</label>
            <input type="number" name="gemitonaji" id="gemitonaji" class="input" min="0" placeholder="Örn: 10">
            </div>

            <div class="kayit">
            <label class="has-text-warning is-size-4">Geminin Türü:</label>
            <input type="text" name="gemituru" id="gemituru"class="input" maxlength="100">
            </div>

            <div class="kayit">
            <label class="has-text-warning is-size-4">Geminin Bayrağı:</label>
            <input type="text" name="gemibayrak" id="gemibayrak" class="input" maxlength="20">
            </div>

            <div class="kayit">
            <label class="has-text-warning is-size-4">Geminin Geliş Tarihi:</label>
            <input type="date" name="gemitarih" id="gemitarih" class="input">
            </div>

           <div>
               <button type="submit" class="button is-success ">Kaydet</button>
               <a href="menu.php" class="button is-danger">Geri Dön</a>
           </div>
            
        </form>

        
    </body>

    <script>
    let uyari_mesaji = "";
    const form = document.getElementById('gemiFormu');
    
    form.addEventListener('submit', function(olay) {
        console.log("Asil bilgilendirme: Kaydet butonuna basıldı ve form tetiklendi!");
    
        // Inputların HTML içinde id="gemiadi" şeklinde ID'leri tanımlı olmalıdır hünkarım
        const gemiAdiKutusu = document.getElementById('gemiadi').value.trim();
        const gemiTonajiKutusu = document.getElementById('gemitonaji').value.trim();
        const gemiTuruKutusu = document.getElementById('gemituru').value.trim();
        const gemiBayrakKutusu = document.getElementById('gemibayrak').value.trim();
        const gemiTarihKutusu = document.getElementById('gemitarih').value.trim();
        
        // Önceki basıştan kalan eski uyarıyı temizleyip kutuyu gizliyoruz hünkarım
        const uyariKutusu = document.getElementById('js-uyari-kutusu');
        uyariKutusu.style.display = "none";
        uyariKutusu.textContent = "";
        
        if (gemiAdiKutusu === "" || gemiTonajiKutusu ==="" || gemiTuruKutusu ==="" || gemiBayrakKutusu==="" || gemiTarihKutusu==="") {
            olay.preventDefault(); 
            
            uyari_mesaji = "Lütfen boş alan bırakmayın!!";
            
          
            uyariKutusu.textContent = uyari_mesaji; 
            uyariKutusu.style.display = "block";
    });
</script>
</html>