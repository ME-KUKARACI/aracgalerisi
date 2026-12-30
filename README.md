# Araç Galerisi

PHP ile dosya tabanlı araç galerisi. MySQL sürümü `mysql-surumu` dalındadır.

## Kurulum
1. Projeyi XAMPP `htdocs` klasörüne koyun ve Apache'yi başlatın.
2. `http://localhost/aracgalerisi` adresinden kayıt olup giriş yapın.

## Veri dosyaları
- `arabalar.json`: araçlar
- `uyeler.json`: üyeler (şifreler yalnızca özet olarak)
- `satislar.txt`: `tarih;marka;model;fiyat`

## Özellikler
- Kayıt, giriş, çıkış
- Araç ekleme, düzenleme, silme, satış, hasar kaydı
- Arama ve sıralama

## Testler
`http://localhost/aracgalerisi/testler.php`
![Testler](image1.png)
## JSON 
![JSON](image2.png)
