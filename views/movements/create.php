<?php $title = "Saisie Mouvement - Stock'O Folie"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<h2>Saisie d'un mouvement de stock</h2>

<?php if (isset($arrErrors) && count($arrErrors) > 0): ?>
    <div class="error">
        <ul>
            <?php foreach ($arrErrors as $error): ?>
                <li>
                    <?= htmlspecialchars($error) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="index.php?ctrl=movements&action=create">

    <div class="form-group">
        <label for="prd_id">Produit *</label>
        <select id="prd_id" name="prd_id" required>
            <option value="">-- Sélectionnez un produit --</option>
            <?php foreach ($products as $product): ?>
                <option value="<?= $product['prd_id'] ?>" <?= (isset($_POST['prd_id']) && $_POST['prd_id'] == $product['prd_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($product['prd_designation']) ?>
                    (Stock actuel:
                    <?= $product['prd_quantity'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="mvt_type">Type de mouvement *</label>
        <select id="mvt_type" name="mvt_type" required>
            <option value="">-- Sélectionnez un type --</option>
            <option value="entree" <?= (isset($_POST['mvt_type']) && $_POST['mvt_type'] == 'entree') ? 'selected' : '' ?>>
                Entrée (ajout au stock)
            </option>
            <option value="sortie" <?= (isset($_POST['mvt_type']) && $_POST['mvt_type'] == 'sortie') ? 'selected' : '' ?>>
                Sortie (retrait du stock)
            </option>
        </select>
    </div>

    <div class="form-group">
        <label for="mvt_quantity">Quantité *</label>
        <input type="number" id="mvt_quantity" name="mvt_quantity" value="<?= $_POST['mvt_quantity'] ?? '' ?>" min="1"
            placeholder="Exemple: 10" required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Enregistrer le mouvement</button>
        <a href="index.php?ctrl=movements&action=list" class="btn btn-secondary">Annuler</a>
    </div>

</form>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>