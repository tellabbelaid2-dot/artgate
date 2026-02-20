<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Commande - Artgate</title>
  <link rel="stylesheet" href="../produit/produit.css">
  <link rel="stylesheet" href="checkout.css">
  <link rel="icon" type="image/png" href="../produit/images/artgate.png">
  <script>
    window.__ARTGATE_USER__ = <?php echo json_encode($user ? ["prenom"=>$user["prenom"] ?? "", "email"=>$user["email"] ?? ""] : null); ?>;
  </script>
  <script src="checkout.js" defer></script>
</head>

<body>
  <header>
    <div class="logo">
      <a href="../../index.php" aria-label="Retour à l'accueil" style="color:inherit;text-decoration:none;">
        <h3>artgate</h3>
      </a>
    </div>

    <div class="a"><a href="../produit/produit.php" class="prod">produit</a></div>

    <?php if (!$user): ?>
      <div class="a"><a href="../connexion/connexion.html" class="insc">connexion</a></div>
    <?php else: ?>
      <div class="a"><span class="insc">Bonjour, <?php echo htmlspecialchars($user['prenom'] ?? ''); ?></span></div>
      <div class="a"><a href="../../logout.php" class="insc">déconnexion</a></div>
    <?php endif; ?>
  </header>

  <main class="checkout-wrap">
    <h1>Finaliser ma commande</h1>

    <div class="steps">
      <div class="step active" data-step="1"><span>1</span> Panier</div>
      <div class="step" data-step="2"><span>2</span> Livraison</div>
      <div class="step" data-step="3"><span>3</span> Paiement</div>
      <div class="step" data-step="4"><span>4</span> Confirmation</div>
    </div>

    <section class="panel" data-panel="1">
      <h2>Récapitulatif du panier</h2>
      <div class="checkout-cart"></div>

      <div class="checkout-total">
        <span>Total</span>
        <strong class="checkout-total-amount">0 DA</strong>
      </div>

      <div class="actions">
        <a class="btn secondary" href="../produit/produit.php">Retour aux produits</a>
        <button class="btn primary" type="button" data-next>Continuer</button>
      </div>
    </section>

    <section class="panel" data-panel="2" hidden>
      <h2>Informations de livraison</h2>

      <form class="form" id="shipping-form">
        <div class="row">
          <label>Nom</label>
          <input name="nom" required placeholder="Ton nom">
        </div>
        <div class="row">
          <label>Prénom</label>
          <input name="prenom" required placeholder="Ton prénom">
        </div>
        <div class="row">
          <label>Email</label>
          <input name="email" type="email" required placeholder="ex: nom@email.com">
        </div>
        <div class="row">
          <label>Téléphone</label>
          <input name="tel" required placeholder="ex: 0550 00 00 00">
        </div>
        <div class="row">
          <label>Adresse</label>
          <input name="adresse" required placeholder="Rue, N°, ville...">
        </div>

        <div class="row">
          <label>Mode de livraison</label>
          <select name="livraison" required>
            <option value="standard">Standard (48-72h)</option>
            <option value="express">Express (24h)</option>
          </select>
        </div>
      </form>

      <div class="actions">
        <button class="btn secondary" type="button" data-prev>Retour</button>
        <button class="btn primary" type="button" data-next>Continuer</button>
      </div>
    </section>

    <section class="panel" data-panel="3" hidden>
      <h2>Paiement</h2>

      <form class="form" id="payment-form">
        <div class="row">
          <label>Méthode de paiement</label>
          <select name="paiement" required>
            <option value="livraison">Paiement à la livraison</option>
            <option value="carte">Carte (démo)</option>
          </select>
        </div>

        <div class="row card-row" hidden>
          <label>Numéro de carte</label>
          <input name="card_number" inputmode="numeric" placeholder="0000 0000 0000 0000">
        </div>
        <div class="row card-row" hidden>
          <label>Expiration</label>
          <input name="card_exp" placeholder="MM/AA">
        </div>
        <div class="row card-row" hidden>
          <label>CVV</label>
          <input name="card_cvv" inputmode="numeric" placeholder="123">
        </div>
      </form>

      <div class="actions">
        <button class="btn secondary" type="button" data-prev>Retour</button>
        <button class="btn primary" type="button" data-next>Payer</button>
      </div>
    </section>

    <section class="panel" data-panel="4" hidden>
      <h2>Commande confirmée ✅</h2>
      <p class="confirm-text">Merci ! Ton récapitulatif a été enregistré localement (démo).</p>

      <div class="confirm-box">
        <div><strong>N°</strong> <span class="order-id"></span></div>
        <div><strong>Total</strong> <span class="order-total"></span></div>
        <div><strong>Livraison</strong> <span class="order-ship"></span></div>
      </div>

      <div class="actions">
        <a class="btn primary" href="../produit/produit.php">Retour aux produits</a>
      </div>
    </section>

  </main>
</body>
</html>
