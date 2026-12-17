<?php ob_start(); ?>

<section class="hero">
  <div class="hero-content">
    <span class="hero-kicker">Boutique en ligne · Mode femme, homme, enfant</span>
    <h1 class="hero-title">Les détails font <em>toute la différence.</em></h1>
    <p class="hero-text">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
    <div class="hero-actions">
      <a href="/produits" class="btn-primary">Découvrir la collection</a>
      <a href="#nouveautes" class="link-underline">Voir les nouveautés</a>
    </div>
  </div>
  <div class="hero-visual">
    <img src="assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping" class="hero-img-main">
    <img src="assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac" class="hero-img-circle">
    <img src="assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires" class="hero-img-small">
    <div class="hero-badge">Nouvelle collection</div>
  </div>
</section>

<div class="categories-strip">
  <div class="categories-strip-inner">
    <?php foreach ($categories as $cat): ?>
      <span><?= htmlspecialchars($cat['nom']) ?></span>
    <?php endforeach; ?>
  </div>
</div>

<section class="univers-section">
  <div class="univers-header">
    <h2 class="section-title">Quatre façons<br>de s'habiller.</h2>
    <p class="univers-desc">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
  </div>
  <div class="univers-grid">
    <?php foreach ($categories as $index => $cat): ?>
      <a href="#<?= htmlspecialchars(strtolower($cat['nom'])) ?>" class="univers-card<?= ($index % 2 === 1) ? ' offset' : '' ?>">
        <?php if (!empty($cat['image'])): ?>
          <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['nom']) ?>">
        <?php endif; ?>
        <span class="univers-meta">
          <span class="univers-name"><?= htmlspecialchars($cat['nom']) ?></span>
          <span class="univers-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section id="nouveautes" class="nouveautes-section">
  <h2 class="nouveautes-title">Les nouveautés</h2>

  <?php foreach ($categories as $cat): ?>
    <?php
      $produitsCat = array_filter($allProduit, function ($p) use ($cat) {
          return (int) $p['id_categorie'] === (int) $cat['id'];
      });
    ?>
    <?php if (!empty($produitsCat)): ?>
      <div id="<?= htmlspecialchars(strtolower($cat['nom'])) ?>" class="category-row">
        <div class="category-intro">
          <h3><?= htmlspecialchars($cat['nom']) ?></h3>
          <?php if (!empty($cat['description'])): ?>
            <p><?= htmlspecialchars($cat['description']) ?></p>
          <?php endif; ?>
          <a href="/produits">Tout voir</a>
        </div>

        <?php foreach ($produitsCat as $p): ?>
          <a href="#" class="product-card">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
            <span class="product-meta">
              <span class="product-name"><?= htmlspecialchars($p['nom']) ?></span>
              <span class="product-price">$<?= number_format((float) $p['prix'], 2) ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</section>

<section class="feature-section">
  <div class="feature-box">
    <div class="feature-content">
      <span class="feature-kicker">Maroquinerie</span>
      <h2 class="section-title">Sacs en cuir, <em>nouvelle collection.</em></h2>
      <p class="feature-text">Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
      <a href="/produits" class="btn-light">Découvrir</a>
    </div>
    <div class="feature-images">
      <img src="assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires">
      <img src="assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac" class="offset">
    </div>
  </div>
</section>

<section class="newsletter-section">
  <h2 class="newsletter-title">Abonnez-vous et recevez <em>30 % de réduction.</em></h2>
  <p class="newsletter-text">Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
  <form action="/newsletter" method="post" class="newsletter-form">
    <label for="mail-a" class="sr-only">Adresse e-mail</label>
    <input id="mail-a" name="email" type="email" placeholder="votre@email.com" class="newsletter-input" required>
    <button type="submit" class="newsletter-btn">Je m'abonne</button>
  </form>
</section>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>