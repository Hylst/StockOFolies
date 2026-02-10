<?php $title = "Liste Mouvements - Stock'O Folie"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<h2>Liste des mouvements de stock</h2>

<div class="actions">
    <a href="index.php?ctrl=movements&action=create" class="btn">Nouveau mouvement</a>
</div>

<form method="GET" action="index.php" class="filter-form">
    <input type="hidden" name="ctrl" value="movements">
    <input type="hidden" name="action" value="list">

    <div class="filter-group">
        <label for="date_debut">Date début</label>
        <input type="date" id="date_debut" name="date_debut" value="<?= $_GET['date_debut'] ?? '' ?>">
    </div>

    <div class="filter-group">
        <label for="date_fin">Date fin</label>
        <input type="date" id="date_fin" name="date_fin" value="<?= $_GET['date_fin'] ?? '' ?>">
    </div>

    <div class="filter-group">
        <label for="prd_id">Produit</label>
        <select id="prd_id" name="prd_id">
            <option value="">Tous les produits</option>
            <?php foreach ($products as $product): ?>
                <option value="<?= $product['prd_id'] ?>" <?= (isset($_GET['prd_id']) && $_GET['prd_id'] == $product['prd_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($product['prd_designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="filter-actions">
        <button type="submit" class="btn">Filtrer</button>
        <a href="index.php?ctrl=movements&action=list" class="btn btn-secondary">Réinitialiser</a>
    </div>
</form>

<?php if (count($movements) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Produit</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Utilisateur</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movements as $mvt): ?>
                <tr>
                    <td>
                        <?= date('d/m/Y H:i', strtotime($mvt['mvt_datetime'])) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($mvt['prd_designation']) ?>
                    </td>
                    <td>
                        <span class="badge <?= $mvt['mvt_type'] == 'entree' ? 'badge-success' : 'badge-danger' ?>">
                            <?= $mvt['mvt_type'] == 'entree' ? 'Entrée' : 'Sortie' ?>
                        </span>
                    </td>
                    <td>
                        <?= $mvt['mvt_quantity'] ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($mvt['usr_firstname'] . ' ' . $mvt['usr_lastname']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="info">Aucun mouvement enregistré.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>