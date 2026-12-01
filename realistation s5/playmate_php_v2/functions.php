<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function loadJsonData(string $filePath): array
{
    if (!file_exists($filePath)) {
        return [];
    }

    $jsonContent = file_get_contents($filePath);
    if ($jsonContent === false) {
        return [];
    }

    $data = json_decode($jsonContent, true);
    return is_array($data) ? $data : [];
}

function renderCategories(array $categories): void
{
    foreach ($categories as $cat) {
        echo '<h3><a href="#">' . e($cat) . '</a></h3>' . "\n";
    }
}

function renderActivites(array $activites): void
{
    foreach ($activites as $act) {
        if (!empty($act['a_la_une'])) {
            echo '<div class="im3">' . "\n";
            echo '    <img src="' . e($act['image']) . '" alt="#">' . "\n";
            echo '    <main class="txt-end">' . "\n";
            echo '        <h2>' . e($act['titre']) . '</h2>' . "\n";
            echo '        <h4>' . e($act['lieu']) . '</h4>' . "\n";
            echo '        <h4>' . e($act['heure']) . '</h4>' . "\n";
            echo '        <h5>' . e($act['participants']) . '</h5>' . "\n";
            echo '    </main>' . "\n";
            echo '</div>' . "\n";
            echo '<img src="' . e($act['users_img']) . '" alt="#" class="users">' . "\n";
            echo '<h4 class="qut">' . e($act['plus']) . '</h4>' . "\n";
            echo '<a href="#" class="last-link">Rejondre l\'activité</a>' . "\n";
        } else {
            echo '<div>' . "\n";
            echo '    <img src="' . e($act['image']) . '" alt="#" class="' . e($act['img_class']) . '">' . "\n";
            echo '    <div class="' . e($act['txt_class']) . '">' . "\n";
            echo '        <h2>' . e($act['titre']) . '</h2>' . "\n";
            echo '        <h4>' . e($act['lieu']) . '</h4>' . "\n";
            echo '        <h4>' . e($act['heure']) . '</h4>' . "\n";
            echo '        <h5>' . e($act['participants']) . '</h5>' . "\n";
            echo '        <img src="' . e($act['users_img']) . '" alt="#" class="' . e($act['us_class']) . '">' . "\n";
            echo '        <h4 class="' . e($act['qut_class']) . '">' . e($act['plus']) . '</h4>' . "\n";
            echo '        <a href="#" class="' . e($act['link_class']) . '">Rejondre l\'activité</a>' . "\n";
            echo '    </div>' . "\n";
            echo '</div>' . "\n";
        }
    }
}

function renderVilles(array $villes): void
{
    foreach ($villes as $ville) {
        echo '<option>' . e($ville) . '</option>' . "\n";
    }
}
?>
