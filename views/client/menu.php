<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Le Menu</h1>

<?php if (!empty($erreur)): ?>
    <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form action="/commande" method="POST">
    <?php foreach ($plats as $plat): ?>
        <div>
            <strong><?= htmlspecialchars($plat['nom']) ?></strong>
            — <?= number_format($plat['prix'], 0, ',', ' ') ?> F
            <p><?= htmlspecialchars($plat['description']) ?></p>
        </div>
    <?php endforeach; ?>

    <button type="submit">Valider la commande</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>