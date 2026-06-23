<!DOCTYPE html>
<html lang="fr">

<head id="head">
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:image" content="assets/images/share/accueil.png">  
    <meta property="twitter:image" content="assets/images/share/accueil.png">

    <?php include('html-head.php'); ?>
    <!--preload-->
    <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="assets/css/style-faq-page.css" />
    <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Questions fréquentes sur Danette, composants et allergènes</title>
    <meta name="description" content="Foire aux questions sur les ingrédients des crèmes desserts de Danette. Trouvez des réponses à toutes vos questions sur nos produits ! ">

</head>

<body class="bg-body faq-page">
    <!--NAVBAR-->
    <header id="header">
        <!-- menu.php -->
        <?php include('menu.php'); ?>
    </header>
    <!--NAVBAR-->
    <section class="page-title d-flex text-center">
        <div class="container">
            <div class="row ">
                <h1 class="title">FAQ</h1>
            </div>
        </div>
    </section>
    <div class="page-rest-sections">
        <div class="container">
            <div class="row align-items-center text-center">
                <div class="col-12">
                    <h2 class="sub-title">Vos questions les plus fréquemment posées</h2>
                </div>
            </div>

        </div>
        <div class="container-fluid px-0">
            <div class="faq">
            <div class="row">
                <div class="col-12 col-xl-8 offset-xl-2 px-0">
                    <div class=" mb-5 postition-realtive">
                        <img src="assets/images/template/faq-produits-before.svg" alt="" class="icon-before">
                        <h2 class="my-5"><b>Produits</b></h2>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingOne">
                                    <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne"> Les produits Danette contiennent-ils des allergènes ? </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse show" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample" style="">
                                    <div class="accordion-body">Hormis le lactose, ce produit ne contient pas d’autres allergènes. 
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">Est-ce que je peux donner à mon enfant les produits Danette ? Y a-t-il un âge particulier pour les consommer ?  </button>
                                </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">Nos produits sont destinés à toute la famille, il est conseillé de les donner aux enfants à partir de 6 ans.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">Est-ce que vos produits contiennent du gluten ?  </button>
                                </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body"><b>Non</b>, ils ne contiennent pas de gluten.</div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">Est-ce que le E120 est nuisible pour ma santé ou la santé de mes enfants ?</button>
                                </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">Le E120 est un additif règlementé et autorisé.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">Est-ce que le E120 est Halal ?</button>
                                </h2>
                                <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body"><b>Oui</b>, Le E120 est certifié halal par un organisme agrée. </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <h2><b> Vous n’avez pas trouvé de réponse à votre question ?</b></h2>
                </div>
            </div>
            <div class="row">
                <div class="contact-social-form">
                    <section class="contact-social-media mb-5">
                        <div class="container">
                            <div class="row align-items-center text-center  py-5">
                                <h2 class="faq-contact-title">Contactez-nous !</h2>
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-3">
                                    <a href="https://web.facebook.com/Danette.Algerie/?_rdc=1&_rdr" target="_blanc" class="facebook">Facebook</a>
                                </div>
                                <div class="col-6 col-md-3">
                                    <a href="https://www.instagram.com/danette_algerie/?hl=fr" target="_blanc" class="instagram">Instagram</a>
                                </div>
                                <div class="col-6 col-md-3">
                                    <a href="https://www.linkedin.com/company/danonedjurdjuraalg%C3%A9rie?originalSubdomain=fr" target="_blanc" class="linkedin">Linkedin</a>
                                </div>
                                <div class="col-6 col-md-3">
                                    <a href="https://www.youtube.com/channel/UC_SY3y_7Ao8M8RzTVhD9C7Q" target="_blanc" class="youtube">YouTube</a>
                                </div>
                            </div>
                        </div>
                    </section>
                   
                </div>
            </div>

        </div>





    </div>





    <!--Social-->


    <!--Social-->


    <!--Footer-->
    <div id="footer">
        <!-- footer include footer.php -->
        <?php include('footer.php'); ?>
    </div>
    </div>


</body>

</html>