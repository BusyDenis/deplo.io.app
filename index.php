<?php
// index.php

// Optional: Title dynamisch setzen
$title = "Willkommen auf meiner Webseite";

// Optional: Footer-Jahr automatisch aktualisieren
$year = date("Y");
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f9f9f9;
            color: #333;
        }
        header {
            background: #222;
            color: white;
            padding: 20px;
            text-align: center;
        }
        nav {
            background: #444;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        main {
            padding: 20px;
        }
        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 15px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>
    <header>
        <h1><?= $title ?></h1>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">Über mich</a>
        <a href="contact.php">Kontakt</a>
    </nav>

    <main>
        <h2>Hallo 👋</h2>
        <p>Dies ist deine neue PHP-Webseite. Hier kannst du Inhalte einfügen und eigene Seiten erstellen.</p>
        <p>Bearbeite einfach die <code>index.php</code> Datei und füge eigene Texte, Bilder oder dynamische Inhalte hinzu.</p>
    </main>

    <footer>
        &copy; <?= $year ?> - Meine Webseite
    </footer>
</body>
</html>
