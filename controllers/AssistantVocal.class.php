<?php
  require_once("./models/Supervision/Journal.class.php");
  require_once("./models/Espace/Espace.model.php");

  /**
   * Assistant vocal ElevenLabs : webhook « après l'appel » (post_call_transcription).
   *
   * ElevenLabs appelle https://webycloudy.com/webhook/elevenlabs à la fin de chaque conversation (voix ou texte).
   * La signature (en-tête ElevenLabs-Signature) est vérifiée avec le secret du webhook, puis la conversation devient
   * une demande dans l'administration (même circuit que le formulaire de contact), et l'agence est prévenue
   * par mail et par Telegram.
   *
   * Réglages (config/config.php, secrets UNIQUEMENT dans config/config.local.php sur le serveur) :
   *   assistant_vocal_agent_id   agent ElevenLabs autorisé (public)
   *   assistant_vocal_mail       adresse prévenue à chaque demande (vide = mail_contact)
   *   elevenlabs_webhook_secret  secret du webhook (ElevenLabs → Agents → Settings → Post-call webhook)
   *   telegram_bot_token         jeton du bot (@BotFather) — facultatif
   *   telegram_chat_id           conversation qui reçoit l'alerte — facultatif
   */
  class AssistantVocal{

    //tolérance sur l'horodatage de la signature (ElevenLabs peut renvoyer un webhook en échec)
    private const TOLERANCE_SECONDES = 1800;

    public static function recevoirWebhook(){
      $config = require("config/config.php");
      if($_SERVER['REQUEST_METHOD'] !== "POST") self::repondre(405, "Method Not Allowed");

      $corps = (string)file_get_contents("php://input");
      if(strlen($corps) > 2000000) self::repondre(413, "Too large");
      if(!self::signatureValide($corps, $_SERVER['HTTP_ELEVENLABS_SIGNATURE'] ?? "", (string)($config['elevenlabs_webhook_secret'] ?? ""))){
        Journal::ajouter("assistant_vocal_refuse", "signature invalide ou secret absent", "webhook");
        self::repondre(401, "Invalid signature");
      }

      $donnees = json_decode($corps, true);
      if(!is_array($donnees)) self::repondre(400, "Bad JSON");
      $d = $donnees['data'] ?? null;
      if(($donnees['type'] ?? "") !== "post_call_transcription" || !is_array($d) || empty($d['conversation_id'])){
        self::repondre(200, "ignored");
      }
      $agentAttendu = (string)($config['assistant_vocal_agent_id'] ?? "");
      if($agentAttendu !== "" && ($d['agent_id'] ?? "") !== $agentAttendu) self::repondre(200, "other agent");

      $demande = self::extraireDemande($d);
      $conversationId = mb_substr((string)$d['conversation_id'], 0, 100);

      //conversation sans prénom ni coordonnées (essai, visiteur parti) : notée, mais pas de demande
      $vide = $demande['prenom'] === "" && $demande['contact'] === "";
      $nom = trim($demande['prenom'].($demande['entreprise'] !== "" ? " (".$demande['entreprise'].")" : ""));
      $mail = filter_var($demande['contact'], FILTER_VALIDATE_EMAIL) ? $demande['contact'] : "";
      $sujet = "Assistant vocal : ".($demande['besoin'] !== "" ? $demande['besoin'] : "demande de rappel");
      $message = self::texteDemande($demande, $conversationId);

      //valeurs stockées échappées (comme le formulaire de contact), coupées à la taille des colonnes APRÈS échappement
      $enregistrement = $vide ? null : [
        "nom" => self::encoderTronquer($nom !== "" ? $nom : "Visiteur (assistant vocal)", 100),
        "mail" => self::encoderTronquer($mail, 150),
        "sujet" => self::encoderTronquer($sujet, 150),
        "message" => Securite::secureHTML($message),
      ];

      //une conversation = une demande, même si ElevenLabs renvoie le webhook ; tout ou rien (transaction)
      try {
        $id = (new EspaceManager())->bdEnregistrerAppelVocal($conversationId, $enregistrement);
      } catch (Throwable $e) {
        error_log("Assistant vocal : enregistrement impossible : ".$e->getMessage());
        self::repondre(500, "Storage error"); //ElevenLabs renverra le webhook
      }
      if($id === false) self::repondre(200, "duplicate");
      if($vide){
        Journal::ajouter("assistant_vocal_vide", "conversation sans coordonnées · ".$conversationId, "assistant_vocal");
        self::repondre(200, "stored");
      }
      Journal::ajouter("demande_vocale", "n°".$id." · ".mb_substr($nom, 0, 60)." · ".mb_substr($demande['besoin'], 0, 100), "assistant_vocal");

      $lien = URL."administration/demande/".$id;
      $destinataire = trim((string)($config['assistant_vocal_mail'] ?? "")) ?: $config['mail_contact'];
      $mailOk = Toolbox::envoyerMail($destinataire, "Assistant vocal : nouvelle demande de ".($nom !== "" ? $nom : "un visiteur"),
        "L'assistant vocal du site a reçu une nouvelle demande (n°".$id.").\n\n".$message."\n\nOuvrir la demande : ".$lien,
        $mail !== "" ? $mail : null);
      $telegram = self::envoyerTelegram($config, "Nouvelle demande WebyCloudy (assistant vocal) n°".$id."\n\n".$message."\n\n".$lien);
      if(!$mailOk) Journal::ajouter("assistant_vocal_alerte", "mail non parti · demande n°".$id, "assistant_vocal");
      if($telegram === false) Journal::ajouter("assistant_vocal_alerte", "Telegram non parti · demande n°".$id, "assistant_vocal");

      self::repondre(200, "ok");
    }

    //en-tête « t=<horodatage>,v0=<HMAC-SHA256 hexadécimal de "<t>.<corps>"> »
    public static function signatureValide($corps, $entete, $secret){
      if($secret === "" || $entete === "") return false;
      $t = ""; $v0 = "";
      foreach(explode(",", $entete) as $partie){
        $partie = trim($partie);
        if(str_starts_with($partie, "t=")) $t = substr($partie, 2);
        if(str_starts_with($partie, "v0=")) $v0 = substr($partie, 3);
      }
      if(!ctype_digit($t) || $v0 === "") return false;
      if(abs(time() - (int)$t) > self::TOLERANCE_SECONDES) return false;
      return hash_equals(hash_hmac("sha256", $t.".".$corps, $secret), $v0);
    }

    //champs recueillis par l'agent (ElevenLabs → Analyse → Collecte de données)
    private static function extraireDemande(array $d){
      $resultats = $d['analysis']['data_collection_results'] ?? [];
      $valeur = function($cle) use ($resultats){
        $v = $resultats[$cle]['value'] ?? null;
        if($v === null || is_array($v)) return "";
        $v = trim((string)$v);
        return in_array(mb_strtolower($v), ["none", "null", "n/a", "inconnu", "non renseigné"], true) ? "" : mb_substr($v, 0, 500);
      };
      return [
        "prenom" => $valeur("client_first_name"),
        "entreprise" => $valeur("company_name"),
        "metier" => $valeur("business_type"),
        "contact" => $valeur("contact_info"),
        "besoin" => $valeur("main_need"),
        "creneau" => $valeur("preferred_timeframe"),
        "resume" => mb_substr(trim((string)($d['analysis']['transcript_summary'] ?? "")), 0, 2000),
        "duree" => (int)($d['metadata']['call_duration_secs'] ?? 0),
      ];
    }

    //échappe comme Securite::secureHTML, puis raccourcit le texte d'origine jusqu'à tenir dans la colonne
    //(un accent ou une apostrophe prend plusieurs caractères une fois échappé ; aucune entité n'est coupée)
    public static function encoderTronquer($texte, $max){
      $texte = trim((string)$texte);
      $encode = Securite::secureHTML($texte);
      while(mb_strlen($encode) > $max && $texte !== ""){
        $texte = mb_substr($texte, 0, max(0, mb_strlen($texte) - max(1, intdiv(mb_strlen($encode) - $max, 8))));
        $encode = Securite::secureHTML($texte);
      }
      return $encode;
    }

    private static function texteDemande(array $x, $conversationId){
      $ligne = fn($etiquette, $valeur) => $etiquette." : ".($valeur !== "" ? $valeur : "non précisé");
      $texte = implode("\n", [
        $ligne("Prénom", $x['prenom']),
        $ligne("Entreprise", $x['entreprise']),
        $ligne("Métier", $x['metier']),
        $ligne("Coordonnées", $x['contact']),
        $ligne("Besoin", $x['besoin']),
        $ligne("Créneau de rappel souhaité", $x['creneau'])." — à confirmer par l'agence (agenda non relié)",
      ]);
      if($x['resume'] !== "") $texte .= "\n\nRésumé de la conversation :\n".$x['resume'];
      $texte .= "\n\n(Assistant vocal ElevenLabs · durée ".$x['duree']." s · réf. ".$conversationId.")";
      return $texte;
    }

    //renvoie null si Telegram n'est pas configuré, true si le message est parti, false sinon
    private static function envoyerTelegram(array $config, $texte){
      $jeton = trim((string)($config['telegram_bot_token'] ?? ""));
      $chat = trim((string)($config['telegram_chat_id'] ?? ""));
      if($jeton === "" || $chat === "" || !function_exists("curl_init")) return null;
      $ch = curl_init("https://api.telegram.org/bot".$jeton."/sendMessage");
      curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(["chat_id" => $chat, "text" => mb_substr($texte, 0, 4000), "disable_web_page_preview" => "true"]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 8,
      ]);
      $reponse = curl_exec($ch);
      $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);
      //ne jamais journaliser l'adresse appelée : elle contient le jeton du bot
      if($code !== 200) error_log("Assistant vocal : Telegram a répondu ".$code." ".mb_substr((string)$reponse, 0, 200));
      return $code === 200;
    }

    private static function repondre($code, $texte){
      http_response_code($code);
      header("Content-Type: text/plain; charset=UTF-8");
      header("X-Robots-Tag: noindex");
      echo $texte;
      exit();
    }
  }
