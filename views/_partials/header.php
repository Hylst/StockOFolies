<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $title ?? "Stock'O Folie" ?>
    </title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <header>
        <h1>Stock'O Folie</h1>
        <nav>
            <a href="index.php?ctrl=home&action=index">Accueil</a>
            <a href="index.php?ctrl=products&action=list">Produits</a>
            <a href="index.php?ctrl=categories&action=list">Catégories</a>
        </nav>
    </header>

    <main>