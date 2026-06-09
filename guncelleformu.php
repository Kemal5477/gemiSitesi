<?php 
session_start(); 

if (!(isset($_SESSION["kullanici_girdi"]) && $_SESSION["kullanici_girdi"] == "evet")) {
   header("Location: login.php");
   exit;
} 

require_once "config.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: guncellelistesi.php");
    exit;
}

$gemi_id = $_GET['id'];
$eski_veri_sorgusu = mysqli_query($db, "SELECT * FROM gemi WHERE gemi_id = $gemi_id");
$gemi = mysqli_fetch_assoc($eski_veri_sorgusu);

if (!$gemi) {
    header("Location: guncellelistesi.php");
    exit;
}

// Kullanıcı formu doldurup "Değişiklikleri Kaydet" butonuna bastığında çalışacak alan 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gemiadi = $_POST['gemiadi'];
    $gemitonaji = $_POST['gemitonaji'];
    $gemituru = $_POST['gemituru'];
    $gemibayrak = $_POST['gemibayrak'];
    $gemitarih = $_POST['gemitarih'];
    $sql_uyumlu_tarih = date("Y-m-d", strtotime($gemitarih));

    $guncelle_sql = "UPDATE gemi SET 
                    gemi_adi = '$gemiadi', 
                    gemi_tonaj = '$gemitonaji', 
                    gemi_turu = '$gemituru', 
                    gemi_bayrak = '$gemibayrak', 
                    gemi_gelis_tarihi = '$sql_uyumlu_tarih' 
                    WHERE gemi_id = $gemi_id";

    $guncelle_cevap = mysqli_query($db, $guncelle_sql);
    mysqli_close($db);

    if ($guncelle_cevap) {
        header("Location: guncellelistesi.php?durum=guncelleme_basari");
        exit;
    } else {
        header("Location: guncellelistesi.php?durum=guncelleme_hata");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gemi Güncelleme Formu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="anaSayfaSekil.css">
    <link rel="stylesheet" href="kayitformu.css">
</head>
<body class="hepsi">
    <div style="width: 90%; max-width: 600px; margin: 40px auto; padding: 20px;">
        <div class="has-text-info is-size-1 has-text-weight-medium text-center mb-5">GEMİ GÜNCELLEME</div>
        
        <div id="js-uyari-kutusu" class="notification is-danger" style="display: none; width: 100%; margin: 10px auto;"></div>

        <form id="gemiFormu" action="" method="POST">

            <div class="kayit">
                <label class="has-text-warning is-size-4">Gemi Adı:</label>
                <input type="text" name="gemiadi" id="gemiadi" class="input" value="<?php echo $gemi['gemi_adi']; ?>">
            </div>

            <div class="kayit">
                <label class="has-text-warning is-size-4">Geminin Tonajı:</label>
                <input type="number" name="gemitonaji" id="gemitonaji" class="input" min="0" value="<?php echo $gemi['gemi_tonaj']; ?>">
            </div>

            <div class="kayit">
                <label class="has-text-warning is-size-4">Geminin Türü:</label>
                <input type="text" name="gemituru" id="gemituru" class="input" value="<?php echo $gemi['gemi_turu']; ?>">
            </div>

            <div class="kayit">
                <label class="has-text-warning is-size-4">Geminin Bayrağı:</label>
                <input type="text" name="gemibayrak" id="gemibayrak" class="input" value="<?php echo $gemi['gemi_bayrak']; ?>">
            </div>

            <div class="kayit">
                <label class="has-text-warning is-size-4">Geminin Geliş Tarihi:</label>
                <input type="date" name="gemitarih" id="gemitarih" class="input" value="<?php echo $gemi['gemi_gelis_tarihi']; ?>">
            </div>

            <div class="mt-5">
                <button type="submit" class="button is-success">Değişiklikleri Kaydet</button>
                <a href="guncelleistesi.php" class="button is-danger">İptal Et</a>
            </div>
            
        </form>
    </div>

    <script>
        let uyari_mesaji = "";
        const form = document.getElementById('gemiFormu');
        
        form.addEventListener('submit', function(olay) {
            const gemiAdiKutusu = document.getElementById('gemiadi').value.trim();
            const gemiTonajiKutusu = document.getElementById('gemitonaji').value.trim();
            const gemiTuruKutusu = document.getElementById('gemituru').value.trim();
            const gemiBayrakKutusu = document.getElementById('gemibayrak').value.trim();
            const gemiTarihKutusu = document.getElementById('gemitarih').value.trim();
            
            const uyariKutusu = document.getElementById('js-uyari-kutusu');
            uyariKutusu.style.display = "none";
            uyariKutusu.textContent = "";
            
            if (gemiAdiKutusu === "" || gemiTonajiKutusu ==="" || gemiTuruKutusu ==="" || gemiBayrakKutusu==="" || gemiTarihKutusu==="") {
                olay.preventDefault(); 
                uyari_mesaji = "Lütfen boş alan bırakmayın!!";
                uyariKutusu.textContent = uyari_mesaji; 
                uyariKutusu.style.display = "block";    
            }
        });
    </script>
</body>
</html>