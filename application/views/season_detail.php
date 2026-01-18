<div class="season-details conteneur">
    <div class="lien-retour">
        <a href="<?=site_url('tvshow/detail/'.$season->tvShowId)?>" class="bouton contraste">
            <i class="fas fa-arrow-left"></i> Retour à la série "<?=$season->tvshow_name?>"
        </a>
    </div>

    <div class="serie-entete carte">
        <div class="serie-affiche">
            <img src="data:image/jpeg;base64,<?=base64_encode($season->poster_jpeg)?>" alt="<?=$season->season_name?>" />
        </div>
        
        <div class="serie-info">
            <h2 class="titre-serie"><?=$season->season_name?></h2>
            <p class="nombre-saisons">
                <?php if ($season->episode_count > 1):?>
                    <i class="fas fa-film"></i> <span class="badge badge-saisons"><?=$season->episode_count?> épisodes</span>
                <?php else:?>
                    <i class="fas fa-film"></i> <span class="badge badge-saisons"><?=$season->episode_count?> épisode</span>
                <?php endif;?>
                <?php 
                if ($season->average_rating) {
                    echo afficher_note($season->average_rating, true, 'left');
                } else {
                    echo afficher_note(0, true, 'left');
                }
                ?>
            </p>
        </div>
    </div>

    <div class="liste-episodes carte">
        <h3><i class="fas fa-play-circle"></i> Épisodes</h3>
        <?php if (empty($season->episodes)):?>
            <p>Aucun épisode disponible pour cette saison.</p>
        <?php else:?>
            <div class="conteneur-tableau">
                <table>
                    <thead class="dark-table">
                        <tr>
                            <th class="dark-table">#</th>
                            <th class="dark-table">Titre</th>
                            <th class="dark-table">Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($season->episodes as $episode):?>
                            <tr>
                                <td class="dark-table"><?=$episode->episodeNumber?></td>
                                <td class="dark-table"><strong><?=$episode->name?></strong></td>
                                <td class="dark-table"><?=$episode->overview ? $episode->overview : 'Pas de description disponible'?></td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        <?php endif;?>
    </div>

    <div class="liste-critiques carte">
        <h3><i class="fas fa-comment"></i> Critiques de la saison</h3>
        
        <div class="critique-action">
            <a href="<?= site_url('review/add_review/'.$season->tvShowId.'/'.$season->seasonNumber) ?>" class="bouton contraste">
                <i class="fas fa-plus"></i> Ajouter une critique
            </a>
        </div>

        <?php if (empty($reviews)): ?>
            <p>Aucune critique disponible pour cette saison.</p>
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
                            <p class="critique-date"><small>Publiée le <?= date('d/m/Y à H:i', strtotime($review->dateCreation)) ?></small></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>