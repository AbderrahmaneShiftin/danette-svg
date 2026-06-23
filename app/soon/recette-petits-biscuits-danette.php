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
      <title>Petits biscuits à la Danette chocolat façon Ramzy Bencharif </title>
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
                  <div class="category-tag"><b>Gâteaux</b></div>
                  <h1>Petits biscuits à la Danette <br>chocolat façon Ramzy Bencharif</h1>
                  <ul class="list-group list-group-horizontal see-social-media">
                     <li class="list-group-item bg-transparent border-0">
                        <a href="#"><img
                           src="assets/images/content/voir-sur-instagram.svg"
                           alt="voir-sur-instagram"
                           ></a>
                     </li>
                     <li class="list-group-item bg-transparent border-0">
                        <a href="#"><img
                           src="assets/images/content/voir-sur-facebook.svg"
                           alt="voir-sur-facebook"
                           ></a>
                     </li>
                  </ul>
                  <div class="row d-flex align-items-center used-product">
                     <div class="col">
                        <a href="danette-chocolat"><img
                           src="assets/images/content/used-product-chocolat-blanc.png"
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
                        src="assets/images/content/video-recette-1.png"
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
                     <a
                        class="video-btn"
                        data-src="#"
                        href="#"
                        ></a>
                  </div>
                  <!--------------------------------->
                  <div class="bg-white pb-3 border-20">
                     <div class="receipt-list-ingredients">
                        <h3>Liste des ingrédients</h3>
                        <ul class="ps-0">
                           <li>1 Crème dessert Danette </li>
                           <li>1/2 Pot de sucre </li>
                           <li>1/2 Pot de beurre de cacahuète </li>
                           <li>1/3 Pot d'huile </li>
                           <li>2 Pots de farine</li>
                           <li>1 Œuf </li>
                           <li>1 Pincée de bicarbonates </li>
                           <li>1 Grosse pincée de sel </li>
                           <li>3/4 Pot de pépites de chocolat </li>
                        </ul>
                     </div>
                     <!--------------------------------->
                     <!--------------------------------->
                     <div class="receipt-list-preparation">
                        <h3>Préparation</h3>
                        <ul class="ps-0">
                           <li>Dans un bol, mélangez l'œuf avec le sucre puis ajoutez le pot de Danette chocolat,
                              ajoutez ensuite l'huile et le beurre de cacahuète et remuez. Pour finir, ajoutez la
                              farine, le sel, le bicarbonate et les pépites de chocolat pour rassembler le tout.
                           </li>
                           <li>Laissez la pâte reposer durant 30 min au frigo. Ensuite, formez des boules,
                              disposez-les sur une plaque de cuisson et aplatissez-les pour former vos biscuits.
                              Mettez-les à cuire 10 à 12 min dans un four préchauffé à 180 degrés. 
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
							<a href="recette-mousse-au-chocolat-danette-chocolat" class="stretched-link ">
								<img src="assets/images/content/receipt-mousse-au-chocolat-danette.png" class="img-fluid " alt="recette "/>
								<img src="assets/images/content/img-gout-choco.png " class="gout-image " alt="Gout " loading="lazy ">
								<div class="receipt-1">Mousse au chocolat Danette chocolat</div>
								<span class="cta-detail d-block b-hover ">
									<i class="chevron-right "></i>
								</span>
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
         <div id="footer">
            <!-- footer include footer.php -->
            <?php include('footer.php'); ?>
         </div>
         <!-- Footer mobile -->
      </div>
   </body>
</html>