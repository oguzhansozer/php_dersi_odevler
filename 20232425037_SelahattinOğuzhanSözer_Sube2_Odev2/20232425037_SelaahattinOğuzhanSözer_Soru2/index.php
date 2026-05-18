<?php
// PHP DEĞİŞKENLERİ (Ödev Kuralı: En az 4 adet)
$benim_adim = "Selahattin Oğuzhan Sözer"; 
$unvanim = "İzmir Büyükşehir Belediyesi Güreşçisi"; 
$egitimim = "İzmir Katip Çelebi Üniversitesi - İnşaat Mühendisliği"; 
$hakkimda_ozet = "Yerli ve Milli sporcu kimliğimi mühendislik ve yazılım eğitimiyle birleştiriyorum."; 
?> 
<!DOCTYPE HTML>
<html>
    <head>
        <title><?php echo $benim_adim; ?> | Portfolyo</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="assets/css/main.css" />
        <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
    </head>
    <body class="is-preload">

        <div id="wrapper">

            <nav id="nav">
                    <a href="#" class="icon solid fa-home"><span>Anasayfa</span></a>
                    <a href="#work" class="icon solid fa-folder"><span>Projeler</span></a>
                    <a href="#contact" class="icon solid fa-envelope"><span>İletişim</span></a>
                </nav>

            <div id="main">

                    <article id="home" class="panel intro">
                            <header>
                                <h1><?php echo $benim_adim; ?></h1> 
                                <p><?php echo $unvanim; ?></p>
                                <p><small><?php echo $egitimim; ?></small></p>
                            </header>
                            <a href="#work" class="jumplink pic">
                                <span class="arrow icon solid fa-chevron-right"><span>Çalışmalarım</span></span>
                                
                                <img src="images/newpic.03.jpeg" alt="" />
                            </a>
                        </article>

                    <article id="work" class="panel">
                            <header>
                                <h2><?php echo $benim_adim; ?></h2>
                            </header>
                            <p>
                                <?php echo $unvanim; ?>
                            </p>
                            <section>
                                <div class="row">
                                    <div class="col-4 col-6-medium col-12-small">
                                        <a href="#" class="image fit"><img src="images/newpic01.jpeg" alt=""></a>
                                    </div>
                                    </div>
                            </section>
                        </article>

                    <article id="contact" class="panel">
                            <header>
                                <h2>Hakkımda</h2>
                            </header>
                            <div style="margin-bottom: 20px;"> 
                                <?php echo $hakkimda_ozet; ?>
                            </div>
                        </article>

                </div>

            <div id="footer">
                    <ul class="copyright">
                        <li>&copy; <?php echo $benim_adim; ?>.</li>
                        <li>Design: <a href="http://html5up.net">HTML5 UP</a></li>
                    </ul>
                </div>

        </div>

        <script src="assets/js/jquery.min.js"></script>
            <script src="assets/js/browser.min.js"></script>
            <script src="assets/js/breakpoints.min.js"></script>
            <script src="assets/js/util.js"></script>
            <script src="assets/js/main.js"></script>

    </body>
</html>