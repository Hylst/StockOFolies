<?php $title = "Ajouter une catégorie"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<h2>Ajouter une catégorie</h2>

<?php if (isset($arrErrors['general'])): ?>
    <div class="error"><?= $arrErrors['general'] ?></div>
<?php endif; ?>

<form method="POST" action="">

    <div class="form-group">
        <label for="name">Nom de la catégorie </label>
        <input type="text" id="name" name="name" value="<?= $_POST['name'] ?? '' ?>" required>
        <?php if (isset($arrErrors['name'])): ?>
            <span class="error"><?= $arrErrors['name'] ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="parent_id">Catégorie parente (optionnel)</label>
        <select id="parent_id" name="parent_id">
            <option value="">Aucune (catégorie racine)</option>
            <?php foreach ($arrAllCategories as $cat): ?>
                <option value="<?= $cat['ctg_id'] ?>" <?= (isset($_POST['parent_id']) && $_POST['parent_id'] == $cat['ctg_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['ctg_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Ajouter</button>
        <a href="index.php?ctrl=categories&action=list" class="btn btn-secondary">Annuler</a>
    </div>

</form>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>