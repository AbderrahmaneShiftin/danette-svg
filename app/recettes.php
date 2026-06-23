<!DOCTYPE html>
<html lang="fr">

<head id="head">
<meta charset="UTF-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>	
<meta property="og:image" content="assets/images/share/recettes-danette.png">  
<meta property="twitter:image" content="assets/images/share/recettes-danette.png"> 

<?php include('html-head.php'); ?>
  
<!--preload-->
<link
    rel="preload"
    as="style"
    href="assets/webfont/stylesheet.css"
>
<link
    rel="preload"
    as="style"
    href="assets/css/style.css"
>

<link
    rel="stylesheet"
    href="assets/css/style-receipt-detail.css"
/>
<script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>  
    <title>Recettes originales de dessert et gâteaux à base de Danette  </title>
    <meta name="description" content="Vous cherchez des recettes à la crème dessert ? Danette vous propose de nombreuses recettes de desserts et de gâteaux à base de Danette.">
</head>
<style>
   
    .filtering span {
        /* border-bottom: 2px solid transparent;*/
        color: #194A88;
        cursor: pointer;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 1px;
        /*margin-right: 20px;*/
        display: inline-block;
        margin-bottom: 5px;
        padding: 0.5rem 1rem;
    }

    .filtering span:last-child {
        margin: 0;
    }

    .filtering .active {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        background-color: red;
        color: #fff;
    }
</style>

<body class="bg-body receipt-detail-page receipts-list">
    <!--NAVBAR-->
  <header id="header">
         <!-- menu.php -->
         <?php include('menu.php'); ?>
</header>
    <!--NAVBAR-->
    <section class="page-title d-flex text-center">
        <div class="container">
            <div class="row ">
                <h1 class="title">Les Recettes Danette®  </h1>
            </div>
        </div>
    </section>
    <div class="page-rest-sections all-receipts">
        <!--receipts-->
        <section id="receipts">
            <div class="container ">               
                <div class="row second-row align-items-center text-center ">
                    <div class="row no-gutters mx-auto">
                        <div class="filtering col-sm-12 text-center my-4">
                            <span
                                data-filter="*"
                                class="active"
                            >Toutes </span>
                            <span
                                data-filter=".dessert"
                                class=""
                            >Desserts</span>
                            <!--span data-filter=".collation" class="">Collation</span-->
                            <span
                                data-filter=".gateaux"
                                class=""
                            >Gâteaux</span>
                        </div>
                        <div class="col-12 text-center w-100">
                            <div class="row gallery ">
                                <div class="col-sm-6 col-lg-4 mb-5 dessert">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-charlotte-danette-chocolat-blanc"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-charlotte-danette-chocolat-blanc.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco-blanc.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1 receipt-yellow">Charlotte à la Danette® au chocolat
                                                blanc</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 gateau">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-cupcakes-danette-caramel"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-cupcakes-danette-caramel.png "
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-caramel.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1 receipt-yellow">Cupcakes à la Danette® au caramel
                                            </div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                              
                                <div class="col-sm-6 col-lg-4 mb-5 decor gateaux">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-layer-cake-danette-chocolat"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-layer-cake-danette-chocolat.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1">Layer cake à la Danette® au chocolat</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 dessert">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-milkshake-danette"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-milkshake-danette.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1">Milkshake à la Danette® au chocolat</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 gateaux">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-mouskoutchou-danette"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-mouskoutchou-danette-chocolat.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1">Mouskoutchou à la Danette® au chocolat</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 dessert">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-mousse-au-chocolat-danette-chocolat"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-mousse-au-chocolat-danette.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1">Mousse au chocolat à la Danette® au chocolat</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 gateaux">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-profiteroles-danette-caramel"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/other-receipt-profiteroles-danette-caramel.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-caramel.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1 receipt-yellow">Profiteroles à la Danette® au caramel
                                            </div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 gateaux">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-rochers-danette-chocolat"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-rochers-danette-chocolat.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1">Rochers à la Danette® au chocolat</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4 mb-5 gateaux">
                                    <div class="portfolio-wrapper section-image position-relative">
                                        <a
                                            href="recette-semifreddo-danette-chocolat"
                                            class="stretched-link "
                                        >
                                            <img
                                                src="assets/images/content/receipt-semifreddo-danette.png"
                                                class="img-fluid "
                                                alt="recette "
                                            />
                                            <img
                                                src="assets/images/content/img-gout-choco.png "
                                                class="gout-image "
                                                alt="Gout "
                                                loading="lazy "
                                            >
                                            <div class="receipt-1">Semifreddo à la Danette® au chocolat</div>
                                            <span class="cta-detail d-block b-hover "><i
                                                    class="chevron-right "></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </section>
        <!--receipts-->
        <!--products-->
        <section id="home-products">
            <div class="container">
                <div class="row align-items-center text-center py-5">
                    <h2 class="sub-title">Découvrez les produits Danette</h2>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-4 mb-5">
                        <!--item-->
                        <div
                            id="caramel"
                            class="col my-3"
                        >
                            <div class="product-choco position-relative px-3">
                                <a
                                    href="danette-caramel"
                                    class="stretched-link d-flex flex-column"
                                >
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
                                    <img
                                        src="assets/images/content/pot-caramel-3d.png"
                                        class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5"
                                        alt="Danette"
                                        loading="lazy"
                                    />
                                    <img
                                        src="assets/images/content/img-gout-caramel.png"
                                        class="gout-image"
                                        alt="Gout"
                                        loading="lazy"
                                    />
                                    <!--span class="tag-reputation badgep-5"></span-->
                                    <span class="tag py-2 px-2 d-block">Crème dessert</span>
                                    <span class="gout d-block">Caramel</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                </a>
                            </div>
                        </div>
                        <!--item-->
                    </div>
                    <div class="col-12 col-md-4 mb-5">
                        <!--item-->
                        <div
                            id="banane"
                            class="col my-3"
                        >
                            <div class="product-choco position-relative px-3">
                                <a
                                    href="danette-banane"
                                    class="stretched-link d-flex flex-column"
                                >
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img
                                        src="assets/images/content/pot-banane-3d.png"
                                        class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5"
                                        alt="Danette"
                                        loading="lazy"
                                    />
                                    <img
                                        src="assets/images/content/img-gout-banane-new.png"
                                        class="gout-image"
                                        alt="Gout"
                                    />
                                    <span class="tag-reputation badgep-5"></span>
                                    <span class="tag py-2 px-2 d-block">Crème dessert</span>
                                    <span class="gout d-block">Banane</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                </a>
                            </div>
                        </div>
                        <!--item-->
                    </div>
                    <div class="col-12 col-md-4 mb-5">
                        <!--item-->
                        <div id="noisette" class="col my-3">
							<div class="product-choco  banane position-relative px-3">
								<a href="danette-noisette" class="stretched-link d-flex flex-column">
									<span class="bg-pot-image-choco"></span>
									<div class="box-bg-product-choco"></div>
									<img src="assets/images/content/pot-noisette.png" class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"/>
									<img src="assets/images/content/img-gout-noisette.png" class="gout-image" alt="Gout" loading="lazy"/>
									<span class="tag-reputation badgep-5"></span>
									<span class="tag d-block">CRÈME DESSERT</span>
									<span class="gout d-block">Noisette</span>
									<span class="cta-detail d-block b-hover">
										<i class="chevron-right"></i>
									</span>
								</a>
							</div>
						</div>
                        <!--item-->
                    </div>
                </div>
            </div>
        </section>
        <!--products-->
        <!--Social-->
      <div id="footer">
         <!-- footer include footer.php -->
         <?php include('footer.php'); ?>
      </div>
        <!-- Footer mobile -->
    </div>

   
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"
    ></script>
   
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"
        integrity="sha512-Zq2BOxyhvnRFXu0+WE6ojpZLOU2jdnqbrM1hmVdGzyeCa1DgM3X5Q4A/Is9xA1IkbUeDd7755dNNI/PzSf2Pew=="
        crossorigin="anonymous"
    ></script>
    <script>
        $(function () {
            $(".filtering").on("click", "span", function () {
                var a = $(".gallery").isotope({});
                var e = $(this).attr("data-filter");
                a.isotope({
                    filter: e
                });
            });
            $(".filtering").on("click", "span", function () {
                $(this).addClass("active").siblings().removeClass("active");
            });
        })
    </script>
</body>

</html>