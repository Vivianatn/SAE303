<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DailyBase - Le tourisme en train</title>
    <link rel="stylesheet" href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? '../css/style.css' : 'css/style.css'; ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="branding">
            <a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? '../index.php' : 'index.php'; ?>">
                <!-- ✅ Le bon chemin relatif -->
                <img src="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? '../images/Logo-too.png' : 'images/Logo-too.png'; ?>" alt="DailyBase Logo">
            </a>
        </div>

        <button class="theme-toggle" aria-label="Basculer le thème" aria-pressed="false">
            <span class="theme-icon" aria-hidden="true">🌙</span>
        </button>

        <button class="menu-toggle" aria-controls="main-nav" aria-expanded="false">
            <span class="burger-icon"></span>
        </button>


        <nav id="main-nav">
            <ul>
                <li><a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? 'destinations.php' : 'view/destinations.php'; ?>">Destinations</a></li>
                <li><a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? 'event.php' : 'view/event.php'; ?>">Événements</a></li>
                <li><a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? 'comparateur.php' : 'view/comparateur.php'; ?>">Comparateur CO₂ / Prix</a></li>
                <li><a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? 'data.php' : 'view/data.php'; ?>">Explorer les données</a></li>
                <li><a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? 'contact.php' : 'view/contact.php'; ?>">Contact</a></li>
            </ul>
        </nav>
    </header>
