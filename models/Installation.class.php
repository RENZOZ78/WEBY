<?php
  require_once("models/Model.class.php");

  /**
   * Installation automatique : au premier lancement, cree les tables (database.sql)
   * et le compte super administrateur defini dans la configuration.
   * Le fichier storage/.installed marque une installation terminee ; storage/.schema contient
   * la version du schema installee : l'augmenter (VERSION) cree les nouvelles tables au chargement suivant.
   */
  class Installation extends Model{

    private const MARQUEUR = "storage/.installed";
    private const SCHEMA = "storage/.schema";
    //2 : tables de supervision (visites, journal, preferences)
    //3 : mesure d'audience par le navigateur (pages_vues, pages_servies) et clics de contact (clics_contact)
    //4 : paiement des projets (table paiements, montant / acompte / accord / validation des projets, acces des documents)
    private const VERSION = 4;

    //colonnes ajoutees aux tables existantes (CREATE TABLE IF NOT EXISTS ne les ajoute pas) : table => [colonne => definition]
    private const COLONNES = [
      "projets" => [
        "montant" => "INT NOT NULL DEFAULT 0",
        "acompte_pct" => "TINYINT NOT NULL DEFAULT 0",
        "accord_at" => "DATETIME NULL",
        "valide_at" => "DATETIME NULL",
      ],
      "documents" => [
        "acces" => "VARCHAR(10) NOT NULL DEFAULT 'libre'",
      ],
    ];

    //n'interrompt jamais le site : tant que la base n'est pas configuree, seules les pages
    //qui en ont besoin echouent (les pages publiques restent accessibles)
    public static function verifier(){
      if(is_file(self::MARQUEUR) && (int)@file_get_contents(self::SCHEMA) >= self::VERSION) return;
      try {
        (new self())->installer();
      } catch (PDOException $e) {
        error_log("Installation en attente de la base de données : ".$e->getMessage());
      }
    }

    private function installer(){
      $bdd = $this->getBdd();
      //creation des tables (on ignore les instructions de creation/selection de base)
      $sql = file_get_contents("database.sql");
      $sql = preg_replace('/^\s*--.*$/m', '', $sql);
      foreach(array_filter(array_map('trim', explode(";", $sql))) as $instruction){
        if(preg_match('/^(CREATE DATABASE|USE)\b/i', $instruction)) continue;
        $bdd->exec($instruction);
      }
      //colonnes manquantes des tables creees par une version precedente
      foreach(self::COLONNES as $table => $colonnes){
        foreach($colonnes as $colonne => $definition){
          $stmt = $bdd->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
          $stmt->execute([$table, $colonne]);
          if((int)$stmt->fetchColumn() === 0) $bdd->exec("ALTER TABLE `".$table."` ADD COLUMN `".$colonne."` ".$definition);
        }
      }
      //compte super administrateur initial (mot de passe passe par htmlentities, comme a la connexion)
      $config = require("config/config.php");
      if($config['admin_login'] !== "" && $config['admin_password'] !== ""){
        $existe = (int)$bdd->query("SELECT COUNT(*) FROM utilisateur WHERE role = 'superAdministrateur'")->fetchColumn();
        if($existe === 0){
          $stmt = $bdd->prepare("INSERT INTO utilisateur (login, password, mail, is_valid, role, clef, image) VALUES (?, ?, ?, 1, 'superAdministrateur', 0, 'profils/profil.png')");
          $stmt->execute([htmlentities($config['admin_login']), password_hash(htmlentities($config['admin_password']), PASSWORD_DEFAULT), htmlentities($config['admin_mail']) ]);
        }
      }
      if(!is_dir("storage/documents")) mkdir("storage/documents", 0755, true);
      if(!is_file(self::MARQUEUR)) file_put_contents(self::MARQUEUR, date("c"));
      file_put_contents(self::SCHEMA, (string)self::VERSION);
    }
  }
