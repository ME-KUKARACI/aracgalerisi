<?php
require_once "oturum.php";

if (isset($_SESSION["uye_id"])) {
    header("Location: araba_listesi.php");
    exit();
}

$hata = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["uye_email"] ?? "");
    $sifre = trim($_POST["uye_sifre"] ?? "");
    $uyeler = json_oku(UYELER);
    $i = kayit_bul($uyeler, "email", $email);

    if ($i >= 0 && password_verify($sifre, $uyeler[$i]["sifre"])) {
        session_regenerate_id(true);
        $_SESSION["uye_id"] = $uyeler[$i]["id"];
        $_SESSION["uye_adi"] = $uyeler[$i]["ad"];
        $_SESSION["uye_rol"] = $uyeler[$i]["rol"];
        header("Location: araba_listesi.php");
        exit();
    }
    $hata = "E-posta veya şifre hatalı.";
}

$baslik = "Kullanıcı Girişi";
include "ust.php";
?>
<?php if ($hata): ?><div class="alert alert-danger"><?= e($hata) ?></div><?php endif; ?>
<form method="post">
    <div class="form-group">
        <label>E-posta</label>
        <input type="email" class="form-control" name="uye_email" required>
    </div>
    <div class="form-group">
        <label>Şifre</label>
        <input type="password" class="form-control" name="uye_sifre" required>
    </div>
    <button class="btn btn-primary">Giriş Yap</button>
    <a href="kayit_ol.php" class="btn btn-link">Kayıt Ol</a>
</form>
<?php include "alt.php"; ?>
