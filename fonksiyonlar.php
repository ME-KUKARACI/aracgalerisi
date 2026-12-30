<?php
// Kullanıcı adını temizler: etiketleri, sembolleri ve fazla boşlukları atar
function ad_temizle($s) {
    $s = strip_tags($s);
    $s = preg_replace('/[^\p{L}\p{N}_ ]/u', '', $s);
    $s = preg_replace('/\s+/u', ' ', $s);
    return trim($s);
}

// Her kural 1 puan (en fazla 5)
function sifre_puani($s) {
    $puan = 0;
    if (mb_strlen($s) >= 8)                 $puan++;
    if (preg_match('/\p{Lu}/u', $s))        $puan++;
    if (preg_match('/\p{Ll}/u', $s))        $puan++;
    if (preg_match('/\p{N}/u', $s))         $puan++;
    if (preg_match('/[^\p{L}\p{N}]/u', $s)) $puan++;
    return $puan;
}

function sifre_seviyesi($puan) {
    if ($puan <= 2) return "Zayıf";
    if ($puan <= 4) return "Orta";
    return "Güçlü";
}

// abc123@gmail.com -> ab****@gmail.com
function eposta_maskele($eposta) {
    list($ad, $alan) = explode("@", $eposta);
    $gorunen = strlen($ad) > 2 ? 2 : 1;
    return substr($ad, 0, $gorunen) . str_repeat("*", max(strlen($ad) - $gorunen, 3)) . "@" . $alan;
}

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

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
