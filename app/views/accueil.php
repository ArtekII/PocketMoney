<section class="card budget">
  <h1>Bonjour <?= htmlspecialchars($user['prenom']) ?> !</h1>
  <p>Vous êtes connecté avec <?= htmlspecialchars($user['email']) ?>.</p>

  <?php if (!empty($erreur)): ?>
    <div class="alert"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <h2>Budget <?= htmlspecialchars($mois) ?></h2>

  <form method="get" action="/accueil" class="inline-form">
    <input type="month" name="mois" value="<?= htmlspecialchars($mois) ?>">
    <button>Voir</button>
  </form>

  <h3>Définir le budget du mois</h3>
  <form method="post" action="/budget/definir" class="inline-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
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
    <form method="post" action="/depenses" class="inline-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <input type="text" name="description" placeholder="Ex : Nouilles instantanées x5" required>
      <input type="number" name="montant" min="1" placeholder="Montant (Ar)" required>
      <input type="date" name="date" value="<?= htmlspecialchars($dateDefaut) ?>" required>
      <button>Ajouter</button>
    </form>

    <h3>Mouvements</h3>
    <?php if (empty($mouvements)): ?>
      <p>Aucun mouvement ce mois-ci.</p>
    <?php else: ?>
      <table class="mouvements">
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
                <form method="post" action="/depenses/<?= (int) $m['id_mouvement'] ?>/annuler" class="row-form">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">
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
