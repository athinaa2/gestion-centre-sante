<?php

// Routes de test : fichier local, ignoré par Git.
if (app()->environment('local') && file_exists(__DIR__.'/dev-preview.php')) {
    require __DIR__.'/dev-preview.php';

}

require __DIR__.'/comptes_rendus.php';
require __DIR__.'/tableau_de_bord.php';

