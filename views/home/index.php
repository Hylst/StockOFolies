<?php $title = "Accueil - Stock'O Folie"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<div class="home-container">
    <h2>Bienvenue sur Stock'O Folie</h2>

    <p>Application de gestion de stock simple et efficace.</p>

    <div class="home-cards">
        <div class="card">
            <h3>Produits</h3>
            <p>Gérez vos produits : ajoutez, consultez et suivez vos stocks.</p>
            <a href="index.php?ctrl=products&action=list" class="btn">Voir les produits</a>
        </div>

        <div class="card">
            <h3>Catégories</h3>
            <p>Organisez vos produits par catégories et sous-catégories.</p>
            <a href="index.php?ctrl=categories&action=list" class="btn">Voir les catégories</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>