<div class="dash-card">
  <h2><span><i class="fas <?= $iconeWidget ?>"></i><?= $titreWidget ?></span><a href="<?= URL ?>supervision/activite?categorie=paiements&periode=<?= $periode ?>">Journal</a></h2>
  <div class="sv-kv">
    <div><span><?= PaiementManager::euros($paiements['encaisse']) ?></span>encaissé sur <?= SupervisionController::PERIODES[$periode] ?></div>
    <div><span><?= sv_nombre($paiements['nb']) ?></span>règlement(s)</div>
    <div><span><?= PaiementManager::euros($paiements['reste']) ?></span>reste à encaisser (projets chiffrés)</div>
    <div><span><?= sv_nombre($paiements['valides_non_regles']) ?></span>projet(s) validé(s) non réglé(s)</div>
  </div>
  <?php if(!empty($derniers_paiements)) : ?>
    <h3 class="sv-subtitle">Derniers règlements</h3>
    <?php foreach($derniers_paiements as $p) : ?>
      <div class="list-item">
        <span class="icon sv-cat-paiements"><i class="fas <?= $p['moyen'] === "stripe" ? "fa-credit-card" : "fa-building-columns" ?>"></i></span>
        <div class="txt">
          <a href="<?= URL ?>administration/projet/<?= (int)$p['projet_id'] ?>"><?= sv_txt($p['titre'] ?? "Projet supprimé") ?></a>
          <small><?= PaiementManager::TYPES[$p['type']] ?? "" ?> · <?= sv_txt($p['login']) ?> · <?= sv_depuis($p['paye_at']) ?></small>
        </div>
        <strong class="text-nowrap"><?= PaiementManager::euros($p['montant']) ?></strong>
      </div>
    <?php endforeach; ?>
  <?php else : ?>
    <p class="text-muted-wc mb-0 mt-3">Aucun règlement enregistré pour le moment.</p>
  <?php endif; ?>
</div>
