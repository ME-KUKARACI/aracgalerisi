<nav class="navbar navbar-dark bg-dark">
    <span class="navbar-brand">Araç Galerisi</span>
    <div>
    <?php if (isset($_SESSION["uye_id"])): ?>
        <a class="btn btn-link text-white" href="araba_listesi.php">Araçlar</a>
        <a class="btn btn-link text-white" href="araba_ekle.php">Araç Ekle</a>
        <a class="btn btn-link text-white" href="cikis.php">Çıkış</a>
    <?php else: ?>
        <a class="btn btn-link text-white" href="giris.php">Giriş</a>
        <a class="btn btn-link text-white" href="kayit_ol.php">Kayıt Ol</a>
    <?php endif; ?>
    </div>
</nav>
