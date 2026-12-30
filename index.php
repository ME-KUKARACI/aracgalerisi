<?php
session_start();
header("Location: " . (isset($_SESSION["uye_id"]) ? "araba_listesi.php" : "giris.php"));
exit();
