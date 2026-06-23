<!DOCTYPE html>
<html lang="fr">

<head id="head">
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta property="og:image" content="assets/images/share/accueil.png">  
        <meta property="twitter:image" content="assets/images/share/accueil.png">

    <?php include('html-head.php'); ?>
    <!--carousel-->
    <!--preload-->
    <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/style-concours-closed-page.css" />
    <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Challenge Flan Yvibri - Concours de Danette Algérie </title>
    <meta name="description" content="Participez au challenge Flan Yvibri et tentez de gagner une caisse de flan Danette.">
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
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-end">
                        <div class="left ps-0">
                            <span class="tag-challenge">#flanYvibri</span>
                            <h2>Flan Yvibri</h2>
                            <div class="date-timer my-3">
                                <div class="concour-dates me-3">28/09/2022 - 02/11/2022</div>
                                <img src="assets/images/template/closed.png" alt="" class="closed">
                                
                            </div>
                            <p class="description mb-3">À l’occasition du grand retour ta3 les flans Danette, rah nkhaltouha ! Akom habin terbhoum une caisse de flan Danette ? werilna en vidéo, kifech tvibri flan Danette d’une façon originale we baathalna en messagerie wela taguina en story</p>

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
                                <img src="assets/images/content/flanYvibri_2 Novembre.png" class="img-fluid" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/flanYvibri_21 Octobre.png" class="img-fluid" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/flanYvibri_14 Octobre.png" class="img-fluid" alt="">
                            </div>
                            <div class="slid text-center d-flex justify-content-center">
                                <img src="assets/images/content/flanYvibri_6 Octobre.png" class="img-fluid" alt="">
                            </div>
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
            centerMode: false,
            centerPadding: '60px',
            slidesToShow: 1,

        });
    </script>
</body>

</html>