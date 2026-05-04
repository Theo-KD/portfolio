<section class="section">
    <h1>Mes projets</h1>
    <hr class="section-separator">

    <div class="cards">
        <?php foreach ($projets as $p): ?>
            <a href="<?= $p['lien'] ?>" target="_blank" class="card project-card">
                <img src="<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['titre']) ?>" class="card-img">

                <h2><?= htmlspecialchars($p['titre']) ?></h2>
                <p><?= htmlspecialchars($p['description']) ?></p>
                <p><strong>Stack :</strong> <?= htmlspecialchars($p['stack']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>



