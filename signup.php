<?php

require_once "config.php";

$hata_mesaji = "";
$sifre_hata_mesaji="";
$username_hata_mesaji="";
$email_hata_mesaji="";
$basari_mesaji="";


if (isset($_POST["username"]))
{
    $form_username = $_POST["username"];
    $form_password = $_POST["password"];
    $form_email = $_POST["email"];

    if($form_username==""){
        $username_hata_mesaji="Kullanıcı adı boş olamaz!";
    }
    if($form_email==""){
        $email_hata_mesaji="E-mail boş olamaz!";
    }

    $passlen = strlen($form_password);
    if($passlen < 6 || $passlen > 15)
    {
        $sifre_hata_mesaji= "Şifre en az 6, en fazla 15 karakterden oluşmalıdır!";
       
    }
     if (empty($sifre_hata_mesaji) && empty($username_hata_mesaji) && empty($email_hata_mesaji)){
    $sd = mysqli_query($db, "SELECT * FROM admin WHERE `admin_user_name` = '$form_username' OR `admin_email` = '$form_email'");
    
    if (mysqli_num_rows($sd) != 0)
    {
       $hata_mesaji = "Bu kullanıcı adı veya e-posta adresi zaten kayıtlı!";
    }
    else
    {

        $form_password_hash = hash("sha256", $form_password);

        $rt = mysqli_query($db, "INSERT INTO `admin` (`admin_user_name`, `admin_email`, `admin_password`) VALUES ('".$form_username."', '".$form_email."', '".$form_password_hash."')");

        if (mysqli_errno($db) != 0)
        {
            echo "Bir hata meydana geldi!";
            exit;
        }

        $basari_mesaji="Kaydınız başarıyla oluşturuldu!";
 
    }
     }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
    <link rel="stylesheet" href="signup.css">
</head>
<body class="signup">
    <div><h1 class="has-text-warning is-size-1 has-text-weight-medium">TERSANE GEMİ KAYIT SİSTEMİ</h1></div>

<form action="signup.php" method="POST" class="signup-form">

    <?php if (!empty($hata_mesaji)): ?>
        <div class="notification is-danger is-light has-text-centered mb-5" style="border-radius: 8px; font-weight: bold; width: 100%;">
            <?php echo $hata_mesaji; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($sifre_hata_mesaji)): ?>
        <div class="notification is-danger is-light has-text-centered mb-5" style="border-radius: 8px; font-weight: bold; width: 100%;">
            <?php echo $sifre_hata_mesaji; ?>
        </div>
    <?php endif; ?>

     <?php if (!empty($email_hata_mesaji)): ?>
        <div class="notification is-danger is-light has-text-centered mb-5" style="border-radius: 8px; font-weight: bold; width: 100%;">
            <?php echo $email_hata_mesaji; ?>
        </div>
    <?php endif; ?>

     <?php if (!empty($username_hata_mesaji)): ?>
        <div class="notification is-danger is-light has-text-centered mb-5" style="border-radius: 8px; font-weight: bold; width: 100%;">
            <?php echo $username_hata_mesaji; ?>
        </div>
    <?php endif; ?>

     <?php if (!empty($basari_mesaji)): ?>
        <div class="notification is-success is-light has-text-centered mb-5" style="border-radius: 8px; font-weight: bold; width: 100%;">
            <?php echo $basari_mesaji; ?>
            <div>Giriş yapmak için <a href="login.php" class="has-text-link">tıkla</a></div>
        </div>
    <?php endif; ?>

    <div class="form-row">
     <label class="form-label has-text-danger is-size-5">Kullanıcı adı:</label>
     <input type="text" name="username" class="input" maxlength="40">
    </div>

    <div class="form-row">
       <label class="form-label has-text-danger is-size-5">Şifre:</label>
       <input type="password" name="password" class="input" maxlength="15">
    </div>

    <div class="form-row">
     <label class="form-label has-text-danger is-size-5">E-posta:</label>
     <input type="email" name="email" class="input" maxlength="50">
    </div>

   <div class="form-row button-row">
        <button type="submit" class="button is-primary" id="kayitOl">Kayıt Ol</button>
    </div>
</form>
</body>


</html>