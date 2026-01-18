<h6>Liste des séries</h6>
<section class="liste">
<?php
foreach($tvshow as $show){
    echo '<article onclick="window.location=\''.site_url("tvshow/detail/{$show->id}").'\';">';
    echo "<header class='texte-court'>";
    echo "<h3>$show->name</h3>";
    echo "</header>";
    echo '<img src="data:image/jpeg;base64,'.base64_encode($show->jpeg).'" />';
    echo "<footer class='texte-court'>{$show->nbr} saisons</footer>";
    if ($show->average_rating)
        echo afficher_note($show->average_rating,true);
    else 
        echo afficher_note(0,true);
    echo "</article>";
}
?>
</section>

<?php if ($total_pages > 1): ?>
<nav>
  <ul>
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
      <li>
        <?php if ($i == $current_page): ?>
          <?= $i ?>
        <?php else: ?>
          <a href="<?= site_url('tvshow/index') ?>?q=<?= urlencode($query) ?>&type=<?= urlencode($type) ?>&page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>