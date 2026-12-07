<?php
use app\utils\Format;

// Keeps the current filters in pagination links
$filtresUrl = array_filter([
    'de'       => $filtres['de'],
    'a'        => $filtres['a'],
    'q'        => $filtres['q'],
    'annulees' => $filtres['annulees'] ? '1' : '',
], fn($v) => $v !== '');
$urlPage     = fn(int $p): string => '/historique?' . http_build_query($filtresUrl + ['page' => $p]);
$filtreActif = $filtresUrl !== [];
?>
<div class="mois-entete">
  <h1 class="mois-titre">Historique</h1>
  <p class="epargne-pastille">
    <span>Épargne</span>
    <strong><?= Format::ar($epargneTotale) ?></strong>
  </p>
</div>

<form method="get" action="/historique" class="filtres" role="search" aria-label="Filtrer les dépenses">
  <div class="champ">
    <label for="de">Du mois</label>
    <input type="month" id="de" name="de" value="<?= htmlspecialchars($filtres['de']) ?>">
  </div>
  <div class="champ">
    <label for="a">Au mois</label>
    <input type="month" id="a" name="a" value="<?= htmlspecialchars($filtres['a']) ?>">
  </div>
  <div class="champ filtres-recherche">
    <label for="q">Contient</label>
    <input type="search" id="q" name="q" maxlength="100" placeholder="riz, bus, photocopies…" value="<?= htmlspecialchars($filtres['q']) ?>">
  </div>
  <label class="case case-compacte">
    <input type="checkbox" name="annulees" value="1" <?= $filtres['annulees'] ? 'checked' : '' ?>>
    <span>Avec les annulées</span>
  </label>
  <div class="filtres-actions">
    <button type="submit" class="bouton bouton-plein">Filtrer</button>
    <?php if ($filtreActif): ?>
      <a href="/historique" class="lien">Tout afficher</a>
    <?php endif; ?>
  </div>
</form>

<section class="bloc" aria-labelledby="titre-mois">
  <h2 id="titre-mois">Mois par mois</h2>

  <?php if ($resume === []): ?>
    <p class="carnet-vide">Aucun budget sur cette période.</p>
  <?php else: ?>
    <ul class="mois-liste">
      <?php foreach ($resume as $r):
          $dispo   = (int) $r['montant'] + (int) $r['report_epargne'];
          $depense = (int) $r['depense'];
          $part    = $dispo > 0 ? min(100, round($depense / $dispo * 100, 1)) : ($depense > 0 ? 100 : 0);
          $depasse = $depense > $dispo;
      ?>
        <li class="mois-ligne">
          <a class="mois-nom" href="/accueil?mois=<?= htmlspecialchars($r['date_mois']) ?>">
            <?= htmlspecialchars(ucfirst(Format::mois($r['date_mois']))) ?>
          </a>
          <div class="mois-barre">
            <svg viewBox="0 0 100 10" preserveAspectRatio="none" role="img"
                 aria-label="<?= Format::ar($depense) ?> dépensés sur <?= Format::ar($dispo) ?>">
              <rect x="0" y="0" width="100" height="10" rx="2" class="barre-fond"/>
              <rect x="0" y="0" width="<?= $part ?>" height="10" rx="2" class="barre-plein<?= $depasse ? ' barre-depasse' : '' ?>"/>
            </svg>
            <span class="mois-chiffres"><?= Format::ar($depense) ?> sur <?= Format::ar($dispo) ?></span>
          </div>
          <div class="mois-epargne">
            <?php if ($r['epargne'] === null): ?>
              <span class="discret">en cours</span>
            <?php elseif ($r['epargne'] > 0): ?>
              <mark>+<?= Format::ar((int) $r['epargne']) ?></mark>
            <?php elseif ($depasse): ?>
              <span class="neg">dépassé de <?= Format::ar($depense - $dispo) ?></span>
            <?php else: ?>
              <span class="discret">rien d’épargné</span>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<section class="carnet" aria-labelledby="titre-depenses">
  <h2 id="titre-depenses">Toutes les dépenses</h2>
  <p class="carnet-total">
    <?= $stats['nombre'] ?> dépense<?= $stats['nombre'] > 1 ? 's' : '' ?>,
    <strong><?= Format::ar($stats['total']) ?></strong> au total<?= $filtres['annulees'] ? ' (sans compter les annulées)' : '' ?>.
  </p>

  <?php if ($depenses === []): ?>
    <p class="carnet-vide">
      <?= $filtreActif ? 'Aucune dépense ne correspond à ces filtres.' : 'Aucune dépense notée pour l’instant.' ?>
    </p>
  <?php else: ?>
    <ul class="carnet-lignes">
      <?php foreach ($depenses as $d): ?>
        <li class="ligne<?= $d['annulee'] ? ' ligne-annulee' : '' ?>">
          <span class="ligne-date"><?= htmlspecialchars(Format::jour((string) $d['date_mouvement'])) ?></span>
          <span class="ligne-quoi">
            <?= htmlspecialchars((string) $d['description']) ?>
            <?php if ($d['annulee']): ?><span class="badge">Annulée</span><?php endif; ?>
          </span>
          <span class="ligne-montant neg"><?= Format::ar((int) $d['montant']) ?></span>
          <span class="ligne-action ligne-mois"><?= htmlspecialchars(Format::mois((string) $d['date_mois'])) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>

    <?php if ($pages > 1): ?>
      <nav class="pagination" aria-label="Pages">
        <?php if ($page > 1): ?>
          <a href="<?= htmlspecialchars($urlPage($page - 1)) ?>" class="bouton">Page précédente</a>
        <?php else: ?><span></span><?php endif; ?>
        <span>Page <?= $page ?> sur <?= $pages ?></span>
        <?php if ($page < $pages): ?>
          <a href="<?= htmlspecialchars($urlPage($page + 1)) ?>" class="bouton">Page suivante</a>
        <?php else: ?><span></span><?php endif; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
