<?php

session_start(); 

require_once "config.php";

$kullanici_var_mi="";


if (isset($_POST["username"]))
{
    $form_username = $_POST["username"];
    $form_password = $_POST["password"];



    
    $form_password_hash = hash("sha256", $form_password);

    $q = mysqli_query($db, "SELECT * FROM admin WHERE `admin_user_name`='$form_username' AND `admin_password`='$form_password_hash'");
    $num = mysqli_num_rows($q);

    if($num == 0)
    {
        mysqli_close($db);
        $kullanici_var_mi="Böyle bir kullanıcı bulunamadı,kullanıcı adınızı ve şifrenizi kontrol edin!";
       
    }
    else if($num == 1)
    {
        $user = mysqli_fetch_assoc($q);

        // Oturum hafıza kayıtları
        $_SESSION["kullanici_girdi"] = "evet";
        $_SESSION["kullanici_adi"] = $user["admin_user_name"];

        mysqli_close($db);

       header("Location: menu.php");
       exit;
    }

}


?>
<!DOCTYPE html>
<html>
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş Yap</title>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.0/css/bulma.min.css">
     <link rel="stylesheet" href="login.css">
</head>
<body class="login">
<form action="login.php" method="POST" class="login-form">
    <div><h1 class="has-text-warning is-size-1 has-text-weight-medium">TERSANE GEMİ KAYIT SİSTEMİ</h1></div>

<?php if (!empty($kullanici_var_mi)): ?>
        <div class="notification is-danger is-light has-text-centered mb-5" style="border-radius: 8px; font-weight: bold; width: 100%;">
            <?php echo $kullanici_var_mi; ?>
        </div>
    <?php endif; ?>
    
    <div class="form-row">
        <label class="form-label has-text-danger is-size-5">Kullanıcı adı:</label>
        <input type="text" name="username" class="input">
    </div>

    <div class="form-row">
        <label class="form-label has-text-danger is-size-5">Şifre:</label>
        <input type="password" name="password" class="input">
    </div>

    <div class="form-row button-row">
        <button type="submit" class="button is-primary">Giriş Yap!</button>
    </div>
    
   <div class="uye-satiri">
    <h1 class="has-text-danger is-size-4">
        Henüz üye değil misiniz: <a href="signup.php" class="button is-success">Üye Ol</a>
    </h1>
</div>
</form>
</body>
</html>

<?php

?>