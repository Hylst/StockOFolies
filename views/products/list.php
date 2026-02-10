<?php $title = "Liste des produits"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<h2>Liste des produits</h2>

<div class="actions">
    <a href="index.php?ctrl=products&action=create" class="btn">+ Ajouter un produit</a>
</div>

<?php if (count($products) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Code EAN</th>
                <th>Désignation</th>
                <th>Quantité</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product->getId() ?></td>
                    <td><?= htmlspecialchars($product->getEanCode()) ?></td>
                    <td><?= htmlspecialchars($product->getDesignation()) ?></td>
                    <td><strong><?= $product->getQuantity() ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="info">Aucun produit trouvé.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>