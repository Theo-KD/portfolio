<section class="section">
    <h1>Veille technologique</h1>
    <hr class="section-separator">

    <div class="cards">
        <?php foreach ($articles as $v): ?>
            <div class="card">
                <img src="<?= $v['image'] ?>" alt="<?= htmlspecialchars($v['titre']) ?>">
                <h2><?= htmlspecialchars($v['titre']) ?></h2>
                <p><?= nl2br(htmlspecialchars($v['contenu'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
