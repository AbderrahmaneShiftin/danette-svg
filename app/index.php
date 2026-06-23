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
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.2.0/css/glide.core.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.2.0/css/glide.theme.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
   <!--carousel-->
   <!--preload-->
   <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
   <link rel="preload" as="style" href="assets/css/style.css">
   <link rel="preload" as="image" href="assets/images/template/bg-wave.svg">
   <link rel="preload" as="image" href="assets/images/template/bg-body.png">
   <link rel="preload" as="image" href="assets/images/template/bg-fondu-choco.png">
   <link rel="preload" as="image" href="assets/images/template/bg-body.webp">
   <link rel="preload" as="image" href="assets/images/template/bg-fondu-choco.webp">

   <link rel="preload" as="image" href="assets/images/template/bg-fondu-choco-new.webp">
   <link rel="preload" as="image" href="assets/images/template/bg-fondu-choco-caramel.webp">
   <link rel="preload" as="image" href="assets/images/template/bg-fondu-choco-vanille.webp">

   <link rel="preload" as="image" href="assets/images/content/hero-pot-danette.png">
   <link rel="preload" as="image" href="assets/images/template/bg-hero-pot-danette.svg">
   <link rel="preload" as="image" href="assets/images/template/bg-hero-fondu.png">
   <!--preload-->
   <link rel="stylesheet" href="assets/css/style.css" />

   <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
   <title>Danette Algérie, crèmes desserts gourmandes multi saveurs</title>
   <meta name="description"
      content="Danette Algérie vous propose une variété de crèmes desserts à la texture onctueuse et gourmande pour toute la famille. Cliquez pour découvrir la gamme !">
   <!---Social meta tag --->
   <meta property="og:title" content="Danette Algérie, crèmes desserts gourmandes multi saveurs">
   <meta property="twitter:title" content="Danette Algérie, crèmes desserts gourmandes multi saveurs">
   <meta property="og:image" content="assets/images/share/accueil.png">
   <meta property="twitter:image" content="assets/images/share/accueil.png">


</head>
<style>
   .carousel-item {
      transition: transform 0.1s ease-in-out;
   }

   .carousel-fade .active.carousel-item-start,
   .carousel-fade .active.carousel-item-end {
      transition: opacity 0s 0.1s;
   }

   .bg-fondu-choco {
      /* background-image: url('../../assets/images/template/bg-fondu-choco.png');*/
      /*background-image: url('../../assets/images/template/bg-fondu-choco.webp');*/
      background-image: url('assets/images/template/bg-fondu-choco-new.webp');
      background-position: 0% -160%;
      background-repeat: no-repeat;
      background-size: contain;
      transition: all 5s;
      -webkit-transition: all 5s;
      -moz-transition: all 5s;
      -o-transition: all 5s;
      opacity: 0;
      /*visibility: hidden;*/
   }



   .bg-fondu-choco.caramel {
      background-image: url('assets/images/template/bg-fondu-choco-caramel.webp');
      background-position: 0% 0%;
      background-repeat: no-repeat;
      background-size: contain;
      transition: all 5s;
      -webkit-transition: all 5s;
      -moz-transition: all 5s;
      -o-transition: all 5s;
      /* opacity: 0; */

   }



   .bg-fondu-choco.vanille {
      background-image: url('assets/images/template/bg-fondu-choco-vanille.webp');
      background-position: 0% 0%;
      background-repeat: no-repeat;
      background-size: contain;
      transition: all 5s;
      -webkit-transition: all 5s;
      -moz-transition: all 5s;
      -o-transition: all 5s;
      opacity: 0;
   }

   .move-bg-caramel {
      animation: mymove 5s;
   }

   .move-bg-vanille {
      animation: mymove2 5s;
   }

   @keyframes mymove {
      from {
         background-position: 0% -2%;
      }

      to {
         background-position: 0% 0%;
      }


   }

   @keyframes mymove2 {
      from {
         background-position: 0% -2%;
      }

      to {
         background-position: 0% 0%;
      }


   }

   #home-products,
   #receipts,
   #home-challenges,
   #home-social {
      content-visibility: auto
   }

   @media (max-width: 991.98px) {
      .bg-fondu-choco {
         /* background-image: url('../../assets/images/template/bg-fondu-choco-mobile.png');*/
         /*background-image: url('assets/images/template/bg-fondu-choco-mobile.png');*/
         background-image: url('assets/images/template/bg-fondu-choco-new.webp');
         /*background-size: auto;*/
         background-repeat: no-repeat;
         background-size: contain;
         background-position: 0% -160%;
      }
   }
</style>

<body class="bg-body">
   <img id="coulis-check" src="assets/images/template/bg-fondu-choco-caramel.webp" width="100px"
      style="position: absolute; opacity: 0;">
   <div class="bg-fondu-choco choco ">
      <!--NAVBAR-->
      <header id="header" style="opacity: 0;">
         <!-- menu.php -->
         <?php include('menu.php'); ?>
      </header>
      <!--NAVBAR-->
      <!--HERO-->
      <?php include('sections/slider.php'); ?>

      <!--HERO-->
      <!--products-->
      <section id="home-products">
         <div class="container">
            <div class="row align-items-center text-center py-5">
               <div class="col-12">
                  <h2 class="sub-title">Nos saveurs irrésistibles</h2>
                  <p class="my-0 section-desc">Danette c’est plusieurs saveurs les unes plus b’nan que les autres</p>
               </div>
            </div>
         </div>
         <div class="container-fluid">
            <div class="row">
               <div class="glide px-0">
                  <div class="glide__track" data-glide-el="track">
                     <ul class="glide__slides">
                        <li class="glide__slide">
                           <!--item-->
                           <div id="chocolat" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-chocolat" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img src="assets/images/content/pot-choco-3d-new.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/gout-choco.png" class="gout-image" alt="Gout"
                                       loading="lazy" />
                                    <!-- <span class="tag-reputation badgep-5"></span> -->
                                    <!--  <span class="tag py-2 px-2 d-block">Crème dessert</span> --> 
                                    <span class="gout d-block">Chocolat</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="chocolat" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-chocolat-maxi" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img src="assets/images/content/pot-choco-maxi-3d-new.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/gout-choco.png" class="gout-image" alt="Gout"
                                       loading="lazy" />
                                    <!-- <span class="tag-reputation badgep-5"></span> -->
                                     <!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
                                    <span class="gout d-block">Chocolat Maxi</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="caramel" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-caramel" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
                                    <img src="assets/images/content/pot-caramel-3d.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/gout-caramel.png" class="gout-image" alt="Gout"
                                       loading="lazy" />
                                    <!--span class="tag-reputation badgep-5"></span-->
                                     <!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
                                    <span class="gout d-block">Caramel</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="caramel" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-caramel-maxi" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
                                    <img src="assets/images/content/pot-caramel-3d-maxi.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/gout-caramel.png" class="gout-image" alt="Gout"
                                       loading="lazy" />
                                    <!--span class="tag-reputation badgep-5"></span-->
                                     <!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
                                    <span class="gout d-block">Caramel Maxi</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="vanille" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-vanille" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
                                    <img src="assets/images/content/pot-vanille.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/img-gout-vanille.png" class="gout-image" alt="Gout"
                                       loading="lazy" />
                                    <!-- <span class="tag-reputation badgep-5"></span> -->
                                     <!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
                                    <span class="gout d-block">Vanille</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="noisette" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-noisette" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
                                    <img src="assets/images/content/pot-noisette.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/img-gout-noisette.png" class="gout-image" alt="Gout"
                                       loading="lazy" />
                                    <!--span class="tag-reputation badgep-5"></span-->
                                     <!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
                                    <span class="gout d-block">Chocolat noisette</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>

                        <li class="glide__slide">
                           <!--item-->
                           <div id="pistache" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-pistache" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img src="assets/images/content/pot-pistache.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/img-gout-pistache.png" class="gout-image"
                                       alt="Gout" />
                                    <!-- <span class="tag-reputation badgep-5"></span> -->
                                     <!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
                                    <span class="gout d-block">Pistache</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="caramel" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-flan-caramel" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img src="assets/images/content/pot-flan-caramel.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/gout-caramel.png" class="gout-image" alt="Gout" />
                                    <!-- <span class="tag-reputation badgep-5"></span> -->
                                    <!-- <span class="tag tag2 py-2 px-2 d-block">Flan</span> -->
                                    <span class="gout d-block">Flan caramel</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                        <li class="glide__slide">
                           <!--item-->
                           <div id="caramel" class="col my-3">
                              <div class="product-choco position-relative px-3">
                                 <a href="danette-flan-caramel-maxi" class="stretched-link d-flex flex-column">
                                    <span class="bg-pot-image-choco"></span>
                                    <div class="box-bg-product-choco"></div>
                                    <img src="assets/images/content/pot-flan-caramel-maxi.png"
                                       class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette"
                                       loading="lazy" />
                                    <img src="assets/images/content/gout-caramel.png" class="gout-image" alt="Gout" />
                                    <!-- <span class="tag-reputation badgep-5"></span> -->
                                    <!-- <span class="tag tag2 py-2 px-2 d-block">Flan</span> -->
                                    <span class="gout d-block">Flan caramel Maxi</span>
                                    <span class="cta-detail d-block b-hover"><i class="chevron-right"></i></span>
                                 </a>
                              </div>
                           </div>
                           <!--item-->
                        </li>
                     </ul>
                  </div>
                  <div class="glide__arrows" data-glide-el="controls">
                     <button class="glide__arrow glide__arrow--left" data-glide-dir="<">
                        <img src="assets/images/content/prev.png" class="img-fluid">
                     </button>
                     <button class="glide__arrow glide__arrow--right" data-glide-dir=">">
                        <img src="assets/images/content/next.png" class="img-fluid">
                     </button>
                  </div>
               </div>
            </div>
            <div class="row my-5">
               <div class="d-grid gap-2 d-md-flex justify-content-center">
                  <a href="produits" style="color: #fff !important;"
                     class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2"> Voir tous les produits</a>
               </div>
            </div>
         </div>
      </section>
      <!--products-->
      <!--receipts-->
      <section id="receipts" style="overflow: hidden;">
         <div id="paralax-receipts" class="d-done d-lg-block">
            <img data-value="2 " class="object receipts-section-1 "
               src="assets/images/template/bg-receipts-section-1.svg ">
            <img data-value="5 " class="object receipts-section-2 "
               src="assets/images/template/bg-receipts-section-2.svg ">
            <img data-value="-5 " class="object receipts-section-3 "
               src="assets/images/template/bg-receipts-section-3.svg ">
            <img data-value="-5 " class="object receipts-section-4 "
               src="assets/images/template/bg-receipts-section-4.svg ">
         </div>
         <div class="container ">
            <div class="row flex-md-row-reverse align-items-center justify-content-center text-center g-5 py-5 ">
               <div class="col-md-6 col-lg-5 section-desc ">
                  <h2 class="sub-title ">Nos recettes gourmandes</h2>
                  <p> Laissez-vous tenter par nos délicieuses recettes à base de Danette… Miam miam ! </p>
               </div>
               <div class="col-md-6 col-lg-5 section-image position-relative ">
                  <a href="recette-layer-cake-danette-chocolat" class="stretched-link ">
                     <img src="assets/images/content/Layer cake à la Danette chocolat.png" class=" img-fluid "
                        alt="recette " />
                     <div class="receipt-1 px-5 ">Layer cake à la Danette® chocolat</div>
                     <span class="cta-detail d-block b-hover "><i class="chevron-right "></i></span>
                  </a>
               </div>
            </div>
            <div class="row second-row align-items-center text-center g-5 py-5 ">
               <div class="col-md-6 col-lg section-image position-relative ">
                  <a href="recette-rochers-danette-chocolat" class="stretched-link ">
                     <img src="assets/images/content/receipt-rochers-danette-chocolat.png" class="img-fluid "
                        alt="recette " />
                     <img src="assets/images/content/img-gout-choco.png " class="gout-image " alt="Gout "
                        loading="lazy ">
                     <div class="receipt-1 ">Rochers à la Danette chocolat</div>
                     <span class="cta-detail d-block b-hover "><i class="chevron-right "></i></span>
                  </a>
               </div>
               <div class="col-md-6 col-lg section-image position-relative ">
                  <a href="recette-charlotte-danette-chocolat-blanc" class="stretched-link ">
                     <img src="assets/images/content/receipt-charlotte-danette-chocolat-blanc.png" class="img-fluid "
                        alt="recette " />
                     <img src="assets/images/content/img-gout-choco-blanc.png " class="gout-image " alt="Gout "
                        loading="lazy ">
                     <div class="receipt-1 receipt-yellow">Charlotte à la Danette® au chocolat blanc</div>
                     <span class="cta-detail d-block b-hover "><i class="chevron-right "></i></span>
                  </a>
               </div>
               <div class="col-md-6 mx-md-auto col-lg see-more-receipts position-relative py-5 ">
                  <img class=" " src="assets/images/content/all-receipts-img.png ">
                  <span class="red-arrow my-3 ml-5 d-block "><img src="assets/images/template/red-arrow.png "></span>
                  <p class="display-6 "><a href="recettes" class="stretched-link ">Voir toutes les recettes</a></p>
               </div>
            </div>
         </div>
      </section>
      <!--receipts-->
      <!--challenge-->
      <section id="home-challenges" style="overflow-x: hidden;" class="pb-0">
         <div class="container">
            <div class="row align-items-center text-center g-5 py-5">
               <h2 class="sub-title">Jouez et gagnez avec Danette !</h2>
               <p class="my-0 section-desc">Plein de surprises vous attendent avec Danette.
                  <br>Participez au concours pour tenter d’être parmi les gagnants !
               </p>
            </div>
            <div class="row first-row flex-md-row-reverse align-items-center justify-content-center g-5 py-5">
               <div class="col-md-5 right position-relative">

                  <img src="assets/images/content/ramadan-benna-tooop-accueil.png" width="100%"
                     style="filter: grayscale(100%);">

                  <a class="video-btn" href="hal-danette-w-frat-challenge" role="button"></a>
                  <img src="assets/images/template/closed.png" alt="" class="closed"
                     style="position: absolute; top: -30px; left: 50%; height: 100px; transform: translateX(-50%);">
               </div>
               <div class="col-md-5 bg-left">
                  <img src="assets/images/template/bg-home-challenges-left-new.svg" class="bg-left-img">
                  <div class="left">
                     <span class="tag ">RamdanBennaTooop</span>
                     <span class="title"><img src="assets/images/content/Logo_ramadan-benna-tooop.png"
                           class="img-fluid title-img"></span>
                     <img class="sub-title-img img-fluid" src="assets/images/content/sub-title-bg-dark.svg"
                        class="img-fluid">
                     <p class="px-5 my-3">Durant ce mois de RAMADAN, savourez votre Danette et tentez de gagner un Super
                        Cadeau en participant au nouveau Challenge RAMDAN Benna Tooop !
                     </p>
                     <div class="mt-3 d-grid gap-2 d-md-flex justify-content-center">
                        <a href="ramdan-benna-tooop" style="color: #fff !important;"
                           class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2">Voir le concours</a>
                        <!-- <a href="ramdan-benna-tooop" style="color: #fff !important;"
                           class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2">Participer</a> -->
                     </div>
                  </div>
               </div>
            </div>
            <div class="row second-row align-items-center text-center mt-lg-5 g-lg-5 py-5">
               <div class="col-md-6 col-lg section-image position-relative">
                  <img src="assets/images/content/benna-tooop-accueil.png" class="img-fluid" alt="recette"
                     style="filter: grayscale(100%);" />
                  <div class="position-relative">
                     <span class="tag-2"> &nbsp; #BennaTooop &nbsp; &nbsp;</span>
                     <div class="challenge-1"> Benna Tooop</div>
                  </div>
                  <a href="benna-tooop" class="stretched-link"> </a>
                  <img src="assets/images/template/closed.png" alt="" class="closed"
                     style="position: absolute; top: -20px; left: 50%; height: 100px; transform: translateX(-50%);">
               </div>
               <div class="col-md-6 col-lg section-image position-relative">
                  <img src="assets/images/content/Challenge_summer_Accueil-25-09.png" class="img-fluid" alt="recette"
                     style="filter: grayscale(100%);" />
                  <div class="position-relative">
                     <span class="tag-2">#7alDanetteWFrat</span>
                     <div class="challenge-1"> 7al Danette w frat</div>
                  </div>
                  <a href="hal-danette-w-frat-challenge" class="stretched-link"> </a>
                  <img src="assets/images/template/closed.png" alt="" class="closed"
                     style="position: absolute; top: -20px; left: 50%; height: 100px; transform: translateX(-50%);">
               </div>

               <div class="col-md-6 col-lg mx-md-auto see-more-challenges position-relative">
                  <span class="red-arrow my-3 ml-5 d-block"><img src="assets/images/template/red-arrow.png"></span>
                  <p class="display-6"><a href="concours" class="stretched-link">Plus de<br>challenges</a></p>
               </div>
            </div>

         </div>
      </section>
      <!--challenge-->
      <!--Social-->
      <!--section id="home-social"-->
      <!-- home-social include home-social.php -->
      <!--/section-->
      <!--Social-->
      <!--Footer-->
      <div id="footer">
         <!-- footer include footer.php -->
         <?php include('footer.php'); ?>
      </div>
      <!-- Footer mobile -->
   </div>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.2.0/glide.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.7.1/gsap.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.7.1/ScrollToPlugin.min.js"></script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script>
      const ws = $(window).width();
      //console.log(ws);
      $("#coulis-check").ready(function () {
         if (ws > 992) {
            gsap.timeline()
               .to(".bg-fondu-choco", {
                  backgroundPosition: "top center",
                  ease: "slow(0.7, 0.7, false)",
                  opacity: 1,
                  duration: 0,
                  delay: 0
               })
               .to("#header", {

                  duration: 1,
                  opacity: 1,
                  delay: 5

               })
               .to("#home-hero", {
                  duration: 0,
                  opacity: 1,
               })
               .from(".hero-fondu", 1, {
                  opacity: 0,
                  // y: 0,
                  //duration: 2
               })

               .from(".bg-hero-pot-danette-2", 1, {
                  opacity: 0,
                  y: 100,
                  //duration: 2
               },
                  "<1")


               .to(".bg-hero-pot-danette", {
                  duration: 1.5,
                  opacity: 1,
               })
               .from(".hero-block-left", 1, {
                  opacity: 0,
                  y: 100,
                  //duration: 2
               },
                  "<0");

         };
         if (ws < 992) {
            gsap.timeline()
               .to(".bg-fondu-choco", {
                  backgroundPosition: "top left",
                  backgroundSize: "auto",
                  ease: "slow(0.7, 0.7, false)",
                  opacity: 1,
                  duration: 0,
                  delay: 0
               })
               .to("#header", {

                  duration: 1,
                  opacity: 1,
                  delay: 5

               })
               .to("#home-hero", {
                  duration: 0,
                  opacity: 1,
               })
               .from(".hero-fondu", 1, {
                  opacity: 0,
                  // y: 0,
                  //duration: 2
               })

               .from(".bg-hero-pot-danette-2", 1, {
                  opacity: 0,
                  y: 100,
                  //duration: 2
               },
                  "<1")


               .to(".bg-hero-pot-danette", {
                  duration: 0.5,
                  opacity: 1,
               })
               .from(".hero-block-left", 0.5, {
                  opacity: 0,
                  y: 100,
                  //duration: 2
               },
                  "<0")

         };
      })

   </script>
   <script>
      document.addEventListener("mousemove", parallax);

      function parallax(e) {
         document.querySelectorAll(".object").forEach(function (move) {
            var moving_value = move.getAttribute("data-value");
            var x = (e.clientX * moving_value) / 150;
            var y = (e.clientY * moving_value) / 150;
            move.style.transform = "translateX(" + x + "px) translateY(" + y + "px)";
         });
      }
   </script>
   <script>
      $(document).ready(function () {
         var $videoSrc;
         $('.video-btn').click(function () {
            $videoSrc = $(this).data("src");
         });
         //console.log($videoSrc);
         $('#videoChallenge').on('shown.bs.modal', function (e) {
            $("#video").attr('src', $videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0");
         })
         $('#videoChallenge').on('hide.bs.modal', function (e) {
            $("#video").attr('src', $videoSrc);
         })
      });
   </script>
   <script>
      new Glide('.glide', {
         type: 'carousel',
         startAt: 0,
         perView: 3.5,
         // autoplay: 2000,
         hoverpause: true,
         swipeThreshold: 80,
         dragThreshold: 120,
         perTouch: 3,
         breakpoints: {

            992: {
               perView: 2
            },
            768: {
               perView: 1
            },

         }
      }).mount()
   </script>

   <script>
      $('#carouselExampleIndicators').on("slide.bs.carousel", function (event) {
         if (event.to === 0) {
            $(".bg-fondu-choco").addClass("choco").removeClass("caramel").removeClass("vanille");
            // $(".bg-fondu-choco.choco").css('background-position', '0% 0%');
            $(".vanille-carousel .animate__animated").removeClass("animate__bounceInRight");
            $(".caramel-carousel .animate__animated").removeClass("animate__bounceInRight");

            $(".choco-carousel .animate__animated").addClass("animate__bounceInRight");
         } else if (event.to === 1) {
            $(".bg-fondu-choco").addClass("caramel").removeClass("vanille").removeClass("choco");
            // $(".bg-fondu-choco.caramel").css('background-position', '');

            $(".bg-fondu-choco.caramel").removeClass("move-bg-vanille");
            $(".bg-fondu-choco.caramel").addClass("move-bg-caramel");

            $(".caramel-carousel .animate__animated").addClass("animate__bounceInRight");
            $(".vanille-carousel .animate__animated").removeClass("animate__bounceInRight");

         } else if (event.to === 2) {
            $(".bg-fondu-choco").addClass("vanille").removeClass("choco").removeClass("caramel");
            // $(".bg-fondu-choco.vanille").css('background-position', '');

            $(".bg-fondu-choco.vanille").removeClass("move-bg-caramel");
            $(".bg-fondu-choco.vanille").addClass("move-bg-vanille");

            $(".vanille-carousel .animate__animated").addClass("animate__bounceInRight");
            $(".caramel-carousel .animate__animated").removeClass("animate__bounceInRight");
         }

      });

   </script>
</body>

</html>