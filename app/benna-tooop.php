<!DOCTYPE html>
<html lang="fr">

<head id="head">
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <meta property="og:image" content="assets/images/share/.jpg">
   <meta property="twitter:image" content="assets/images/share/.jpg">

   <?php include('html-head.php'); ?>
   <!--carousel-->
   <!--preload-->
   <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
   <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"
      integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />
   <link rel="stylesheet" href="assets/css/style-concours-closed-page.css" />
   <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
   <title>Benna Tooop - Concours de Danette Algérie </title>
   <meta name="description"
      content="Savourez votre Danette et tentez de gagner un Super Cadeau en participant au nouveau Challenge Benna Tooop !">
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

   #rulesLink {
      font-weight: 900;
      text-decoration: underline;
   }

   #progressBar {
      display: none;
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
                        <div class="modal fade" id="videoChallenge" aria-hidden="true"
                           aria-labelledby="videoChallengeLabel" tabindex="-1">
                           <div class="modal-dialog modal-dialog-centered"
                              style="max-width: 80vw !important; height: 80vh !important;">
                              <div class="modal-content" style="height: 100% !important;">
                                 <div class="btn-close-modal ">
                                    <button type="button"
                                       class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2"
                                       data-bs-dismiss="modal" aria-label="Close">Fermer</button>
                                 </div>
                                 <iframe width="100%" height="100%" src="" id="video" title="Danette Challenge"
                                    frameborder="0" allowscriptaccess="always"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                              </div>
                           </div>
                        </div>
                        
                        <img src="assets/images/content/benna-tooop-carre.png" class="video-thumbnail" width="75%">
                        
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-end">
                  <div class="left ps-0">
                     <span class="tag-challenge">#BennaTooop</span>
                     <h2>Benna Tooop</h2>
                     <div class="date-timer my-3">
                        <div class="concour-dates me-3">16/01/2023 - 21/02/2023</div>
                        <img src="assets/images/template/closed.png" alt="" class="closed" />
                      
                     </div>
                     <p class="description mb-3">Savourez votre Danette et tentez de gagner un Super Cadeau en
                        participant au nouveau Challenge Benna Tooop !
                        Pour participer, rien de plus simple ! Il vous suffit de prendre en photo votre Moment Danette
                        préféré, et nous l’envoyer en remplissant ce formulaire.
                        N’oubliez pas de nous indiquer avec quel Influenceur vous avez participé ! &#128522; <br><br>
                     </p>
                    
                  </div>
               </div>
            </div>
         </div>
      </section>
      <section class="consours-rest mt-5">
         <section class="p-5">
            <div class="container">
               <div>
                  <div class="row text-center">
                     <h3 style="font-family: 'BlogScriptW00-Regular', sans-serif;">Nous allons bientôt annoncer la liste
                        des gagnants. Restez branchés !</h3>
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
</body>

</html>