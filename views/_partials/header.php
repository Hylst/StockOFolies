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
            <a href="index.php?ctrl=movements&action=list">Mouvements</a>

            <?php if (isset($_SESSION['user'])): ?>
                <span class="user-info">
                    <?= htmlspecialchars($_SESSION['user']['usr_firstname'] . ' ' . $_SESSION['user']['usr_lastname']) ?>
                </span>
                <a href="index.php?ctrl=users&action=logout" class="btn-logout">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?ctrl=users&action=login" class="btn-login">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>