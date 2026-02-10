<?php $title = "Ajouter un produit"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<h2>Ajouter un produit</h2>

<?php if (isset($arrErrors['general'])): ?>
    <div class="error">
        <?= $arrErrors['general'] ?>
    </div>
<?php endif; ?>

<form method="POST" action="">

    <div class="form-group">
        <label for="ean_code">Code EAN (13 chiffres) </label>
        <input type="text" id="ean_code" name="ean_code" value="<?= $_POST['ean_code'] ?? '' ?>"
            placeholder="Ex: 1234567890123" maxlength="13" required>
        <?php if (isset($arrErrors['ean_code'])): ?>
            <span class="error"><?= $arrErrors['ean_code'] ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="designation">Désignation </label>
        <input type="text" id="designation" name="designation" value="<?= $_POST['designation'] ?? '' ?>"
            placeholder="Ex: Clavier mécanique RGB" required>
        <?php if (isset($arrErrors['designation'])): ?>
            <span class="error"><?= $arrErrors['designation'] ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="quantity">Quantité initiale</label>
        <input type="number" id="quantity" name="quantity" value="<?= $_POST['quantity'] ?? 0 ?>" min="0">
        <?php if (isset($arrErrors['quantity'])): ?>
            <span class="error">
                <?= $arrErrors['quantity'] ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Ajouter</button>
        <a href="index.php?ctrl=products&action=list" class="btn btn-secondary">Annuler</a>
    </div>

</form>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>