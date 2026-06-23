<!DOCTYPE html>
<html lang="fr">
	<head
		id="head">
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
		<title>Contactez-nous, numéro de téléphone de Danette Algérie </title>
		 <meta name="description" content="Vous cherchez le numéro de téléphone, l'adresse ou l'email de Danette Algérie ? Cliquez ici pour nous contacter.">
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
	</style>

	<body
		class="bg-body contact-page">
		<!--NAVBAR-->
		<header id="header"><!--menu.php -->
		<?php include('menu.php'); ?>
		</header>
		<!--NAVBAR-->
		<section class="page-title d-flex align-items-center text-center">
			<div class="container">
				<div class="row ">
					<h1 class="title">Nous Contacter</h1>
				</div>
			</div>
		</section>
		<div class="page-rest-sections">
			<section class="contact-infos">
				<div class="container">
					<div class="row flex-column-reverse flex-lg-row-reverse">
						<div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-start">
							<div class="right">
								<div class="map">
									<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3197.3595463598112!2d3.1522486152458775!3d36.73793997996136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128e5275b4ae7e71%3A0x169b38f3d9fd80b7!2sAlgerian%20Business%20Center%20-%20ABC%2C%20Mohammadia!5e0!3m2!1sen!2sdz!4v1644481503437!5m2!1sen!2sdz" width="600" height="800" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
								</div>
							</div>
						</div>
						<div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-md-end">
							<div class="left">
								<h2>Nous serions ravis
									<br>de vous aider !
								</h2>
								<span class="spear"></span>
								<p class="address">Algerian Business Center - ABC,
									<br>Mohammadia, Alger</p>
								<a href="tel:034196169" class="service-call">
									<span class="service-call-right">
										<span class="text">Service consommateurs</span>
										<span class="phone">034 196 169</span>
									</span>
								</a>
							</div>
						</div>
					</div>
				</div>
			</section>
			<div class="contact-social-form">
				<section class="contact-social-media mb-5">
					<div class="container">
						<div class="row align-items-center text-center  py-5">
							<h2 class="sub-title">Restons plus proche</h2>
						</div>
						<div class="row">
							<div class="col-6 col-md-3">
								<a href="https://web.facebook.com/Danette.Algerie/?_rdc=1&_rdr" target="_blank" class="facebook">Facebook</a>
							</div>
							<div class="col-6 col-md-3">
								<a href="https://www.instagram.com/danette_algerie/?hl=fr" target="_blank" class="instagram">Instagram</a>
							</div>
							<div class="col-6 col-md-3">
								<a href="https://www.linkedin.com/company/danonedjurdjuraalg%C3%A9rie?originalSubdomain=fr" target="_blank" class="linkedin">Linkedin</a>
							</div>
							<div class="col-6 col-md-3">
								<a href="https://www.youtube.com/channel/UC_SY3y_7Ao8M8RzTVhD9C7Q" target="_blank" class="youtube">YouTube</a>
							</div>
						</div>
					</div>
				</section>
				<section class="contact-form">
					<div class="container">
						<div id="form-contact" class="row form-bg d-flex align-items-center justify-content-center">
							<form id="form-contactt" name="contact" action="send.php" method="post" >
								<h2 class="text-center mb-5">Formulaire de Contact</h2>
								<div class="mb-5">
									<label for="name" class="form-label">Nom & prénom</label>
									<input type="text" class="form-control" id="name" name="name">
								</div>
								<div class="mb-5">
									<label for="phone" class="form-label">Numéro de téléphone</label>
									<input type="text" class="form-control" id="phone" name="phone">
								</div>
								<div class="mb-5">
									<label for="email" class="form-label">Email
									</label>
									<input
									type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email">
							
								</div>
								<div class="mb-5">
									<label for="subject" class="form-label">Objet de la requête</label>
									<input type="text" class="form-control" id="subject" name="subject">
								</div>
								<div class="mb-3">
									<label for="message" class="form-label">Message</label>
									<textarea class="form-control" id="message" rows="3" name="message" style="resize:none" ></textarea>
								</div>
								<div class="mt-3 text-center">
									<button type="submit" class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2 g-recaptcha"
									data-sitekey="6LfDgisfAAAAAE6kOjzPGEejps1cvVEfD2bF-IL3" 
									data-callback='onSubmit' 
									data-action='submit'>
										Envoyer</button>
								</div>
							</form>
						</div>
						<div class="row form-call d-flex align-items-center justify-content-center">
							<div class="col-8 px-md-5 ps-3">
								<span class="text-1">Vous avez une réclamation ?</span>
								<span class="text-2">Remplissez ce formulaire pour nous en faire part.</span>
								<a href="#form-contact" class="form-call-btn">Formulaire de réclamation</a>
							</div>
							<div class="col-4"><img src="assets/images/template/image-form-call.svg" class="img-fluid"></div>
						</div>
					</div>
				</section>
			</div>
			<!--Social-->
			<section id="home-social">
				<!--hom-social.php-->
			</section>
			<!--Social-->
			<!--Footer-->
			<div id="footer"><!--footer.php-->
			<?php include('footer.php'); ?>
		</div>
			<!-- Footer mobile -->
		</div>

		<script
         src="https://code.jquery.com/jquery-3.6.0.min.js"
         integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
         crossorigin="anonymous"
         ></script>
		<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>

		<script>
		$(document).ready(function(){
			jQuery.validator.addMethod("phonenum", function (value, element) {
				return this.optional(element) || /^(00[0-9]{3}|0|\+[0-9]{3})([ \-_/]*)(\d[ \-_/]*){8,9}$/.test(value);
			}, "Le champ téléphone est invalide");
			
			$("form[name='contact']").validate({
				rules: {
					name: "required",
					phone: {
						required: true,
						phonenum: true
					},
					email: {
						required: true,
						email: true
					},
					subject: "required",
					message: "required"
				},
				messages: {
					name: "Le Nom et Prénom est obligatoire",
					phone: {
						required: "Le Téléphone est obligatoire",
						phonenum: "Le téléphone est invalide"
					},
					email: {
						required: "L'Email est obligatoire",
						email: "L'Email est invalide"
					},
					subject: "L'Objet est obligatoire",
					message: "Le Message est obligatoire"
				},
				submitHandler: function(form) {
					form.submit();
// if (grecaptcha.getResponse() == "") {
// 						alert("Veuillez cocher la case 'Je ne suis pas un robot'");
// 					} else {
// 					form.submit();
// 					}
				}
			});
		});
		</script>
		<!-- <script src="https://www.google.com/recaptcha/api.js"></script> -->
		<!-- <script>
			function onSubmit(token) {
				$("#form-contactt").submit();
			}
		</script> -->
	</body>
</html>
