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
$d = kabarcik_sirala(array(array("arac_fiyat" => 30), array("arac_fiyat" => 10), array("arac_fiyat" => 20)));
test("kabarcik_sirala: ucuzdan pahalıya", array_column($d, "arac_fiyat"), array(10, 20, 30));
test("kabarcik_sirala: boş dizi", kabarcik_sirala(array()), array());
?>
</body>
</html>
