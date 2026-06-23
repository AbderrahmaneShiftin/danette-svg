<!DOCTYPE html>
<html lang="fr">

<head id="head">
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php include('html-head.php'); ?>
    <!--carousel-->
    <!--preload-->
    <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/style-concours-closed-page.css" />
    <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Danette concours - Les gagnants</title>
</head>
<style>
    #egg {
        display: block;
        width: 350px;
        height: 500px;
        background-color: red;
        position: relative;
        -webkit-mask-image: url("assets/images/template/mask-1.svg");
        mask-image: url("assets/images/template/mask-1.svg");
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
    }
</style>

<body class="bg-body concours-closed-page">
    <!--NAVBAR-->
    <header id="header">
        <!-- menu.php -->
        <?php include('menu.php'); ?>
    </header>


    <!--NAVBAR-->
    <div class="page-rest-sections">
        <section class="concour-infos">
            <div class="container">
                <div class="row flex-column-reverse flex-lg-row-reverse">
                    <div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-start">
                        <div class="right">
                            <div class="hero-receipt-video">
                                <div class="modal fade" id="videoChallenge" aria-hidden="true" aria-labelledby="videoChallengeLabel" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered" style="max-width: 80vw !important; height: 80vh !important;">
                                        <div class="modal-content" style="height: 100% !important;">
                                            <div class="btn-close-modal ">
                                                <button type="button" class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
                                            </div>
                                            <iframe width="100%" height="100%" src="" id="video" title="Danette Challenge" frameborder="0" allowscriptaccess="always" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                </div>
                                <img src="assets/images/content/challenge-img-detail-1.png" width="75%" class="video-thumbnail">
                                <!--img
                              class="video-play"
                              src="assets/images/template/play-icon-challenge.svg"
                              -->
                                <!--a
                              class="video-btn"
                              data-src="http://www.youtube.com/embed/WcqQZo4F-cA"
                              data-bs-toggle="modal"
                              href="#videoChallenge"
                              role="button"
                              >
                           </a-->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-end">
                        <div class="left">
                            <span class="tag-challenge">#7alDanetteOuFrat</span>
                            <h2>7al Danette ou frat </h2>
                            <div class="date-timer my-3">
                                <div class="concour-dates me-3">01/04/2022 - 21/04/2022</div>
                                <img src="assets/images/template/closed.svg" alt="" class="closed">
                                <!--div id="clockdiv" class="concour-timer">
                              <span class="timer-box">
                              <span class="number days">05</span>
                              <span class="text">Jours</span>
                              </span>
                              <span class="separation mx-2">:</span>
                              <span class="timer-box">
                              <span class="number hours">07</span>
                              <span class="text">Heures</span>
                              </span>
                           </div-->
                            </div>
                            <p class="description mb-3">À l’occasion du mois sacré, rah nkhaltouha b’Danette ! Akoum habin terbhou pleins de cadeaux ? Sahla ! Ma 3likoum ghir t3awdou les recettes des influenceurs ou teba3toulna vos réalisations en photos wela 7eta vidéo, aya wech rakoum tessenaw ! Participiw m3ana 😃 </p>

                            <a href="#les-gangnants" class="voir-gagnants-link">
                                Voir les gagnants <img src="assets/images/template/voir-gagnants-link-after.svg" class="ms-4" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="consours-rest mt-5">
            <section  class="gagnants p-5">
                <div class="container">
                <div id="les-gangnants">
                    <div class="row text-center">
                        <h3>Les gagnants</h3>
                    </div>
                    <div class="row">
                        <div class="gagnants-slider">
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/gagnants-img.png" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/gagnants-img.png" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/gagnants-img.png" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/gagnants-img.png" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/gagnants-img.png" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-12 text-center d-flex flex-column justify-content-center align-items-center ">
                            <img src="assets/images/template/gagants-pdf-top.svg" class="d-block my-3" alt="">
                            <p><b>Jetez un oeil sur<br>
                                le règlement du concours</b></p>
                                <a href="#" class="download-link">Télécharger le PDF<img src="assets/images/template/download.svg" class="ms-4" alt=""></a>
                        </div>
                        <div class="col-12">
                            
                        </div>
                    </div>

                </div>
            </section>
        </section>
        <!--Social-->
        <div id="footer">
            <!-- footer include footer.php -->
            <?php include('footer.php'); ?>
        </div>
        <!-- Footer mobile -->

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $('.gagnants-slider').slick({
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 1,

        });
    </script>
</body>

</html>