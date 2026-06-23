<!DOCTYPE html>
<html lang="fr">

<head id="head">
<meta charset="UTF-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<meta property="og:image" content="assets/images/share/accueil.png">  
        <meta property="twitter:image" content="assets/images/share/accueil.png">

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
    <title>Les Challenges Danette</title>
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

<body class="bg-body product-detail-page receipt-detail-page">
    <!--NAVBAR-->
  <header id="header">
         <!-- menu.php -->
         <?php include('menu.php'); ?>
</header>
    <!--NAVBAR-->
    <div class="page-rest-sections all-receipts">
        <!--receipts-->
        <section id="receipts">
            <div class="container ">
                <div class="row align-items-center text-center  py-0 mt-0 page-title">
                    <h2 class="sub-title">Les Challenges Danette® </h2>
                </div>
                <div class="row second-row align-items-center text-center  py-5 ">
                   <section
            id="home-challenges"
            style="overflow-x: hidden;"
            >
            <div class="container">
              
               <div class="row flex-md-row-reverse align-items-center justify-content-center  py-5">
                
                  <div class="row second-row align-items-center text-center  py-5">
                     <div class="col-md-6 col-lg section-image position-relative">
                        <img
                           src="assets/images/content/ChichOuPasChich.png"
                           class="img-fluid"
                           alt="recette"
                           />
                        <div class="position-relative">
                           <span class="tag ">#ChichOuPasChich</span>
                           <div class="challenge-1"> Challenge chich ou pas chich </div>
                        </div>
                        <a
                           href="concours-chichoupaschich"
                           class="stretched-link"
                           > </a>
                     </div>
                     
                    <div class="col-md-6 col-lg section-image position-relative">
                        <img
                           src="assets/images/content/flanYvibri.png"
                           class="img-fluid"
                           alt="recette"
                           />
                        <div class="position-relative">
                           <span class="tag ">#flanYvibri</span>
                           <div class="challenge-1"> Challenge flan Yvibri</div>
                        </div>
                        <a
                           href="concours-flan-yvibri"
                           class="stretched-link"
                           > </a>
                     </div>
                   

                  </div>
               </div>
            </div>
         </section>
                    
                </div>
            </div>
        </section>
        <!--receipts-->
        <!--products-->
        <section id="home-products">
            <div class="container">
                <div class="row align-items-center text-center  py-5">
                    <h2 class="sub-title">Découvrez d’autres produits Danette</h2>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col col-md-4 mb-5">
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
                                 
                                    <span class="tag py-2 px-2 d-block">Crème dessert</span>
                                    <span class="gout d-block">Caramel</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                </a>
                            </div>
                        </div>
                        <!--item-->
                    </div>
                    <div class="col col-md-4 mb-5">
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
                                        src="assets/images/content/img-gout-banane.png"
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
                    <div class="col col-md-4 mb-5">
                        <!--item-->
                        <div
                            id="fruits-rouges"
                            class="col my-3"
                        >
                            <div class="product-choco  banane position-relative px-3">
                                <a
                                    href="danette-fruits-rouges"
                                    class="stretched-link d-flex flex-column"
                                >
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img
                                        src="assets/images/content/pot-fruits-rouges-3d.png"
                                        class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5"
                                        alt="Danette"
                                    />
                                    <img
                                        src="assets/images/content/img-gout-fruits-rouges.png"
                                        class="gout-image"
                                        alt="Gout"
                                        loading="lazy"
                                    />
                                    <span class="tag-reputation badgep-5"></span>
                                    <span class="tag py-2 px-2 d-block">Panna Cotta</span>
                                    <span class="gout d-block">Fruits rouges</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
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