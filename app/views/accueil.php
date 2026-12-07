<?php
use app\utils\Format;

$cloture = $budget && (int) $budget['cloture'] === 1;
$passe   = $mois < date('Y-m');                 // month over: nothing can change any more
$courant = $mois === date('Y-m');
$report  = (int) ($budget['report_epargne'] ?? 0);
$dispo   = $budget ? (int) $budget['montant'] + $report : 0;
$nomMois = Format::mois($mois, false);

// How full the jar is: share of this month's money still left (0 to 1)
$ratio  = $dispo > 0 ? max(0, min(1, $solde / $dispo)) : 0;
$fondY  = 142;                                  // bottom of the jar's inside
$hautY  = 44;                                   // top of the jar's inside
$niveau = round($fondY - $ratio * ($fondY - $hautY), 1);
?>
<div class="mois-entete">
  <nav class="mois-nav" aria-label="Changer de mois">
    <a href="/accueil?mois=<?= Format::moisDecale($mois, -1) ?>" class="mois-fleche" aria-label="Mois précédent">‹</a>
    <h1 class="mois-titre"><?= htmlspecialchars(ucfirst(Format::mois($mois))) ?></h1>
    <a href="/accueil?mois=<?= Format::moisDecale($mois, 1) ?>" class="mois-fleche" aria-label="Mois suivant">›</a>
    <?php if (!$courant): ?>
      <a href="/accueil" class="mois-aujourdhui">Revenir à ce mois-ci</a>
    <?php endif; ?>
  </nav>

  <p class="epargne-pastille">
    <span>Épargne</span>
    <strong><?= Format::ar($epargneTotale) ?></strong>
  </p>
</div>

<?php if (!empty($erreur)): ?>
  <p class="alerte" role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<?php if ($budget): ?>
  <section class="reste<?= $solde < 0 ? ' reste-depasse' : '' ?>" aria-labelledby="titre-reste">
    <svg class="tirelire" viewBox="0 0 120 150" role="img"
         aria-label="Tirelire remplie à <?= (int) round($ratio * 100) ?> %">
      <defs>
        <clipPath id="bocal"><path d="M30 34 h60 v8 c12 6 16 18 16 34 v46 c0 12-8 20-20 20 H34 c-12 0-20-8-20-20 V76 c0-16 4-28 16-34z"/></clipPath>
        <pattern id="pieces" width="18" height="9" patternUnits="userSpaceOnUse" y="<?= $niveau ?>">
          <ellipse cx="9" cy="5" rx="8" ry="3.4" class="piece"/>
        </pattern>
      </defs>
      <g clip-path="url(#bocal)">
        <g class="tirelire-contenu">
          <rect x="0" y="<?= $niveau ?>" width="120" height="<?= 160 - $niveau ?>" class="tirelire-or"/>
          <rect x="0" y="<?= $niveau ?>" width="120" height="<?= 160 - $niveau ?>" fill="url(#pieces)"/>
        </g>
      </g>
      <path d="M30 34 h60 v8 c12 6 16 18 16 34 v46 c0 12-8 20-20 20 H34 c-12 0-20-8-20-20 V76 c0-16 4-28 16-34z" class="tirelire-verre"/>
      <path d="M24 70 c-1 14 0 34 3 46" class="tirelire-reflet"/>
      <rect x="26" y="22" width="68" height="14" rx="4" class="tirelire-couvercle"/>
      <rect x="50" y="26" width="20" height="4" rx="2" class="tirelire-fente"/>
    </svg>

    <div class="reste-texte">
      <p class="reste-label" id="titre-reste">
        <?php if ($solde < 0): ?>
          <?= $cloture ? 'Budget dépassé de' : 'Tu as dépassé de' ?>
        <?php elseif ($cloture): ?>
          Il est resté
        <?php else: ?>
          Il te reste
        <?php endif; ?>
      </p>
      <p class="reste-montant"><?= Format::ar($solde < 0 ? -$solde : $solde) ?></p>
      <p class="reste-sur">
        sur <?= Format::ar($dispo) ?> pour <?= htmlspecialchars($nomMois) ?>
        <?php if ($report > 0): ?>
          <span class="reste-detail">(<?= Format::ar((int) $budget['montant']) ?> + <?= Format::ar($report) ?> d’épargne)</span>
        <?php endif; ?>
      </p>

      <p class="reste-note">
        <?php if ($cloture): ?>
          <span class="badge">Mois clôturé</span>
          <?php if ($solde > 0): ?>
            <mark><?= Format::ar($solde) ?></mark> sont partis dans ton épargne.
          <?php else: ?>
            Rien n’a été épargné ce mois-là.
          <?php endif; ?>
        <?php elseif ($solde > 0): ?>
          Si tu ne dépenses plus rien, tu épargneras <mark><?= Format::ar($solde) ?></mark> à la fin du mois.
        <?php elseif ($solde === 0): ?>
          Tout le budget est dépensé.
        <?php else: ?>
          Rien ne sera épargné ce mois-ci.
        <?php endif; ?>
      </p>
    </div>
  </section>

  <?php if (!$cloture): ?>
    <section class="noter" aria-labelledby="titre-noter">
      <h2 id="titre-noter">Noter une dépense</h2>
      <form method="post" action="/depenses" class="noter-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="champ champ-description">
          <label for="description">Quoi ?</label>
          <input type="text" id="description" name="description" placeholder="Nouilles instantanées x5" maxlength="120" required>
        </div>
        <div class="champ champ-montant">
          <label for="montant">Combien ?</label>
          <div class="saisie-ar">
            <input type="number" id="montant" name="montant" min="1" step="1" inputmode="numeric" placeholder="2 500" required>
            <span aria-hidden="true">Ar</span>
          </div>
        </div>
        <div class="champ champ-date">
          <label for="date">Quand ?</label>
          <input type="date" id="date" name="date" value="<?= htmlspecialchars($dateDefaut) ?>"
                 min="<?= $mois ?>-01" max="<?= date('Y-m-t', strtotime($mois . '-01')) ?>" required>
        </div>
        <button class="bouton bouton-plein">Noter</button>
      </form>
    </section>
  <?php endif; ?>

  <section class="carnet" aria-labelledby="titre-carnet">
    <h2 id="titre-carnet">Dépenses de <?= htmlspecialchars($nomMois) ?></h2>

    <?php if (empty($mouvements)): ?>
      <p class="carnet-vide">
        <?= $cloture ? 'Aucune dépense ce mois-là.' : 'Aucune dépense notée pour l’instant. La première se note juste au-dessus.' ?>
      </p>
    <?php else: ?>
      <ul class="carnet-lignes">
        <?php foreach ($mouvements as $m): ?>
          <li class="ligne<?= $m['annulee'] ? ' ligne-annulee' : '' ?>">
            <span class="ligne-date"><?= htmlspecialchars(Format::jour((string) $m['date_mouvement'])) ?></span>
            <span class="ligne-quoi">
              <?= htmlspecialchars((string) $m['description']) ?>
              <?php if ($m['annulee']): ?><span class="badge">Annulée</span><?php endif; ?>
            </span>
            <span class="ligne-montant<?= $m['montant'] < 0 ? ' neg' : ' pos' ?>"><?= Format::ar((int) $m['montant'], true) ?></span>
            <span class="ligne-action">
              <?php if (!$m['annulee'] && !$cloture): ?>
                <form method="post" action="/depenses/<?= (int) $m['id_mouvement'] ?>/annuler">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">
                  <button class="lien lien-discret">Annuler<span class="sr-only"> « <?= htmlspecialchars((string) $m['description']) ?> »</span></button>
                </form>
              <?php endif; ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <?php if (!$cloture && !$passe): ?>
    <details class="reglage">
      <summary>Modifier le budget de <?= htmlspecialchars($nomMois) ?></summary>
      <?php include __DIR__ . '/partials/budget_form.php'; ?>
    </details>
  <?php endif; ?>

<?php elseif (!$passe): ?>
  <section class="depart" aria-labelledby="titre-depart">
    <h2 id="titre-depart">Combien as-tu pour <?= htmlspecialchars($nomMois) ?> ?</h2>
    <p>Indique ton argent de poche du mois. Tu pourras le modifier tant que le mois n’est pas fini.</p>
    <?php include __DIR__ . '/partials/budget_form.php'; ?>
  </section>

<?php else: ?>
  <section class="depart">
    <h2>Pas de budget en <?= htmlspecialchars($nomMois) ?></h2>
    <p>Ce mois est terminé et aucun budget n’avait été fixé.</p>
    <a href="/accueil" class="bouton">Revenir à ce mois-ci</a>
  </section>
<?php endif; ?>
