<!DOCTYPE html>
<html lang="fr">
   <head id="head">
   <meta charset="UTF-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<meta property="og:image" content="assets/images/share/recette-layer-cake-a-la-danette-chocolat.png">  
        <meta property="twitter:image" content="assets/images/share/recette-layer-cake-a-la-danette-chocolat.png"> 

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
      <title>Recette de Layer cake à la Danette chocolat - Ramzy Bencharif</title>
      <meta name="description" content="Découvrez la recette du layer cake à la Danette crème dessert chocolat façon Ramzy Bencharif. Gourmande, rapide et facile à faire.">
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
                  <h1>Layer cake à la Danette <br>chocolat façon Hichem Cook </h1>
                  <ul class="list-group list-group-horizontal see-social-media">
                     <li class="list-group-item bg-transparent border-0">
                        <a href="https://www.instagram.com/p/B2mTaJcnJVO/?utm_source=ig_web_copy_link" target="_blanc"><img
                           src="assets/images/content/voir-sur-instagram.svg"
                           alt="voir-sur-instagram"
                           ></a>
                     </li>
                     <li class="list-group-item bg-transparent border-0">
                        <a href="https://web.facebook.com/Danette.Algerie/posts/704093976662600?__cft__[0]=AZVrytxxE2twnR36gFzYc-ynh1QRJ2hmauQR2LZNRD56E_aZVJxtvyBcpU9s_VFK0GKfnt_bzj5m0GkGEfPJBAVcG5tOIFt0WfRzr5Q-Ld3O9lMjhqdvZ-RNQg_AthqIXso&__tn__=%2CO%2CP-R" target="_blanc"><img
                           src="assets/images/content/voir-sur-facebook.svg"
                           alt="voir-sur-facebook"
                           ></a>
                     </li>
                  </ul>
                  <div class="row d-flex align-items-center used-product">
                     <div class="col">
                        <a href="danette-chocolat"><img
                           src="assets/images/content/used-product-danette-chocolat.png"
                           alt="chocolat"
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
                                 src="https://www.youtube.com/embed/5MrCRJS3kZk"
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
                        src="assets/images/content/layer-cake-danette-chocolat.png"
                        width="75%"
                        class="video-thumbnail"
                        >
                     <!--img
                        class="video-play"
                        src="assets/images/template/play-icon.svg"
                        -->
                     <!--a
                        class="video-btn"
                        data-src="https://www.youtube.com/watch?v=5MrCRJS3kZk"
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
                           <li>3 œufs </li>
                           <li>2 pots de sucre </li>
                           <li>1 pot d’huile</li>
                           <li>2 pots de Danette</li>
                           <li>3 pots de farine </li>
                           <li>2 c.a soupe de cacao</li>
                           <li>1 cuillère à café pleine de levure chimique</li>
                        </ul>
                        <ul class="ps-0">
                           <span class="title"> Pour le sirop de sucre:</span>
                           <li>250 ml d’eau</li>
                           <li>125 g de sucre</li>
                           
                        </ul>
                        <ul class="ps-0">
                           <span class="title"> Pour la ganache:</span>
                           <li>500 g de chocolat noir </li>
                           <li>500 ml de crème fraîche liquide</li>
                           <li>1 pot de Danette</li>
                        </ul>
                     </div>
                     <!--------------------------------->
                     <!--------------------------------->
                     <div class="receipt-list-preparation">
                        <h3>Préparation</h3>
                        <ul class="ps-0">
                           <li>Monter les œufs avec le sucre, ajouter l’huile et la Danette, remuer délicatement.
                           </li>
                           <li>Ajouter les ingrédients secs (farine, cacao, levure chimique) en 3 fois en
                              mélangeant délicatement avec une maryse.
                           </li>
                           <li>Verser la pâte à gâteau dans un moule préalablement beurré et fariné et enfourner
                              dans un four préchauffé à 180 degrés pendant 35 à 45 minutes.
                           </li>
                           <li>Pour le sirop de sucre : Dans une casserole verser l’eau et le sucre et mettre le
                              tout sur feu moyen. Couper le feu après 10 à 15 minutes d’ébullition.
                           </li>
                           <li>Pour la ganache: Verser la crème fraîche liquide préalablement bouillie sur le
                              chocolat haché, laisser le tout fondre puis mélanger du centre jusqu’aux bords,
                              ajouter ensuite la Danette et remuer une dernière fois.
                           </li>
                           <li>Pour le montage: Couper le gâteau en 3 disques. Imbiber le premier disque de sirop
                              de sucre, appliquer une fine couche de confiture de cerise, puis une couche de
                              ganache à la Danette, superposer ensuite le deuxième disque sur le premier,
                              l’imbiber de sirop et ainsi de suite. Finir avec le dernier disque posé à l’envers
                              pour avoir une surface plate. Couvrir le tout de ganache et lisser. Décorer selon
                              vos goûts. 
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
                        <div class="receipt-1 receipt-yellow">Profiteroles à la Danette
caramel</div>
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