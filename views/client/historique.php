<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Mes commandes</h1>

<ul>
    <?php foreach ($commandes as $commande): ?>
        <li>
            Commande #<?= (int) $commande['id'] ?>
            — <?= htmlspecialchars($commande['statut']) ?>
            — <?= number_format($commande['montant_total'], 0, ',', ' ') ?> F
        </li>
    <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/../partials/footer.php'; ?>