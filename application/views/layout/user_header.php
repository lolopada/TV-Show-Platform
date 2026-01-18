<!doctype html>
<html lang="fr">
	<head>
		<title>authentification</title>
		<link rel="icon" href="<?= base_url('assets/la-tele.png') ?>">

		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css"/>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

		<?=link_tag('assets/style.css')?>
	</head>
	<body style="min-height:100vh">
		<main class='container'>
			<nav>
				<ul>
					<li><a href="<?=site_url('tvshow/index')?>" class="bouton contour"><i class="fa-duotone fa-solid fa-house"></i> Accueil</a></li>
				</ul>
			</nav>