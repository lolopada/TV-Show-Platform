<div class="conteneur">
    <div class="lien-retour">
        <a href="<?=site_url('tvshow/detail/'.$tvshow_id)?>" class="bouton contraste"><i class="fas fa-arrow-left"></i> Retour à la série "<?php echo $tvhshow_name ?>"</a>
    </div>

    <div class="carte">
        <h2><i class="fas fa-comment"></i> Ajouter une critique</h2>
        
        <form id="review-form" action="<?=site_url('review/submit_review/'.$tvshow_id)?>" method="post">
            <input type="hidden" name="tvshow_id" value="<?= $tvshow_id ?>">
            
            <div class="groupe-formulaire">
                <label for="season_num">Que voulez-vous critiquer ?</label>
                <select id="season_num" name="season_num" class="select-saison">
                    <option value="0" <?= (!isset($selected_season)) ? 'selected' : '' ?>>La série en général</option>
                    
                        <?php foreach($seasons as $season): ?>
                            <?php
                                $seasonNumber = $season->seasonNumber;
                                $isSpecial = ($season->seasonNumber==2147483647) ? true : false;
                                
                                if ($isSpecial) {
                                    $value = "2147483647";
                                    $label = "Saison spéciale";
                                } else {
                                    $value = $season->seasonNumber;
                                    $label = "Saison " . $season->seasonNumber;
                                }
                            ?>
                            <option value="<?=$value?>" <?= (isset($selected_season) && $selected_season == $value) ? 'selected' : '' ?>><?=$label?></option>
                        <?php endforeach; ?>
                
                </select>
            </div>
            
            <div class="groupe-formulaire">
                <label>Note</label>
                <div class="selection-etoiles">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="option-etoile">
                            <input type="radio" id="etoile<?=$i?>" name="note" value="<?=$i?>" <?=$i==4?'checked':''?>>
                            <label for="etoile<?=$i?>"><i class="fas fa-star"></i></label>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="groupe-formulaire">
                <label for="texte">Votre critique</label>
                <textarea id="texte" name="texte" rows="6"></textarea>
            </div>
            
            <div class="groupe-formulaire">
                <button type="submit" class="bouton contraste"><i class="fas fa-paper-plane"></i> Envoyer ma critique</button>
            </div>
        </form>
    </div>
</div>


<script>
    //recuperation des elements du dom
    const etoiles = document.querySelectorAll('.option-etoile label i');
    const radioInputs = document.querySelectorAll('input[name="note"]');
  
    // ETOILE 
    
    //maj affichage etoile
    function updateEtoiles(v) {
        etoiles.forEach((etoile, index) => {
            if (index < v) {
                etoile.style.color = '#f39c12';
            } else {
                etoile.style.color = '#ccc';
            }
        });
    }
    
    //init par defaut a 4 (voir html)
    updateEtoiles(4);
    
    radioInputs.forEach(input => {
        input.addEventListener('change', function() {
            updateEtoiles(this.value);
        });
    });
</script>