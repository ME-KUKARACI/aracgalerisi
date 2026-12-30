<?php
require_once "koruma.php";

$q = trim($_GET["q"] ?? "");
$sirala = $_GET["sirala"] ?? "";

// Yönetici tüm araçları, personel kendi araçlarını ve örnek araçları görür
$araclar = array_filter(json_oku(ARABALAR), function ($a) use ($q) {
    $benim = $_SESSION["uye_rol"] === "yonetici" || $a["uye_id"] === null || $a["uye_id"] === $_SESSION["uye_id"];
    $metin = $a["marka"] . " " . $a["model"] . " " . $a["plaka"];
    return $benim && ($q === "" || mb_stripos($metin, $q) !== false);
});
$araclar = array_values($araclar);

if ($sirala === "ucuz") {
    $araclar = kabarcik_sirala($araclar);
} elseif ($sirala === "pahali") {
    $araclar = array_reverse(kabarcik_sirala($araclar));
} elseif ($sirala === "km") {
    usort($araclar, fn($x, $y) => $x["km"] <=> $y["km"]);
}

$satirlar = is_file(SATISLAR) ? file(SATISLAR, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : array();

$baslik = "Araç Vitrini";
include "ust.php";
?>
<form method="get" class="form-inline mb-3">
    <input type="text" name="q" class="form-control mr-2" placeholder="Marka, model veya plaka" value="<?= e($q) ?>">
    <select name="sirala" class="form-control mr-2">
        <option value="">Sıralama seç</option>
        <?php foreach (array("ucuz" => "Fiyat: artan", "pahali" => "Fiyat: azalan", "km" => "En az km") as $deger => $ad): ?>
            <option value="<?= $deger ?>" <?= $sirala === $deger ? "selected" : "" ?>><?= $ad ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary mr-2">Ara</button>
    <a href="araba_listesi.php" class="btn btn-secondary">Temizle</a>
</form>

<?php if (!$araclar): ?><div class="alert alert-warning">Araç bulunamadı.</div><?php endif; ?>

<table class="table">
    <thead class="thead-light">
        <tr><th>Marka</th><th>Model</th><th>Plaka</th><th>Km</th><th>Fiyat</th><th>İşlemler</th></tr>
    </thead>
    <tbody>
    <?php foreach ($araclar as $a): ?>
        <tr>
            <td><?= e($a["marka"]) ?></td>
            <td><?= e($a["model"]) ?></td>
            <td><?= e($a["plaka"]) ?></td>
            <td><?= number_format($a["km"], 0, ",", ".") ?></td>
            <td><?= number_format($a["fiyat"], 0, ",", ".") ?> TL</td>
            <td>
                <a href="araba_hasar.php?id=<?= (int) $a["id"] ?>">Hasar<?= !empty($a["hasar_tarihi"]) ? " ✔" : "" ?></a> |
                <a href="araba_duzenle.php?id=<?= (int) $a["id"] ?>">Düzenle</a>
                <form method="post" action="araba_sil.php" class="d-inline">
                    <input type="hidden" name="id" value="<?= (int) $a["id"] ?>">
                    <button name="islem" value="sat" class="btn btn-sm btn-success">Satıldı</button>
                    <button name="islem" value="sil" class="btn btn-sm btn-danger">Sil</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="h5">Toplam satış tutarı: <?= number_format(satis_toplami($satirlar), 0, ",", ".") ?> TL</p>
<a href="araba_ekle.php" class="btn btn-primary">Yeni Araç Ekle</a>
<?php include "alt.php"; ?>
