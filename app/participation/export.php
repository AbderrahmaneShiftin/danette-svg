<?php
if (isset($_POST['export'])) {

	include_once('../config.php');

	$csv_filename = 'participations_' . date('Y-m-d') . '.csv';

	$ret = "SELECT * FROM records ORDER BY inscription_date";
	$queryt = $dbh->prepare($ret);
	$queryt->execute();
	$results = $queryt->fetchAll(PDO::FETCH_ASSOC);

	$csv_export = '';

	$csv_export .= '"ID" ; "Nom" ; "Téléphone" ; "Adresse" ; "Wilaya" ; "Profil" ; "Options" ; "Challenge" ; "RS" ; "Image" ; "Video" ; "Inscription"';
	$csv_export .= '
	';

	foreach ($results as $result) {
		$csv_export .= '"' . $result['id'] . '";"' . $result['nom'] . '";"' . $result['tel'] . '";"' . $result['adresse'] . '";"' . $result['wilaya'] . '";"' . $result['profil'] . '";"' . $result['options'] . '";"' . $result['challenge'] . '";"' . $result['rs'] . '";"' . $result['img'] . '";"' . $result['video'] . '";"' . $result['inscription_date'] . '";';
		$csv_export .= '
		';
	}

	header('Content-Encoding: UTF-8');
	header('Content-type: text/x-csv; charset=UTF-8');
	header("Content-Disposition: attachment; filename=" . $csv_filename . "");
	echo "\xEF\xBB\xBF";

	echo ($csv_export);
}
?>