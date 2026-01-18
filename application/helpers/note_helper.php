<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function afficher_note($note, $montrer_texte = false, $alignment = 'center', $style = '') {
    $html = "<div class='affichage-note' style='text-align: {$alignment}; {$style}'>";
    $html .= "<div class='conteneur-etoiles'>";
    
    for ($i = 1; $i <= 5; $i++) {
        $pourcentage = 0;
        
        if ($i <= floor($note)) {
            $pourcentage = 100;
        } else if ($i == floor($note) + 1) {
            $decimal = $note - floor($note);
            $pourcentage = $decimal * 100;
        }
        
        $html .= "<div class='enveloppe-etoile'>";
        $html .= "<div class='etoile-arriere'><i class='far fa-star'></i></div>";
        $html .= "<div class='etoile-avant' style='width: {$pourcentage}%'><i class='fas fa-star'></i></div>";
        $html .= "</div>";
    }
    $html .= "</div>";
    
    if ($montrer_texte) {
        $html .= "<br> <span class='note-texte'>" . number_format($note, 1) . "/5</span>";
    }
    
    $html .= "</div>";
    
    return $html;
}