<?php
  /**
   * Appels a l'API Stripe (paiement en ligne), sans bibliotheque externe.
   * Le paiement se fait sur la page securisee de Stripe (Checkout) : aucune donnee bancaire ne passe par le site.
   * Cles dans config/config.local.php : stripe_secret_key (sk_...) et stripe_webhook_secret (whsec_...).
   */
  class Stripe{

    private static function config(){
      return require(__DIR__."/../../config/config.php");
    }

    //paiement en ligne disponible (cle secrete renseignee)
    public static function estConfigure(){
      return trim((string)(self::config()['stripe_secret_key'] ?? "")) !== "";
    }

    //appel a l'API ; renvoie la reponse decodee, leve une Exception en cas d'erreur
    private static function appel($methode, $chemin, $params = []){
      $config = self::config();
      $url = rtrim($config['stripe_api'] ?? "https://api.stripe.com/v1/", "/")."/".ltrim($chemin, "/");
      $ch = curl_init();
      $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => trim((string)$config['stripe_secret_key']).":",
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => ["Stripe-Version: 2024-06-20"],
      ];
      if($methode === "POST"){
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = http_build_query($params);
      }elseif($params){
        $url .= "?".http_build_query($params);
      }
      $options[CURLOPT_URL] = $url;
      curl_setopt_array($ch, $options);
      $reponse = curl_exec($ch);
      $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
      $erreur = curl_error($ch);
      curl_close($ch);
      if($reponse === false) throw new Exception("Stripe injoignable : ".$erreur);
      $donnees = json_decode($reponse, true);
      if($code >= 400 || !is_array($donnees)){
        throw new Exception("Erreur Stripe (".$code.") : ".($donnees['error']['message'] ?? "réponse invalide"));
      }
      return $donnees;
    }

    //cree la page de paiement (Checkout) d'un paiement ; renvoie ["id" => …, "url" => …]
    public static function creerSession($paiement, $libelle, $mailClient, $urlRetour, $urlAnnulation){
      $session = self::appel("POST", "checkout/sessions", [
        "mode" => "payment",
        "locale" => "fr",
        "customer_email" => $mailClient,
        "client_reference_id" => (string)$paiement['id'],
        "success_url" => $urlRetour,
        "cancel_url" => $urlAnnulation,
        "line_items" => [[
          "quantity" => 1,
          "price_data" => [
            "currency" => "eur",
            "unit_amount" => (int)$paiement['montant'],
            "product_data" => ["name" => mb_substr($libelle, 0, 250)],
          ],
        ]],
        "metadata" => ["paiement_id" => (string)$paiement['id'], "projet_id" => (string)$paiement['projet_id']],
        "payment_intent_data" => ["description" => mb_substr($libelle, 0, 250)],
      ]);
      if(empty($session['id']) || empty($session['url'])) throw new Exception("Stripe n'a pas renvoyé de page de paiement");
      return ["id" => $session['id'], "url" => $session['url']];
    }

    public static function lireSession($sessionId){
      if(!preg_match('/^cs_[A-Za-z0-9_]+$/', (string)$sessionId)) throw new Exception("Session de paiement invalide");
      return self::appel("GET", "checkout/sessions/".$sessionId);
    }

    //verifie la signature d'un appel du webhook Stripe (en-tete Stripe-Signature : t=…,v1=…)
    public static function verifierSignature($contenu, $entete, $secret, $tolerance = 300){
      if($secret === "" || $entete === "") return false;
      $horodatage = null;
      $signatures = [];
      foreach(explode(",", $entete) as $morceau){
        $parties = explode("=", trim($morceau), 2);
        if(count($parties) !== 2) continue;
        if($parties[0] === "t") $horodatage = $parties[1];
        if($parties[0] === "v1") $signatures[] = $parties[1];
      }
      if(!ctype_digit((string)$horodatage) || abs(time() - (int)$horodatage) > $tolerance) return false;
      $attendue = hash_hmac("sha256", $horodatage.".".$contenu, $secret);
      foreach($signatures as $signature){
        if(hash_equals($attendue, $signature)) return true;
      }
      return false;
    }

    public static function secretWebhook(){
      return trim((string)(self::config()['stripe_webhook_secret'] ?? ""));
    }
  }
