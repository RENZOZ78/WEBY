# WebyCloudy

Site vitrine et espace client de l'agence WebyCloudy (PHP 8 / MySQL, architecture MVC maison, Bootstrap 5.3, thème sombre).

En ligne sur https://webycloudy.com (branche `V3`, déployée automatiquement depuis le 2026-11-22 ; `V2` gardée en secours).

## Documentation

- [`CLAUDE.md`](CLAUDE.md) : consignes de travail — **lire l'historique avant chaque tâche, l'enregistrer après**.
- [`docs/CONTEXTE_ACTIF.md`](docs/CONTEXTE_ACTIF.md) : état du projet sur une page — point d'entrée de tous les assistants.
- [`docs/DECISIONS.md`](docs/DECISIONS.md) : choix durables en vigueur.
- [`docs/HISTORIQUE.md`](docs/HISTORIQUE.md) : journal de tout ce qui a été fait et points en suspens.
- [`docs/DEPLOIEMENT.md`](docs/DEPLOIEMENT.md) : production (Hostinger, base, déploiement, configuration, retour arrière).
- [`docs/CHARTE_GRAPHIQUE.md`](docs/CHARTE_GRAPHIQUE.md) : charte graphique (logo, couleurs, typographies, déclinaisons).

## Installation locale (XAMPP)

1. Copier le dossier dans `htdocs/` et activer `mod_rewrite` (le fichier `.htaccess` route toutes les URL vers `index.php`).
2. Créer la base : importer `database.sql` dans phpMyAdmin (ou `mysql -u root < database.sql`).
3. Les identifiants de base de données se règlent dans `config/config.php`, ou par variables d'environnement
   `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (recommandé en production). Le téléphone, l'email de contact et
   les horaires affichés sur le site se modifient au même endroit.
4. Pour que les mails (validation de compte, demandes, réponses de l'agence) partent, configurer `sendmail`/SMTP dans `php.ini`.
5. Le dossier `storage/documents/` doit être accessible en écriture par PHP : c'est là que sont rangés les documents
   déposés pour les clients. Il n'est jamais servi directement (bloqué par `.htaccess`) : les téléchargements passent par
   `compte/document/{id}` avec contrôle du propriétaire.

## Structure

- `index.php` : routeur (toutes les pages passent par lui) ; redirige aussi les adresses de l'ancien site V1
  (`index.html`, `projets.html`) et `/accueils` vers `/` et sert le plan du site `sitemap.xml` (`VisiteurController::planDuSite()`)
- `robots.txt` : consignes aux moteurs de recherche ; `views/common/template.php` déclare l'URL canonique de chaque
  page publique (`site_url` dans `config/config.php`) et met `noindex` sur les erreurs, la connexion et les espaces privés
- `controllers/`, `models/`, `views/` : MVC par rôle (Visiteur, Utilisateur, Administrateur, SuperAdministrateur)
- `config/config.php` : outre le téléphone et les horaires, l'identité légale de l'éditeur (`legal_*`), l'hébergeur
  (`hebergeur_*`) et le bloc de présentation « Qui sommes-nous ? » (`qui_*`, titre réglable par `qui_titre`). Les pages `mentions-legales` et `confidentialite`
  (`inc/content_mentions_legales.php`, `inc/content_confidentialite.php`, outils dans `inc/legal.php`) affichent
  « à compléter » tant qu'une valeur obligatoire est vide (et restent hors de Google et du plan du site) ; le bloc
  `inc/partials/qui_suis_je.php` (contact, accueil) reste masqué tant que le texte ou la photo manquent (le nom et la fonction sont facultatifs).
  La politique de confidentialité décrit les traitements du code : la mettre à jour si une collecte change
- `inc/footer.php` : pied de page (prestations, les 12 métiers de `inc/secteurs.php`, liens légaux, SIRET si renseigné)
- `inc/content_*.php` : contenu des pages publiques ; `inc/partials/` : sections réutilisables (tarifs, réalisations, contact, cycle animé du hero de l'accueil…) ;
  `inc/partials/barre_mobile.php` : barre fixe « Appeler / Devis gratuit » sur téléphone, incluse par
  `views/common/template.php` sur les pages visiteur uniquement
- `public/CSS/theme.css` : thème du site ; `public/Javascript/` : scripts
- `inc/secteurs.php` : les métiers accompagnés (problématiques, solutions, gains). Ils alimentent le bandeau défilant
  de l'accueil (`inc/partials/secteurs.php`), le menu « Votre métier » de la barre de navigation (`inc/header.php`),
  les pages `secteurs/{métier}` et leurs liens « Nous accompagnons aussi » : ajouter un métier = ajouter une entrée
- `models/Supervision/` : mesure d'audience (`Audience` : la page contient un jeton signé, `main.js` le renvoie
  à l'adresse `mesure` une fois la page affichée, puis à chaque clic sur le téléphone, le mail ou WhatsApp), journal d'activité (`Journal::ajouter()` à appeler
  pour chaque action notable), statistiques de la supervision ; vues dans `views/SuperAdministrateur/supervision/`
- `models/Paiement/` : règlement des projets (`PaiementManager` : montants en centimes, état du règlement,
  livrables débloqués) et appels à l'API Stripe sans bibliothèque (`Stripe`) ;
  `controllers/Utilisateur/Paiement.controller.php` : accord, validation, paiement, retour de Stripe, webhook
- `controllers/antiSpam.class.php` : filtre anti-spam du formulaire de contact (délai minimum depuis l'affichage,
  liens, formules de démarchage), en plus du champ piège invisible
- `storage/documents/` : fichiers des clients (hors dépôt git)

## Espace client

- **Client** (`compte/...`) : tableau de bord, suivi de l'avancement de ses projets (devis → en cours → validation → livré),
  téléchargement de ses documents, demandes avec fil de messages, profil.
- **Accord et règlement** d'un projet chiffré (montant TTC et acompte saisis par l'agence) : le client accepte le devis
  et règle l'acompte, voit les **aperçus** (extraits qui prouvent l'avancement), **valide le travail** à l'étape
  « Validation » puis règle le solde ; les **livrables finaux** ne sont téléchargeables qu'une fois le projet réglé.
  Paiement par carte sur la page Stripe (voir `docs/DEPLOIEMENT.md`), ou virement enregistré par l'agence. Accords,
  validations et paiements sont horodatés dans le journal de la supervision.
- **Supervision** (`supervision/...`, super administrateur uniquement) : tableau de bord personnalisable (blocs,
  ordre, largeur, période, page d'arrivée après connexion), audience des pages publiques (mesure interne sans cookie
  ni IP, comptée par le navigateur pour écarter les robots : visiteurs, pages, provenance, appareils, heures, clics
  sur le téléphone, le mail et WhatsApp, robots et spams écartés comptés à part), journal d'activité (connexions et échecs, comptes,
  demandes, projets, documents, droits), activité de chaque compte, état technique du site.
- **Administration** (`administration/...`) : tableau de bord, demandes (formulaire de contact + demandes des clients,
  réponse par mail et dans l'espace, statut), projets (création pour un client, étape, message visible, montant et
  acompte, dépôt de documents libres, d'aperçus ou de livrables finaux, virements reçus),
  clients et droits.
- Le formulaire de contact public crée une demande : rien ne se perd si le mail ne part pas.

## Rôles

- **utilisateur** (client) : espace client complet, profil, mail, mot de passe, photo, suppression du compte
- **administrateur** : demandes, projets, documents, clients ; peut passer un utilisateur en administrateur
- **superAdministrateur** : gestion complète (mail, rôle, validation du compte) de tous les utilisateurs, suppression
  des comptes jamais validés (inscriptions de robots) et des demandes de spam (bouton *Supprimer (spam)* d'une
  demande), et accès
  exclusif à la supervision. Il arrive sur la supervision après connexion (réglable dans *Personnaliser*). Son rôle est
  revérifié en base à chaque page de supervision : un compte rétrogradé perd l'accès immédiatement.

Toutes les requêtes POST sont protégées par un jeton CSRF (`Securite::csrfField()` à inclure dans chaque formulaire).
