<!DOCTYPE html>
<html lang="fr">
   <head id="head">
   <meta charset="UTF-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>	
      <?php include('html-head.php'); ?>
      <!--preload-->
      <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
      <link rel="stylesheet" href="assets/css/style-contact-page.css"/>
      <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>      
      <title>Erreur dans l'envoi de l'email</title>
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
               <h1 class="title">Une erreur est survenue</h1>
            </div>
         </div>
      </section>
      <div class="page-rest-sections">
         <section class="contact-infos">
            <div class="container">
               <div class="row py-5">
                  <div class="col">
                     <div class="text-center" style="height: 50vh; display: flex; flex-direction: column; align-items: center; justify-content : center;">
					 	<img class="ico" src="assets/images/content/succes.svg" alt="" style="height: 100px; margin-top:-40px">
					 	<p style="font-size: 2em; font-weight: 600; margin: 1rem auto;  ">Nous vous prions de corriger vos erreurs et réessayer.
                        </p>
                        <a href="contact.php" style="color: #fff !important;" class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2"> Retour</a>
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