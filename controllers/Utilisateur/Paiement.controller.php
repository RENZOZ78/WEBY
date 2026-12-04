<?php
  require_once("./controllers/MainController.controller.php");
  require_once("./models/Supervision/Journal.class.php");
  require_once("./models/Espace/Espace.model.php");
  require_once("./models/Paiement/Paiement.model.php");
  require_once("./models/Paiement/Stripe.class.php");

  /**
   * Reglement des projets par le client : accord du devis (+ acompte), validation du travail (+ solde),
   * page de paiement Stripe, retour de Stripe et webhook (confirmation envoyee par Stripe au serveur).
   */
  class PaiementController extends MainController{

    private $espaceManager;
    private $paiementManager;

    public function __construct(){
      $this->espaceManager = new EspaceManager();
      $this->paiementManager = new PaiementManager();
    }

    private function login(){
      return $_SESSION['profil']['login'];
    }

    //projet du client connecte, avec un montant fixe
    private function projetClient($id){
      $projet = $this->espaceManager->getProjet($id, $this->login());
      if(!$projet) throw new Exception("Ce projet n'existe pas");
      return $projet;
    }

    private function retourProjet($projet){
      Toolbox::redirection("compte/projet/".(int)$projet['id']);
    }

    private function notifierAgence($sujet, $corps){
      $config = require("config/config.php");
      Toolbox::envoyerMail($config['mail_contact'], $sujet, $corps);
    }

    /* ---------- Actions du client ---------- */

    //le client accepte le devis ; s'il y a un acompte, il part le payer
    public function accepterDevis($id){
      $projet = $this->projetClient($id);
      if((int)$projet['montant'] <= 0){
        Toolbox::ajouterMessageAlerte("Le montant de ce projet n'est pas encore fixé.", Toolbox::COULEUR_ORANGE);
        $this->retourProjet($projet);
      }
      if($this->paiementManager->bdAccepterDevis($projet['id'])){
        Journal::ajouter("devis_accepte", "projet n°".$projet['id']." · ".$projet['titre']." · ".PaiementManager::euros($projet['montant']));
        $this->notifierAgence("Devis accepté : ".html_entity_decode($projet['titre']),
          "Le client ".html_entity_decode($projet['login'])." a accepté le devis du projet « ".html_entity_decode($projet['titre'])." » (".PaiementManager::euros($projet['montant']).").\n\n"
          ."Voir le projet : ".URL."administration/projet/".$projet['id']);
      }
      $etat = $this->paiementManager->getEtat($projet);
      if($etat['acompte_du']){
        $this->demarrerPaiement($projet, "acompte", $etat['acompte']);
      }
      Toolbox::ajouterMessageAlerte("Merci, votre accord est enregistré. Nous démarrons votre projet.", Toolbox::COULEUR_VERTE);
      $this->retourProjet($projet);
    }

    //le client valide le travail termine ; s'il reste un solde, il part le payer
    public function validerTravail($id, $confirmation){
      $projet = $this->projetClient($id);
      if((int)$projet['etape'] < 3){
        Toolbox::ajouterMessageAlerte("Le projet n'est pas encore prêt à être validé.", Toolbox::COULEUR_ORANGE);
        $this->retourProjet($projet);
      }
      if($confirmation !== "1"){
        Toolbox::ajouterMessageAlerte("Cochez la case pour confirmer que vous validez le travail.", Toolbox::COULEUR_ROUGE);
        $this->retourProjet($projet);
      }
      if($this->paiementManager->bdValiderTravail($projet['id'])){
        Journal::ajouter("travail_valide", "projet n°".$projet['id']." · ".$projet['titre']);
        $this->notifierAgence("Travail validé : ".html_entity_decode($projet['titre']),
          "Le client ".html_entity_decode($projet['login'])." a validé le travail du projet « ".html_entity_decode($projet['titre'])." ».\n\n"
          ."Voir le projet : ".URL."administration/projet/".$projet['id']);
      }
      $etat = $this->paiementManager->getEtat($projet);
      if(!$etat['regle']){
        $this->demarrerPaiement($projet, "solde", $etat['reste']);
      }
      $this->paiementManager->bdLivrer($projet['id']);
      Toolbox::ajouterMessageAlerte("Merci pour votre validation : vos livrables sont disponibles ci-dessous.", Toolbox::COULEUR_VERTE);
      $this->retourProjet($projet);
    }

    //(re)lance le paiement de ce qui est du : acompte apres l'accord, solde apres la validation
    public function payer($id){
      $projet = $this->projetClient($id);
      $etat = $this->paiementManager->getEtat($projet);
      if($projet['accord_at'] && $etat['acompte_du'] && !$projet['valide_at']){
        $this->demarrerPaiement($projet, "acompte", $etat['acompte']);
      }
      if($projet['valide_at'] && !$etat['regle']){
        $this->demarrerPaiement($projet, "solde", $etat['reste']);
      }
      Toolbox::ajouterMessageAlerte("Aucun paiement n'est attendu pour ce projet pour le moment.", Toolbox::COULEUR_ORANGE);
      $this->retourProjet($projet);
    }

    //cree le paiement et envoie le client sur la page de paiement Stripe (ou explique le virement)
    private function demarrerPaiement($projet, $type, $montant){
      if(!Stripe::estConfigure()){
        Toolbox::ajouterMessageAlerte("Votre accord est enregistré. Le paiement en ligne n'est pas encore ouvert : nous vous envoyons les coordonnées pour régler par virement (".PaiementManager::euros($montant).").", Toolbox::COULEUR_ORANGE);
        $this->retourProjet($projet);
      }
      try {
        $paiement = $this->paiementManager->bdCreerPaiement($projet, $type, $montant);
        $mail = html_entity_decode((string)($projet['mail'] ?? ""));
        $session = Stripe::creerSession($paiement,
          PaiementManager::TYPES[$type]." — ".html_entity_decode($projet['titre']),
          filter_var($mail, FILTER_VALIDATE_EMAIL) ? $mail : null,
          URL."compte/paiement_retour?session_id={CHECKOUT_SESSION_ID}",
          URL."compte/projet/".$projet['id']."?paiement=annule");
        $this->paiementManager->bdAssocierSession($paiement['id'], $session['id']);
        header("Location: ".$session['url'], true, 303);
        exit();
      } catch (Exception $e) {
        error_log("Paiement : ".$e->getMessage());
        Journal::ajouter("paiement_erreur", "projet n°".$projet['id']." · ".mb_substr($e->getMessage(), 0, 150));
        Toolbox::ajouterMessageAlerte("Le paiement en ligne est momentanément indisponible. Réessayez dans quelques minutes ou contactez-nous.", Toolbox::COULEUR_ROUGE);
        $this->retourProjet($projet);
      }
    }

    /* ---------- Confirmation du paiement ---------- */

    //retour du client apres paiement : la session est relue chez Stripe (jamais crue sur parole)
    public function retour($sessionId){
      try {
        $session = Stripe::lireSession($sessionId);
        $paiement = $this->confirmerSession($session);
      } catch (Exception $e) {
        error_log("Retour de paiement : ".$e->getMessage());
        $paiement = null;
      }
      if(!$paiement || $paiement['login'] !== $this->login()){
        Toolbox::ajouterMessageAlerte("Nous n'avons pas pu confirmer ce paiement. S'il a été débité, il apparaîtra sous quelques minutes ; sinon, contactez-nous.", Toolbox::COULEUR_ORANGE);
        Toolbox::redirection("compte/projets");
      }
      if($paiement['statut'] === "paye"){
        Toolbox::ajouterMessageAlerte($paiement['type'] === "solde" ? "Paiement reçu, merci ! Vos livrables sont disponibles." : "Acompte reçu, merci ! Nous démarrons votre projet.", Toolbox::COULEUR_VERTE);
      }else{
        Toolbox::ajouterMessageAlerte("Votre paiement est en cours de traitement : il sera confirmé automatiquement.", Toolbox::COULEUR_ORANGE);
      }
      Toolbox::redirection("compte/projet/".(int)$paiement['projet_id']);
    }

    //webhook : Stripe previent le serveur d'un paiement (meme si le client a ferme la page) ; signature verifiee
    public function webhook(){
      $contenu = (string)file_get_contents("php://input");
      if(!Stripe::verifierSignature($contenu, (string)($_SERVER['HTTP_STRIPE_SIGNATURE'] ?? ""), Stripe::secretWebhook())){
        http_response_code(400);
        exit();
      }
      $evenement = json_decode($contenu, true);
      $type = $evenement['type'] ?? "";
      if(in_array($type, ["checkout.session.completed", "checkout.session.async_payment_succeeded"], true)){
        try {
          $this->confirmerSession($evenement['data']['object'] ?? []);
        } catch (Exception $e) {
          error_log("Webhook Stripe : ".$e->getMessage());
          http_response_code(500);
          exit();
        }
      }
      http_response_code(200);
      exit();
    }

    //enregistre un paiement Stripe confirme (montant et devise controles) ; renvoie le paiement a jour, ou null
    private function confirmerSession($session){
      $paiement = $this->paiementManager->getPaiementParSession((string)($session['id'] ?? ""));
      if(!$paiement || (string)($session['metadata']['paiement_id'] ?? "") !== (string)$paiement['id']) return null;
      if(($session['payment_status'] ?? "") !== "paid") return $paiement;
      if((int)($session['amount_total'] ?? -1) !== (int)$paiement['montant'] || strtolower((string)($session['currency'] ?? "")) !== "eur"){
        Journal::ajouter("paiement_erreur", "montant reçu différent · paiement n°".$paiement['id'], $paiement['login']);
        return $paiement;
      }
      $reference = is_string($session['payment_intent'] ?? null) ? $session['payment_intent'] : null;
      if($this->paiementManager->bdMarquerPaye($paiement['id'], $reference)){
        $this->apresPaiement($paiement);
      }
      return $this->paiementManager->getPaiement($paiement['id']);
    }

    //paiement encaisse : journal, mails, livraison si le projet est valide et entierement regle
    private function apresPaiement($paiement){
      $projet = $this->espaceManager->getProjet($paiement['projet_id']);
      if(!$projet) return;
      Journal::ajouter("paiement_recu", PaiementManager::TYPES[$paiement['type']]." · ".PaiementManager::euros($paiement['montant'])." · projet n°".$projet['id']." · ".$projet['titre'], $paiement['login']);
      $etat = $this->paiementManager->getEtat($projet);
      $livre = $etat['regle'] && $projet['valide_at'];
      if($livre) $this->paiementManager->bdLivrer($projet['id']);
      $titre = html_entity_decode($projet['titre']);
      $this->notifierAgence("Paiement reçu : ".PaiementManager::euros($paiement['montant'])." — ".$titre,
        PaiementManager::TYPES[$paiement['type']]." de ".PaiementManager::euros($paiement['montant'])." payé en ligne par ".html_entity_decode($projet['login'])." pour « ".$titre." ».\n\n"
        ."Voir le projet : ".URL."administration/projet/".$projet['id']);
      $mail = html_entity_decode((string)($projet['mail'] ?? ""));
      if(filter_var($mail, FILTER_VALIDATE_EMAIL)){
        Toolbox::envoyerMail($mail, "Paiement reçu — ".$titre,
          "Bonjour,\n\nNous avons bien reçu votre paiement de ".PaiementManager::euros($paiement['montant'])." pour « ".$titre." ». Merci !\n\n"
          .($livre ? "Vos livrables sont disponibles dans votre espace : " : "Suivez l'avancement dans votre espace : ").URL."compte/projet/".$projet['id']."\n\nL'équipe WebyCloudy");
      }
    }

    public function pageErreur($msg, $code = 404){
      parent::pageErreur($msg, $code);
    }
  }
