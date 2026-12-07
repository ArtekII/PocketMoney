<?php use app\utils\Format; ?>
<form method="post" action="/budget/definir" class="budget-form">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">

  <div class="budget-ligne">
    <div class="champ">
      <label for="budget-montant">Argent de poche du mois</label>
      <div class="saisie-ar saisie-ar-grande">
        <input type="number" id="budget-montant" name="montant" min="0" step="1" inputmode="numeric"
               placeholder="50 000" value="<?= htmlspecialchars((string) ($budget['montant'] ?? '')) ?>" required>
        <span aria-hidden="true">Ar</span>
      </div>
    </div>
    <button class="bouton bouton-plein"><?= $budget ? 'Enregistrer' : 'Fixer mon budget' ?></button>
  </div>

  <?php if ($epargnePrecedente !== null && $epargnePrecedente > 0): ?>
    <label class="case">
      <input type="checkbox" name="ajouter_epargne" value="1" <?= (int) ($budget['report_epargne'] ?? 0) > 0 ? 'checked' : '' ?>>
      <span>
        Ajouter les <mark><?= Format::ar($epargnePrecedente) ?></mark> économisés en <?= htmlspecialchars(Format::mois($moisPrecedent, false)) ?>
        <small>Sinon, ils restent dans ton épargne.</small>
      </span>
    </label>
  <?php endif; ?>
</form>
