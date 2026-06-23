<!DOCTYPE html>
<html lang="fr">
   <head id="head">
   <meta charset="UTF-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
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
      <title>Dôme à la Danette chocolat façon Hichem Cook </title>
   </head>
   <body class="bg-body product-detail-page receipt-detail-page">
      <!--NAVBAR-->
      <header id="header">
         <!-- menu.php -->
         <?php include('menu.php'); ?>
      </header>
      <!--NAVBAR-->
      <section id="product-detail">
         <div class="container-fluid">
            <div class="row">
               <div
                  class="product-detail-left col-md-6  d-flex flex-column justify-content-evenly align-items-start ">
                  <div class="all-products-link text-start">
                     <a
                        href="recettes"
                        class="text-start all-products-retour"
                        ><img
                        src="assets/images/template/all-products-retour-icon.png"
                        alt=""
                        > <b>Voir toutes les recettes</b></a>
                  </div>
                  <div class="category-tag"><b>Dessert</b></div>
                  <h1>Dôme à la Danette <br>chocolat façon Hichem Cook </h1>
                  <ul class="list-group list-group-horizontal see-social-media">
                     <li class="list-group-item bg-transparent border-0">
                        <a href="https://www.instagram.com/p/COxoUgOI-sf/?utm_source=ig_web_copy_link" target="_blanc"><img
                           src="assets/images/content/voir-sur-instagram.svg"
                           alt="voir-sur-instagram"  href="_blanc"
                           ></a>
                     </li>
                     <li class="list-group-item bg-transparent border-0">
                        <a target="_blanc" href="https://web.facebook.com/Danette.Algerie/posts/1131103303961663?__cft__[0]=AZWF-y7IOeV6-QdVPVMet975PAqiZWeI_UNJMGcMcdiXv1zYKLQyk_gdYZYBQjes-tmYCiVrN3VHBA5OB89ucQGXTsqkmulxpEOHDow4VZsDCU3Vcbn4utXZmu2QSUdcacXV2AGh9ZGkIDCBXhzGVyEG&__tn__=%2CO%2CP-R"><img
                           src="assets/images/content/voir-sur-facebook.svg"
                           alt="voir-sur-facebook"
                           ></a>
                     </li>
                  </ul>
                  <div class="row d-flex align-items-center used-product">
                     <div class="col">
                        <a href="danette-chocolat"><img
                           src="assets/images/content/used-product-danette-chocolat.png"
                           alt="chocolat-blanc"
                           class="used-product-image"
                           ></a>
                     </div>
                     <div class="col">
                        <span><b>Produit Danette utilisé</b></span><br>
                        <span class="used-product-title"><b>Danette® Chocolat</b></span><br>
                        <!-- <span><b>Chocolat</b></span><br> -->
                     </div>
                  </div>
               </div>
               <div class="product-detail-right col-md-6 pt-10 pe-md-5">
                  <div class="hero-receipt-video">
                     <img
                        src="assets/images/template/bg-hero-receipt-video.png"
                        class="bg-hero-receipt-video"
                        alt=""
                        >
                     <div
                        class="modal fade"
                        id="videoChallenge"
                        aria-hidden="true"
                        aria-labelledby="videoChallengeLabel"
                        tabindex="-1"
                        >
                        <div
                           class="modal-dialog modal-dialog-centered"
                           style="max-width: 80vw !important; height: 80vh !important;"
                           >
                           <div
                              class="modal-content"
                              style="height: 100% !important;"
                              >
                              <div class="btn-close-modal ">
                                 <button
                                    type="button"
                                    class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"
                                    >Fermer</button>
                              </div>
                              <iframe
                                 width="100%"
                                 height="100%"
                                 src=""
                                 id="video"
                                 title="Danette Challenge"
                                 frameborder="0"
                                 allowscriptaccess="always"
                                 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                 allowfullscreen
                                 ></iframe>
                           </div>
                        </div>
                     </div>
                     <img
                        src="assets/images/content/recette-dome-danette-chocolat.png"
                        width="75%"
                        class="video-thumbnail"
                        >
                     <!--img
                        class="video-play"
                        src="assets/images/template/play-icon.svg"
                        -->
                     <!--a
                        class="video-btn"
                        data-src="http://www.youtube.com/embed/WcqQZo4F-cA"
                        data-bs-toggle="modal"
                        href="#videoChallenge"
                        role="button"
                        ></a-->
                     </a>
                     <a
                        class="video-btn"
                        data-src="#"
                        href="#"
                        ></a>
                     </a>
                  </div>
                  <!--------------------------------->
                  <div class="bg-white pb-3 border-20">
                     <div class="receipt-list-ingredients">
                        <h3>Liste des ingrédients</h3>
                        <ul class="ps-0">
                           <span class="title">Pour la mousse</span>
                           <li>100 g de chocolat noir </li>
                           <li>2 danette chocolat</li>
                           <li>125 g de crème fraîche liquide </li>
                           <li>2 jaunes d'oeuf </li>
                           <li>25 g de sucre </li>

                        </ul>
                        <ul class="ps-0">
                           <span class="title">Pour le biscuit</span>
                           <li>1 pot de danette chocolat </li>
                           <li>2 oeufs </li>
                           <li>120 g de sucre  </li>
                           <li>160 g de farine  </li>
                           <li>100 ml d'huile  </li>
                           <li>30 g de cacao  </li>
                            <li>5 g de levure  </li>

                        </ul>
                        <ul class="ps-0">
                           <span class="title"> Pour la décoration</span>
                           <li>Des perles de chocolat </li>
                           <li>Des demis noisettes </li>
                           <li>De la feuille d'or </li>
                        </ul>
                        <ul class="ps-0">
                           <span class="title"> Pour le glaçage rocher</span>
                           <li>100 g de chocolat </li>
                           <li>20 g d'huile </li>
                           <li>20 g de noisettes hachées </li>
                        </ul>
                     </div>
                     <!--------------------------------->
                     <!--------------------------------->
                     <div class="receipt-list-preparation">
                        <h3>Préparation</h3>
                        <ul class="ps-0">
                           <li>Pour la mousse: Banchir les jaunes avec le sucre puis y ajouter le chocolat préalablement fondu et les danette.<br>

Monter la crème fraîche liquide en crème fouettée en 3 fois à la préapration précédente.<br>

Quand la mousse est prête, la pocher à l'intérieur des moules en demi-sphère et mettre le tout au congélateur pendant 6 heures minimum.<br>


                           </li>
                           <li>Pour le biscuit : Avec un fouet, mélanger les oeufs avec le sucre jusqu'à blanchiment puis ajouter la danette et l'huile et finir avec la farine, le cacao et la levure.<br>

Verser la pâte sur un pateau couvert de papier cuisson et cuire le tout 20 minutes ) 180 degrès.<br>

                           </li>
                           <li>Pour le glaçage rocher : Faire fondre le chocolat, y ajouter l'huile et les noisettes hachées.
                           </li>
                           <li>Pour le Montage : Découper le biscuit chocolat en cercle<br>
                           Démouler les demi sphères de mousse, les disposer sur une grille et les décorer avec le glaçage rocher.<br>
                           Disposer un demi sphères sur les disques de biscuits et décorer avec des perles en chocolat une demi noisette et de la feuille d'or.<br>
                           </li>
                           
                        </ul>
                     </div>
                  </div>
                  <!--------------------------------->
               </div>
            </div>
         </div>
         </div>
      </section>
      <div class="page-rest-sections">
         <!--receipts-->
         <section
            id="receipts"
            style="overflow-x: hidden;"
            >
            <div class="container ">
               <div class="row align-items-center text-center  py-0 mt-0">
                  <h2 class="sub-title">Découvrez d’autres recettes à base de Danette</h2>
               </div>
               <div class="row second-row align-items-center text-center  py-5 ">
                  <div class="col-md-4 col-lg section-image position-relative ">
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
                        <div class="receipt-1 receipt-yellow">Cupcakes à la Danette® au caramel</div>
                        <span class="cta-detail d-block b-hover "><i class="chevron-right "></i></span>
                     </a>
                  </div>
                  <div class="col-md-4 col-lg section-image position-relative ">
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
                        <div class="receipt-1">Rochers à la Danette</div>
                        <span class="cta-detail d-block b-hover "><i class="chevron-right "></i></span>
                     </a>
                  </div>
                  <div class="col-md-4 col-lg section-image position-relative ">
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
                        <span class="cta-detail d-block b-hover "><i class="chevron-right "></i></span>
                     </a>
                  </div>
               </div>
            </div>
         </section>
         <!--receipts-->
         <!--Social-->
         <!--Social-->
         <!--Footer-->
         <div id="footer">
            <!-- footer include footer.php -->
            <?php include('footer.php'); ?>
         </div>
         <!-- Footer mobile -->
      </div>
   </body>
</html>