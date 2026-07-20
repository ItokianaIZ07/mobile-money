<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caisse - Application</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/script.js" defer></script>
</head>
<body>
<div class="app-body" id="main-layout">

  <nav class="sidebar" aria-label="Navigation principale">
    <span class="sidebar-section-label">Caisse</span>
    <a href="#" class="active" id="nav-achats">
      <i class="ti ti-receipt" aria-hidden="true"></i> Achats
    </a>
    <div class="sidebar-divider"></div>
    <span class="sidebar-section-label">Gestion</span>
    <a href="#" id="nav-produits">
      <i class="ti ti-package" aria-hidden="true"></i> Produits
    </a>
    <a href="#" id="nav-historique">
      <i class="ti ti-history" aria-hidden="true"></i> Historique
    </a>
    <div class="sidebar-divider"></div>
    <div class="sidebar-bottom">
      <a href="#" id="btn-logout">
        <i class="ti ti-logout" aria-hidden="true"></i> Déconnexion
      </a>
    </div>
  </nav>

  <main class="main-content" id="main-content">

    <div class="screen active" id="page-achats">
      <div class="page-header">
        <h1>Saisie des achats</h1>
        <p>Ajoutez les articles du client, puis clôturez l'achat.</p>
      </div>

      <div class="metrics">
        <div class="metric-card">
          <div class="metric-label">Caisse n°</div>
          <div class="metric-value"><?= $caisse ?></div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="ti ti-plus-circle" aria-hidden="true"></i> Ajouter un article</div>
        </div>
        <div class="form-grid">
          <div class="form-group">
            <label for="sel-produit" class="required">Produit</label>
            <select id="sel-produit">
              <option value="">— Choisir un produit —</option>
              <?php foreach($produits as $p) {?>
                <option value="<?= $p["id"] ?>" data-prix="<?= $p["prix"] ?>"><?= $p["designation"] ?> (<?= $p["prix"] ?>)</option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="inp-quantite" class="required">Quantité</label>
            <input type="number" id="inp-quantite" min="1" value="1" placeholder="1">
            <span class="input-hint">Minimum 1</span>
          </div>
        </div>
        <div class="form-actions">
          <button class="btn btn-secondary" id="btn-annuler">
            <i class="ti ti-x" aria-hidden="true"></i> Annuler
          </button>
          <button class="btn btn-primary" id="btn-ajouter">
            <i class="ti ti-plus" aria-hidden="true"></i> Ajouter à l'achat
          </button>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="ti ti-list" aria-hidden="true"></i> Articles de l'achat en cours</div>
        </div>

        <div id="alert-cloture" class="alert alert-success" style="display:none">
          <i class="ti ti-circle-check" aria-hidden="true"></i>
          <span>Achat clôturé avec succès. Prêt pour le prochain client.</span>
        </div>

        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Produit</th>
                <th class="num">Prix unit. (Ar)</th>
                <th class="num">Qté</th>
                <th class="num">Montant (Ar)</th>
                <th style="width:40px"></th>
              </tr>
            </thead>
            <tbody id="tbody-articles">
            </tbody>
            <tfoot id="tfoot-total">
              <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td class="num" id="total-cell">0</td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="ticket-total" id="ticket-total">
          <div>
            <div class="label">Montant total à encaisser</div>
          </div>
          <div class="amount" id="ticket-amount">0 Ar</div>
        </div>

        <div style="display:flex; justify-content:flex-end; margin-top:14px">
          <button class="btn btn-danger btn-lg" id="btn-cloturer">
            <i class="ti ti-circle-check" aria-hidden="true"></i> Clôturer l'achat
          </button>
        </div>
      </div>
    </div><div class="screen" id="page-produits">
      <div class="page-header">
        <h1>Produits</h1>
        <p>Liste des <?= count($produits) ?> produits disponibles en caisse.</p>
      </div>
      <div class="card">
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Désignation</th>
                <th class="num">Prix unit. (Ar)</th>
                <th class="num">Stock</th>
              </tr>
            </thead>
            <tbody>
              <?php $count = 1; foreach($produits as $p) { ?>
              <tr>
                  <td><?= $count++ ?></td><td><?= $p["designation"] ?></td><td class="num"><?= $p["prix"] ?> </td>
                  <td class="num"><?= $p["quantiteStock"] ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<footer id="app-footer" style="display:none">
  SuperMarché &copy; 2026 — ITUNIVERSITY · TD SI-IHM · CodeIgniter Promo 18
</footer>
</body>
</html>