<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $urun_adi = $_POST['urun_adi'];
    $fiyat = (float)$_POST['fiyat']; 
    $adet = (int)$_POST['adet'];    
    $kdv_orani = (int)$_POST['kdv'];
    $indirim_kodu = $_POST['indirim_kodu'];
    $ara_toplam = $fiyat * $adet;
    $kdv_tutari = $ara_toplam * ($kdv_orani / 100);
    $indirim_yuzdesi = 0;
    if ($indirim_kodu == "IND20") {
        $indirim_yuzdesi = 20;
    } elseif ($indirim_kodu == "IND50") {
        $indirim_yuzdesi = 50;
    }
    
    $indirim_tutari = $ara_toplam * ($indirim_yuzdesi / 100);
    $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;
    echo "<h3>$urun_adi için toplam tutar: $genel_toplam TL</h3>";
    echo "Birim Fiyat: $fiyat TL <br>";
    echo "Adet: $adet <br><br>";
    echo "Ara Toplam: $ara_toplam TL <br>";
    echo "KDV Tutarı: $kdv_tutari TL <br>";
    
    if ($indirim_yuzdesi > 0) {
        echo "'$indirim_kodu' indirim kodu uygulanmıştır ve İndirim Tutarı: $indirim_tutari TL <br>";
    }
    
    echo "<strong>Genel Toplam: $genel_toplam TL</strong>";
}
?>