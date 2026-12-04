-- Schéma de la base WebyCloudy (MySQL / MariaDB)
-- Import : mysql -u root webycloudy < database.sql   (ou via phpMyAdmin)
-- Les tables sont créées seulement si elles n'existent pas : le script peut être rejoué sans risque.

CREATE DATABASE IF NOT EXISTS webycloudy CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE webycloudy;

-- Comptes (clients, administrateurs, super administrateur)
CREATE TABLE IF NOT EXISTS utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  mail VARCHAR(150) NOT NULL,
  is_valid TINYINT(1) NOT NULL DEFAULT 0,
  role VARCHAR(30) NOT NULL DEFAULT 'utilisateur',
  clef INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NOT NULL DEFAULT 'profils/profil.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Projets suivis dans l'espace client (un projet = une prestation vendue à un client)
-- etape : 1 = devis, 2 = en cours, 3 = validation, 4 = livré
-- montant : prix TTC en centimes (0 = pas de paiement en ligne) ; acompte_pct : part demandée à l'accord du devis
-- accord_at : devis accepté par le client ; valide_at : travail validé par le client
CREATE TABLE IF NOT EXISTS projets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL,
  titre VARCHAR(150) NOT NULL,
  type VARCHAR(40) NOT NULL DEFAULT 'autre',
  etape TINYINT NOT NULL DEFAULT 1,
  note TEXT NULL,
  montant INT NOT NULL DEFAULT 0,
  acompte_pct TINYINT NOT NULL DEFAULT 0,
  accord_at DATETIME NULL,
  valide_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_projets_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Documents déposés par l'agence pour un client (devis, factures, statuts, rapports…)
-- acces : libre (toujours téléchargeable), apercu (extrait montré avant paiement), final (livrable débloqué après paiement)
CREATE TABLE IF NOT EXISTS documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  projet_id INT NOT NULL,
  login VARCHAR(50) NOT NULL,
  nom VARCHAR(150) NOT NULL,
  fichier VARCHAR(255) NOT NULL,
  categorie VARCHAR(30) NOT NULL DEFAULT 'autre',
  acces VARCHAR(10) NOT NULL DEFAULT 'libre',
  taille INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_documents_projet (projet_id),
  INDEX idx_documents_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demandes : formulaire de contact (login NULL) et demandes des clients connectés
-- statut : nouvelle, en_cours, traitee
CREATE TABLE IF NOT EXISTS demandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NULL,
  nom VARCHAR(100) NOT NULL,
  mail VARCHAR(150) NOT NULL,
  sujet VARCHAR(150) NOT NULL,
  statut VARCHAR(20) NOT NULL DEFAULT 'nouvelle',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_demandes_login (login),
  INDEX idx_demandes_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fil de messages d'une demande (client / visiteur d'un côté, agence de l'autre)
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  demande_id INT NOT NULL,
  auteur VARCHAR(100) NOT NULL,
  de_agence TINYINT(1) NOT NULL DEFAULT 0,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_messages_demande (demande_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ancienne mesure d'audience (jusqu'au schéma 2) : comptée côté serveur, robots déguisés en navigateurs compris.
-- N'est plus alimentée ni affichée ; vidée peu à peu par la purge (400 jours), peut être supprimée à la main.
CREATE TABLE IF NOT EXISTS visites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page VARCHAR(120) NOT NULL,
  visiteur CHAR(16) NOT NULL,
  source VARCHAR(80) NOT NULL DEFAULT 'direct',
  appareil VARCHAR(12) NOT NULL DEFAULT 'ordinateur',
  connecte TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_visites_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mesure d'audience (supervision) : une ligne par page publique vue, envoyée par le navigateur du visiteur
-- (script de main.js) : les robots qui n'exécutent pas le JavaScript ne sont pas comptés.
-- Aucune adresse IP n'est conservée : "visiteur" est une empreinte anonyme qui change chaque jour.
CREATE TABLE IF NOT EXISTS pages_vues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page VARCHAR(120) NOT NULL,
  visiteur CHAR(16) NOT NULL,
  source VARCHAR(80) NOT NULL DEFAULT 'direct',
  appareil VARCHAR(12) NOT NULL DEFAULT 'ordinateur',
  connecte TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pages_vues_date (created_at),
  INDEX idx_pages_vues_visiteur (visiteur, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pages publiques servies par le serveur, robots compris (catégorie : robot déclaré, spam de provenance ou
-- navigateur). Sert à compter les robots écartés : un "navigateur" dont aucune page n'est confirmée dans pages_vues
-- le même jour est un robot déguisé. Même empreinte anonyme que pages_vues, aucune IP conservée.
CREATE TABLE IF NOT EXISTS pages_servies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page VARCHAR(120) NOT NULL,
  visiteur CHAR(16) NOT NULL,
  source VARCHAR(80) NOT NULL DEFAULT 'direct',
  categorie VARCHAR(12) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pages_servies_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clics sur le téléphone, le mail ou WhatsApp affichés sur le site (contacts qui ne passent pas par le formulaire)
CREATE TABLE IF NOT EXISTS clics_contact (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(12) NOT NULL,
  page VARCHAR(120) NOT NULL,
  visiteur CHAR(16) NOT NULL,
  source VARCHAR(80) NOT NULL DEFAULT 'direct',
  appareil VARCHAR(12) NOT NULL DEFAULT 'ordinateur',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_clics_contact_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Journal d'activité (supervision) : connexions, comptes, demandes, projets, documents, droits
CREATE TABLE IF NOT EXISTS journal (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(40) NOT NULL,
  login VARCHAR(50) NULL,
  detail VARCHAR(255) NOT NULL DEFAULT '',
  ip VARCHAR(45) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_journal_date (created_at),
  INDEX idx_journal_type (type),
  INDEX idx_journal_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Préférences d'un compte (ex. : widgets du tableau de bord de supervision)
CREATE TABLE IF NOT EXISTS preferences (
  login VARCHAR(50) NOT NULL,
  cle VARCHAR(50) NOT NULL,
  valeur TEXT NOT NULL,
  PRIMARY KEY (login, cle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Paiements des projets : acompte à l'accord du devis, solde à la validation (Stripe ou virement enregistré à la main)
-- montant en centimes ; statut : en_attente, paye, annule
CREATE TABLE IF NOT EXISTS paiements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  projet_id INT NOT NULL,
  login VARCHAR(50) NOT NULL,
  type VARCHAR(10) NOT NULL,
  montant INT NOT NULL,
  statut VARCHAR(12) NOT NULL DEFAULT 'en_attente',
  moyen VARCHAR(12) NOT NULL DEFAULT 'stripe',
  stripe_session VARCHAR(255) NULL,
  reference VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  paye_at DATETIME NULL,
  INDEX idx_paiements_projet (projet_id),
  INDEX idx_paiements_session (stripe_session),
  INDEX idx_paiements_paye (paye_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
