<?php

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kullanici_adi = trim($_POST["kullanici_adi"] ?? "");
    $sifre         = trim($_POST["sifre"]         ?? "");
    if (empty($kullanici_adi) || empty($sifre)) {
        $mesaj = "Lütfen tüm alanları doldurun";
    } else {
        // XSS güvenliği
        $kullanici_adi = htmlspecialchars($kullanici_adi, ENT_QUOTES, "UTF-8");

        // Kullanıcı adı ve şifre kontrolü
        if ($kullanici_adi === "admin" && $sifre === "1234") {
            $mesaj = "basarili";
        } else {
            $mesaj = "hatali";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Sonucu</title>
</head>
<body>

    <h2>Giriş Sonucu</h2>

    <?php if ($mesaj === "basarili"): ?>
        <b>Giriş başarılı, hoş geldiniz admin</b>

    <?php elseif ($mesaj === "hatali"): ?>
        <b>Kullanıcı adı veya şifre hatalı</b>

    <?php elseif ($mesaj !== ""): ?>
        <b><?= $mesaj ?></b>

    <?php endif; ?>

    <br><br>
    <a href="index.html">Geri Dön</a>

</body>
</html>