<?php
require_once __DIR__ . "/oturum.php";
if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}
