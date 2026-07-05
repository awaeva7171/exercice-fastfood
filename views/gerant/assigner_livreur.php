<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Assigner un livreur — Commande #<?= (int) $commandeId ?></h1>

<form action="/gerant/livreur/assigner" method="POST">
    <input type="hidden" name="commande_id" value="<?= (int) $commandeId ?>">

    <?php foreach ($livreursDisponibles as $livreur): ?>
        <label>
            <input type="radio" name="livreur_id" value="<?= (int) $livreur['id'] ?>">
            <?= htmlspecialchars($livreur['nom']) ?>
        </label><br>
    <?php endforeach; ?>

    <button type="submit">Valider l'assignation</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>