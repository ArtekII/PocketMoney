<?php
// ADAPTE ces deux lignes selon ton CsrfMiddleware
$csrfField = 'csrf_token';
$csrfValue = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');

$csrfInput = '<input type="hidden" name="' . htmlspecialchars($csrfField) . '" value="' . htmlspecialchars((string) $csrfValue) . '">';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon budget</title>
  <style>
    body { font-family: sans-serif; max-width: 640px; margin: 2rem auto; padding: 0 1rem; }
    form { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
    input, button { padding: .5rem; }
    .solde { font-size: 2rem; font-weight: bold; }
    .neg { color: #c0392b; } .pos { color: #27ae60; }
    .erreur { background: #fdecea; color: #c0392b; padding: .5rem; margin-bottom: 1rem; }
    table { width: 100%; border-collapse: collapse; }
    td, th { padding: .4rem; border-bottom: 1px solid #ddd; text-align: left; }
    .annule { text-decoration: line-through; opacity: .5; }
  </style>
</head>
<body>
  <p><a href="/accueil">← Accueil</a></p>

  <h1>Budget <?= htmlspecialchars($mois) ?></h1>

  <?php if (!empty($erreur)): ?>
    <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <!-- Choix du mois (GET : pas de CSRF nécessaire) -->
  <form method="get" action="/budget">
    <input type="month" name="mois" value="<?= htmlspecialchars($mois) ?>">
    <button>Voir</button>
  </form>

  <h2>Définir le budget du mois</h2>
  <form method="post" action="/budget/definir">
    <?= $csrfInput ?>
    <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">
    <input type="number" name="montant" min="0" placeholder="Montant (Ar)"
           value="<?= htmlspecialchars((string) ($budget['montant'] ?? '')) ?>" required>
    <button>Enregistrer</button>
  </form>

  <?php if ($budget): ?>
    <p>Solde restant :
      <span class="solde <?= $solde < 0 ? 'neg' : 'pos' ?>">
        <?= number_format($solde, 0, ',', ' ') ?> Ar
      </span>
    </p>

    <h2>Ajouter une dépense</h2>
    <form method="post" action="/depenses">
      <?= $csrfInput ?>
      <input type="text" name="description" placeholder="Ex : Nouilles instantanées x5" required>
      <input type="number" name="montant" min="1" placeholder="Montant (Ar)" required>
      <input type="date" name="date" value="<?= htmlspecialchars($mois . '-' . date('d')) ?>" required>
      <button>Ajouter</button>
    </form>

    <h2>Mouvements</h2>
    <?php if (empty($mouvements)): ?>
      <p>Aucun mouvement ce mois-ci.</p>
    <?php else: ?>
      <table>
        <tr><th>Date</th><th>Description</th><th>Montant</th><th></th></tr>
        <?php foreach ($mouvements as $m): ?>
          <tr class="<?= $m['annulee'] ? 'annule' : '' ?>">
            <td><?= htmlspecialchars(substr((string) $m['date_mouvement'], 0, 10)) ?></td>
            <td><?= htmlspecialchars((string) $m['description']) ?></td>
            <td class="<?= $m['montant'] < 0 ? 'neg' : 'pos' ?>">
              <?= number_format((int) $m['montant'], 0, ',', ' ') ?> Ar
            </td>
            <td>
              <?php if (!$m['annulee']): ?>
                <form method="post" action="/depenses/<?= (int) $m['id_mouvement'] ?>/annuler" style="margin:0">
                  <?= $csrfInput ?>
                  <button>Annuler</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  <?php else: ?>
    <p>Aucun budget défini pour ce mois. Renseigne-le ci-dessus.</p>
  <?php endif; ?>
</body>
</html>