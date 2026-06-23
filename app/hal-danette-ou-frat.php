<!DOCTYPE html>
<html lang="fr">

<head id="head">
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <meta property="og:image" content="assets/images/share/concours-danette-hal-danette-ou-frat.jpg">
   <meta property="twitter:image" content="assets/images/share/concours-danette-hal-danette-ou-frat.jpg">

   <?php include('html-head.php'); ?>
   <!--carousel-->
   <!--preload-->
   <link rel="preload" as="style" href="assets/webfont/stylesheet.css">
   <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <link rel="stylesheet" href="assets/css/style-concours-closed-page.css" />
   <script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
   <title>Challenge 7al Danette ou frat - Concours de Danette Algérie </title>
   <meta name="description" content="Participez au challenge 7al Danette ou frat et tentez de gagner un cadeau avec Danette Algérie. De nombreuses surprises vous attendent !">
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
                        <div class="modal fade" id="videoChallenge" aria-hidden="true" aria-labelledby="videoChallengeLabel" tabindex="-1">
                           <div class="modal-dialog modal-dialog-centered" style="max-width: 80vw !important; height: 80vh !important;">
                              <div class="modal-content" style="height: 100% !important;">
                                 <div class="btn-close-modal ">
                                    <button type="button" class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2" data-bs-dismiss="modal" aria-label="Close">Fermer</button>
                                 </div>
                                 <iframe width="100%" height="100%" src="" id="video" title="Danette Challenge" frameborder="0" allowscriptaccess="always" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                              </div>
                           </div>
                        </div>
                        <!--img src="assets/images/content/KV-7al-Danette-Round.png" class="video-thumbnail" width="75%"-->
                        <img src="assets/images/content/Challenge_hal_danette_ou_frate.png" class="video-thumbnail" width="75%">
                        <!--img
                              class="video-play"
                              src="assets/images/template/play-icon-challenge.svg"
                              -->
                        <!--a
                              class="video-btn"
                              data-src="http://www.youtube.com/embed/WcqQZo4F-cA"
                              data-bs-toggle="modal"
                              href="#videoChallenge"
                              role="button"
                              >
                           </a-->
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-end">
                  <div class="left ps-0">
                     <span class="tag-challenge">#7alDanetteOuFrat</span>
                     <h2>7al Danette ou frat </h2>
                     <div class="date-timer my-3">
                        <div class="concour-dates me-3">05/04/2022 - 03/05/2022</div>
						<img src="assets/images/template/closed.png" alt="" class="closed">
                        <!--div id="clockdiv" class="concour-timer">
                           <span class="timer-box">
                              <span class="number days">00</span>
                              <span class="text">Jours</span>
                           </span>
                           <span class="separation mx-2">:</span>
                           <span class="timer-box">
                              <span class="number hours">00</span>
                              <span class="text">Heures</span>
                           </span>
                        </div-->
                     </div>
                     <p class="description mb-3">À l’occasion du mois sacré, rah nkhaltouha b’Danette ! Akoum habin terbhou pleins de cadeaux ? Sahla ! Ma 3likoum ghir t3awdou les recettes des influenceurs ou teba3toulna vos réalisations en photos wela 7eta vidéo, aya wech rakoum tessenaw ! Participiw m3ana 😃 <br><br></p>
                     <!--a href="#form" class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2 text-white"> Je participe</a-->
                     <a href="#les-gangnants" class="voir-gagnants-link">
                        Voir les gagnants <img src="assets/images/template/voir-gagnants-link-after.svg" class="ms-4" alt="">
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </section>
	
      <!--section class="contact-form">
         <div class="container">
            <div id="form" class="row form-bg d-flex align-items-center justify-content-center">
               <form id="form-concours" class="" action="participation.php" method="post" name="concours" enctype="multipart/form-data">
                  <h2 class="text-center mb-5">Formulaire de participation</h2>
                  <div class="mb-4">
                     <label for="name" class="form-label">Nom & prénom</label>
                     <input type="text" class="form-control" id="name" name="name">
                  </div>
                  <div class="mb-4">
                     <label for="adresse" class="form-label">Adresse</label>
                     <input type="text" class="form-control" id="adresse" name="adresse">
                  </div>
                  <div class="mb-4">
                     <label for="wilaya" class="form-label">Wilayas</label>
                     <select id="wilaya" name="wilaya" class="form-select" aria-label="Default select example">
                        <option value="" selected>Choisissez une wilaya</option>
                        <option value="adrar">Adrar</option>
                        <option value="chlef">Chlef</option>
                        <option value="laghouat">Laghouat</option>
                        <option value="oum-el-bouaghi">Oum El Bouaghi</option>
                        <option value="batna">Batna</option>
                        <option value="bejaia">Béjaïa</option>
                        <option value="biskra">Biskra</option>
                        <option value="bechar">Béchar</option>
                        <option value="blida">Blida</option>
                        <option value="bouira">Bouïra</option>
                        <option value="tamanrasset">Tamanrasset</option>
                        <option value="tebessa">Tébessa</option>
                        <option value="tlemcen">Tlemcen</option>
                        <option value="tiaret">Tiaret</option>
                        <option value="tizi-ouzou">Tizi Ouzou</option>
                        <option value="algiers">Alger</option>
                        <option value="djelfa">Djelfa</option>
                        <option value="jijel">Jijel</option>
                        <option value="setif">Sétif</option>
                        <option value="saida">Saïda</option>
                        <option value="skikda">Skikda</option>
                        <option value="sidi-bel-abbes">Sidi Bel Abbès</option>
                        <option value="annaba">Annaba</option>
                        <option value="guelma">Guelma</option>
                        <option value="constantine">Constantine</option>
                        <option value="medea">Médéa</option>
                        <option value="mostaganem">Mostaganem</option>
                        <option value="msila">M'Sila</option>
                        <option value="mascara">Mascara</option>
                        <option value="ouargla">Ouargla</option>
                        <option value="oran">Oran</option>
                        <option value="el-bayadh">El Bayadh</option>
                        <option value="illizi">Illizi</option>
                        <option value="bordj-bou-arreridj">Bordj Bou Arréridj</option>
                        <option value="boumerdes">Boumerdès</option>
                        <option value="el-tarf">El Tarf</option>
                        <option value="tindouf">Tindouf</option>
                        <option value="tissemsilt">Tissemsilt</option>
                        <option value="el-oued">El Oued</option>
                        <option value="khenchela">Khenchela</option>
                        <option value="souk-ahras">Souk Ahras</option>
                        <option value="tipaza">Tipaza</option>
                        <option value="mila">Mila</option>
                        <option value="ain-defla">Aïn Defla</option>
                        <option value="naama">Naâma</option>
                        <option value="ain-temouchent">Aïn Témouchent</option>
                        <option value="ghardaia">Ghardaïa</option>
                        <option value="relizane">Relizane</option>
                        <option value="el-mghair">El M'Ghair</option>
                        <option value="el-menia">El Menia</option>
                        <option value="ouled-djellal">Ouled Djellal</option>
                        <option value="bordj-baji-mokhtar">Bordj Baji Mokhtar</option>
                        <option value="beni-abbes">Béni Abbès</option>
                        <option value="timimoun">Timimoun</option>
                        <option value="touggourt">Touggourt</option>
                        <option value="djanet">Djanet</option>
                        <option value="in-salah">In Salah</option>
                        <option value="in-guezzam">In Guezzam</option>
                     </select>
                  </div>
                  <div class="mb-4">
                     <label for="phone" class="form-label">Numéro de téléphone</label>
                     <input type="text" class="form-control" id="phone" name="phone">
                  </div>
                  <div class="mb-3">
                     <label for="profil" class="form-label">Lien du profil Instagram / Facebook</label>
                     <input type="text" class="form-control" id="profil" aria-describedby="profilHelp" name="profil">
                  </div>
                  <div class="mb-4">
                     <label for="challengeName" class="form-label">Challenge</label>
                     <select id="challengeName" name="challenge" class="form-select" aria-label="Default select example">
                        <option value="" selected>Choisissez un challenge</option>
                        <option value="3awedha b'Danette">3awedha b'Danette</option>
                        <option value="Efriwha b'Danette">Efriwha b'Danette</option>
                        <option value="Wipe it Down">Wipe it Down</option>
                     </select>
                  </div>
                  <div class="mb-1">
                     <span class="radio-select-label">Vous avez participé avec</span>
                  </div>
                  <div class="mb-3">
                     <input type="radio" class="btn-check" name="options" id="option1" autocomplete="off" value="Chef Amir">
                     <label class="btn btn-radio-form mb-2" for="option1">Chef Amir</label>
                     <input type="radio" class="btn-check" name="options" id="option2" autocomplete="off" value="Cooking With Asma">
                     <label class="btn btn-radio-form mb-2" for="option2">Cooking With Asma</label>
                     <input type="radio" class="btn-check" name="options" id="option3" autocomplete="off" value="Arabian Girl">
                     <label class="btn btn-radio-form mb-2" for="option3">Arabian Girl</label>
                     <br>
                     <input type="radio" class="btn-check" name="options" id="option4" autocomplete="off" value="Yasser Himeur">
                     <label class="btn btn-radio-form mb-2" for="option4">Yasser Himeur</label>
                     <input type="radio" class="btn-check" name="options" id="option5" autocomplete="off" value="Islam BLD">
                     <label class="btn btn-radio-form mb-2" for="option5">Islam BLD</label>
                     <input type="radio" class="btn-check" name="options" id="option6" autocomplete="off" value="Ines Beauty">
                     <label class="btn btn-radio-form mb-2" for="option6">Ines Beauty</label>
                  </div>

                  <div class="mb-2">
                     <div class="file-upload text-center">
                        <div class="image-upload-wrap">
                           <input class="file-upload-input" type='file' onchange="readURL(this);" accept="image/*, video/*" name="file" />
                           <div class="drag-text">
                              <h3>Glissez votre Image/Vidéo ici</h3>
                              <p><b>ou</b></p>
                              <button class="file-upload-btn" type="button" onclick="$('.file-upload-input').trigger( 'click' )">Parcourez vos fichiers</button>
                           </div>
                        </div>
                        <div class="file-upload-content">
                           <video id="video-upload-preview" src="#" width="320" height="240" controls>

                              Your browser does not support the video tag.
                           </video>
                           <img class="file-upload-image" src="#" alt="your image" />
                           <div class="image-title-wrap">
                              <button type="button" onclick="removeUpload()" class="remove-image">Supprimer <span class="image-title">le fichier téléchargé </span></button>
                           </div>

                        </div>
                        <div id="dvProgress" style="width: 100%; min-width: 2em;"> </div>
                        <div id="progressBar">
                           <p> <b> Envoi en cours ...</b></p>
                           <img src="assets/images/content/loader-danette.gif" height="70px" alt="Loading">
                        </div>

                     </div>
                     <div class="my-2 form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" name="conditions">
                        <label class="form-check-label " for="defaultCheck1" id="accept-check"> J’ai lu et accepté le <a id="rulesLink" target="_blank" href="">règlement du concours</a></label>
                     </div>
                  </div>

                  <div class="mt-3 text-center">
                     <button class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2 g-recaptcha" data-sitekey="6LfDgisfAAAAAE6kOjzPGEejps1cvVEfD2bF-IL3" data-callback='onSubmit' data-action='submit'> Envoyer</button>
                  </div>
               </form>
            </div>
         </div>
      </section-->
      <!--Social-->
      <section class="consours-rest mt-5">
         <section  class="gagnants p-5">
               <div class="container">
               <div id="les-gangnants">
                  <div class="row text-center">
                     <h3>Les gagnants</h3>
                  </div>
                  <div class="row">
                     <div class="gagnants-slider">
                           <div class="slid text-center d-flex justify-content-center">
                              <img src="assets/images/content/hal-danette-ou-frat-winner-1.png" class="img-fluid" alt="Challenge Hal danette ou frat">
                           </div>
                           <div class="slid text-center d-flex justify-content-center">
                              <img src="assets/images/content/hal-danette-ou-frat-winner-2.png" class="img-fluid" alt="Challenge Hal danette ou frat">
                           </div>
                           <div class="slid text-center d-flex justify-content-center">
                              <img src="assets/images/content/hal-danette-ou-frat-winner-3.png" class="img-fluid" alt="Challenge Hal danette ou frat">
                           </div>
                     </div>
                  </div>
               </div>
         </section>
      </section>
      <div id="footer">
         <!-- footer include footer.php -->
         <?php include('footer.php'); ?>
      </div>
      <!-- Footer mobile -->

   </div>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $('.gagnants-slider').slick({
            centerMode: false,
            centerPadding: '60px',
            slidesToShow: 1,

        });
    </script>
</body>

</html>