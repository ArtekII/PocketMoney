<?php
$ar = fn(int $n): string => number_format($n, 0, ',', ' ') . ' Ar';

// Keeps the current filters in pagination links
$filtresUrl = array_filter([
    'de'       => $filtres['de'],
    'a'        => $filtres['a'],
    'q'        => $filtres['q'],
    'annulees' => $filtres['annulees'] ? '1' : '',
], fn($v) => $v !== '');
$urlPage = fn(int $p): string => '/historique?' . http_build_query($filtresUrl + ['page' => $p]);
$filtreActif = $filtresUrl !== [];
?>
<section class="card">
  <h1>Historique des dépenses</h1>

  <form method="get" action="/historique" class="filtres">
    <div>
      <label for="de">Du mois</label>
      <input type="month" id="de" name="de" value="<?= htmlspecialchars($filtres['de']) ?>">
    </div>
    <div>
      <label for="a">Au mois</label>
      <input type="month" id="a" name="a" value="<?= htmlspecialchars($filtres['a']) ?>">
    </div>
    <div class="filtres-recherche">
      <label for="q">Rechercher</label>
      <input type="text" id="q" name="q" maxlength="100" placeholder="Ex : riz, bus…" value="<?= htmlspecialchars($filtres['q']) ?>">
    </div>
    <label class="checkbox">
      <input type="checkbox" name="annulees" value="1" <?= $filtres['annulees'] ? 'checked' : '' ?>>
      Inclure les dépenses annulées
    </label>
    <div class="filtres-actions">
      <button type="submit">Filtrer</button>
      <?php if ($filtreActif): ?>
        <a href="/historique">Réinitialiser</a>
      <?php endif; ?>
    </div>
  </form>

  <p class="epargne-totale">Épargne totale : <strong><?= $ar($epargneTotale) ?></strong></p>

  <h2>Par mois</h2>
  <?php if ($resume === []): ?>
    <p class="vide">Aucun budget sur cette période.</p>
  <?php else: ?>
    <table class="tableau">
      <tr><th>Mois</th><th class="num">Budget</th><th class="num">Dépensé</th><th class="num">Solde</th><th class="num">Épargne</th><th></th></tr>
      <?php foreach ($resume as $r): ?>
        <tr>
          <td><a href="/accueil?mois=<?= htmlspecialchars($r['date_mois']) ?>"><?= htmlspecialchars($r['date_mois']) ?></a></td>
          <td class="num"><?= $ar((int) $r['montant'] + (int) $r['report_epargne']) ?></td>
          <td class="num"><?= $ar((int) $r['depense']) ?></td>
          <td class="num <?= (int) $r['solde'] < 0 ? 'neg' : 'pos' ?>"><?= $ar((int) $r['solde']) ?></td>
          <td class="num"><?= $r['epargne'] === null ? '<span class="hint">en cours</span>' : $ar($r['epargne']) ?></td>
          <td><?= (int) $r['cloture'] === 1 ? '<span class="badge">Clôturé</span>' : '' ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>

  <h2>Dépenses</h2>
  <p class="resume-total">
    <?= $stats['nombre'] ?> dépense<?= $stats['nombre'] > 1 ? 's' : '' ?>
    · total <strong><?= $ar($stats['total']) ?></strong>
    <?php if ($filtres['annulees']): ?><span class="hint">(hors annulées)</span><?php endif; ?>
  </p>

  <?php if ($depenses === []): ?>
    <p class="vide"><?= $filtreActif ? 'Aucune dépense ne correspond à ces filtres.' : 'Aucune dépense enregistrée pour l\'instant.' ?></p>
  <?php else: ?>
    <table class="tableau">
      <tr><th>Date</th><th>Description</th><th class="num">Montant</th></tr>
      <?php foreach ($depenses as $d): ?>
        <tr class="<?= $d['annulee'] ? 'annule' : '' ?>">
          <td><?= htmlspecialchars(substr((string) $d['date_mouvement'], 0, 10)) ?></td>
          <td>
            <?= htmlspecialchars((string) $d['description']) ?>
            <?php if ($d['annulee']): ?><span class="badge">Annulée</span><?php endif; ?>
          </td>
          <td class="num neg"><?= $ar((int) $d['montant']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>

    <?php if ($pages > 1): ?>
      <nav class="pagination">
        <?php if ($page > 1): ?>
          <a href="<?= htmlspecialchars($urlPage($page - 1)) ?>">← Précédent</a>
        <?php else: ?><span></span><?php endif; ?>
        <span>Page <?= $page ?> sur <?= $pages ?></span>
        <?php if ($page < $pages): ?>
          <a href="<?= htmlspecialchars($urlPage($page + 1)) ?>">Suivant →</a>
        <?php else: ?><span></span><?php endif; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
