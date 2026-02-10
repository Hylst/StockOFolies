<?php $title = "Liste des catégories"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<h2>Liste des catégories</h2>

<div class="actions">
    <a href="index.php?ctrl=categories&action=create" class="btn">+ Ajouter une catégorie</a>
</div>

<?php if (count($categories) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Parent ID</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= $category->getId() ?></td>
                    <td><?= htmlspecialchars($category->getName()) ?></td>
                    <td><?= $category->getParentId() ?? '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="info">Aucune catégorie trouvée.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>