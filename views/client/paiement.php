<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Paiement — Commande #<?= (int) $commande['id'] ?></h1>

<?php if (!empty($erreur)): ?>
    <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<p>Montant à payer : <?= number_format($commande['montant_total'], 0, ',', ' ') ?> F</p>

<form action="/paiement" method="POST">
    <input type="hidden" name="commande_id" value="<?= (int) $commande['id'] ?>">
    <input type="text" name="numero_carte" placeholder="Numéro de carte">
    <input type="text" name="expiration" placeholder="MM/AA">
    <input type="text" name="cvv" placeholder="CVV">
    <button type="submit">Payer</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>