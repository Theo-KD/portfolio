<section class="section">
    <h1>Certifications</h1>
    <hr class="section-separator">

    <h2>Obtenues</h2>
    <div class="cards">
        <?php foreach ($obtenues as $c): ?>
            <article class="card">
                <img src="<?= $c['image'] ?>" class="card-img" alt="<?= htmlspecialchars($c['titre']) ?>">
                <h3><?= htmlspecialchars($c['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <h2>En cours</h2>
    <div class="cards">
        <?php foreach ($encours as $c): ?>
            <article class="card">
                <img src="<?= $c['image'] ?>" class="card-img" alt="<?= htmlspecialchars($c['titre']) ?>">
                <h3><?= htmlspecialchars($c['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <h2>Prévue(s)</h2>
    <div class="cards">
        <?php foreach ($prevues as $c): ?>
            <article class="card">
                <img src="<?= $c['image'] ?>" class="card-img" alt="<?= htmlspecialchars($c['titre']) ?>">
                <h3><?= htmlspecialchars($c['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
