<?php
// UYE GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR

session_start();
include "baglanti.php";

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}

$uyeSorgu = $db->prepare("SELECT uye_adi FROM uyeler WHERE uye_id = ?");
$uyeSorgu->execute(array($_SESSION["uye_id"]));
$adi = $uyeSorgu->fetch(PDO::FETCH_OBJ);

// FIYATA GORE KABARCIK SIRALAMASI
function kabarcik_sirala(array $arabalar): array {
    $n = count($arabalar);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - 1 - $i; $j++) {
            if ($arabalar[$j]["arac_fiyat"] > $arabalar[$j + 1]["arac_fiyat"]) {
                $gecici = $arabalar[$j];
                $arabalar[$j] = $arabalar[$j + 1];
                $arabalar[$j + 1] = $gecici;
            }
        }
    }
    return $arabalar;
}

// ARAMA
$q = trim($_GET["q"] ?? "");
$sirala = $_GET["sirala"] ?? "";
$aranan = "%" . $q . "%";

if ($_SESSION["uye_rol"] == "yonetici") {
    $sorgu = $db->prepare("SELECT * FROM araclar WHERE (arac_adi LIKE ? OR arac_plaka LIKE ?) ORDER BY arac_no ASC");
    $sorgu->execute(array($aranan, $aranan));
} else {
    $sorgu = $db->prepare("SELECT * FROM araclar WHERE (arac_adi LIKE ? OR arac_plaka LIKE ?) AND uye_id = ? ORDER BY arac_no ASC");
    $sorgu->execute(array($aranan, $aranan, $_SESSION["uye_id"]));
}
$araclar = $sorgu->fetchAll(PDO::FETCH_ASSOC);

// KABARCIK SIRALAMASI ILE USORT KARSILASTIRMASI (adres sonuna ?test=1 ekle)
$testSonucu = "";
if (isset($_GET["test"])) {
    $a = kabarcik_sirala($araclar);
    $b = $araclar;
    usort($b, fn($x, $y) => $x["arac_fiyat"] <=> $y["arac_fiyat"]);
    $testSonucu = array_column($a, "arac_fiyat") == array_column($b, "arac_fiyat")
        ? "kabarcik_sirala ve usort sonuçları aynı"
        : "Sonuçlar farklı";
}

// SIRALAMA
if ($sirala === "ucuz") {
    $araclar = kabarcik_sirala($araclar);
} elseif ($sirala === "pahali") {
    $araclar = array_reverse(kabarcik_sirala($araclar));
} elseif ($sirala === "km") {
    usort($araclar, fn($x, $y) => (int) str_replace(".", "", $x["arac_km"]) <=> (int) str_replace(".", "", $y["arac_km"]));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Araç Listesi</title>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">Araç Listesi - <a href="index.php?sayfa=cikis-yap"><b>ÇIKIŞ YAP</b></a></h4>
            <h2>Hoşgeldiniz, <?php echo htmlspecialchars($adi->uye_adi); ?> [<?php echo htmlspecialchars($_SESSION["uye_rol"]); ?>]</h2>

            <form method="get" class="form-inline mb-3">
                <input type="text" name="q" class="form-control mr-2" placeholder="Araç adı veya plaka"
                       value="<?php echo htmlspecialchars($q); ?>">
                <select name="sirala" class="form-control mr-2">
                    <option value="">Sıralama seç</option>
                    <option value="ucuz" <?php echo $sirala === "ucuz" ? "selected" : ""; ?>>Fiyat: artan</option>
                    <option value="pahali" <?php echo $sirala === "pahali" ? "selected" : ""; ?>>Fiyat: azalan</option>
                    <option value="km" <?php echo $sirala === "km" ? "selected" : ""; ?>>En az km</option>
                </select>
                <button type="submit" class="btn btn-primary mr-2">Ara</button>
                <a href="araba_listesi.php" class="btn btn-secondary">Temizle</a>
            </form>

            <?php if ($testSonucu) { ?>
                <div class="alert alert-info"><?php echo $testSonucu; ?></div>
            <?php } ?>

            <?php if (empty($araclar)) { ?>
                <div class="alert alert-warning">Araç bulunamadı.</div>
            <?php } ?>

            <table class="table">
                <thead class="thead-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Araç Adı</th>
                    <th scope="col">Araç Plaka</th>
                    <th scope="col">Kilometre</th>
                    <th scope="col">Fiyat</th>
                    <th scope="col">Araç Yönetimi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($araclar as $arac) { ?>
                    <tr>
                        <th scope="row"><?php echo $arac["arac_no"]; ?></th>
                        <td><?php echo htmlspecialchars($arac["arac_adi"]); ?></td>
                        <td><?php echo htmlspecialchars($arac["arac_plaka"]); ?></td>
                        <td><?php echo htmlspecialchars($arac["arac_km"]); ?></td>
                        <td><?php echo number_format($arac["arac_fiyat"], 0, ",", "."); ?> TL</td>
                        <td>
                            <a href="araba_hasar.php?id=<?php echo $arac["arac_no"]; ?>">[ Hasar Kaydı<?php echo !empty($arac["hasar_tarihi"]) ? " ✔" : ""; ?> ]</a>
                            <a href="araba_duzenle.php?id=<?php echo $arac["arac_no"]; ?>">[ Düzenle ]</a>
                            <a href="araba_sil.php?id=<?php echo $arac["arac_no"]; ?>">[ Sil ]</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <a href="araba_ekle.php" class="btn btn-primary">Yeni Araç Ekle</a>
        </div>
    </div>
</div>
</body>
</html>