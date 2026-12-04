<?php
  /* Ligne de document : $document, $lienDocument (url de telechargement), $actionSuppression (html optionnel)
     $document['acces'] : apercu / final (badge) ; $document['verrouille'] : livrable pas encore regle (cadenas) */
  $ext = strtolower(pathinfo($document['fichier'], PATHINFO_EXTENSION));
  $icone = $ext === "pdf" ? "fa-file-pdf" : (in_array($ext, ["jpg", "jpeg", "png"]) ? "fa-file-image" : (in_array($ext, ["xls", "xlsx", "ods"]) ? "fa-file-excel" : (in_array($ext, ["doc", "docx", "odt"]) ? "fa-file-word" : "fa-file-lines")));
  $classe = $ext === "pdf" ? "pdf" : (in_array($ext, ["jpg", "jpeg", "png"]) ? "img" : "");
?>
<div class="doc-item">
  <span class="icon <?= $classe ?>"><i class="fas <?= $icone ?>"></i></span>
  <div class="txt">
    <strong><?= $document['nom'] ?><?php if(($document['acces'] ?? "libre") === "apercu") : ?> <span class="doc-acces apercu"><i class="fas fa-eye"></i>Aperçu</span><?php elseif(($document['acces'] ?? "libre") === "final") : ?> <span class="doc-acces final"><i class="fas fa-<?= !empty($document['verrouille']) ? "lock" : "box-open" ?>"></i>Livrable</span><?php endif; ?></strong>
    <small><?= EspaceManager::CATEGORIES_DOCUMENT[$document['categorie']] ?? "Document" ?> · <?= Toolbox::tailleFichier($document['taille']) ?> · <?= Toolbox::dateFr($document['created_at'], false) ?><?= !empty($document['projet_titre']) ? " · ".$document['projet_titre'] : "" ?></small>
  </div>
  <?php if(!empty($document['verrouille'])) : ?>
    <span class="btn btn-light btn-sm disabled" aria-disabled="true" title="Disponible dès le règlement du projet"><i class="fas fa-lock me-1"></i>Après règlement</span>
  <?php else : ?>
    <a href="<?= $lienDocument ?>" class="btn btn-light btn-sm"><i class="fas fa-download me-1"></i>Télécharger</a>
  <?php endif; ?>
  <?= $actionSuppression ?? "" ?>
</div>
