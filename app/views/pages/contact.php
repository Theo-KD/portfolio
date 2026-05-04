<section class="section">
    <h1>Contact</h1>
    <hr class="section-separator">

    <p>Vous souhaitez me contacter ?</p>
    <p>N’hésitez pas à m'envoyer un message pour vos questions, vos projets, une opportunité ou un échange technique.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <p><?= htmlspecialchars($success) ?></p>
        </div>
    <?php endif; ?>

<div class="download-buttons">
    <a href="assets/docs/CV_kyllan.pdf" class="btn-download" download>
        Télécharger mon CV
    </a>
</div>

    <form class="contact-form" method="post" action="?page=contact">
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="firstname">Prénom</label>
            <input type="text" id="firstname" name="firstname" required>
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>

        <button type="submit">Envoyer</button>
    </form>
</section>
