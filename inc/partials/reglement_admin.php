<?php
  /* Suivi du reglement d'un projet (administration) : $projet, $reglement, $paiement_en_ligne */
  $r = $reglement;
?>
<div class="dash-card mb-4 reglement">
  <h2><span><i class="fas fa-file-invoice-dollar"></i>Accord et règlement</span>
    <?php if($r['montant'] > 0) : ?><span class="status-badge <?= $r['regle'] ? "ok" : "en_cours" ?>"><?= $r['regle'] ? "Réglé" : "Reste ".PaiementManager::euros($r['reste']) ?></span><?php endif; ?></h2>
  <?php if($r['montant'] <= 0) : ?>
    <p class="text-muted-wc mb-0">Aucun montant : indiquez celui du devis dans le formulaire pour que le client puisse l'accepter, régler en ligne, et pour verrouiller les livrables finaux jusqu'au paiement.</p>
  <?php else : ?>
    <div class="reglement-montants">
      <div><span><?= PaiementManager::euros($r['montant']) ?></span>montant TTC</div>
      <div><span><?= $r['acompte'] > 0 ? PaiementManager::euros($r['acompte']) : "—" ?></span>acompte (<?= (int)$projet['acompte_pct'] ?> %)</div>
      <div><span><?= PaiementManager::euros($r['paye']) ?></span>encaissé</div>
      <div><span><?= PaiementManager::euros($r['reste']) ?></span>reste</div>
    </div>
    <ul class="reglement-etapes">
      <li class="<?= $projet['accord_at'] ? "ok" : "" ?>"><i class="fas <?= $projet['accord_at'] ? "fa-circle-check" : "fa-circle" ?>"></i>Devis accepté<?= $projet['accord_at'] ? " le ".Toolbox::dateFr($projet['accord_at']) : " : en attente du client" ?></li>
      <?php if($r['acompte'] > 0) : ?><li class="<?= !$r['acompte_du'] ? "ok" : "" ?>"><i class="fas <?= !$r['acompte_du'] ? "fa-circle-check" : "fa-circle" ?>"></i>Acompte <?= !$r['acompte_du'] ? "réglé" : "à régler" ?></li><?php endif; ?>
      <li class="<?= $projet['valide_at'] ? "ok" : "" ?>"><i class="fas <?= $projet['valide_at'] ? "fa-circle-check" : "fa-circle" ?>"></i>Travail validé<?= $projet['valide_at'] ? " le ".Toolbox::dateFr($projet['valide_at']) : " : passez l'étape à « Validation » et déposez un aperçu" ?></li>
      <li class="<?= $r['regle'] ? "ok" : "" ?>"><i class="fas <?= $r['regle'] ? "fa-circle-check" : "fa-circle" ?>"></i><?= $r['regle'] ? "Réglé : livrables finaux débloqués" : "Solde à régler : livrables finaux verrouillés" ?></li>
    </ul>
    <?php if(!$paiement_en_ligne) : ?>
      <p class="reglement-note"><i class="fas fa-circle-info me-1"></i>Paiement en ligne désactivé (clés Stripe absentes de <code>config.local.php</code>) : enregistrez les virements ci-dessous.</p>
    <?php endif; ?>

    <?php if($r['paiements']) : ?>
      <ul class="reglement-liste">
        <?php foreach($r['paiements'] as $p) : ?>
          <li class="<?= $p['statut'] !== "paye" ? "attente" : "" ?>">
            <span><?= PaiementManager::TYPES[$p['type']] ?? "" ?> · <?= PaiementManager::MOYENS[$p['moyen']] ?? "" ?> · <?= Toolbox::dateFr($p['paye_at'] ?: $p['created_at']) ?>
              <?php if($p['statut'] !== "paye") : ?><em><?= PaiementManager::STATUTS[$p['statut']] ?? "" ?></em><?php endif; ?></span>
            <strong><?= PaiementManager::euros($p['montant']) ?></strong>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if(!$r['regle']) : ?>
      <details class="reglement-manuel">
        <summary>Enregistrer un virement reçu</summary>
        <form method="post" action="<?= URL ?>administration/validation_reglement" class="mt-3" data-confirm="Enregistrer ce règlement comme reçu ?">
          <?= Securite::csrfField() ?>
          <input type="hidden" name="projet_id" value="<?= (int)$projet['id'] ?>">
          <div class="row g-2 mb-2">
            <div class="col-sm-4">
              <label class="form-label small" for="r-type">Type</label>
              <select class="form-select" id="r-type" name="type">
                <option value="acompte"<?= $r['acompte_du'] ? " selected" : "" ?>>Acompte</option>
                <option value="solde"<?= !$r['acompte_du'] ? " selected" : "" ?>>Solde</option>
              </select>
            </div>
            <div class="col-sm-4">
              <label class="form-label small" for="r-montant">Montant (€)</label>
              <input type="text" inputmode="decimal" class="form-control" id="r-montant" name="montant" required value="<?= PaiementManager::champMontant($r['acompte_du'] ? $r['acompte'] : $r['reste']) ?>">
            </div>
            <div class="col-sm-4">
              <label class="form-label small" for="r-moyen">Moyen</label>
              <select class="form-select" id="r-moyen" name="moyen"><option value="virement">Virement</option><option value="autre">Autre</option></select>
            </div>
          </div>
          <input type="text" class="form-control mb-2" name="reference" maxlength="120" placeholder="Référence (facultatif)">
          <button type="submit" class="btn btn-cyan btn-sm w-100"><i class="fas fa-check me-1"></i>Enregistrer le règlement</button>
        </form>
      </details>
    <?php endif; ?>
  <?php endif; ?>
</div>
