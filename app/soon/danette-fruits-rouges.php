<!DOCTYPE html>
<html lang="fr">

	<head
		id="head">
		<meta charset="UTF-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>	
		<?php include('html-head.php'); ?>

		<!--preload-->
		<link rel="preload" as="style" href="assets/webfont/stylesheet.css">

		<link rel="stylesheet" href="assets/css/style-product-detail.css"/>
		<script async type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
		<title>Crème dessert gourmande aux fruits rouges | Danette Algérie</title>
		<meta name="description" content="Vous cherchez une crème dessert délicieuse ? Vous êtes au bon endroit ! Danette aux fruits rouges est là pour vous faire fondre de plaisir !">
	</head>


	<body
		class="bg-body product-detail-page fruits-rouges">
		<!--NAVBAR-->
		<header id="header"><!-- menu.php -->
	
		<?php include('menu.php'); ?>
	</header>
		<!--NAVBAR-->
		<section id="product-detail">
			<div class="container-fluid">
				<div class="row">
					<div class="fuits-rouges product-detail-left col-md-6 d-flex flex-column justify-content-evenly align-items-center pt-8">
						<div class="all-products-link text-start">
							<a href="produits" class="text-start all-products-retour"><img src="assets/images/template/all-products-retour-icon.png" alt="">
								Voir tous les produits</a>
						</div>
						<img src="assets/images/content/danette-fruits-rouges-single.png" class="img-fluid single-product" alt="Crème dessert Chocolat">
						<ul class="list-group list-group-horizontal">
							<li class="list-group-item bg-transparent border-0">
								<a href="danette-chocolat"><img src="assets/images/content/chocolat-thumbnail.png" class="" alt="caramel"></a>
							</li>
							<li class="list-group-item bg-transparent border-0">
								<a href="danette-caramel"><img src="assets/images/content/caramel-thumbnail.png" alt="caramel"></a>
							</li>
							<li class="list-group-item bg-transparent border-0">
								<a href="danette-noisette"><img src="assets/images/content/noisette-thumbnail.png" alt="caramel"></a>
							</li>
							<li class="list-group-item bg-transparent border-0">
								<a href="danette-chocolat-noir"><img src="assets/images/content/Danette-chocolat-noir-thumbnail.png" alt="Danette Chocolat noire"></a>
							</li>
						</ul>
					</div>
					<div class="product-detail-right col-md-6 pt-10 pe-md-5">
						<span class="small-title">Danette®</span>
						<h2>Crème dessert</h2>
						<span class="tag d-block">Fruits rouges</span>
						<p>Des crèmes dessert à la texture onctueuse et gourmande pour plaire à tous ! Du bon lait,
							                        plein de délicieuses variétés et toujours la petite touche de bonne humeur qui va avec.</p>
						<div class="commander">
							<a href="http://onelink.to/danone-jarry" target="_blank"><img src="assets/images/content/commande.png" alt="commande" class="img-fluid"></a>
						</div>
						<!--------------------------------->
						<div class="list-ingredients">
							<img src="assets/images/template/aroma-fruits_rouges.png" alt="ingrédients" class="bg-1-ingredient">
							<img src="assets/images/template/spoon-fruits_rouges.png" alt="ingrédients" class="bg-2-ingredient">
							<h3>Liste des ingrédients</h3>
							<ul class="ps-0">
								<li>Lait écrémé reconstitué</li>
								<li>Sucre</li>
								<li>Crème Fraiche</li>
								<li>Coulis de fruits rouge (sucre, Eau, purée de fruits rouges)</li>
								<li>Protéine de lait
								</li>
								<li>Additifs alimentaires<br>
									<span>SIN 442 : Humectant<br>
										SIN440(i), SIN440(ii) : Epaississants
										<br>SIN 120 : Colorant<br>
										SIN 415 : Stabilisant<br>
										SIN1442, 1440 : Epaississants<br>SIN 407 Gélifiant</span>
								</li>
								<li>Arôme Cheesecake</li>
							</ul>
						</div>
						<!--------------------------------->
						<h3>Tableau valeurs nutritionnelles</h3>
						<table class="table tableau-valeurs-nutritionnelles mb-5">
							<thead>
								<tr>
									<td>Valeurs nutritionnelles moyennes</td>
									<td>Pour 100g
									</td>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>Energie KJ
									</td>
									<td>481.94
									</td>
								</tr>
								<tr>
									<td>Kcal
									</td>
									<td>115.21
									</td>
								</tr>
								<tr>
									<td>Matières grasses (g)
									</td>
									<td>4.19
									</td>
								</tr>
								<tr>
									<td>Dont acides gras saturés (g)</td>
									<td>2.51
									</td>
								</tr>
								<tr>
									<td>Glucides (g)</td>
									<td>18.42
									</td>
								</tr>
								<tr>
									<td>Dont sucres
									</td>
									<td>14.92
									</td>
								</tr>
								<tr>
									<td>Protéines (g)
									</td>
									<td>0.96
									</td>
								</tr>
								<tr>
									<td>Sel (g)
									</td>
									<td>0.07
									</td>
								</tr>
								<tr class="last">
									<td>Calcium (mg)</td>
									<td>54.86
									</td>
								</tr>
							</tbody>
						</table>
						<!--------------------------------->
						<h3>Allergènes</h3>
						<div class="allergenes">
							<div
								class="row">
								<!--div class="col-sm-4 mb-2">
								                                <div class="card" style="width: 100%">
								                                    <img src="assets/images/content/noix.svg" class="card-img-top" alt="noix">
								                                    <div class="card-body">
								                                        <span><b>Noix</b></span>
								                                    </div>
								                                </div>
								                            </div>
								                            <div class="col-sm-4 mb-2">
								                                <div class="card" style="width: 100%">
								                                    <img src="assets/images/content/gluten.svg" class="card-img-top" alt="gluten">
								                                    <div class="card-body">
								                                        <span><b>Gluten</b></span>
								                                    </div>
								                                </div>
								                            </div-->
								<div class="col-sm-4 mb-2">
									<div class="card" style="width: 100%">
										<img src="assets/images/content/lait.svg" class="card-img-top" alt="lait">
										<div class="card-body">
											<span>
												<b>Lactose</b>
											</span>
										</div>
									</div>
								</div>
							</div>
							<div class="row my-5 text-center">

								<div class="col"><img src="assets/images/content/a-conserver-entre.svg" alt="a-conserver-entre"></div>
								<div class="col"><img src="assets/images/content/produit-en-algerie.svg" alt="produit-en-algerie"></div>
							</div>
							<div class="row text-center">
								<div class="col">
									<a href="tel:034196169" class="btn btn-lg rounded-pill btn-cal">
										<div class="div-1">
											<span class="icon"><img src="assets/images/content/icon-call.svg" alt="icon-call" style="float: left;"></span>
										</div>
										<div class="div-2">
											<span class="small">Service consommateurs</span>
											<span class="big">034 196 169</span>
										</div>
									</a>
								</div>
								<div class="col">
									<a href="contact" class="btn btn-form btn-lg rounded-pill d-flex justify-content-center">Formulaire de réclamation</a>
								</div>
							</div>
						</div>
						<!--------------------------------->
						<h3>FAQ</h3>
						 <div class="faq mb-5">
                        <div
                            class="accordion accordion-flush"
                            id="accordionFlushExample"
                        >
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingOne"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseOne"
                                    > Ce produit contient-il des allergènes ?</button>
                                </h2>
                                <div
                                    id="flush-collapseOne"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingOne"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body">Hormis le lactose, ce produit ne contient pas d’autres allergènes. </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingTwo"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseTwo"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseTwo"
                                    > Est-ce que je peux donner à mon enfant ce type de produits ? Y a-t-il un âge particulier pour le consommer ? </button>
                                </h2>
                                <div
                                    id="flush-collapseTwo"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingTwo"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body">Ce produit est destiné à toute la famille, il est conseillé de le donner aux enfants à partir de 6 ans.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingTwo"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseTwo"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseTwo"
                                    >Est-ce qu’il contient de la fraise/banane ? </button>
                                </h2>
                                <div
                                    id="flush-collapseTwo"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingTwo"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body"><b>Non</b>, c’est un produit aromatisé.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingTwo"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseTwo"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseTwo"
                                    > Est-ce qu’il contient du gluten ? 
</button>
                                </h2>
                                <div
                                    id="flush-collapseTwo"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingTwo"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body"><b>Non</b>, il ne contient pas de gluten.
</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingThree"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseThree"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseThree"
                                    >Est-ce qu’il contient du chocolat ?</button>
                                </h2>
                                <div
                                    id="flush-collapseThree"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body"><b>Non</b>, il ne contient pas de chocolat.</div>
                                </div>
                                
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingThree"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseThree"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseThree"
                                    >Est-ce que le E120 est nuisible pour ma santé ou la santé de mes enfants ?</button>
                                </h2>
                                <div
                                    id="flush-collapseThree"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body">Le E120 est un additif réglementé et autorisé.</div>
                                </div>
                                
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="flush-headingThree"
                                >
                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseThree"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseThree"
                                    >Est-ce que le E120 est Halal ?</button>
                                </h2>
                                <div
                                    id="flush-collapseThree"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree"
                                    data-bs-parent="#accordionFlushExample"
                                >
                                    <div class="accordion-body"><b>Oui</b>, le E120 est certifié halal par un organisme agréé.</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
					</div>
				</div>
			</div>
		</div>
	</body>
</html></section><div
class="page-rest-sections">
<!--receipts-->
<section id="receipts" style="overflow-x: hidden;">
	<div class="container ">
		<div class="row text-center pre-title">
			<ul>
				<span>Danette®</span>
				<span class="tag"><img src="assets/images/template/tag.png" alt=""></span>
				<span>Chocolat</span>
			</ul>
		</div>
		<div class="row align-items-center text-center  py-0 mt-0">
			<h2 class="sub-title">Recettes à la base de Danette
			</h2>
		</div>
		<div class="row second-row align-items-center text-center  py-5 ">
			<div class="col-md-4 col-lg section-image position-relative ">
				<a href="recette-mousse-au-chocolat-danette-chocolat" class="stretched-link ">
					<img src="assets/images/content/receipt-mousse-au-chocolat-danette.png" class="img-fluid " alt="recette "/>
					<img src="assets/images/content/img-gout-choco.png " class="gout-image " alt="Gout " loading="lazy ">
					<div class="receipt-1">Mousse au chocolat à la Danette® au chocolat</div>
					<span class="cta-detail d-block b-hover ">
						<i class="chevron-right "></i>
					</span>
				</a>
			</div>
			<div class="col-md-4 col-lg section-image position-relative ">
				<a href="recette-rochers-danette-chocolat" class="stretched-link ">
					<img src="assets/images/content/receipt-rochers-danette-chocolat.png" class="img-fluid " alt="recette "/>
					<img src="assets/images/content/img-gout-choco.png " class="gout-image " alt="Gout " loading="lazy ">
					<div class="receipt-1">Rochers à la Danette® au chocolat</div>
					<span class="cta-detail d-block b-hover ">
						<i class="chevron-right "></i>
					</span>
				</a>
			</div>
			<div class="col-md-4 col-lg section-image position-relative ">
				<a href="recette-milkshake-danette" class="stretched-link ">
					<img src="assets/images/content/receipt-milkshake-danette.png" class="img-fluid " alt="recette "/>
					<img src="assets/images/content/img-gout-choco.png " class="gout-image " alt="Gout " loading="lazy ">
					<div class="receipt-1">Milkshake à la Danette® au chocolat</div>
					<span class="cta-detail d-block b-hover ">
						<i class="chevron-right "></i>
					</span>
				</a>
			</div>
		</div>
	</div>
</section>
<!--receipts-->
<!--products-->
<section id="home-products">
	<div class="container">
		<div class="row align-items-center text-center  py-5">
			<h2 class="sub-title">Découvrez d’autres produits Danette</h2>
		</div>
	</div>
	<div class="container">
		<div class="row">
			<div
				class="col col-md-4 mb-5">
				<!--item-->
				<div id="caramel" class="col my-3">
					<div class="product-choco position-relative px-3">
						<a href="danette-caramel" class="stretched-link d-flex flex-column">
							<span class="bg-pot-image-choco"></span>
							<div class="box-bg-product-choco"></div>
							<!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
							<img src="assets/images/content/pot-caramel-3d.png" class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy"/>
							<img
							src="assets/images/content/gout-caramel.png" class="gout-image" alt="Gout" loading="lazy"/>
							<!--span class="tag-reputation badgep-5"></span-->
							<!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
							<span class="gout d-block">Caramel</span>
							<span class="cta-detail d-block b-hover">
								<i class="chevron-right"></i>
							</span>
						</a>
					</div>
				</div>
				<!--item-->
			</div>
			<div
				class="col col-md-4 mb-5">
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
			</div>
			<div
				class="col col-md-4 mb-5">
				<!--item-->
				<div id="choco-noir" class="col my-3">
					<div class="product-choco position-relative px-3">
						<a href="danette-chocolat-noir" class="stretched-link d-flex flex-column">
							<span class="bg-pot-image-choco"></span>
							<div class="box-bg-product-choco"></div>
							<!--img src="assets/images/content/pot-caramel.png" class="pot-image d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy" /-->
							<img src="assets/images/content/pot-chocolat-noir.png" class="pot-image w-75 mx-auto d-block mx-lg-auto img-fluid m-l-5" alt="Danette" loading="lazy"/>
							<img
							src="assets/images/content/img-gout-choco-noir.png" class="gout-image" alt="Gout" loading="lazy"/>
							<!--span class="tag-reputation badgep-5"></span-->
							<!-- <span class="tag py-2 px-2 d-block">Crème dessert</span> -->
							<span class="gout d-block">Chocolat noir</span>
							<span class="cta-detail d-block b-hover">
								<i class="chevron-right"></i>
							</span>
						</a>
					</div>
				</div>
				<!--item-->
			</div>
		</div>
	</div>
</section>
<!--products-->
<!--Social-->
<section id="home-social"><!-- home-social include home-social.php --></section>
<!--Social-->
<!--Footer-->
<div id="footer"><!-- footer include footer.php -->
<?php include('footer.php'); ?>
</div>
<!-- Footer mobile --></div></body></html>
