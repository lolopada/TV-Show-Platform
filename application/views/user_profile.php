<div class="user-profile conteneur">
    <div class="lien-retour">
        <a href="<?=site_url('tvshow/index')?>" class="bouton contraste">
            <i class="fas fa-arrow-left"></i> Retour à l'accueil
        </a>
    </div>

    <div class="profile-header carte">
        <div class="profile-avatar">
            <i class="fas fa-user-circle"></i>
        </div>
        <div class="profile-info">
            <h2><?=$user['firstname']?> <?=$user['name']?></h2>
            <p><i class="fas fa-envelope"></i> <?=$user['email']?></p>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-value"><?=$total_reviews?></span>
                    <span class="stat-label">Critiques</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value"><?=$average_rating?></span>
                    <span class="stat-label">Note moyenne</span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-reviews carte">
        <h3><i class="fas fa-comment"></i> Mes critiques</h3>
        
        <?php if (empty($reviews)): ?>
            <p>Vous n'avez pas encore publié de critique.</p>
        <?php else: ?>
            <div class="conteneur-critiques">
                <?php foreach ($reviews as $review): ?>
                    <div class="carte-critique">
                        <div class="critique-entete">
                            <h4>
                                <a href="<?=site_url('tvshow/detail/'.$review->tvshowId)?>">
                                    <?=$review->tvshow_name?>
                                </a>
                            </h4>
                            <div class="critique-note">
                                <?=afficher_note($review->note, false)?>
                            </div>
                        </div>
                        <div class="critique-contenu">
                            <p><?=$review->texte?></p>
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
                            <p class="critique-date"><small>Publiée le <?=date('d/m/Y à H:i', strtotime($review->dateCreation))?></small></p>
                            <div class="critique-actions">
                                <a href="<?=site_url('review/add_review/'.$review->tvshowId.($review->seasonNum ? '/'.$review->seasonNum : ''))?>" class="bouton contour">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>