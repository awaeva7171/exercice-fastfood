<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Commandes à valider</h1>

<ul>
    <?php foreach ($commandesEnAttente as $commande): ?>
        <li>
            Commande #<?= (int) $commande['id'] ?> — <?= number_format($commande['montant_total'], 0, ',', ' ') ?> F
            <form action="/gerant/commande/valider" method="POST" style="display:inline;">
                <input type="hidden" name="commande_id" value="<?= (int) $commande['id'] ?>">
                <button type="submit">Valider</button>
            </form>
            <a href="/gerant/livreur?id=<?= (int) $commande['id'] ?>">Assigner un livreur</a>
        </li>
    <?php endforeach; ?>
</ul>

<h2>Ajouter un plat</h2>
<form action="/gerant/plat" method="POST">
    <input type="text" name="nom" placeholder="Nom du plat">
    <input type="number" name="prix" placeholder="Prix" step="0.01">
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit">Ajouter</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>