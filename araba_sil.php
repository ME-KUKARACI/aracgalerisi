<?php
require_once "koruma.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $araclar = json_oku(ARABALAR);
    $i = kayit_bul($araclar, "id", (int) ($_POST["id"] ?? 0));

    if ($i >= 0) {
        $a = $araclar[$i];
        $yetkili = $_SESSION["uye_rol"] === "yonetici" || $a["uye_id"] === null || $a["uye_id"] === $_SESSION["uye_id"];
        if ($yetkili) {
            if (($_POST["islem"] ?? "") === "sat") {
                $satir = satis_satiri(date("Y-m-d"), $a["marka"], $a["model"], $a["fiyat"]);
                file_put_contents(SATISLAR, $satir . "\n", FILE_APPEND | LOCK_EX);
            }
            unset($araclar[$i]);
            json_yaz(ARABALAR, $araclar);
        }
    }
}
header("Location: araba_listesi.php");
exit();
