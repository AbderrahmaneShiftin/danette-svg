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
      <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
      <link rel="stylesheet" href="assets/css/style-contact-page.css"/>
      <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>      
      <title>Page non trouvée | Danette Algérie </title>
      <meta name="description" content="La page que vous avez essayé de charger est introuvable.">
   </head>
   <body class="bg-body contact-page">
      <!--NAVBAR-->
      <header id="header">
         <!-- menu.php -->
         <?php include('menu.php'); ?>
      </header>
      <!--NAVBAR-->
      <section class="page-title d-flex align-items-center text-center">
         <div class="container">
            <div class="row ">
               <h1 class="title">Page non trouvée</h1>
            </div>
         </div>
      </section>
      <div class="page-rest-sections">
         <section class="contact-infos">
            <div class="container">
               <div class="row py-5">
                  <div class="col">
                     <div class="text-center" style="height: 50vh; display: flex; flex-direction: column; align-items: center; justify-content : center;">
                        <p style="font-size: 2em; font-weight: 600; margin: 1rem auto;  "> La page que vous avez essayé de charger est introuvable. 
                        </p>
                        <a href="produits" style="color: #fff !important;" class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2"> Découvrez nos saveurs</a>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!--Social-->
         <section id="home-social">
            <!--home-social-->
         </section>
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