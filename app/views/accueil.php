<?php
// ADAPTE ces lignes selon ton CsrfMiddleware
$csrfField = 'csrf_token';
$csrfValue = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');
$csrfInput = '<input type="hidden" name="' . htmlspecialchars($csrfField) . '" value="' . htmlspecialchars((string) $csrfValue) . '">';
?>
<style>
  .budget form { display: flex; gap: .5rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
  .budget input, .budget button { padding: .5rem; }
  .budget .solde { font-size: 2rem; font-weight: bold; }
  .budget .neg { color: #c0392b; }
  .budget .pos { color: #27ae60; }
  .budget .erreur { background: #fdecea; color: #c0392b; padding: .5rem; margin-bottom: 1rem; }
  .budget table { width: 100%; border-collapse: collapse; }
  .budget td, .budget th { padding: .4rem; border-bottom: 1px solid #ddd; text-align: left; }
  .budget .annule { text-decoration: line-through; opacity: .5; }
</style>

<section class="card budget">
  <h1>Bonjour <?= htmlspecialchars($user['prenom']) ?> !</h1>
  <p>Vous êtes connecté avec <?= htmlspecialchars($user['email']) ?>.</p>

  <?php if (!empty($erreur)): ?>
    <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <h2>Budget <?= htmlspecialchars($mois) ?></h2>

  <form method="get" action="/accueil">
    <input type="month" name="mois" value="<?= htmlspecialchars($mois) ?>">
    <button>Voir</button>
  </form>

  <h3>Définir le budget du mois</h3>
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

    <h3>Ajouter une dépense</h3>
    <form method="post" action="/depenses">
      <?= $csrfInput ?>
      <input type="text" name="description" placeholder="Ex : Nouilles instantanées x5" required>
      <input type="number" name="montant" min="1" placeholder="Montant (Ar)" required>
      <input type="date" name="date" value="<?= htmlspecialchars($dateDefaut) ?>" required>
      <button>Ajouter</button>
    </form>

    <h3>Mouvements</h3>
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
</section>