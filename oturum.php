<?php
session_start();
require_once __DIR__ . "/fonksiyonlar.php";
date_default_timezone_set("Europe/Istanbul");
define("ARABALAR", __DIR__ . "/arabalar.json");
define("UYELER", __DIR__ . "/uyeler.json");
define("SATISLAR", __DIR__ . "/satislar.txt");
