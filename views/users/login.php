<?php $title = "Connexion - Stock'O Folie"; ?>
<?php require_once __DIR__ . '/../_partials/header.php'; ?>

<div class="login-container">
    <h2>🔐 Connexion</h2>

    <?php if (isset($arrErrors['general'])): ?>
        <div class="error">
            <?= $arrErrors['general'] ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?ctrl=users&action=loginProcess">

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= $_POST['email'] ?? '' ?>"
                placeholder="Ex: admin@stockofolie.fr" required>
            <?php if (isset($arrErrors['email'])): ?>
                <span class="error">
                    <?= $arrErrors['email'] ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe *</label>
            <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
            <?php if (isset($arrErrors['password'])): ?>
                <span class="error">
                    <?= $arrErrors['password'] ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Se connecter</button>
        </div>

    </form>

    <div class="login-info">
        <p><strong>💡 Compte de test :</strong></p>
        <p>Email : <code>admin@stockofolie.fr</code></p>
        <p>Mot de passe : <code>Password123!</code></p>
    </div>
</div>

<?php require_once __DIR__ . '/../_partials/footer.php'; ?>