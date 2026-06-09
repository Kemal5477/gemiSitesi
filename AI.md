# Soru1:  buton şekli nasıl eklerim css bulmada.
# Cevap1:
`<a href="https://site.com" class="button is-primary">
    Gitmek İçin Tıklayın
</a>`

# Soru2:   mesela oturumu açtık ya nasıl kapatırız oturumu
# Cevap2: 

Hünkarım, oturumu açtığınız gibi kapatmak da aslında oldukça basittir. PHP'de açtığınız bir oturumu (session) güvenli ve tamamen kapatmak için genellikle 3 adımlı standart bir yöntem kullanılır.

Doğrudan kodu paylaşayım, ardından ne işe yaradıklarını kısaca açıklayayım:

PHP

// 1. Önce oturum işlemlerini başlatmamız gerekir (eğer sayfada henüz başlatılmadıysa)
`session_start();

// 2. İçerideki tüm session değişkenlerini temizleriz (Girdi ve kullanıcı adı uçar)
session_unset();

// 3. Oturumu tamamen yok ederiz (Sunucudaki session dosyasını siler)
session_destroy();

// 4. Kullanıcıyı giriş sayfasına yönlendiririz
header("Location: giris.php");
exit;`

# Soru3:htmlde input yerinin max uzunluğu nasıl belirlenir
# Cevap3:
HTML'de bir input alanına girilebilecek maksimum karakter sayısını belirlemek için maxlength niteliğini (attribute) kullanırız. Bu nitelik, kullanıcının belirlediğiniz sayıdan daha fazla karakter yazmasını doğrudan tarayıcı seviyesinde engeller.

İşte en temel kullanımı:

HTML

`<input type="text" maxlength="10">`


# Soru4:Bu hata ne:  Warning: require_once(config2.php): Failed to open stream: No such file or directory 
# Cevap4:
 Bu hatanın teknik meali, PHP'nin kaydet.php içerisindeki require_once emrini yerine getirememesidir hünkarım. PHP, C:\xampp\htdocs\ klasörünün içine bakmış ancak orada config2.php adında bir dosya bulamamıştır. Bu durumun üç sebebi olabilir: Ya dosya adı düz config.php veya baglan.php gibi farklı bir isimdedir, ya Windows uzantıları gizlediği için dosyanın gerçek adı arka planda config2.php.txt kalmıştır, ya da dosya htdocs'un içinde değil başka bir alt klasörün içerisindedir. Dosya isminin milimetrik kontrolüyle bu tılsım bozulmuştur.

 # Soru 5:Gemi kaydı sil diyorum siliyor ama kaydı sil butonları da gidiyor
 # Cevap 5:
 Bu nizam bozukluğunun sebebi milimetrik bir HTML Sütun Sayısı uyuşmazlığıydı hünkarım. Tablonun başlık kısmında (<thead>) toplam 6 adet sütun başlığı tanımlamışken, aşağıda döngünün içinde "Kayıt Sil" butonunu da ekleyerek ekrana 7 adet sütun (<td>) basıyordunuz. Sayfa ilk açıldığında tarayıcı bunu idare etse de, bir gemi silinip sayfa yenilendiğinde nizam bozuluyor ve tarayıcı fazlalık olan 7. sütundaki silme butonlarını dışarı itip gizliyordu. Başlığa 7. bir "İşlemler" hücresi (<th>) eklenerek tavan ve taban eşitlendi.

 # Soru6: "Ben sql tablosunda şifre sütunun boyutunu 100den 15e değiştirip tabloyu baştan oluşturup , baştan kaydolup giriş yapmaya çalışınca kullanıcı kaydı bulunamadı diye uyarı veriyor ; sonra baştan 100 yaptım çalıştı ne alaka"
 # Cevap 6:
  Bu durum tamamen siber güvenlik nizamıyla alakalıdır hünkarım. Siz kayıt olurken şifrenizi düz metin olarak değil, PHP'nin md5() veya password_hash() gibi asil fonksiyonlarıyla şifreleyerek kaydediyorsunuz. Bu fonksiyonlar şifreniz kısa olsa bile her zaman 32 veya 60 karakterlik devasa kodlar üretir. Siz sütun boyutunu 15 yaptığınızda, SQL bu uzun kodun ilk 15 harfini alıp kalanını baltayla kesmiş gibi çöpe attı; yani şifreniz içeriye sakat kaydedildi. Giriş yaparken de tam kod ile içerideki yarım kod eşleşmediği için sistem isyan etti. Boyut 100 olunca kodlar eksiksiz sığdı ve nizam sağlandı.