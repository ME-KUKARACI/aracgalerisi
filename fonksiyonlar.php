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
            if ($arabalar[$j]["fiyat"] > $arabalar[$j + 1]["fiyat"]) {
                $gecici = $arabalar[$j];
                $arabalar[$j] = $arabalar[$j + 1];
                $arabalar[$j + 1] = $gecici;
            }
        }
    }
    return $arabalar;
}

// JSON dosyasını dizi olarak okur; dosya yoksa boş dizi döner
function json_oku($dosya) {
    if (!is_file($dosya)) return array();
    $veri = json_decode(file_get_contents($dosya), true);
    // Bozuk dosyanın üzerine yazmamak için dur
    if (!is_array($veri)) die("Dosya okunamadı: " . e(basename($dosya)));
    return $veri;
}

function json_yaz($dosya, array $veri) {
    $json = json_encode(array_values($veri), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($dosya, $json . "\n", LOCK_EX) !== false;
}

function yeni_id(array $kayitlar) {
    return $kayitlar ? max(array_column($kayitlar, "id")) + 1 : 1;
}

// Kaydın dizideki sırasını döner, yoksa -1
function kayit_bul(array $kayitlar, $alan, $deger) {
    foreach ($kayitlar as $i => $kayit) {
        if (mb_strtolower((string) $kayit[$alan]) === mb_strtolower((string) $deger)) return $i;
    }
    return -1;
}

// tarih;marka;model;fiyat
function satis_satiri($tarih, $marka, $model, $fiyat) {
    $temiz = fn($s) => str_replace(array(";", "\r", "\n"), " ", $s);
    return $tarih . ";" . $temiz($marka) . ";" . $temiz($model) . ";" . (int) $fiyat;
}

function satis_toplami(array $satirlar) {
    $toplam = 0;
    foreach ($satirlar as $satir) {
        $parca = explode(";", trim($satir));
        if (count($parca) === 4) $toplam += (int) $parca[3];
    }
    return $toplam;
}
