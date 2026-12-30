<?php
require_once "koruma.php";

$araclar = json_oku(ARABALAR);
$i = kayit_bul($araclar, "id", (int) ($_GET["id"] ?? 0));
if ($i < 0 || ($_SESSION["uye_rol"] !== "yonetici" && $araclar[$i]["uye_id"] !== null && $araclar[$i]["uye_id"] !== $_SESSION["uye_id"])) {
    header("Location: araba_listesi.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $araclar[$i]["hasar_tarihi"] = trim($_POST["hasar_tarihi"] ?? "");
    $araclar[$i]["hasar_aciklama"] = trim($_POST["hasar_aciklama"] ?? "");
    json_yaz(ARABALAR, $araclar);
    header("Location: araba_listesi.php");
    exit();
}

$a = $araclar[$i];
$baslik = "Hasar Kaydı - " . $a["marka"] . " " . $a["model"];
include "ust.php";
?>
<form method="post">
    <div class="form-group">
        <label>Hasar tarihi</label>
        <input type="date" class="form-control" name="hasar_tarihi" value="<?= e($a["hasar_tarihi"] ?? "") ?>" required>
    </div>
    <div class="form-group">
        <label>Açıklama</label>
        <textarea class="form-control" name="hasar_aciklama" rows="4" required><?= e($a["hasar_aciklama"] ?? "") ?></textarea>
    </div>
    <button class="btn btn-primary">Kaydet</button>
    <a href="araba_listesi.php" class="btn btn-secondary">Vitrin</a>
</form>
<?php include "alt.php"; ?>
