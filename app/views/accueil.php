<?php
$ar      = fn(int $n): string => number_format($n, 0, ',', ' ') . ' Ar';
$cloture = $budget && (int) $budget['cloture'] === 1;
$passe   = $mois < date('Y-m');            // month already over: nothing can change any more
$report  = (int) ($budget['report_epargne'] ?? 0);
?>
<section class="card budget">
  <div class="entete">
    <div>
      <h1>Bonjour <?= htmlspecialchars($user['prenom']) ?> !</h1>
      <p>Vous êtes connecté avec <?= htmlspecialchars($user['email']) ?>.</p>
    </div>
    <div class="epargne-totale">
      <span>Épargne totale</span>
      <strong><?= $ar($epargneTotale) ?></strong>
    </div>
  </div>

  <?php if (!empty($erreur)): ?>
    <div class="alert"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <h2>Budget <?= htmlspecialchars($mois) ?> <?php if ($cloture): ?><span class="badge">Clôturé</span><?php endif; ?></h2>

  <form method="get" action="/accueil" class="inline-form">
    <input type="month" name="mois" value="<?= htmlspecialchars($mois) ?>">
    <button>Voir</button>
  </form>

  <?php if (!$cloture && !$passe): ?>
    <h3>Définir le budget du mois</h3>
    <form method="post" action="/budget/definir">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">
      <div class="inline-form">
        <input type="number" name="montant" min="0" placeholder="Montant (Ar)"
               value="<?= htmlspecialchars((string) ($budget['montant'] ?? '')) ?>" required>
        <button>Enregistrer</button>
      </div>

      <?php if ($epargnePrecedente !== null && $epargnePrecedente > 0): ?>
        <label class="checkbox">
          <input type="checkbox" name="ajouter_epargne" value="1" <?= $report > 0 ? 'checked' : '' ?>>
          Ajouter l'épargne de <?= htmlspecialchars($moisPrecedent) ?> (+<?= $ar($epargnePrecedente) ?>) à ce budget
        </label>
        <p class="hint">Sinon, elle reste dans votre épargne.</p>
      <?php endif; ?>
    </form>
  <?php elseif (!$budget): ?>
    <p class="vide">Ce mois est terminé : aucun budget n'a été défini.</p>
  <?php endif; ?>

  <?php if ($budget): ?>
    <dl class="bilan">
      <dt>Budget</dt><dd><?= $ar((int) $budget['montant']) ?></dd>
      <?php if ($report > 0): ?>
        <dt>Épargne de <?= htmlspecialchars($moisPrecedent) ?> ajoutée</dt><dd>+ <?= $ar($report) ?></dd>
      <?php endif; ?>
      <dt>Solde restant</dt>
      <dd class="solde <?= $solde < 0 ? 'neg' : 'pos' ?>"><?= $ar($solde) ?></dd>
    </dl>

    <?php if ($cloture): ?>
      <p class="epargne-mois">
        <?php if ($solde > 0): ?>
          Épargne de ce mois : <strong><?= $ar($solde) ?></strong>
        <?php else: ?>
          Rien n'a été épargné ce mois-ci<?= $solde < 0 ? ' (dépassement de ' . $ar(-$solde) . ')' : '' ?>.
        <?php endif; ?>
      </p>
    <?php elseif ($solde >= 0): ?>
      <p class="epargne-mois">Si vous ne dépensez plus rien, vous épargnerez <strong><?= $ar($solde) ?></strong> à la fin du mois.</p>
    <?php else: ?>
      <p class="epargne-mois neg">Budget dépassé de <?= $ar(-$solde) ?> : rien ne sera épargné ce mois-ci.</p>
    <?php endif; ?>

    <?php if (!$cloture): ?>
      <h3>Ajouter une dépense</h3>
      <form method="post" action="/depenses" class="inline-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <input type="text" name="description" placeholder="Ex : Nouilles instantanées x5" required>
        <input type="number" name="montant" min="1" placeholder="Montant (Ar)" required>
        <input type="date" name="date" value="<?= htmlspecialchars($dateDefaut) ?>" required>
        <button>Ajouter</button>
      </form>
    <?php endif; ?>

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
              <?php if (!$m['annulee'] && !$cloture): ?>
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
  <?php elseif (!$passe): ?>
    <p>Aucun budget défini pour ce mois. Renseigne-le ci-dessus.</p>
  <?php endif; ?>
</section>
