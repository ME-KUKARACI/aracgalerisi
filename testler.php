<?php
require_once "fonksiyonlar.php";

function test($ad, $sonuc, $beklenen) {
    $ok = $sonuc === $beklenen;
    echo "<p style='color:" . ($ok ? "green" : "red") . "'>" . ($ok ? "✓" : "✗") . " " . htmlspecialchars($ad) . "</p>\n";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Testler</title></head>
<body>
<h3>Fonksiyon testleri</h3>
<?php
test("ad_temizle: etiketleri atar", ad_temizle("<b>Ali</b>"), "Ali");
test("ad_temizle: fazla boşluk ve sembolleri atar", ad_temizle("  Ayşe!!   Nur "), "Ayşe Nur");
test("sifre_puani: boş şifre 0", sifre_puani(""), 0);
test("sifre_puani: güçlü şifre 5", sifre_puani("Abcdef1!"), 5);
test("sifre_seviyesi: 2 puan Zayıf", sifre_seviyesi(2), "Zayıf");
test("sifre_seviyesi: 5 puan Güçlü", sifre_seviyesi(5), "Güçlü");
test("eposta_maskele: uzun ad", eposta_maskele("abc123@gmail.com"), "ab****@gmail.com");
test("eposta_maskele: kısa ad", eposta_maskele("ab@gmail.com"), "a***@gmail.com");
test("e: etiketi kaçırır", e("<a>"), "&lt;a&gt;");
test("e: tırnağı kaçırır", e('"'), "&quot;");
$d = kabarcik_sirala(array(array("fiyat" => 30), array("fiyat" => 10), array("fiyat" => 20)));
test("kabarcik_sirala: ucuzdan pahalıya", array_column($d, "fiyat"), array(10, 20, 30));
test("kabarcik_sirala: boş dizi", kabarcik_sirala(array()), array());
$gecici = tempnam(sys_get_temp_dir(), "test");
json_yaz($gecici, array(array("id" => 1, "marka" => "Fiat")));
test("json_yaz + json_oku: yazılan okunur", json_oku($gecici), array(array("id" => 1, "marka" => "Fiat")));
json_yaz($gecici, array());
test("json_yaz: boş dizi yazar", json_oku($gecici), array());
unlink($gecici);
test("json_oku: olmayan dosya boş dizi", json_oku("yok.json"), array());
test("yeni_id: boş listede 1", yeni_id(array()), 1);
test("yeni_id: en büyükten bir fazla", yeni_id(array(array("id" => 3), array("id" => 7))), 8);
$k = array(array("plaka" => "16ABC101"));
test("kayit_bul: büyük/küçük harf fark etmez", kayit_bul($k, "plaka", "16abc101"), 0);
test("kayit_bul: olmayan kayıt -1", kayit_bul($k, "plaka", "34XYZ"), -1);
test("satis_satiri: doğru biçim", satis_satiri("2026-12-30", "Fiat", "Egea", 890000), "2026-12-30;Fiat;Egea;890000");
test("satis_satiri: noktalı virgülü temizler", satis_satiri("2026-12-30", "Fi;at", "Egea", 5), "2026-12-30;Fi at;Egea;5");
test("satis_toplami: fiyatları toplar", satis_toplami(array("a;b;c;100", "a;b;c;250")), 350);
test("satis_toplami: boş liste 0", satis_toplami(array()), 0);
?>
</body>
</html>
