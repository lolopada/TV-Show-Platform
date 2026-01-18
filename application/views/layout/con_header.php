<!doctype html>
<html lang="fr">
	<head>
		<meta charset="UTF-8" />
		<title>plateforme serie tv</title>
		<link rel="icon" href="<?= base_url('assets/la-tele.png') ?>">
		
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css"/>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

		<?=link_tag('assets/style.css')?>

	</head>
	<body>
		<main class='container'>
			<nav>
				<ul class="menu-principal">
					<li><a href="<?=site_url('tvshow/index')?>" class="bouton contour"><i class="fa-duotone fa-solid fa-house"></i> Accueil</a></li>
					<li><a href="<?=site_url('user/index')?>" class="bouton contour"><i class="fas fa-user-circle"></i> Mon profil</a></li>
					<li><a href="<?=site_url('user/logout')?>" class="bouton contour"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
				</ul>
				<ul>
					<li>
						<form method="GET" action="<?= site_url('tvshow/index') ?>" role="search">
                			<select name="type" aria-label="Type">
                    			<option value="">-- Tous les genres --</option>
                        		<?php foreach($genres as $genre): ?>
                    			<option value="<?= $genre->name ?>" <?= ($this->input->get('type') == $genre->name) ? 'selected' : '' ?>>
                        		<?= $genre->name ?>
                    			</option>
                        		<?php endforeach; ?>
                			</select>
                			<select name="min_note" aria-label="Note minimale">
                    			<option value="">-- Toutes notes --</option>
                        		<?php for ($i = 1; $i <= 5; $i++): ?>
                   				<option value="<?= $i ?>" <?= $this->input->get('min_note') == $i ? 'selected' : '' ?>><?= $i ?> étoile<?= $i > 1 ? 's' : '' ?> et plus</option>
                        		<?php endfor; ?>
                			</select>
                			<input name="q" type="search" placeholder="Rechercher" value="<?= $this->input->get('q')?>" />
                			<input type="submit" value="Rechercher" />
            			</form>
					</li>
				</ul>
			</nav>