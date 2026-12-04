# Production — webycloudy.com

État de la production et marche à suivre pour la faire évoluer.
**À mettre à jour à chaque changement côté serveur** (voir [`CLAUDE.md`](../CLAUDE.md)).
Aucun mot de passe ici : ils sont dans hPanel et dans `config/config.local.php` sur le serveur.

Dernière mise à jour : 2026-12-02 (contrôles publics, inscription et sitemap)

## Vue d'ensemble

| Élément | Valeur |
|---|---|
| Site | https://webycloudy.com (`www` redirige vers le domaine) |
| Hébergeur | Hostinger, offre Cloud Startup, compte `u181593296` |
| Dossier du site | `/home/u181593296/domains/webycloudy.com/public_html` |
| PHP | 8.4 (passé de 7.4 le 2026-10-02) |
| Base de données | MySQL `u181593296_webycloudy`, utilisateur `u181593296_weby`, hôte `127.0.0.1` |
| Code déployé | dépôt GitHub `RENZOZ78/WEBY`, branche **`V3`** (depuis le 2026-11-22 ; `V2` = secours) |
| Mails | Hostinger Business Email ; adresse du site : `info@webycloudy.com` (existe aussi : `contact@`, `tasko@`) ; `info@` renvoie vers deux boîtes Gmail (copie gardée) |
| SSL | certificat Hostinger à vie, redirection HTTPS active |
| Domaine | `webycloudy.com` chez Hostinger, verrouillé, protection WHOIS, renouvellement automatique |

## Déploiement

Le déploiement Git automatique de Hostinger est actif sur la branche `V3` :
**toute fusion dans `V3` est mise en ligne automatiquement** (en général en moins d'une minute).

Si un déploiement ne part pas, le relancer en ré-enregistrant les réglages dans hPanel
(*Sites → webycloudy.com → Avancé → Git*), ou par l'API Hostinger
(`hosting_git_update-auto-deployment-settings`, mêmes valeurs) : l'enregistrement déploie immédiatement.

**Attention** : entre le 2026-10-02 (PR #4) et le 2026-10-03, aucune fusion n'a été déployée sans que rien ne le
signale (PR #5 à #10 absentes du serveur). Après chaque fusion, **vérifier que la production a bien changé** :
par l'API de fichiers Hostinger (`hosting_files_website-content` / `hosting_files_list-website-and-directories`),
comparer un fichier modifié avec `V3` ; ou dans le navigateur, regarder le code source de la page. Sinon, relancer
le déploiement comme ci-dessus. Dernier déploiement contrôlé : commit `563d3d6` (PR #33, V3), le 2026-11-22.

Réglages en place (vérifiés le 2026-10-03) : installation GitHub `RENZOZ78` active, dépôt `RENZOZ78/WEBY`,
branche `V3` (depuis le 2026-11-22), déploiement à la racine du site (`public_html`), déploiement automatique activé.

Fichiers présents sur le serveur mais **absents du dépôt** (le déploiement ne les écrase pas) :
- `config/config.local.php` : identifiants de la base, adresse de contact, compte super-admin initial, clés Stripe.
  Modèle : `config/config.local.example.php`.
- `storage/.installed` : marqueur de fin d'installation. Le supprimer relance l'installation au chargement
  suivant (tables créées si absentes, compte super-admin créé s'il n'en existe aucun).
- `storage/.schema` : version du schéma installée (2 depuis la supervision, 3 depuis la mesure par le navigateur, 4 depuis le
  paiement des projets). Quand le code porte une version
  plus récente (`Installation::VERSION`), les nouvelles tables de `database.sql` sont créées automatiquement au
  premier chargement qui suit le déploiement, sans toucher aux données existantes ; les colonnes ajoutées aux tables
  existantes (`Installation::COLONNES`) le sont aussi (`ALTER TABLE … ADD COLUMN` si elles manquent).
- `storage/.sel` : sel secret de la mesure d'audience (empreinte anonyme des visiteurs), créé automatiquement.
- `storage/documents/` : documents déposés pour les clients.

## Base de données

Tables : `utilisateur`, `projets`, `documents`, `demandes`, `messages`, et depuis la supervision (version 2 du
schéma) `visites` (mesure d'audience, sans IP), `journal` (journal d'activité, IP tronquée) et `preferences`
(tableau de bord personnalisé). Depuis la version 3 du schéma : `pages_vues` (mesure d'audience envoyée par le
navigateur, sans IP ; remplace `visites`, qui n'est plus alimentée ni affichée et peut être supprimée à la main) et
`pages_servies` (toutes les pages publiques servies, robots compris, pour compter les robots écartés) et
`clics_contact` (clics sur le téléphone, le mail, WhatsApp). Depuis la version 4 : `paiements` (acomptes et soldes
des projets, Stripe ou virement ; jamais purgée), colonnes `montant`, `acompte_pct`, `accord_at`, `valide_at` de
`projets` et `acces` de `documents` (libre, aperçu, livrable final). Ces tables, `visites` et le journal sont purgés automatiquement au-delà
de 400 jours.

## Configuration

- `config/config.php` (versionné) : valeurs par défaut, téléphone, adresse mail, horaires affichés.
- `site_url` (dans `config.php`, `https://webycloudy.com/` par défaut) : adresse officielle utilisée pour les URL
  canoniques et le plan du site `sitemap.xml` déclaré dans `robots.txt` (Google Search Console).
- `config/config.local.php` (serveur uniquement) : surcharge `config.php` (base de données, comptes).
- Pour changer le mot de passe MySQL : le modifier dans hPanel (*Bases de données MySQL*), puis reporter le
  nouveau mot de passe dans `config/config.local.php` via le gestionnaire de fichiers.

## Mails envoyés par le site

Le site envoie des mails : message du formulaire de contact (vers `info@webycloudy.com`), validation de compte,
réponses de l'agence aux demandes. Ils partent de `info@webycloudy.com`.

- **Constat du 2026-11-22** : envoyés par `mail()` de PHP depuis le serveur web, ils arrivent dans le dossier
  **Courrier indésirable** (`INBOX.Junk`) de `info@` (vu dans les journaux de la boîte, API Hostinger
  `mail_logs_list-mailbox-action`) ; un message classé indésirable n'est pas renvoyé vers les boîtes Gmail.
- **Correctif** (`Toolbox::envoyerMail`) : quand `smtp_pass` est renseigné, les mails partent par le serveur SMTP
  authentifié `smtp.hostinger.com:465` (SSL) avec le compte `info@webycloudy.com` : signés DKIM et couverts par le
  SPF du domaine (`include:_spf.mail.hostinger.com`). Sans mot de passe, ou si le SMTP échoue, repli sur `mail()`
  (l'échec SMTP est noté dans *Supervision → Journal*, catégorie *Sécurité*, « Échec d'envoi d'un mail »).
- **Réglage à faire sur le serveur** : ajouter dans `config/config.local.php` la ligne
  `"smtp_pass" => "…",` avec le mot de passe de la boîte `info@webycloudy.com` (voir hPanel → *Emails*).
  Jamais dans le dépôt. Autres réglages possibles (par défaut ci-contre) : `smtp_host` (`smtp.hostinger.com`),
  `smtp_port` (465), `smtp_secure` (`ssl`), `smtp_user` (`info@webycloudy.com`).

## Passage à la V3 (2026-11-22)

La V3 (corrections de l'audit design, `docs/audits/2026-11-21-audit-design.md`) a été mise en ligne le 2026-11-22
avec l'accord du propriétaire : la branche déployée est passée de `V2` à `V3` (API Hostinger `hosting_deploy`, même
dépôt, même dossier `public_html`, déploiement automatique conservé). `config/config.local.php` et `storage/` sont
restés en place ; la V3 n'ajoute ni table ni colonne.

Contrôlé après la bascule : réglage Git sur `V3` ; 11 pages publiques en 200 à 1440 et 390 px, sans warning PHP,
sans erreur JavaScript, sans défilement horizontal ; `/accueils` redirige (301) vers `/` ; mentions légales
complètes, sans `noindex` ; `sitemap.xml` à 20 adresses. Pas encore testés en ligne : envoi réel du formulaire
depuis un téléphone, connexion à l'espace client.

**Retour à la V2** en cas de problème grave : rebasculer la branche déployée sur `V2` (hPanel → *Avancé → Git*, ou
API `hosting_deploy` avec la branche `V2`). `V2` n'est pas modifiée (décision du 2026-11-21 : pas de fusion de
`V3` dans `V2`).

## Paiement en ligne (Stripe)

Le client paie sur la page sécurisée de Stripe (Checkout) : aucune donnée bancaire ne passe par le site.
Tant que les clés ne sont pas renseignées, le paiement en ligne est désactivé : le client voit « règlement par
virement » et l'agence enregistre les virements reçus dans la page du projet.

Mise en service (à faire par le propriétaire, avec le compte Stripe de l'entreprise) :
1. Tableau de bord Stripe → *Développeurs* → *Clés API* : copier la **clé secrète** (`sk_test_…` pour les essais,
   `sk_live_…` en production).
2. *Développeurs* → *Webhooks* → *Ajouter un endpoint* : URL `https://webycloudy.com/paiement/webhook`, événements
   `checkout.session.completed` et `checkout.session.async_payment_succeeded` ; copier le **secret de signature**
   (`whsec_…`).
3. Ajouter dans `config/config.local.php` sur le serveur (gestionnaire de fichiers hPanel) :
   `"stripe_secret_key" => "…",` et `"stripe_webhook_secret" => "…",` — jamais dans le dépôt.
4. Essayer d'abord avec les clés de test (carte `4242 4242 4242 4242`, date future, CVC quelconque), puis passer
   aux clés `live` (et créer le webhook en mode live, son secret est différent).

Le paiement est confirmé deux fois, sans double comptage : au retour du client (session relue chez Stripe) et par le
webhook (signature vérifiée), qui suffit si le client ferme la page. Montant et devise sont contrôlés.

## Sauvegarde et retour arrière

- Ancien site statique (V1) : `domains/webycloudy.com/backup_v1` (à côté de `public_html`), et branche `master`
  du dépôt.
- Revenir à la V1 : vider `public_html`, y remettre le contenu de `backup_v1`, et désactiver le déploiement Git.
- Revenir à une version précédente de la V3 : faire un « revert » de la PR concernée dans `V3` (redéploiement auto).
- Revenir à la V2 entière : voir « Passage à la V3 » ci-dessus.
- La base de données n'est pas sauvegardée par le dépôt : utiliser les sauvegardes Hostinger (hPanel).

## Intervenir sur le serveur sans accès SSH

Utilisé pour la mise en ligne du 2026-10-02 (outils API Hostinger) :
- L'API de fichiers sait lister et lire des fichiers texte, mais refuse les fichiers contenant des secrets
  (`config/*.php`) et ne sait pas écrire directement.
- Pour une commande serveur : créer une tâche cron (`* * * * *`) via l'API, lire sa sortie
  (`hosting_cron-jobs_output`) après une à deux minutes, puis **la supprimer**.
  Limites : 255 caractères par commande (après échappement) ; préférer des chemins absolus
  (`$HOME/domains/...`) ; écrire un long fichier en plusieurs crons avec `file_put_contents(..., FILE_APPEND)`.
- Vérifier à la fin que la liste des crons est vide.

## Autres domaines et sites du compte (pour mémoire)

- `webycloudy.fr` et `webycloudy.xyz` : hébergements contenant une ancienne version PHP du site (avec `.idea`).
  Ces domaines ne pointent pas vers Hostinger : sites inaccessibles. À nettoyer.
- `fiteos.click`, `dofinvest.fr`, `dofinivest.com`, `okago.click`, `transport-deluxe.fr`, `lapasserelle.click`,
  `reno-construction.click`, `sportmaniax.com` : autres sites du compte, non concernés par ce dépôt.

## Contrôles du 2026-12-02

- Sitemap canonique `https://webycloudy.com/sitemap.xml` lu dans le navigateur (20 URL), envoyé dans Search Console : « Opération effectuée », 20 pages découvertes, lecture le jour même.
- Inscription réelle : compte test créé, mail reçu en boîte principale Gmail, activation puis connexion par mot de passe réussies. Pages client projets/documents/demandes consultées, déconnexion effectuée. Compte conservé pour les contrôles complémentaires.
- Contact : message de test accepté et confirmation du site affichée. Notification non retrouvée dans les deux Gmail consultés ; boîte Hostinger, présence de la demande en administration et journal à contrôler. Aucune conclusion sur la présence de smtp_pass ni sur le transport SMTP effectif.
- Aucune configuration serveur ni aucun mot de passe modifiés ; accès au compte Hostinger portant les services du site indisponible pendant ces contrôles.
