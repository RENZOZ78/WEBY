<?php
  /* Reglement du projet vu par le client : accord du devis (+ acompte), validation du travail (+ solde)
     $projet, $reglement (PaiementManager::getEtat), $paiement_en_ligne (Stripe configure) */
  $r = $reglement;
  $avecMontant = $r['montant'] > 0;
  $etape = (int)$projet['etape'];
  if(!$avecMontant && ($etape < 3 || $projet['valide_at'])) return;
  $pctAcompte = (int)$projet['acompte_pct'];
?>
<div class="dash-card mb-4 reglement">
  <h2><span><i class="fas fa-file-signature"></i>Accord et règlement</span>
    <?php if($avecMontant && $r['regle']) : ?><span class="status-badge ok"><i class="fas fa-circle-check"></i>Réglé</span><?php endif; ?></h2>

  <?php if($avecMontant) : ?>
    <div class="reglement-montants">
      <div><span><?= PaiementManager::euros($r['montant']) ?></span>montant TTC</div>
      <?php if($r['acompte'] > 0) : ?><div><span><?= PaiementManager::euros($r['acompte']) ?></span>acompte (<?= $pctAcompte ?> %)</div><?php endif; ?>
      <div><span><?= PaiementManager::euros($r['paye']) ?></span>déjà réglé</div>
      <div><span><?= PaiementManager::euros($r['reste']) ?></span>reste à régler</div>
    </div>
  <?php endif; ?>

  <?php if($avecMontant && !$projet['accord_at']) : ?>
    <!-- 1. accord du devis -->
    <p class="mb-3">Lisez le devis dans les documents du projet. Votre accord lance le travail<?= $r['acompte'] > 0 ? ", avec le règlement de l'acompte" : "" ?>.</p>
    <form method="post" action="<?= URL ?>compte/accepterDevis" data-confirm="Confirmer votre accord sur le devis de <?= PaiementManager::euros($r['montant']) ?> ?">
      <?= Securite::csrfField() ?>
      <input type="hidden" name="projet_id" value="<?= (int)$projet['id'] ?>">
      <button type="submit" class="btn btn-gold w-100"><i class="fas fa-handshake me-2"></i>J'accepte le devis<?= $r['acompte'] > 0 ? " et je règle l'acompte (".PaiementManager::euros($r['acompte']).")" : "" ?></button>
    </form>

  <?php elseif($avecMontant && $r['acompte_du'] && !$projet['valide_at']) : ?>
    <!-- 2. acompte en attente -->
    <p class="reglement-ok"><i class="fas fa-circle-check"></i>Devis accepté le <?= Toolbox::dateFr($projet['accord_at']) ?>.</p>
    <?php if($paiement_en_ligne) : ?>
      <form method="post" action="<?= URL ?>compte/payer">
        <?= Securite::csrfField() ?>
        <input type="hidden" name="projet_id" value="<?= (int)$projet['id'] ?>">
        <button type="submit" class="btn btn-gold w-100"><i class="fas fa-credit-card me-2"></i>Régler l'acompte (<?= PaiementManager::euros($r['acompte']) ?>)</button>
      </form>
    <?php else : ?>
      <p class="text-muted-wc mb-0">Acompte à régler : <?= PaiementManager::euros($r['acompte']) ?>. Nous vous envoyons les coordonnées pour le virement.</p>
    <?php endif; ?>

  <?php elseif($etape >= 3 && !$projet['valide_at']) : ?>
    <!-- 3. validation du travail -->
    <?php if($projet['accord_at']) : ?><p class="reglement-ok"><i class="fas fa-circle-check"></i>Devis accepté le <?= Toolbox::dateFr($projet['accord_at']) ?>.</p><?php endif; ?>
    <p class="mb-3">Votre projet est prêt. Consultez l'aperçu dans les documents ci-contre, puis validez le travail<?= $r['reste'] > 0 ? " pour recevoir vos livrables après le règlement du solde" : " pour recevoir vos livrables" ?>.</p>
    <form method="post" action="<?= URL ?>compte/validerTravail" class="needs-validation" novalidate>
      <?= Securite::csrfField() ?>
      <input type="hidden" name="projet_id" value="<?= (int)$projet['id'] ?>">
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" value="1" id="confirmation" name="confirmation" required>
        <label class="form-check-label" for="confirmation">J'ai vérifié le travail présenté et je le valide.</label>
        <div class="invalid-feedback">Cochez la case pour valider.</div>
      </div>
      <button type="submit" class="btn btn-gold w-100"><i class="fas fa-check-double me-2"></i>Valider le travail<?= $r['reste'] > 0 && $paiement_en_ligne ? " et régler le solde (".PaiementManager::euros($r['reste']).")" : "" ?></button>
    </form>

  <?php elseif($avecMontant && !$r['regle']) : ?>
    <!-- 4. solde en attente -->
    <p class="reglement-ok"><i class="fas fa-circle-check"></i>Travail validé le <?= Toolbox::dateFr($projet['valide_at']) ?>.</p>
    <?php if($paiement_en_ligne) : ?>
      <form method="post" action="<?= URL ?>compte/payer">
        <?= Securite::csrfField() ?>
        <input type="hidden" name="projet_id" value="<?= (int)$projet['id'] ?>">
        <button type="submit" class="btn btn-gold w-100"><i class="fas fa-credit-card me-2"></i>Régler le solde (<?= PaiementManager::euros($r['reste']) ?>) et recevoir mes livrables</button>
      </form>
    <?php else : ?>
      <p class="text-muted-wc mb-0">Solde à régler : <?= PaiementManager::euros($r['reste']) ?>. Vos livrables seront débloqués dès réception du virement.</p>
    <?php endif; ?>

  <?php elseif($avecMontant) : ?>
    <!-- 5. projet regle -->
    <p class="reglement-ok mb-0"><i class="fas fa-circle-check"></i>Projet réglé, merci ! Vos livrables sont disponibles dans les documents.</p>
  <?php endif; ?>

  <?php $payes = array_filter($r['paiements'], fn($p) => $p['statut'] === "paye"); ?>
  <?php if($payes) : ?>
    <ul class="reglement-liste">
      <?php foreach($payes as $p) : ?>
        <li><span><?= PaiementManager::TYPES[$p['type']] ?? "" ?> · <?= Toolbox::dateFr($p['paye_at'], false) ?></span><strong><?= PaiementManager::euros($p['montant']) ?></strong></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php if($avecMontant && $paiement_en_ligne && !$r['regle']) : ?>
    <p class="reglement-note"><i class="fas fa-lock me-1"></i>Paiement sécurisé par carte avec Stripe : vos coordonnées bancaires ne passent pas par notre site.</p>
  <?php endif; ?>
</div>
