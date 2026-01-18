<div class="tvshow-details conteneur">
    <div class="lien-retour">
        <a href="<?=site_url('tvshow/index')?>" class="bouton contraste"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
    </div>

    <div class="serie-entete carte">
        <div class="serie-affiche">
            <img src="data:image/jpeg;base64,<?=base64_encode($tvshow->jpeg)?>" alt="<?=$tvshow->name?>" />
        </div>
        
        <div class="serie-info">
            <h2 class="titre-serie"><?=$tvshow->name?></h2>
            <div class="badge-genre">
                <p class="genres">
                    <i class="fas fa-tag"></i> <?=$tvshow->genrestring?>
                </p>
            </div>

            <p class="nombre-saisons">
                <?php if ($tvshow->nbsaison > 1):?>
                    <i class="fas fa-film"></i> <span class="badge badge-saisons"><?=$tvshow->nbsaison?> saisons</span>
                <?php else:?>
                    <i class="fas fa-film"></i> <span class="badge badge-saisons"><?=$tvshow->nbsaison?> saison</span>
                <?php endif;?>
            </p>
            <div class="espace"> </div>
                <?php 
                if ($tvshow->average_rating) {
                    echo afficher_note($tvshow->average_rating, true, 'left');
                } else {
                    echo afficher_note(0, true, 'left');
                }
                ?>
            
            <div class="espace"> </div>
            <p class="page-accueil">
                <i class="fas fa-globe"></i> <a href="<?=$tvshow->homepage?>" target="_blank" class="bouton contour">Site officiel</a>
            </p>
        </div>
    </div>

    <div class="serie-synopsis carte">
        <h3><i class="fas fa-book"></i> Synopsis</h3>
        <p><?=$tvshow->overview?></p>
    </div>
    
    <div class="liste-saisons carte">
        <h3><i class="fas fa-calendar-alt"></i> Saisons</h3>
        
        <div class="conteneur-saisons">
            <?php foreach ($tvshow->seasons as $season):?>
                <div class="carte-saison">
                    <div class="saison-affiche">
                        <?php if (isset($season->posterId) && $season->posterId):?>
                            <img src="data:image/jpeg;base64,<?=base64_encode($season->poster_jpeg)?>" alt="<?=$season->name?>" />
                        <?php else:?>
                            <div class="pas-affiche">Pas d'image</div>
                        <?php endif;?>
                    </div>
                    <div class="saison-info">
                        <h4><?=$season->name?></h4>
                        <?php if ($season->episode_count > 1):?>
                            <p><i class="fas fa-film"></i> <?=$season->episode_count?> épisodes</p>
                        <?php else:?>
                            <p><i class="fas fa-film"></i> <?=$season->episode_count?> épisode</p>
                        <?php endif;?>
                        
                        <div class="saison-bascule">
                            <a href="<?=site_url('tvshow/season/'.$season->id)?>" class="bouton contour">
                                <i class="fas fa-eye"></i> Montrer
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach;?>
        </div>
    </div>

    <div class="liste-critiques carte">
        <h3><i class="fas fa-comment"></i> Critiques</h3>
        
        <div class="critique-action">
            <a href="<?= site_url('review/add_review/'.$tvshow->id) ?>" class="bouton contraste">
                <i class="fas fa-plus"></i> Ajouter une critique
            </a>
        </div>

        <?php if (empty($reviews)): ?>
            <p>Aucune critique disponible pour cette série.</p>
        <?php else: ?>
            <div class="conteneur-critiques">
                <?php foreach ($reviews as $review): ?>
                    <div class="carte-critique">
                        <div class="critique-entete">
                            <h4><?= $review->name ?> <?= $review->firstname ?></h4>
                            <div class="critique-note">
                                <?= afficher_note($review->note, false) ?>
                            </div>
                        </div>
                        <div class="critique-contenu">
                            <p><?= $review->texte ?></p>
                            <?php
                                if ($review->seasonNum) {
                                    if ($review->seasonNum == 2147483647) {
                                        echo '<p class="critique-saison"><em>Critique de la saison "Épisodes spéciaux"</em></p>';
                                    } else {
                                        echo '<p class="critique-saison"><em>Critique de la saison ' . $review->seasonNum . '</em></p>';
                                    }
                                } else {
                                    echo '<p class="critique-saison"><em>Critique générale</em></p>';
                                }
                            ?>
                            <p class="critique-date"><small>Publiée le <?= date('d/m/Y à H:i', strtotime($review->dateCreation)) ?></small></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>