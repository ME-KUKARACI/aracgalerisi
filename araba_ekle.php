<?php
// ARAÇ GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR

session_start();
include "baglanti.php";
if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Yeni Araç Ekle</title>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
</head>

<body>
<?php include "menu.php"; ?>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">Yeni Araç Ekle</h4>
            <p>Merhaba <?= htmlspecialchars($_SESSION["uye_adi"] ?? "") ?></p>
            <?php
if (isset($_POST["arac_adi"])) {

    $arac_no    = trim($_POST["arac_no"]);
    $arac_adi   = trim($_POST["arac_adi"]);
    $arac_plaka = trim($_POST["arac_plaka"]);
    $arac_km    = trim($_POST["arac_km"]);
    $arac_fiyat = trim($_POST["arac_fiyat"]);

    if ($arac_no === "" || $arac_adi === "" || $arac_plaka === "" || $arac_km === "" || $arac_fiyat === "") {
        echo '<div class="alert alert-danger">Yıldızlı alanları lütfen boş bırakmayınız.</div>';
    } else {
        $ayni_arac_varmi = $db->prepare("SELECT * FROM araclar WHERE (arac_no = ? OR arac_plaka = ?) AND uye_id = ?");
        $ayni_arac_varmi->execute(array($arac_no, $arac_plaka, $_SESSION["uye_id"]));

        if ($ayni_arac_varmi->rowCount()) {
            echo '<div class="alert alert-danger">Bu Araç ID veya plaka zaten kayıtlı.</div>';
        } else {
            $arac_ekle = $db->prepare("INSERT INTO araclar (arac_no, arac_adi, arac_plaka, arac_km, arac_fiyat, uye_id) VALUES (?,?,?,?,?,?)");
            $sonuc = $arac_ekle->execute(array($arac_no, $arac_adi, $arac_plaka, $arac_km, $arac_fiyat, $_SESSION["uye_id"]));

            if ($sonuc) {
                echo '<div class="alert alert-success">Kayıt işlemi tamamlandı.</div>';
            } else {
                echo '<div class="alert alert-danger">Araç kaydı başarısız. Bir sorun oluştu.</div>';
            }
        }
    }
}
?>
            <form method="post" action="">
                <div class="form-group">
                    <label>Araç ID: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç ID giriniz" name="arac_no">
                </div>
                <div class="form-group">
                    <label>Araç Adı: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç adı giriniz" name="arac_adi">
                </div>
                <div class="form-group">
                    <label>Araç Plaka: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç plaka giriniz" name="arac_plaka">
                </div>
                <div class="form-group">
                    <label>Araç Km: (*)</label>
                    <input type="number" class="form-control" placeholder="Araç km giriniz" name="arac_km" min="0">
                </div>
                <div class="form-group">
                    <label>Araç Fiyatı (TL): (*)</label>
                    <input type="number" class="form-control" placeholder="Fiyat giriniz" name="arac_fiyat" min="1">
                </div>

                <button type="submit" class="btn btn-primary">Yeni Araç Ekle</button>
                <a href="araba_listesi.php" class="btn btn-primary">Araç Listesi</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>