<?php
require_once "koruma.php";

// araba_duzenle.php de bu formu kullanır
$id = isset($duzenlenen_id) ? $duzenlenen_id : 0;
$araclar = json_oku(ARABALAR);
$sira = $id ? kayit_bul($araclar, "id", $id) : -1;
if ($id) {
    $sahip = $sira >= 0 ? $araclar[$sira]["uye_id"] : 0;
    if ($sira < 0 || ($_SESSION["uye_rol"] !== "yonetici" && $sahip !== null && $sahip !== $_SESSION["uye_id"])) {
        header("Location: araba_listesi.php");
        exit();
    }
}

$arac = $id ? $araclar[$sira] : array("marka" => "", "model" => "", "plaka" => "", "km" => "", "fiyat" => "");
$mesaj = "";
$tamam = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (array("marka", "model", "plaka", "km", "fiyat") as $alan) {
        $arac[$alan] = trim($_POST[$alan] ?? "");
    }
    $ayni = kayit_bul($araclar, "plaka", $arac["plaka"]);

    if ($arac["marka"] === "" || $arac["model"] === "" || $arac["plaka"] === ""
        || !ctype_digit((string) $arac["km"]) || !ctype_digit((string) $arac["fiyat"])) {
        $mesaj = "Tüm alanları doldurun; km ve fiyat rakam olmalı.";
    } elseif ($ayni >= 0 && $ayni !== $sira) {
        $mesaj = "Bu plaka zaten kayıtlı.";
    } else {
        $arac["km"] = (int) $arac["km"];
        $arac["fiyat"] = (int) $arac["fiyat"];
        if ($id) {
            $araclar[$sira] = $arac;
        } else {
            $araclar[] = array("id" => yeni_id($araclar)) + $arac + array("uye_id" => $_SESSION["uye_id"]);
        }
        $tamam = json_yaz(ARABALAR, $araclar);
        $mesaj = $tamam ? "Kayıt tamamlandı." : "Dosyaya yazılamadı.";
    }
}

$baslik = $id ? "Araç Düzenle" : "Yeni Araç Ekle";
include "ust.php";
?>
<p>Merhaba <?= e($_SESSION["uye_adi"]) ?></p>
<?php if ($mesaj): ?><div class="alert alert-<?= $tamam ? "success" : "danger" ?>"><?= e($mesaj) ?></div><?php endif; ?>
<form method="post">
    <?php foreach (array("marka" => "Marka", "model" => "Model", "plaka" => "Plaka", "km" => "Kilometre", "fiyat" => "Fiyat (TL)") as $alan => $ad): ?>
        <div class="form-group">
            <label><?= $ad ?></label>
            <input type="<?= $alan === "km" || $alan === "fiyat" ? "number" : "text" ?>" min="0" class="form-control"
                   name="<?= $alan ?>" value="<?= e((string) $arac[$alan]) ?>" required>
        </div>
    <?php endforeach; ?>
    <button class="btn btn-primary">Kaydet</button>
    <a href="araba_listesi.php" class="btn btn-secondary">Vitrin</a>
</form>
<?php include "alt.php"; ?>
