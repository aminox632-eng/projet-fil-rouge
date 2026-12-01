<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

$activites = loadJsonData(__DIR__ . '/activites.json');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>playmate</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <img src="image/im1.png" alt="#">
        <span style="color: #1A2B4C;">PlayMate</span>
        <div>
            <h5><a href="#">Activités</a></h5>
            <h5><a href="#">Créer une activité</a></h5>
            <h5><a href="#">Messagerie</a></h5>
            <img src="image/profile.png" alt="#" class="profile">
        </div>
    </nav>
    <input type="text" placeholder="   ⌕ search">
    <div class="catégorie">
        <?php renderCategories($categories); ?>
    </div>
    <img src="image/im2.jpg" alt="#" class="im2">
    <div class="txt">
        <h1>Rencontrez du monde et bougez à casablanca !</h1>
    </div>
    <div class="end">
        <h2>Activités à venir à casablanca</h2>
        <h6 style="color: gray;">Activités à la une</h6>
        <h2>Match the Football</h2>
    </div>

    <?php renderActivites($activites); ?>

    <div class="pages">
        <h5>1 </h5><p>...</p>
        <a href="#" style="color: orange;">Next</a>
    </div>
    <a href="#" class="act">Crée un Activité</a>
    <div class="vl">
        <h4 style="color: orange;">choisir la ville :</h4>
        <select name="choiser la ville" class="ville">
            <?php renderVilles($villes); ?>
        </select>
    </div>
    <h4 class="ax"><a href="#">done</a></h4>
    <img src="image/footer.jpg" alt="#" class="footer">
</body>
</html>
