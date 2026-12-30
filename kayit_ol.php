<?php
include "baglanti.php";
require_once "fonksiyonlar.php";

$ad = $soyad = $email = "";
$hatalar = array();
$basarili = "";
$puan = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ad    = ad_temizle($_POST["uye_adi"] ?? "");
    $soyad = ad_temizle($_POST["uye_soyadi"] ?? "");
    $email = trim($_POST["uye_email"] ?? "");
    $sifre = trim($_POST["uye_sifre"] ?? "");

    if ($sifre !== "") {
        $puan = sifre_puani($sifre);
    }

    if ($ad === "" || $soyad === "" || $email === "" || $sifre === "") {
        $hatalar[] = "Yıldızlı alanları boş bırakmayınız.";
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $hatalar[] = "Geçerli bir e-posta adresi giriniz.";
        }
        if ($puan < 5) {
            $hatalar[] = "Şifre en az 8 karakter olmalı; büyük harf, küçük harf, rakam ve özel karakter içermeli.";
        }
    }
    if (!isset($_POST["onay"])) {
        $hatalar[] = "Üyelik kurallarını kabul etmeniz gerekiyor.";
    }

        if (!$hatalar) {
        $adSorgu = $db->prepare("SELECT uye_id FROM uyeler WHERE uye_adi = ?");
        $adSorgu->execute(array($ad));

        $epostaSorgu = $db->prepare("SELECT uye_id FROM uyeler WHERE uye_email = ?");
        $epostaSorgu->execute(array($email));

        if ($adSorgu->fetch()) {
            $hatalar[] = "Bu kullanıcı adı alınmış.";
        } elseif ($epostaSorgu->fetch()) {
            $hatalar[] = "Bu e-posta adresi daha önce alınmış.";
        } else {
            $ekle = $db->prepare("INSERT INTO uyeler (uye_adi, uye_soyadi, uye_email, uye_sifre) VALUES (?,?,?,?)");
            if ($ekle->execute(array($ad, $soyad, $email, password_hash($sifre, PASSWORD_DEFAULT)))) {
                $basarili = "Hoş geldin " . $ad . "! " . eposta_maskele($email) . " adresiyle kaydın tamamlandı.";
            } else {
                $hatalar[] = "Üye kaydı başarısız.";
            }
        }
    }

}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($basarili): ?>
        <meta http-equiv="refresh" content="5;url=giris.php">
    <?php endif; ?>
    <title>Üye Kayıt</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<?php include "menu.php"; ?>
<div class="container">
    <h4 class="mt-5">Üye Kayıt</h4>

    <?php foreach ($hatalar as $hata): ?>
        <div class="alert alert-danger"><?= e($hata) ?></div>
    <?php endforeach; ?>

    <?php if ($basarili): ?>
        <div class="alert alert-success"><?= e($basarili) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label>Üye Adı: (*)</label>
            <input type="text" class="form-control" name="uye_adi" value="<?= e($ad) ?>">
        </div>
        <div class="form-group">
            <label>Üye Soyadı: (*)</label>
            <input type="text" class="form-control" name="uye_soyadi" value="<?= e($soyad) ?>">
        </div>
        <div class="form-group">
            <label>Üye E-posta: (*)</label>
            <input type="email" class="form-control" name="uye_email" value="<?= e($email) ?>">
        </div>
        <div class="form-group">
            <label>Üye Şifre: (*)</label>
            <input type="password" class="form-control" name="uye_sifre">
        </div>
        <div class="form-group form-check">
            <input type="checkbox" class="form-check-input" name="onay" id="onay">
            <label class="form-check-label" for="onay">Üyelik kurallarını kabul ediyorum (*)</label>
        </div>
        <button type="submit" class="btn btn-primary">Üye Kayıt</button>
        <a href="giris.php" class="btn btn-link">Giriş Yap</a>
    </form>

    <?php if ($puan !== null): ?>
        <p class="mt-3">Şifre gücü: <strong><?= sifre_seviyesi($puan) ?></strong> (<?= $puan ?>/5)</p>
    <?php endif; ?>
</div>
</body>
</html>