<?php
$mesaj = "";
$renk = "black"; // Varsayılan renk

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullanici_adi = trim($_POST["kullanici_adi"] ?? "");
    $sifre         = trim($_POST["sifre"]         ?? "");

    if (empty($kullanici_adi) || empty($sifre)) {
        $mesaj = "Lütfen tüm alanları doldurun";
        $renk = "red";
    } else {
        $kullanici_adi = htmlspecialchars($kullanici_adi, ENT_QUOTES, "UTF-8");

        if ($kullanici_adi === "admin" && $sifre === "1234") {
            $mesaj = "Giriş başarılı, hoş geldiniz admin";
            $renk = "green";
        } else {
            $mesaj = "Kullanıcı adı veya şifre hatalı";
            $renk = "red";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Sonucu</title>
    <style>
        .mesaj-kutusu { color: <?= $renk ?>; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Giriş Sonucu</h2>
    <?php if ($mesaj !== ""): ?>
        <p class="mesaj-kutusu"><?= $mesaj ?></p>
    <?php endif; ?>
    <br>
    <a href="index.html">Geri Dön</a>
</body>
</html>