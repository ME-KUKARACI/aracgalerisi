<?php
$duzenlenen_id = (int) ($_GET["id"] ?? 0);
if ($duzenlenen_id <= 0) {
    header("Location: araba_listesi.php");
    exit();
}
require "araba_ekle.php";
