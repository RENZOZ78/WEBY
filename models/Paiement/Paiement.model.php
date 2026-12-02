<?php
  require_once("./models/MainManager.model.php");

  /**
   * Reglement des projets : acompte a l'accord du devis, solde a la validation du travail.
   * Les montants sont en centimes. Les livrables finaux d'un projet ne sont telechargeables
   * qu'une fois le projet entierement regle (ou si aucun montant n'est fixe).
   */
  class PaiementManager extends MainManager{

    public const TYPES = ["acompte" => "Acompte", "solde" => "Solde"];
    public const STATUTS = ["en_attente" => "En attente", "paye" => "Payé", "annule" => "Abandonné"];
    public const MOYENS = ["stripe" => "Carte (en ligne)", "virement" => "Virement", "autre" => "Autre"];

    //acces d'un document : libre (toujours), apercu (extrait montre avant paiement), final (apres paiement)
    public const ACCES_DOCUMENT = [
      "libre" => "Document (devis, facture…)",
      "apercu" => "Aperçu du travail",
      "final" => "Livrable final (après paiement)",
    ];

    private function requete($sql, $params = []){
      $stmt = $this->getBdd()->prepare($sql);
      $stmt->execute($params);
      return $stmt;
    }

    /* ---------- Montants ---------- */

    //"1 200,50 €" -> 120050 ; null si illisible
    public static function lireMontant($texte){
      $texte = str_replace(["€", " ", "\u{202F}", "\u{00A0}"], "", trim((string)$texte));
      if($texte === "") return 0;
      $texte = str_replace(",", ".", $texte);
      if(!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $texte)) return null;
      return (int)round((float)$texte * 100);
    }

    //120050 -> "1 200,50 €"
    public static function euros($centimes){
      $centimes = (int)$centimes;
      return number_format($centimes / 100, $centimes % 100 === 0 ? 0 : 2, ",", "\u{00A0}")."\u{00A0}€";
    }

    //120050 -> "1200,50" (champ de formulaire)
    public static function champMontant($centimes){
      if(!$centimes) return "";
      return number_format($centimes / 100, $centimes % 100 === 0 ? 0 : 2, ",", "");
    }

    /* ---------- Paiements ---------- */

    public function getPaiementsProjet($projetId){
      return $this->requete("SELECT * FROM paiements WHERE projet_id = ? ORDER BY created_at DESC, id DESC", [(int)$projetId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaiement($id){
      $paiement = $this->requete("SELECT * FROM paiements WHERE id = ?", [(int)$id])->fetch(PDO::FETCH_ASSOC);
      return $paiement ?: null;
    }

    public function getPaiementParSession($sessionId){
      $paiement = $this->requete("SELECT * FROM paiements WHERE stripe_session = ?", [(string)$sessionId])->fetch(PDO::FETCH_ASSOC);
      return $paiement ?: null;
    }

    //etat du reglement d'un projet (montants en centimes)
    public function getEtat($projet){
      $montant = (int)($projet['montant'] ?? 0);
      $paiements = $montant > 0 ? $this->getPaiementsProjet($projet['id']) : [];
      $paye = 0;
      $acomptePaye = false;
      foreach($paiements as $p){
        if($p['statut'] !== "paye") continue;
        $paye += (int)$p['montant'];
        if($p['type'] === "acompte") $acomptePaye = true;
      }
      $acompte = (int)round($montant * (int)($projet['acompte_pct'] ?? 0) / 100);
      $reste = max(0, $montant - $paye);
      return [
        "montant" => $montant,
        "acompte" => $acompte,
        "acompte_du" => $acompte > 0 && !$acomptePaye && $paye < $acompte,
        "paye" => $paye,
        "reste" => $reste,
        "regle" => $montant === 0 || $reste === 0,
        "paiements" => $paiements,
      ];
    }

    //livrables finaux debloques : aucun montant fixe, ou projet entierement regle
    public function livrablesDebloques($projet){
      return $this->getEtat($projet)['regle'];
    }

    //nouveau paiement en attente ; les tentatives precedentes du meme type, jamais payees, sont abandonnees
    public function bdCreerPaiement($projet, $type, $montant, $moyen = "stripe"){
      $this->requete("UPDATE paiements SET statut = 'annule' WHERE projet_id = ? AND type = ? AND statut = 'en_attente'", [(int)$projet['id'], $type]);
      $this->requete("INSERT INTO paiements (projet_id, login, type, montant, moyen) VALUES (?, ?, ?, ?, ?)", [(int)$projet['id'], $projet['login'], $type, (int)$montant, $moyen]);
      return $this->getPaiement((int)$this->getBdd()->lastInsertId());
    }

    public function bdAssocierSession($paiementId, $sessionId){
      $this->requete("UPDATE paiements SET stripe_session = ? WHERE id = ?", [$sessionId, (int)$paiementId]);
    }

    //marque le paiement paye ; renvoie false s'il l'etait deja (confirmation recue deux fois : retour et webhook)
    public function bdMarquerPaye($paiementId, $reference = null){
      return $this->requete("UPDATE paiements SET statut = 'paye', paye_at = NOW(), reference = COALESCE(?, reference) WHERE id = ? AND statut <> 'paye'", [$reference, (int)$paiementId])->rowCount() > 0;
    }

    //virement (ou autre moyen) recu, enregistre par l'agence
    public function bdEnregistrerReglement($projet, $type, $montant, $moyen, $reference){
      $this->requete("INSERT INTO paiements (projet_id, login, type, montant, statut, moyen, reference, paye_at) VALUES (?, ?, ?, ?, 'paye', ?, ?, NOW())",
        [(int)$projet['id'], $projet['login'], $type, (int)$montant, $moyen, $reference !== "" ? mb_substr($reference, 0, 255) : null]);
    }

    /* ---------- Projets ---------- */

    public function bdModifierTarif($projetId, $montant, $acomptePct){
      $this->requete("UPDATE projets SET montant = ?, acompte_pct = ? WHERE id = ?", [(int)$montant, max(0, min(100, (int)$acomptePct)), (int)$projetId]);
    }

    public function bdAccepterDevis($projetId){
      return $this->requete("UPDATE projets SET accord_at = NOW() WHERE id = ? AND accord_at IS NULL", [(int)$projetId])->rowCount() > 0;
    }

    public function bdValiderTravail($projetId){
      return $this->requete("UPDATE projets SET valide_at = NOW() WHERE id = ? AND valide_at IS NULL", [(int)$projetId])->rowCount() > 0;
    }

    //projet regle apres validation : passe a l'etape "Livre"
    public function bdLivrer($projetId){
      $this->requete("UPDATE projets SET etape = 4 WHERE id = ? AND etape < 4", [(int)$projetId]);
    }

    /* ---------- Supervision ---------- */

    //encaisse sur une periode, et reste a encaisser sur les projets en cours
    public function getStats($depuis){
      $ligne = $this->requete("SELECT COALESCE(SUM(montant), 0) AS encaisse, COUNT(*) AS nb FROM paiements WHERE statut = 'paye' AND paye_at >= ?", [$depuis])->fetch(PDO::FETCH_ASSOC);
      $attente = $this->requete("SELECT COALESCE(SUM(GREATEST(p.montant - COALESCE(r.paye, 0), 0)), 0) AS reste,
          SUM(p.valide_at IS NOT NULL AND p.montant > COALESCE(r.paye, 0)) AS valides_non_regles
        FROM projets p LEFT JOIN (SELECT projet_id, SUM(montant) AS paye FROM paiements WHERE statut = 'paye' GROUP BY projet_id) r ON r.projet_id = p.id
        WHERE p.montant > 0")->fetch(PDO::FETCH_ASSOC);
      return [
        "encaisse" => (int)$ligne['encaisse'],
        "nb" => (int)$ligne['nb'],
        "reste" => (int)$attente['reste'],
        "valides_non_regles" => (int)$attente['valides_non_regles'],
      ];
    }

    public function getDerniersPaiements($limite = 5){
      return $this->requete("SELECT pa.*, p.titre FROM paiements pa LEFT JOIN projets p ON p.id = pa.projet_id WHERE pa.statut = 'paye' ORDER BY pa.paye_at DESC LIMIT ".(int)$limite)->fetchAll(PDO::FETCH_ASSOC);
    }
  }
