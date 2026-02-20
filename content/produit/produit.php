<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html>

<head>
  <title>
    Art gate
  </title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="produit.css">
  <link rel="icon" type="image/png" href="./images/artgate.png">
  <script src="produit.js" defer></script>
</head>

<body>
  <header>
    <div class="logo">
      <a href="../../index.php" aria-label="Retour à l'accueil" style="color:inherit;text-decoration:none;">
        <h3>artgate</h3>
      </a>
    </div>

    <div class="a"><a href="#" class="prod">produit</a></div>

    <?php if (!$user): ?>
      <div class="a"><a href="../connexion/connexion.html" class="insc">connexion</a></div>
    <?php else: ?>
      <div class="a"><span class="insc">Bonjour, <?php echo htmlspecialchars($user['prenom']); ?></span></div>
      <div class="a"><a href="../../logout.php" class="insc">déconnexion</a></div>
    <?php endif; ?>

    <button class="cart-btn" aria-label="Ouvrir le panier">
      <img src="..//image/cart.svg" alt="panier">
      <span class="cart-count" aria-label="nombre d'articles">0</span>
    </button>
    <div class="cart">
      <h2>Panier</h2>
      <div class="cart-elements"></div>

      <div class="cart-summary">
        <div class="cart-total-row">
          <span>Total</span>
          <strong class="cart-total-amount">0 DA</strong>
        </div>
        <a class="cart-checkout" href="../checkout/checkout.php">Commander</a>
        <p class="cart-hint">Tu pourras choisir livraison &amp; paiement à l'étape suivante.</p>
      </div>
    </div>

    <div class="input">
      <div class="search"></div>
      <input id="product-search" class="rech" type="search" placeholder="recherche" aria-label="Rechercher un produit">
    </div>

  </header>

  <main>

    <?php include __DIR__ . '/produit_content.inc.html'; ?>
  </main>

</body>

</html>
