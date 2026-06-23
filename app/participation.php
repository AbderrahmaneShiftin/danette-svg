<?php
if (isset($_POST['phone'])) {

	include_once('config.php');

	$error = 0;
	$msg_e = '';

	$dossier = 'uploads/';
	$fichier = basename($_FILES['file']['name']);
	$fichier = str_replace(' ', '_', $fichier);
	$taille_maxi = 52428800;
	$taille = filesize($_FILES['file']['tmp_name']);
	$extensions = array('.jpg', '.jpeg', '.gif', '.png', '.gif', '.mp4', '.mov', '.MOV', '.avi', '.hevc', '.mpeg', '.mkv', '.m4v', '.3gpp', '.webm', '.m4v', '.wmv');
	$extension = strrchr($_FILES['file']['name'], '.');

	$name = stripslashes(trim($_POST['name']));
	$adresse = stripslashes(trim($_POST['adresse']));
	$phone = stripslashes(trim($_POST['phone']));
	$phone = str_replace('+213', '0', $phone);
	$phone = str_replace([' ', '-', '_'], '', $phone);
	$profil = stripslashes(trim($_POST['profil']));
	$options = stripslashes(trim($_POST['options']));
	$rs = stripslashes(trim($_POST['rs']));
	$wilaya = stripslashes(trim($_POST['wilaya']));
	$challenge = stripslashes(trim($_POST['challenge']));

	// Ma clé privée
	$secret = "6LfDgisfAAAAAIYDbXyJ8kaIWcsflaZhVAAIHc2i";
	// Paramètre renvoyé par le recaptcha
	$response = $_POST['g-recaptcha-response'];
	// On récupère l'IP de l'utilisateur
	$remoteip = $_SERVER['REMOTE_ADDR'];

	$api_url = "https://www.google.com/recaptcha/api/siteverify?secret="
		. $secret
		. "&response=" . $response
		. "&remoteip=" . $remoteip;

	$decode = json_decode(file_get_contents($api_url), true);


	if (!isset($name)) {
		$msg_e .= 'Le champ NOM & PRENOM doit être rempli \n';
		$error = 1;
	}
	if (!isset($phone)) {
		$msg_e .= 'Le champ TELEPHONE doit être rempli \n';
		$error = 1;
	}

	if (!isset($_FILES['file']['name'])) {
		$msg_e .= 'Vous devez uploader une impage/vidéo \n';
		$error = 1;
	}
	if (!in_array($extension, $extensions)) //Si l'extension n'est pas dans le tableau
	{
		$msg_e .= 'Vous devez uploader un fichier de type image/vidéo \n';
		$error = 1;
	}
	if ($taille > $taille_maxi) {
		$msg_e .= 'La taille du fichier ne doit pas dépasser les 50Mo \n';
		$error = 1;
	}

	if ($decode['success'] == false) {
		$msg_e .= 'Veuillez cocher la case "Je ne suis pas un robot" \n';
		$error = 1;
	}

	if ($error == 1) {
		echo '<script language="Javascript">
			 <!--
			 alert("' . $msg_e . '");
			 document.location.replace("/");
			 // -->
			 </script>';
	} else {
		if ($decode['success'] == true) {

			//$id = uniqid();
			$namef = str_replace(' ', '_', $name);
			$fichier = $namef . '-' . $phone . '-' . $fichier;
			if (move_uploaded_file($_FILES['file']['tmp_name'], $dossier . $fichier)) {
				//$file_name = realpath($dossier.$fichier);
				$file_name = $dossier . $fichier;
			}
			$file_name = "https://" . $_SERVER['SERVER_NAME'] . "/" . $file_name;

			$extension = strrchr($file_name, '.');
			$image = array('.jpg', '.jpeg', '.gif', '.png', '.gif');
			$video = array('.mp4', '.mov', '.MOV', '.avi', '.hevc', '.mpeg', '.mkv', '.m4v', '.3gpp', '.webm', '.m4v', '.wmv');

			$file_name_image = NULL;
			$file_name_video = NULL;

			if (in_array($extension, $image)) {
				$file_name_image = $file_name;
			}
			if (in_array($extension, $video)) {
				$file_name_video = $file_name;
			}

			$inscription_date = date("Y-m-d H:i:s");

			$ret = "SELECT * FROM records WHERE (tel=:tel) AND (challenge=:challenge)";
			$queryt = $dbh->prepare($ret);
			$queryt->bindParam(':tel', $phone, PDO::PARAM_STR);
			$queryt->execute();
			$results = $queryt->fetchAll(PDO::FETCH_OBJ);
			if ($queryt->rowCount() == 0) {
				// Query for Insertion
				$sql = "INSERT INTO records (nom, tel, adresse, wilaya, profil, options, rs, challenge, img, video, inscription_date) VALUES (:nom, :tel, :adresse, :wilaya, :profil, :options, :rs, :challenge, :img, :video, :inscription_date)";

				$query = $dbh->prepare($sql);
				// Binding Post Values
				$query->bindParam(':nom', $name, PDO::PARAM_STR);
				$query->bindParam(':tel', $phone, PDO::PARAM_STR);
				$query->bindParam(':adresse', $adresse, PDO::PARAM_STR);
				$query->bindParam(':wilaya', $wilaya, PDO::PARAM_STR);
				$query->bindParam(':profil', $profil, PDO::PARAM_STR);
				$query->bindParam(':options', $options, PDO::PARAM_STR);
				$query->bindParam(':rs', $rs, PDO::PARAM_STR);
				$query->bindParam(':challenge', $challenge, PDO::PARAM_STR);
				$query->bindParam(':img', $file_name_image, PDO::PARAM_STR);
				$query->bindParam(':video', $file_name_video, PDO::PARAM_STR);
				$query->bindParam(':inscription_date', $inscription_date, PDO::PARAM_STR);

				$query->execute();
				$lastInsertId = $dbh->lastInsertId();

				if ($lastInsertId) {

					$tit = "Merci pour votre participation";
					$para = "Votre inscription est bien enregistée.";
					$img = "succes.svg";

				} else {
					$tit = "Une erreur s'est produite";
					$para = "Veuillez corriger les erreurs et réessayer.";
					$img = "error.svg";
				}
			} else {
				$tit = "Vous avez déjà participé";
				$para = "Vous ne pouvez participer qu'une seule fois.";
				$img = "warning.svg";
			}
		} else {
			$tit = "Une erreur s'est produite";
			$para = "Validation recaptcha impossible";
			$img = "error.svg";
		}
	}
	?>

	<!DOCTYPE html>
	<html lang="fr">

	<head id="head">
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<?php include('html-head.php'); ?>
		<!--preload-->
		<link rel="preload" as="style" href="assets/webfont/stylesheet.css">
		<link rel="stylesheet" href="assets/css/style-contact-page.css" />
		<script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
		<title>
			<?= $tit ?>
		</title>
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
					<h1 class="title">
						<?= $tit ?>
					</h1>
				</div>
			</div>
		</section>
		<div class="page-rest-sections">
			<section class="contact-infos">
				<div class="container">
					<div class="row py-5">
						<div class="col">
							<div class="text-center"
								style="height: 50vh; display: flex; flex-direction: column; align-items: center; justify-content : center;">
								<img class="ico" src="assets/images/content/<?= $img ?>" alt=""
									style="height: 100px; margin-top:-40px">
								<p style="font-size: 2em; font-weight: 600; margin: 1rem auto;  ">
									<?= $para ?>
								</p>
								<a href="/" style="color: #fff !important;"
									class="white btn btn-danette-red rounded-pill btn-lg px-5 py-3 me-md-2"> Retour</a>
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
	<?php
}
?>