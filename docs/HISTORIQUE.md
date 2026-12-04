# Historique du projet WebyCloudy

Journal de tout ce qui a été fait sur le site, **le plus récent en haut**.
À lire avant chaque tâche ; à compléter après chaque tâche (voir [`CLAUDE.md`](../CLAUDE.md)).

## Format d'une entrée

```markdown
## AAAA-MM-JJ — Titre court de la tâche

**Demande** : ce qui a été demandé, en une ou deux phrases.

**Réalisé** :
- ce qui a été fait, et pourquoi quand ce n'est pas évident

**Fichiers / zones touchés** : chemins principaux, ou « Hostinger : … »
**Vérifications** : tests faits et résultat
**Référence** : PR #… / commit …
**Suites** : ce qui reste à faire ou à valider (à reporter aussi dans « Points en suspens »)
```

Ne jamais écrire de mot de passe ni de clé dans ce fichier.

---

## Points en suspens

À mettre à jour à chaque entrée : ajouter ce qui reste, retirer ce qui est réglé.

- [ ] **Mails du site en indésirable** (entrée du 2026-11-22) : ajouter `"smtp_pass" => "…"` (mot de passe de la boîte
      `info@webycloudy.com`) dans `config/config.local.php` sur le serveur (gestionnaire de fichiers de hPanel), puis
      renvoyer un message de test depuis le site : il doit arriver dans la boîte de réception et dans Gmail. En
      attendant, regarder le dossier *Courrier indésirable* du webmail Hostinger.
- [ ] **Après la mise en ligne de la V3** (entrée du 2026-11-22) : envoyer un vrai message depuis un téléphone (il
      doit arriver dans l'administration et par mail) ; se connecter à l'espace client et à l'administration ;
      tester la barre « Appeler / Devis gratuit » et le menu « Votre métier » sur un vrai téléphone ; fournir l'avatar
      du bloc « Qui sommes-nous ? » (chemin dans `qui_photo`) ; envoyer le plan du site à jour dans la Search Console ;
      à confirmer plus tard : « Sans engagement », « Journal officiel (JO) », la ligne « Gestion & administratif — à
      partir de 30 € / acte RH ».
- [ ] **Style plus sobre** (entrée du 2026-11-21, mission 4/4) : après fusion, regarder l'accueil sur téléphone et sur
      ordinateur (titre sur deux lignes sans trou, cycle sans étincelles, bouton « Découvrir le pack » du pack
      Croissance en simple contour) et dire si les quatre teintes du cycle conviennent (or clair, ambre, bleu ciel, bleu
      glacier). Restent à décider : un vrai bouton pause pour le bandeau défilant du haut d'accueil (`inc/header.php`,
      aujourd'hui pause au survol ou au toucher seulement), le sort des sur-titres en capitales et des chiffres 01–04
      des solutions (signalés par le détecteur, liés au balisage).
- [ ] **Inscriptions de robots** (entrées du 2026-10-30) : test d'inscription et mail de validation validés le 2026-12-02 (salutation « Bonjour, ») ; dire s'il faut placer le bouton *Supprimer* de *Gestion
      complète* sous le login (sur téléphone il est dans la dernière colonne, à faire glisser) et s'il doit pouvoir
      supprimer d'autres comptes que les non validés. Si de nouveaux comptes de robots apparaissent, envisager un
      captcha (Cloudflare Turnstile ou hCaptcha, clé à créer par le propriétaire).
- [ ] **Spam du formulaire de contact** (entrée du 2026-10-30) : après fusion, supprimer les demandes « traffic » de
      Stephen et Christopher (ouvrir la demande → *Supprimer (spam)*) ; envoyer un vrai message de test depuis le site
      (il doit arriver) ; surveiller dans *Supervision → Journal* (catégorie *Sécurité*) les « Message de contact
      bloqué » : si un vrai client y apparaît, assouplir le filtre ; si du spam passe encore, envisager un captcha.
- [ ] **Audience par le navigateur** (en ligne depuis le 2026-10-30, PR #21) : vérifier que `storage/.schema` contient `3`
      et que les tables `pages_vues`, `pages_servies` et `clics_contact` existent ; ouvrir le site sur téléphone (sans être connecté en
      administrateur), cliquer sur le numéro du pied de page, puis voir la visite et le clic dans *Supervision →
      Audience*. Les chiffres repartent de zéro : attendre deux à trois semaines avant de juger le taux de contact.
      Plus tard, si l'historique ne sert pas : supprimer la table `visites` (phpMyAdmin, `DROP TABLE visites`).
- [ ] **Paiement des projets** (entrées du 2026-12-02 et du 2026-12-04, PR vers `V3`) : après fusion, vérifier le déploiement et que `storage/.schema`
      contient `4` ; ouvrir le compte Stripe de l'entreprise, créer la clé secrète et le webhook, les placer dans
      `config/config.local.php` (marche à suivre : `docs/DEPLOIEMENT.md`, section *Paiement en ligne*) ; faire un essai
      complet en mode test (projet fictif à 1 €) avant de passer aux clés `live` ; ajouter aux CGV le paiement en
      ligne, l'acompte et le moment de remise des livrables. Sans clés, le site propose le virement.
- [ ] **Supervision** (en ligne depuis le 2026-10-03, PR #13) : ajouter `?utm_source=instagram` / `?utm_source=leboncoin`
      aux liens publiés pour suivre ces sources ; décider si des administrateurs doivent avoir un accès partiel.
- [ ] **Réalisations** : après fusion, cliquer sur « Voir le site » de Fiteos (doit ouvrir `fiteos.click`) et de
      Sweet Home BTP (doit ouvrir `sweet-home-btp.webycloudy.com`) sur webycloudy.com ; donner, s'ils existent, les noms de domaine de Delta-Immo et Magic Food Panam (encore sur Netlify).
- [ ] **Accueil court et menu « Votre métier »** (entrée du 2026-11-21, mission 3) : relire l'accueil raccourci et dire
      si la grille des 6 prestations ou la méthode en 4 étapes manquent ; valider la ligne de tarif « Gestion &
      administratif — à partir de 30 € / acte RH » (prix repris de la page *Gestion*). Restent hors de cette mission :
      hauteur de la section *Réalisations* sur téléphone (2 178 px) et liens `*.netlify.app` de Delta-Immo et Magic Food
      Panam (décision du propriétaire en attente). Le bouton de `cta.php`, les boutons du haut des pages et la
      redirection de `/accueils` ont été traités par les missions 1 et 2 (PR #26 et #27).
- [ ] **Métiers** (entrée du 2026-10-06) : relire les problématiques et solutions des 12 métiers (`inc/secteurs.php`),
      dire s'il faut ajouter ou retirer des métiers ; après fusion, tester le bandeau de l'accueil sur téléphone et
      ouvrir quelques pages `secteurs/…`.
- [ ] **Search Console** (entrée du 2026-10-08) : après fusion, vérifier que `https://webycloudy.com/projets.html`
      redirige vers *Site internet* et que `https://webycloudy.com/sitemap.xml` s'affiche ; dans Search Console,
      *Sitemaps* : envoi réalisé le 2026-12-02, 20 pages découvertes, « Opération effectuée ». Reste : *Indexation des pages* → *Introuvable (404)* → « Valider la correction ».
      Si d'autres adresses restent en 404, les lister (bouton de la ligne) pour ajouter leur redirection.
- [x] **Tableau « Hors site »** actualisé le 2026-12-02 : SEO vérifié, limites d'accès Instagram/Leboncoin et sources datées explicitées ; URL des profils à obtenir.
- **Rotation des mots de passe** : laissée de côté à la demande du propriétaire le 2026-12-02 ; aucune rotation effectuée.
- [ ] **Mails en production** : inscription, réception du mail de validation en boîte principale Gmail, activation, connexion et déconnexion testées le 2026-12-02. Contact : accusé de réception du site obtenu, mais notification absente des deux Gmail consultés ; contrôler la boîte Hostinger et le journal avant de conclure. Réponse de l'agence non testée.
- [ ] **Valider les tarifs indicatifs** ajoutés faute d'information dans le brief : forfait mensuel de gestion,
      facturation, image de marque (« sur devis »), acquisition clients (300 €/mois), site + blog (450 €),
      e-commerce (700 €). Fichiers `inc/content_*.php`.
- [ ] **Cycle animé du hero de l'accueil** (`inc/partials/cycle.php`) : réellement en ligne depuis le redéploiement
      du 2026-10-03 au soir (PR #9 et #10). Contrôler le rendu sur le site en ligne, sur téléphone et sur
      ordinateur, avec la police Poppins.
- [ ] **Déploiement automatique Hostinger** : il ne s'est plus déclenché entre la PR #4 et le 2026-10-03 (relancé à la
      main). Après chaque fusion dans `V3`, vérifier que le serveur a reçu la nouvelle version ; chercher la cause
      (webhook GitHub de l'installation Hostinger, à voir dans hPanel *Sites → webycloudy.com → Avancé → Git*).
      Il a fonctionné seul pour la PR #19 (2026-10-30, version en ligne environ 20 s après la fusion).
- [ ] **PHP** (entrée du 2026-10-30) : après fusion de la PR #20, vérifier que le site ne renvoie plus l'en-tête
      `X-Powered-By` ; vérifier le passage à PHP 8.4.28 (correctif de CVE-2026-115560) quand elle sortira.
- [ ] **Photos réelles** de l'équipe ou des locaux à intégrer à la place des photos de stock si disponibles.
- [ ] **Anciennes copies du site** sur `webycloudy.fr` et `webycloudy.xyz` (hébergement Hostinger) : ancienne
      version PHP avec le dossier `.idea`, domaines qui ne pointent pas vers Hostinger. À supprimer ou à rediriger.
- [ ] **Dossier `backup_v1`** (ancien site statique, à côté de `public_html`) : à supprimer quand la V2 est validée.
- [ ] Fichiers inutiles servis en production : `.idea/`, `.vscode/`, `node_modules/` sont encore suivis par git et
      donc déployés. Les retirer du dépôt (`git rm --cached`) en prévenant le propriétaire.
- [ ] **Charte graphique** (`docs/CHARTE_GRAPHIQUE.md`) : créer un fichier de l'aigle seul (le logo actuel
      contient le nom), trancher l'écriture du nom dans le logo (« weby cloudy » ou « WebyCloudy »), définir le logo
      sur fond clair et en monochrome, exporter le logo en PNG, valider la version claire pour les documents imprimés.
- [ ] **Réalisations et photos** (audit design du 2026-11-21, non traité dans la V3) : les liens « Voir le site »
      ouvrent encore des adresses `*.netlify.app` (les publier sur `*.webycloudy.com` ou ne garder que les captures) ;
      les photos de banque d'images sont à remplacer par de vrais livrables et une vraie photo.

---

## 2026-12-04 — Paiement des projets reporté sur la V3

**Demande** : reprendre le paiement des projets (PR #37) ; la PR visait `V2`, qui n'est plus la production depuis
le 2026-11-22. Le propriétaire a choisi de reporter ce travail sur `V3`.

**Réalisé** :
- Branche partie de `V3`, fusion du travail de la PR #37 ; 5 conflits réglés : historique, contexte actif,
  décisions, déploiement (on garde les deux versions) et `theme.css` (styles de la V3 + styles du règlement).
- Badge « Aperçu » aligné sur le bleu ciel de la V3 ; badges à 12 px (règle « jamais sous 12 px »).
- Sur téléphone, un nom de document avec son badge élargissait la carte et coupait le bouton *Télécharger* :
  le nom passe désormais à la ligne et, sous 576 px, le bouton se place sous le nom.
- L'entrée du 2026-12-02 (paiement) est remontée en tête de l'historique.

**Fichiers / zones touchés** : `public/CSS/theme.css`, `docs/` (fusion) ; code du paiement inchangé par rapport à la PR #37
**Vérifications** : `php -l` sur tous les fichiers PHP modifiés ; en local (PHP 8.3, MariaDB 10.11) : base installée
par la V3 (schéma 3) avec un ancien projet, passage automatique au schéma 4, ancien projet intact ; parcours complet
dans Chromium avec un faux serveur Stripe (14 contrôles : projet chiffré, aperçu et livrable déposés, acompte de
300 € sur 1 000 €, livrable refusé avant le solde, validation, solde de 700 €, livrable téléchargeable, supervision,
390 px sans défilement horizontal, aucune erreur JavaScript) ; webhook valide accepté, rejoué sans double comptage,
mal signé ou trop ancien refusé ; pages publiques en 200, aucun warning PHP. Non testé : la vraie API Stripe.
**Référence** : PR de cette entrée (vers `V3`) ; remplace la PR #37 (fermée sans fusion)
**Suites** : voir « Points en suspens » (paiement des projets).

---

## 2026-12-02 — Accord, validation et paiement des projets (Stripe), livrables verrouillés jusqu'au règlement

**Demande** : un processus clair pour les dossiers clients : présenter le travail par un extrait qui prouve qu'il est
commencé et avancé, faire valider, encaisser (acompte puis solde) et ne remettre la fin qu'après paiement.
Stripe retenu par le propriétaire, avec acompte.

**Réalisé** :
- **Projet chiffré** : l'agence saisit le montant TTC du devis et la part d'acompte (30 % par défaut, réglable :
  aucun, 20, 30, 40, 50 ou 100 %). Sans montant, rien ne change (anciens projets intacts).
- **Documents** : au dépôt, l'agence choisit *Document* (devis, facture… toujours téléchargeable), *Aperçu* (extrait
  qui prouve l'avancement, toujours téléchargeable) ou *Livrable final* (visible avec un cadenas, téléchargeable
  seulement une fois le projet réglé ; le lien direct est aussi refusé).
- **Côté client**, bloc *Accord et règlement* de la page projet :
  1. « J'accepte le devis et je règle l'acompte » : accord horodaté, puis page de paiement Stripe ;
  2. à l'étape *Validation* : case à cocher + « Valider le travail et régler le solde » : validation horodatée, puis
     paiement du solde ; une fois réglé, le projet passe à *Livré* et les livrables se débloquent ;
  3. paiement abandonné : il peut être repris depuis la page ; montants, acompte, déjà réglé et reste affichés.
- **Paiement** par Stripe Checkout (page sécurisée de Stripe, aucune donnée bancaire sur le site), appelé sans
  bibliothèque. Confirmé au retour du client (session relue chez Stripe) et par un webhook signé (si le client ferme
  la page), sans double comptage ; montant et devise contrôlés ; mails à l'agence et au client.
- **Sans clés Stripe** (situation actuelle), le client voit « règlement par virement » ; l'agence enregistre le
  virement reçu dans la page du projet (*Enregistrer un virement reçu*), ce qui débloque les livrables si tout est réglé.
- **Supervision** : bloc *Paiements* (encaissé sur la période, reste à encaisser, projets validés non réglés,
  derniers règlements), point d'attention « projet validé non réglé », catégorie *Accords et paiements* du journal.
  Un bloc ajouté depuis une personnalisation apparaît désormais tout seul à la fin du tableau de bord.
- **Base** : schéma version 4, appliqué automatiquement au premier chargement : table `paiements`, colonnes de
  `projets` et `documents` ajoutées si elles manquent (nouveau mécanisme `Installation::COLONNES`).
- **Correctifs** :
  - affichage : sur les pages projet (client et administration), les blocs empilés dans une même colonne prenaient
    chacun toute la hauteur de la colonne et débordaient sur le pied de page (défaut déjà présent dans `V2`) ;
  - installation : le mot de passe du super-admin créé à l'installation était enregistré sans la conversion appliquée
    à la connexion ; un mot de passe contenant `&`, `<`, `>`, `"` ou `'` était donc toujours refusé.
- Repris de la PR #14 (documentation, fermée sans fusion) : la supervision (PR #13) a été mise en ligne le 2026-10-03
  après une relance manuelle du déploiement Hostinger, qui n'était pas parti seul ; le mot de passe du compte `admin`,
  perdu, a été redéfini le 2026-10-03 par le propriétaire dans phpMyAdmin (empreinte préparée par Claude Code), puis
  changé par lui depuis *Mon profil*.

**Fichiers / zones touchés** : `models/Paiement/` (`Paiement.model.php`, `Stripe.class.php`),
`controllers/Utilisateur/Paiement.controller.php`, `inc/partials/reglement_client.php`, `inc/partials/reglement_admin.php`,
`index.php`, `database.sql`, `models/Installation.class.php`, `config/config.php`, `config/config.local.example.php`,
contrôleurs Espace, Administrateur et Supervision, `models/Espace/Espace.model.php`, `models/Supervision/Journal.class.php`,
vues projet (client et administration), `inc/partials/document_item.php`, tableau de bord client, widget
`paiements` de la supervision, `public/CSS/theme.css`, `public/CSS/supervision.css`, `README.md`,
`docs/DEPLOIEMENT.md`, `docs/DECISIONS.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; en local (PHP 8.3, MariaDB 10.11) : mise à niveau d'une base au schéma 3 de `V2`
(colonnes et table créées, ancien projet intact) ; parcours complet dans Chromium avec un faux serveur Stripe, 41
contrôles réussis : accord + acompte payé, aperçu téléchargeable, livrable verrouillé (bouton et lien direct),
validation refusée sans la case, paiement annulé puis repris, solde payé, projet livré, livrable téléchargé, retour
rejoué sans double comptage ; webhook mal signé ou trop ancien refusé, webhook valide enregistré une seule fois ;
projet sans acompte ; virements (acompte puis solde) ; paiement en ligne désactivé sans clés ; montant illisible
refusé ; supervision (2 000,50 € encaissés) ; téléphone (390 px) sans défilement horizontal ; aucune erreur JavaScript,
aucun warning PHP. Non testé : la vraie API Stripe (pas de compte ni d'accès réseau depuis l'environnement).
**Référence** : PR #37 vers `V2` (branche `claude/super-admin-dashboard-km2fp2`), fermée sans fusion ; reportée sur `V3` le 2026-12-04 (entrée ci-dessus)
**Suites** : voir « Points en suspens » (compte Stripe, clés, webhook, essai en mode test, CGV).

---

## 2026-12-02 — Suivi V3, sitemap et tests réels après mise en ligne

**Demande** : traiter les points du bilan hebdomadaire, en laissant les mots de passe de côté ; accord spécifique obtenu pour le compte test et les conditions d'utilisation.

**Réalisé** :
- Consigne du bilan programmé « Bilan WebyCloudy » modifiée dans ChatGPT et relue après enregistrement : lecture de WEBY/V3, V2 réservée au secours, distinction avec la plateforme IA, faits et accès manquants datés. Horaire conservé.
- Search Console : sitemap canonique sans www envoyé ; Google affiche « Opération effectuée », lecture du 2026-12-02 et 20 pages découvertes. L'ancien sitemap www de 2023 reste en erreur, sans suppression.
- Formulaire de contact : un message explicitement technique envoyé en production, accusé de réception affiché. Notification non retrouvée dans les deux Gmail consultés, y compris les indésirables ; la réception dans l'administration et la boîte Hostinger reste à vérifier.
- Compte test créé : mail de validation reçu dans la boîte principale Gmail, lien suivi, activation réussie ; reconnexion par mot de passe, pages projets, documents et demandes ouvertes ; déconnexion confirmée. Compte de test conservé pour permettre les contrôles complémentaires.
- Tableau hors site renseigné : Metricool ne contient que Sportmaniax (contrôle du jour) ; Instagram et Leboncoin restent partiellement inaccessibles, avec source et date explicites.
- Brouillons V2 #8, #12, #14 et #24 examinés : reprise de leurs informations dans [la note d'archive](audits/2026-12-02-reprise-docs-v2.md) ; les trois exports PNG de #8 sont récupérés à SHA identique dans docs/marque/. La planche ancienne ne remplace pas la charte V3. Fermeture des anciens brouillons après conservation dans la nouvelle PR, sans suppression de branche.

**Fichiers / zones touchés** : ChatGPT (consigne du bilan), Search Console (sitemap), site (données de test), docs/CONTEXTE_ACTIF.md, docs/HISTORIQUE.md, docs/DEPLOIEMENT.md, docs/audits/2026-12-02-reprise-docs-v2.md, docs/marque/.
**Vérifications** : UI du bilan relue ; succès Search Console et sitemap XML à 20 URL ; mail reçu puis activation et connexion réussies ; vérification des SHA des images. Documentation et images d'archive uniquement dans la PR.
**Référence** : PR de la branche docs/suivi-v3-2026-12-02 ; anciens brouillons #8, #12, #14, #24.
**Suites** : contrôle Hostinger/admin du contact (session adaptée indisponible), validation des tarifs et fourniture de l'avatar par le propriétaire ; URL Instagram/Leboncoin et connexion Metricool à compléter. Aucun changement de mot de passe. Test sur vrai téléphone et réponse de l'agence toujours non réalisés.

---

## 2026-11-22 — Mails du site classés en indésirable : envoi par SMTP authentifié

**Demande** : le propriétaire a envoyé un message de test depuis le formulaire du site ; la demande apparaît dans
l'administration, mais aucun mail n'est arrivé dans ses boîtes.

**Réalisé** :
- Diagnostic (API Hostinger, journaux de la boîte `info@webycloudy.com`) : le mail du test est bien arrivé le
  2026-11-22 à 18:24 UTC, mais dans le dossier **Courrier indésirable** (`INBOX.Junk`) ; il n'a donc pas été renvoyé
  vers les deux boîtes Gmail (renvois actifs de `info@`). Les messages du formulaire du 2026-10-30 avaient subi le
  même sort. Cause : `mail()` de PHP envoie depuis le serveur web, hors du serveur de mails du domaine (pas de
  signature DKIM, SPF limité aux serveurs de mails Hostinger), d'où le classement en indésirable.
- `controllers/Toolbox.class.php` : `envoyerMail()` envoie par le SMTP authentifié `smtp.hostinger.com:465` quand
  `smtp_pass` est renseigné (dans `config/config.local.php` uniquement) ; repli sur `mail()` sinon ou en cas
  d'échec, avec une ligne « Échec d'envoi d'un mail » dans le journal de supervision. Valeurs par défaut des
  réglages SMTP dans `config/config.php`, exemple dans `config/config.local.example.php`.
- Tant que le mot de passe n'est pas ajouté sur le serveur, rien ne change en ligne.

**Fichiers / zones touchés** : `controllers/Toolbox.class.php`, `models/Supervision/Journal.class.php`,
`config/config.php`, `config/config.local.example.php`, `docs/DEPLOIEMENT.md`
**Vérifications** : `php -l` ; conversation SMTP complète testée contre un faux serveur local (en-têtes, sujet et corps
encodés en UTF-8, Reply-To, fin de message) ; formulaire de contact local à 1440 et 390 : envoi et redirection
corrects, aucun warning. Non testé : connexion réelle à `smtp.hostinger.com` (port 465 fermé depuis
l'environnement de test) ; à vérifier en ligne après l'ajout du mot de passe
**Référence** : PR vers `V3`
**Suites** : voir « Mails du site en indésirable » dans les points en suspens

---

## 2026-11-22 — Mise en ligne de la V3

**Demande** : feu vert du propriétaire pour mettre la V3 en ligne ; pas de mention de TVA ni de durée de conservation
des demandes de contact pour le moment ; l'avatar viendra plus tard.

**Réalisé** :
- Production basculée de la branche `V2` à la branche `V3` (API Hostinger `hosting_deploy`, même dépôt, dossier
  `public_html`, déploiement automatique conservé). Vérifié avant : les fichiers du serveur correspondaient à `V2` ;
  après : réglage Git sur `V3`, `config/config.local.php` et `storage/` toujours présents, `config.php` à jour.
- `V2` n'est pas modifiée et reste la version de secours.
- Documentation : `CLAUDE.md` (`V3` = production, `V2` = secours), `README.md`, `docs/DEPLOIEMENT.md`,
  `docs/CONTEXTE_ACTIF.md`, `docs/DECISIONS.md`.

**Fichiers / zones touchés** : Hostinger (branche déployée) ; `CLAUDE.md`, `README.md`, `docs/DEPLOIEMENT.md`,
`docs/CONTEXTE_ACTIF.md`, `docs/DECISIONS.md`, cet historique
**Vérifications** (site en ligne) : 11 pages publiques en 200 à 1440 et 390 px, sans warning PHP, sans erreur
JavaScript, sans requête en échec, sans défilement horizontal ; barre mobile présente sur téléphone (retirée sur
`/contact` tant que le formulaire est à l'écran), absente sur ordinateur et sur la connexion ; plus aucun « 95 % » ;
or premium servi ; `/accueils` → 301 vers `/` ; mentions légales complètes et indexables ; `sitemap.xml` à
20 adresses. Non testés : envoi réel du formulaire (pour ne pas créer de fausse demande), connexion à l'espace client
**Référence** : PR vers `V3` (documentation)
**Suites** : voir « Après la mise en ligne de la V3 » dans les points en suspens

---

## 2026-11-22 — Or premium : l'or jaune lumineux revient (V3)

**Demande** : le propriétaire trouve l'or mat de la V3 moins qualitatif que l'or jaune de la V2 et demande de « faire
péter l'or » (proposition 3 : or jaune lumineux, sans revenir à l'orange ni aux halos).

**Réalisé** :
- `public/CSS/theme.css` : section « Or premium » en fin de fichier. Or plus lumineux (`#e6b440`, `#f7d77a`,
  `#d9a02c`), dégradé or clair → or profond sur les boutons d'action (navigation, haut de page, barre mobile), le mot
  doré du titre, les chiffres, les prix et le cycle ; lueur dorée douce sur les boutons ; une lumière dorée fixe
  derrière le titre de l'accueil ; filet et lueur légère sur l'offre vedette et le pack Lancement.
- Conservé du style sobre : ni orange, ni violet, ni grands halos, pas d'animation ajoutée ; contrastes et anneau de
  focus conformes.
- Charte (`docs/CHARTE_GRAPHIQUE.md`) et décisions (`docs/DECISIONS.md`) mises à jour.

**Fichiers / zones touchés** : `public/CSS/theme.css`, `docs/CHARTE_GRAPHIQUE.md`, `docs/DECISIONS.md`
**Vérifications** : site local, 1440x900 et 390x844 : accueil, page métier VTC, contact, prestation Lancement sans
warning PHP, sans erreur JavaScript, sans défilement horizontal ; captures regardées ; contrastes calculés : texte
sombre sur l'or 8:1 au moins, textes en dégradé sur bleu nuit 8,3:1 au plus sombre
**Référence** : PR vers `V3`
**Suites** : le propriétaire regarde le rendu ; mise en ligne de la V3 toujours en attente de son accord

---

## 2026-11-22 — Identité légale renseignée et bloc « Qui sommes-nous ? » (V3)

**Demande** : reprendre les informations légales de sportmaniax.com ; société : Weby Weba Solutions, nom commercial :
WebyCloudy, sans le nom du propriétaire dans le nom commercial ; présenter l'agence comme un groupe de professionnels ;
la photo sera un avatar fourni plus tard.

**Réalisé** :
- `config/config.php` : identité légale reprise de la page Mentions légales de sportmaniax.com (forme juridique,
  SIRET, RCS, adresse, responsable de la publication) ; raison sociale « Weby Weba Solutions », nouveau champ
  `legal_nom_commercial` (« WebyCloudy ») affiché sur sa propre ligne des mentions légales. Le nom du propriétaire
  n'apparaît que comme responsable de la publication. TVA laissée vide (à confirmer).
- Les pages `/mentions-legales` et `/confidentialite` sont donc complètes : plus de bandeau « Page incomplète »,
  plus de `noindex`, et elles entrent dans le plan du site (20 adresses).
- Bloc de présentation : titre réglable (`qui_titre`, « Qui sommes-nous ? »), nom et fonction devenus facultatifs,
  texte du propriétaire. Le bloc reste masqué tant que l'avatar n'est pas déposé (`qui_photo` vide).

**Fichiers / zones touchés** : `config/config.php`, `inc/content_mentions_legales.php`, `inc/partials/qui_suis_je.php`,
`README.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; site local à 1440x900 et 390x844 : mentions légales, confidentialité, contact sans
warning PHP, sans erreur JavaScript, sans défilement horizontal ; pied de page avec forme juridique et SIRET ; bloc
de présentation vu avec une image de test non versionnée ; le nom du propriétaire n'apparaît que sur
`/mentions-legales`
**Référence** : PR vers `V3`
**Suites** : avatar et TVA, voir « Mise en ligne de la V3 » dans les points en suspens

---

## 2026-11-22 — V3 assemblée et vérifiée (coordination du chantier après audit design)

**Demande** : lancer toutes les corrections de l'audit, réparties entre plusieurs conversations, sous la supervision
d'une conversation maître qui vérifie, valide et fait la synthèse ; en faire une V3 et garder la V2 en secours.

**Réalisé** :
- Branche `V3` créée à partir de `V2` ; quatre conversations ont travaillé en parallèle, chacune sur ses fichiers :
  pages légales et « Qui suis-je » (PR #27), textes et chemin vers le contact (PR #26), accueil et menu des métiers
  (PR #28), style plus sobre et lisibilité (PR #29). Chaque PR a été vérifiée en local par la conversation maître
  avant fusion dans `V3` (dans l'ordre #25, #26, #27, #28, #29).
- Défaut bloquant trouvé à la vérification finale de l'ensemble : sur téléphone, la barre « Appeler / Devis gratuit »
  réapparaissait par-dessus le bouton « Envoyer le message » au moment de l'appui, et le message ne partait pas.
  Corrigé par la PR #30 (la barre est retirée tant que le formulaire est à l'écran), revérifié puis fusionné.
- Documentation : `CLAUDE.md` (rôle de `V3`), `docs/DEPLOIEMENT.md` (mise en ligne de la V3 et retour à la V2),
  `docs/CONTEXTE_ACTIF.md`.
- `V2` et le site en ligne n'ont pas été modifiés.

**Fichiers / zones touchés** : `CLAUDE.md`, `docs/DEPLOIEMENT.md`, `docs/CONTEXTE_ACTIF.md`, cet historique ; le détail
du code est dans les entrées des missions ci-dessous
**Vérifications** (site local, PHP 8.3 + MariaDB, Chromium à 1440x900 et 390x844) : `php -l` sur tous les PHP ;
12 pages publiques sans warning PHP, sans erreur JavaScript, sans défilement horizontal ; envoi du formulaire à
1440 et à 390 (clic et appui tactile, bouton en bas d'écran) : demande créée ; pages légales et « Qui suis-je »
testés avec des valeurs fictives non versionnées ; détecteur Impeccable sur l'accueil : 88 → 8 signaux (1440),
82 → 7 (390). Non vérifié par la conversation maître : espace client et administration une fois connecté
(contrôlés par captures par la mission 4), vrai téléphone, PHP 8.4.
**Référence** : PR #25 à #30 (vers `V3`), et la PR de cette entrée
**Suites** : voir « Mise en ligne de la V3 » dans les points en suspens

---

## 2026-11-22 — Barre mobile : le formulaire de contact ne partait plus quand le bouton d'envoi était en bas de l'écran

**Demande** : défaut bloquant trouvé à la vérification finale de la `V3` : sur téléphone, après avoir rempli le
formulaire de contact, un appui sur « Envoyer le message » pouvait ne rien envoyer.

**Réalisé** :
- **Cause** : la barre fixe « Appeler / Devis gratuit » (mission 2) était masquée pendant la saisie d'un champ, puis
  réapparaissait dès que le champ perdait le focus, c'est-à-dire au moment même de l'appui sur le bouton d'envoi. Si
  ce bouton se trouvait dans les 68 px du bas de l'écran, la barre passait dessus entre l'appui et le relâchement et
  le clic était perdu.
- **Correction** : la barre n'est plus liée au focus. Elle est retirée tant que le formulaire de contact est visible à
  l'écran (observateur dans `main.js`, qui pose la classe `barre-masquee`) et revient quand il en sort. Elle ne peut
  donc plus apparaître au-dessus d'un champ ni du bouton d'envoi. Sans JavaScript, la barre reste simplement affichée.
- Conséquence voulue : sur la page contact, la barre n'apparaît qu'une fois le formulaire dépassé (le téléphone est
  affiché en haut de cette page).

**Fichiers / zones touchés** : `public/Javascript/main.js`, `public/CSS/theme.css` (section « Mission 2 »)
**Vérifications** : `node --check` ; en local (PHP 8.3, MariaDB 10.11), Chromium à 390×844 (tactile) sur
`secteurs/vtc`, `contact` et l'accueil, sans faire défiler le bouton au préalable : envoi par clic, par appui tactile,
et par appui aux coordonnées avec le bouton placé tout en bas de l'écran (cas qui échouait 3 fois sur 3 avant la
correction) — à chaque fois POST, retour sur `contact` et message vert ; même envoi à 1440×900. Barre visible en
haut des pages, retirée quand le formulaire est à l'écran, de retour en bas de page ; « Devis gratuit » mène au
formulaire ; barre absente sur ordinateur ; aucune erreur JavaScript, aucun warning PHP, aucun défilement horizontal.
**Référence** : PR de la branche `claude/weby-2-textes-contact` (PR vers `V3`)
**Suites** : tester l'envoi du formulaire sur un vrai téléphone (iPhone compris) avant la mise en ligne de la `V3`.

---

## 2026-11-21 — Style plus sobre et lisibilité (mission 4/4 du chantier après audit design)

**Demande** : garder l'identité (bleu nuit + or) mais en plus sobre, et corriger les textes difficiles à lire relevés
par l'audit design du 2026-11-21 (PR #25). Travail en CSS uniquement, méthode Impeccable (`quieter` puis `polish`).

**Réalisé** :
- **Or en aplat, plus d'effets lumineux** : halos radiaux du hero, des sections, des packs, des cartes métier et du
  bandeau d'appel retirés ; ombres colorées des boutons et des pastilles remplacées par une ombre neutre ; textes en
  dégradé (mot du titre, chiffres clés, prix, numéros d'étape, code d'erreur) passés en couleur unie ; lueur du logo,
  bordure tournante de l'offre vedette, reflet des boutons et inclinaison 3D des cartes supprimés.
- **Palette** : le cyan vif devient un bleu ciel discret (`#8fc4ea`), le violet un bleu glacier (`#c9d6f5`), l'orange un
  ambre plus doux (`#f09a55`). `.btn-cyan` (« Découvrir le pack », « Ajouter au projet » de l'administration) devient
  un bouton secondaire en contour blanc : l'or reste la seule couleur d'action.
- **Contrastes** (mesurés sur les pixels réellement affichés, 1440 et 390 px) : bouton secondaire 16,7:1 (était 2,3) ;
  textes indicatifs du formulaire 6,9:1 (3,2) ; texte du centre du cycle 9,6:1 (3,4), « / 04 » 8,4:1 (4,0), petits
  libellés des phases 9,3 à 14:1 (4,0 à 4,4) ; liens « Contact » et « Espace client » 13:1 (3,8 et 3,9) ; badges du hero
  11,9:1 (4,48) ; sur-titre du hero sur téléphone 10,8 à 11,3:1 (2,5 à 3,0) ; chiffres 01–04 des solutions 5,5:1
  (illisibles). Contour des champs et des boutons discrets porté à 40 % de blanc (3:1), pastille de compteur rose
  foncée pour son texte blanc.
- **Tailles** : plus aucun texte sous 12 px sur téléphone (cycle, étiquettes des cartes métier, fil de messages,
  étapes de projet, compteurs, `code`).
- **Focus clavier** : anneau or clair de 2 px, identique sur liens, boutons, champs, menu, accordéon et cartes
  cliquables (12,2:1 sur le fond), à la place des anneaux bleus de Bootstrap.
- **Titre de l'accueil** : le mot qui change occupe sa propre ligne et ne revient jamais à la ligne ; la taille du
  titre suit la largeur de sa colonne. Le titre fait 2 lignes à toutes les largeurs (320 à 1440 px), quel que soit le
  mot : l'écart entre le titre et le paragraphe passe d'environ 100 px à 19 px, sans saut de mise en page.
- **Mouvement** : plus de rebond (courbe de sortie douce) ; cycle du hero calmé (une seule onde fine à l'arrivée sur
  une phase, plus d'étincelles, de flash ni de reflet) ; bandeau défilant ralenti (90 s au lieu de 40) et en pause au
  survol ou au toucher ; soulèvement des cartes limité à 3 px ; `prefers-reduced-motion` coupe toutes les animations
  (0 animation active mesurée).
- **Lecture** : paragraphes d'introduction limités à 62 caractères de large, titres équilibrés (`text-wrap`).
- **Après fusion de `V3`** (missions 1 à 3) : sections CSS des trois missions harmonisées (ambre de la charte, lien
  « Découvrir nos packs ») ; script d'inclinaison 3D des cartes retiré de `main.js` ; couleurs des arcs du cycle
  alignées sur la charte dans `inc/partials/cycle.php` ; titres des autres pages ramenés à la même échelle que celui
  de l'accueil (3,4 rem au plus au lieu de 3,9) ; sur téléphone, le bas du pied de page (copyright, forme juridique,
  SIRET) s'arrête 16 px au-dessus du bouton « retour en haut » au lieu de passer dessous.
- Charte graphique et décisions mises à jour (style sobre).

**Fichiers / zones touchés** : `public/CSS/theme.css`, `docs/CHARTE_GRAPHIQUE.md`, `docs/DECISIONS.md`,
`docs/audits/captures-2026-11-21-style-sobre/` (captures avant / après), `docs/HISTORIQUE.md` ; après fusion de `V3`,
à la demande de la conversation maître : `public/Javascript/main.js` (retrait de l'inclinaison), `inc/partials/cycle.php`
(couleurs des arcs).
**Vérifications** : `php -l` et `node --check` sur les fichiers modifiés ; site local (PHP 8.3 + MariaDB 10.11) sur la
`V3` assemblée ; Chromium à 1440×900 et 390×844 sur l'accueil, une prestation, un métier, contact, mentions légales,
confidentialité, connexion, tableau de bord et profil client, administration (tableau, nouveau projet), supervision :
aucun warning PHP, aucune erreur JavaScript, aucun défilement horizontal, captures relues. 166 mesures de contraste
conformes (pixels réellement affichés), aucun texte sous 12 px. Détecteur Impeccable, `V3` avant → après, sur 6 pages
et 2 largeurs : 296 → 78 signaux (accueil 68 → 8 à 1440 et 60 → 7 à 390 ; métier 36 → 13 et 39 → 17 ; prestation
24 → 7 et 22 → 7 ; contact 14 → 5 et 11 → 5 ; mentions légales 5 → 2 et 5 → 3 ; connexion 6 → 2) ; halos 60 → 0,
ombres lumineuses 57 → 0, textes en dégradé 32 → 0, contraste 20 → 0, palette violet/cyan 10 → 0, rebond 2 → 0, textes
trop petits 3 → 0, longueur de ligne 1 → 0. Restent les signaux liés au balisage (sur-titres en capitales, tuiles
d'icônes, bandeau défilant, police Inter de la charte).
**Référence** : PR #29 vers `V3` (branche `claude/weby-4-style-sobre`)
**Suites** : voir « Points en suspens » (bouton pause du bandeau du haut d'accueil, sur-titres).

## 2026-11-21 — Accueil plus court et navigation des métiers (mission 3 du chantier design)

**Demande** : après l'audit design du 2026-11-21 (PR #25), raccourcir l'accueil (8 200 px sur ordinateur, 16 900 px sur
téléphone, offre et prix présentés trois fois) et rendre les 12 pages métier accessibles depuis le menu. Méthode
Impeccable (`distill`, `layout`), sans refonte du style.

**Réalisé** :
- **Accueil** (`inc/content_accueil.php`) : ordre = haut de page, 2 packs, **métiers** (remontés juste après les
  packs), chiffres, réalisations, tarifs, appel à l'action, contact. Retirés de l'accueil : la **grille des
  6 prestations** (elle répétait les packs et les tarifs, avec des photos de banque d'images, et pesait 1 456 px sur
  ordinateur et 3 498 px sur téléphone) et la **méthode en 4 étapes** (même idée que le cycle animé du haut de page,
  validé par le propriétaire). Aucun fichier supprimé : les partiels servent toujours aux pages prestations et métier.
- **Tarifs de l'accueil en lignes** (`inc/partials/pricing.php`, option `"compact"`) : une ligne par offre (nom,
  contenu, prix « à partir de », lien « Voir le détail » vers la page de la prestation) au lieu de 4 cartes ; ajout de la
  ligne *Gestion & administratif* (30 € / acte RH, prix de la page *Gestion*) pour que les 4 pages prestations restent
  accessibles depuis l'accueil. Les pages prestations gardent leurs cartes.
- **Hauteur de l'accueil** : 8 215 → 6 196 px à 1440 px (−25 %) ; 16 855 → 10 858 px à 390 px (−36 %).
  Après fusion de la V3 (bloc « Qui suis-je » et pied de page de la mission 1) : 6 408 px et 11 557 px.
- **Menu** (`inc/header.php`, bloc `<nav>`) : nouvelle entrée **« Votre métier »** (les 12 métiers, lus dans
  `inc/secteurs.php`, sur 2 colonnes sur ordinateur, liste dans le menu mobile) ; les déroulants (*Prestations*,
  *Votre métier*, *Administration*, compte) sont de vrais boutons (plus de `href="#"`), utilisables au clavier (Entrée,
  flèches, Échap) ; le logo et *Accueil* pointent vers `/` et non plus `/accueils` ; page en cours signalée
  (`aria-current`) ; le menu mobile défile s'il dépasse l'écran ; libellés sur une ligne entre 992 et 1200 px.
- **Bandeau des métiers** (`inc/partials/secteurs.php`, `main.js`) : le message « Survolez une carte pour mettre en
  pause » s'affichait encore sur un téléphone émulé (il dépendait de la détection du survol) : remplacé par une aide
  unique valable partout ; ajout d'un **bouton pause / lecture** (clavier et tactile) ; flèches et cartes parcourables
  au clavier (vérifié).
- **Pages métier** (`inc/content_secteur.php`) : bouton « Demander un devis gratuit » sous les solutions (mène au
  formulaire de la page) ; « C'est mon cas » est conservé comme lien de reconnaissance : il mène au formulaire de la
  page, prérempli avec le métier et le casse-tête choisi ; en bas de page, le bandeau défilant est remplacé par des
  **liens fixes vers les 11 autres métiers** (plus simples au clavier et au doigt, utiles au référencement).
- **Libellé unique** « Demander un devis gratuit » sur l'accueil (packs, tarifs) et les grilles de tarifs.
- Réalisations : liens `*.netlify.app` **non modifiés** (décision du propriétaire en attente).

**Fichiers / zones touchés** : `inc/content_accueil.php`, `inc/header.php` (bloc `<nav>`), `inc/partials/secteurs.php`,
`inc/partials/pricing.php`, `inc/content_secteur.php`, `public/Javascript/main.js` (bandeau des métiers),
`public/CSS/theme.css` (section « Mission 3 » ajoutée en fin de fichier), `README.md`, `docs/DECISIONS.md`
**Vérifications** : `php -l` sur les 5 fichiers PHP ; site en local (PHP 8.3, MariaDB) ; Chromium à 1440x900 et 390x844
sur l'accueil (`/` et `/accueils`), 2 pages métier, les 4 pages prestations, contact et connexion : aucun warning PHP,
aucune erreur JavaScript, aucune requête en échec, aucun défilement horizontal ; menu « Votre métier » ouvert au
clavier, page métier ouverte avec les flèches et Entrée ; barre sur une ligne à 992, 1100 et 1280 px ; bandeau : pause,
reprise, flèches au clavier, mouvement réduit (pas de défilement, bouton pause masqué) ; captures relues. Après fusion
de `V3` (missions 1 et 2) : mêmes contrôles refaits sur l'accueil, une page métier, une page prestation, le contact et
les mentions légales ; le menu mobile ouvert s'arrête au-dessus de la barre fixe du bas (corrigé) ; pied de page avec
les 12 métiers ; aucun lien vers `accueils`. Non testé :
la barre avec un compte administrateur connecté (mêmes boutons, deux entrées de plus).
**Référence** : PR #28 vers `V3` (branche `claude/weby-3-accueil-navigation`) ; rien ne part en production tant que la V3 n'est pas validée
**Suites** : voir « Accueil court et menu « Votre métier » » dans les points en suspens.

---

## 2026-11-21 — Confiance : mentions légales, confidentialité, « Qui suis-je », pied de page

**Demande** : mission 1/4 du chantier qui suit l'audit design (PR #25) : le site n'a ni mentions légales
(`/mentions-legales` en 404), ni politique de confidentialité, ni identité visible. Construire la structure sans
inventer aucune donnée.

**Réalisé** :
- **Clés d'identité légale** dans `config/config.php`, vides, à remplir par le propriétaire (`legal_*`, `qui_*`).
  Hébergeur renseigné d'après les conditions générales de Hostinger (entité contractante pour l'Union européenne :
  Hostinger International Limited, Larnaca, Chypre) ; Hostinger ne publie pas de téléphone : clé laissée vide.
- **Pages `/mentions-legales` et `/confidentialite`** : chaque valeur vient de la config ; une valeur obligatoire
  vide s'affiche « À compléter » (repère orange) avec un bandeau « Page incomplète » qui liste les clés manquantes.
  Tant que c'est incomplet, les pages envoient `X-Robots-Tag: noindex` et ne sont pas dans `sitemap.xml` ; elles y
  entrent seules une fois la config remplie. La politique de confidentialité décrit les traitements réels du code :
  formulaire de contact et filtre anti-spam, espace client, journal (IP tronquée, 400 jours), mesure d'audience
  maison (sans cookie ni IP, 400 jours), cookie de session seul, fichiers chargés chez Google Fonts et jsDelivr,
  hébergeur, droits et CNIL.
- **Bloc « Qui suis-je »** (`inc/partials/qui_suis_je.php`) : photo, prénom, fonction, parcours, téléphone et mail.
  Masqué tant que prénom, texte ou photo manquent (ou que le fichier photo n'existe pas). Inclus sur la page contact
  et sur l'accueil (une ligne avant l'appel à l'action final).
- **Pied de page** : colonne « Métiers » (les 12 pages `secteurs/…`, lues dans `inc/secteurs.php`), liens Mentions
  légales et Confidentialité, forme juridique et SIRET affichés seulement s'ils sont renseignés, logo et « Accueil »
  vers `/`, « Fait avec passion pour les entrepreneurs » remplacé par « Devis gratuit, réponse sous 48 h ouvrées ».
- **`/accueils` redirigé (301) vers `/`**, paramètres conservés (`utm_source`) ; l'URL canonique de l'accueil était
  déjà `/`. Les redirections internes vers `accueils` (messages après connexion, etc.) continuent de fonctionner.
- Hors périmètre touché par nécessité, ajouts seulement : `controllers/Visiteur/Visiteur.controller.php` (deux
  méthodes de page et le plan du site, qui y est généré) ; `models/Supervision/Audience.class.php` (nom lisible des
  deux pages dans *Supervision → Audience*, ajout autorisé par la conversation maître).

**Fichiers / zones touchés** : `config/config.php`, `index.php`, `controllers/Visiteur/Visiteur.controller.php`,
`models/Supervision/Audience.class.php`, `inc/legal.php`, `inc/content_mentions_legales.php`, `inc/content_confidentialite.php`, `inc/partials/qui_suis_je.php`
(nouveaux), `views/Visiteur/mentionsLegales.view.php`, `views/Visiteur/confidentialite.view.php` (nouveaux),
`views/Visiteur/contact.view.php`, `inc/content_accueil.php` (une ligne), `inc/footer.php`, `public/CSS/theme.css`
(section « Mission 1 » en fin de fichier), `README.md`, `docs/DECISIONS.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` sur tous les PHP modifiés ; en local (PHP 8.3, MariaDB), Chromium à 1440x900 et 390x844 :
mentions légales, confidentialité, contact, accueil, config vide puis remplie de valeurs fictives (fichier local non
versionné) : repères « à compléter » et bandeau visibles puis disparus, bloc « Qui suis-je » absent puis affiché,
ligne SIRET du pied de page absente puis affichée ; `/accueils` → 301 vers `/` (avec et sans paramètres), 404
conservée pour une adresse inconnue, `sitemap.xml` 18 adresses puis 20 ; aucun warning PHP, aucune erreur JavaScript,
aucun défilement horizontal ; captures relues. Après fusion de `V3` (mission 2) dans la branche : mêmes pages aux
deux tailles, la barre fixe « Appeler / Devis gratuit » apparaît sur les pages légales et ne masque pas la fin du pied
de page (32 px d'écart sur téléphone).
**Référence** : PR #27 vers `V3` (branche `claude/weby-1-confiance-legal`)
**Suites** : voir « Identité légale et « Qui suis-je » » dans les points en suspens.

---

## 2026-11-21 — Audit design, mission 2/4 : textes et chemin vers le contact

**Demande** : après l'audit design du site (PR #25, `docs/audits/2026-11-21-audit-design.md`), retirer les affirmations
invérifiables, clarifier les textes et rendre l'appel et le devis accessibles partout, surtout sur téléphone
(méthode Impeccable, `clarify` et `adapt`). Chantier en quatre missions menées en parallèle ; celle-ci est la 2.

**Réalisé** :
- **« 95 % » retiré** partout (haut de l'accueil, chiffres clés par défaut, pages *Lancement* et *Marketing*, y compris
  le haut de ces deux pages, dont les textes sont dans le contrôleur), sans chiffre de remplacement : à la place, des faits déjà affichés ailleurs sur le site (devis et
  premier échange gratuits, réponse sous 48h, paiement en 2x ou 3x sans frais dès 200 €).
- **Haut de l'accueil** : bouton principal « Demander un devis gratuit » (vers `contact`), bouton secondaire d'appel
  affichant le numéro (`tel:`) ; « Découvrir nos packs » devient un lien discret sous les deux boutons.
- **Bandeau d'appel** (`cta.php`, bas des pages) : « Allons-y ! » remplacé par « Demander un devis gratuit » et un vrai
  bouton d'appel avec le numéro, suivis des horaires.
- **Barre fixe sur téléphone** (moins de 768 px), pages visiteur uniquement (ni connexion, ni espace client, ni
  administration) : « Appeler » et « Devis gratuit ». Le pied de page et le bouton « retour en haut » lui laissent la
  place ; elle s'efface pendant la saisie d'un formulaire (clavier ouvert) et respecte les zones sûres iOS. Sur la
  page contact, « Devis gratuit » descend au formulaire au lieu de recharger la page.
- **Clics téléphone** : les nouveaux liens `tel:` sont comptés par le suivi existant de `main.js` (aucun changement
  de JavaScript nécessaire).
- **Formulaire de contact** : ligne « Sans engagement · Réponse sous 48h ouvrées » sous le bouton d'envoi. Page
  contact : le titre « Parlons de votre projet » n'apparaît plus qu'une fois (celui du haut de page).
- **Jargon expliqué** à la première occurrence : Kbis, greffe, CMA, JO, ACRE, ARCE (*Lancement*), SEO (*Site
  internet*), e-réputation (*Marketing*). *Gestion* : DPAE et DSN étaient déjà expliqués, rien à changer.
- **Libellé unique** « Demander un devis gratuit » dans les fichiers de la mission, dont le bouton du haut des pages
  métiers (« Devis gratuit » reste dans la barre de navigation et la barre fixe).

**Fichiers / zones touchés** : `inc/header.php` (haut de page uniquement), `inc/partials/stats.php`,
`inc/partials/cta.php`, `inc/partials/contact_form.php`, `inc/partials/barre_mobile.php` (nouveau),
`inc/content_contact.php`, `inc/content_lancement.php`, `inc/content_site.php`, `inc/content_marketing.php`,
`views/common/template.php` (une ligne), `controllers/Visiteur/Visiteur.controller.php` (textes affichés uniquement,
aucune logique), `public/CSS/theme.css` (section « Mission 2 » ajoutée à la fin, aucune règle
existante modifiée), `README.md`, `docs/DECISIONS.md`
**Vérifications** : `php -l` sur chaque fichier PHP modifié ; site en local (PHP 8.3, MariaDB 10.11) ; avec Chromium
à 1440×900 et 390×844 : accueil, contact, les quatre prestations, une page métier — aucun warning PHP, aucune erreur
JavaScript, aucune requête en échec, aucun défilement horizontal ; captures regardées (haut de l'accueil, bandeau
d'appel, formulaire, bas de page). Barre absente sur ordinateur et sur la page de connexion ; sur téléphone elle ne
recouvre ni la dernière ligne du pied de page ni le bouton d'envoi, et disparaît pendant la saisie. Clic sur le
téléphone de la barre et du bandeau : une ligne `telephone` dans `clics_contact` à chaque fois. Détecteur Impeccable :
aucun constat sur les règles ajoutées.
**Référence** : PR #26, branche `claude/weby-2-textes-contact` (brouillon, PR vers `V3`, la branche du chantier créée à
partir de `V2` ; `V2` reste la production et n'est pas touchée)
**Suites** : voir « Audit design, mission 2 » dans les points en suspens.

---

## 2026-11-21 — Audit design et ergonomie du site (critique Impeccable)

**Demande** : vérifier le site en ligne et donner un avis.

**Réalisé** :
- Critique Impeccable (méthode pbakaus/impeccable) sur https://webycloudy.com : revue design par un agent
  (captures 1440 et 390 px de l'accueil, d'une prestation, de deux pages métier et du contact) et analyse
  automatique par un second agent (détecteur Impeccable sur les sources et les pages en ligne, console navigateur).
- Note : 22/32 (heuristiques de Nielsen, 2 non applicables à une vitrine) — « Acceptable ».
- Aucun changement du site : avis seulement, corrections à décider par le propriétaire.

**Fichiers / zones touchés** : `docs/audits/2026-11-21-audit-design.md` (rapport), cet historique
**Vérifications** : 0 erreur JavaScript, 0 requête en échec, pas de défilement horizontal en 390 px ;
`/mentions-legales` renvoie 404 ; `/accueils` répond 200 en plus de `/`
**Référence** : PR #25 (vers `V3`)
**Suites** : voir « Audit design du 2026-11-21 » dans les points en suspens

---

## 2026-10-30 — Demandes de spam : filtre du formulaire de contact et bouton de suppression

**Demande** : les messages de « Christopher » et « Stephen » (sujet « traffic ») semblent faux ; mettre en place un
moyen de supprimer ces demandes et un filtre anti-spam sur le formulaire de contact.

**Réalisé** :
- **Diagnostic** : démarchage typique (vente de trafic ou de référencement), envoyé en masse ; le champ piège ne l'a
  pas arrêté (humain ou robot plus évolué). Conseillé de ne pas répondre ni cliquer, et de les marquer comme
  indésirables dans la boîte mail. Il n'existait aucun moyen de supprimer une demande.
- **Bouton *Supprimer (spam)*** sur la page d'une demande, réservé au super administrateur, avec confirmation : la
  demande et ses messages sont supprimés (ils ne comptent plus dans les demandes, les points d'attention ni le taux de
  contact). Trace au journal (« Demande supprimée (spam) »). Un administrateur simple ne voit pas le bouton et une
  requête forcée est refusée.
- **Filtre anti-spam du formulaire de contact** (`controllers/antiSpam.class.php`), en plus du champ piège : le
  formulaire porte son heure d'affichage, signée avec le jeton anti-CSRF ; il est refusé s'il est envoyé moins de 3 s
  après l'affichage ou sans heure valable, s'il contient du code de lien (`<a href`, `[url`), plus de 2 liens ou une
  formule de démarchage en anglais (« traffic », backlinks, guest post, casino, crypto…). « SEO », « trafic » et un lien
  seul (le site actuel d'un client) restent acceptés. Rien n'est enregistré ni envoyé ; le visiteur voit un message avec
  le mail et le téléphone de l'agence et retrouve son texte dans le formulaire ; le refus est noté au journal
  (« Message de contact bloqué (spam) », catégorie *Sécurité*, avec la raison).
- Page d'une demande : les cartes de la colonne de droite gardent leur hauteur naturelle (elles s'étiraient sur toute
  la hauteur de la colonne, défaut déjà présent, aggravé par la nouvelle carte).

**Fichiers / zones touchés** : `controllers/antiSpam.class.php` (nouveau), `controllers/Visiteur/Visiteur.controller.php`,
`controllers/SuperAdministrateur/SuperAdministrateur.controller.php`, `models/Espace/Espace.model.php`,
`models/Supervision/Journal.class.php`, `index.php`, `inc/partials/contact_form.php`, `views/Administrateur/demande.view.php`,
`README.md`, `docs/DECISIONS.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; en local (PHP 8.3, MariaDB non strict) : refusés et notés au journal, sans demande créée :
envoi immédiat, sans heure d'ouverture, heure falsifiée, sujet « traffic », 3 liens, `<a href=…>` ; accepté : message avec
un lien, « SEO » et « trafic » ; Chromium sur téléphone : message tapé normalement reçu, message « traffic » refusé
avec le texte conservé ; super administrateur (390 et 1440 px) : carte *Spam*, confirmation, demande et messages
supprimés, événement au journal ; administrateur simple : pas de carte, requête forcée refusée ; formulaire présent sur
l'accueil, le contact et les pages métiers ; aucun défilement horizontal, aucune erreur JavaScript, aucun warning PHP.
**Référence** : PR de la branche `claude/visitors-no-requests-605re1`
**Suites** : voir « Spam du formulaire de contact » dans les points en suspens.

---

## 2026-10-30 — Audience par le navigateur en ligne

**Demande** : valider (fusionner) la PR #21.

**Réalisé** :
- PR #21 fusionnée dans `V2` (commit `e6726b1`). Le déploiement automatique Hostinger est parti seul : la nouvelle
  version était en ligne moins d'une minute après la fusion.

**Fichiers / zones touchés** : Hostinger (déploiement de `V2`), `docs/HISTORIQUE.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : site en ligne lu depuis l'environnement de Claude Code : la page d'accueil contient la balise de mesure
pour un navigateur et pas pour Googlebot ; `mesure` répond 204 ; accueil, contact, une page métier, *Site internet*,
connexion et `sitemap.xml` en 200. La création des tables (schéma 3) et l'enregistrement des visites ne sont pas
vérifiables sans accès à la base : à contrôler par le propriétaire (voir « Points en suspens »).
**Référence** : PR #21 (fusion `e6726b1`) ; PR de cette entrée
**Suites** : vérifications de « Audience par le navigateur » dans les points en suspens.

---

## 2026-10-30 — Audience : nombre de robots et de spams écartés affiché

**Demande** : faire quand même figurer, à côté des statistiques, le nombre de visiteurs qui sont des robots ou du spam.

**Réalisé** :
- Chaque page publique servie est notée dans une nouvelle table `pages_servies` (même empreinte anonyme, sans IP), avec
  sa catégorie : *robot déclaré* (navigateur qui se présente comme un robot, ou aucun), *spam de provenance* (visite
  prétendant venir d'un site de spam) ou *navigateur*. Un « navigateur » dont aucune page du jour n'a été confirmée par
  le navigateur (pas de JavaScript) est un *robot déguisé*. Les vrais visiteurs ne sont pas comptés comme robots.
- **Tableau de bord** : « + N robot(s) écarté(s) » sous le nombre de visiteurs, et « N robots et spams écartés » dans
  le bloc *Visiteurs par jour*. **Audience** : bloc *Robots et spams écartés* (total, pages demandées, part des
  visiteurs, détail par catégorie, explication). C'est une estimation : une vraie personne sans JavaScript, ou qui
  repart en moins d'une seconde, est comptée parmi les robots déguisés.
- Index `(visiteur, created_at)` sur `pages_vues` pour ce calcul. Toujours le schéma 3 (PR #21 pas encore fusionnée).

**Fichiers / zones touchés** : `models/Supervision/Audience.class.php`, `models/Supervision/Supervision.model.php`,
`models/Installation.class.php`, `database.sql`, `controllers/SuperAdministrateur/Supervision.controller.php`,
`views/SuperAdministrateur/supervision/audience.view.php`, `views/SuperAdministrateur/supervision/widgets/audience.php`,
`views/SuperAdministrateur/supervision/widgets/chiffres.php`, `README.md`, `docs/DEPLOIEMENT.md`, `docs/DECISIONS.md`
**Vérifications** : `php -l` ; en local, base au schéma 2 → schéma 3 avec les trois nouvelles tables. Googlebot (2
pages) et le Chromium sans écran du script de test (page de connexion) comptés en robots déclarés, une visite venant de
`addurl.in` en spam, un faux Firefox (`curl`, 3 pages, sans JavaScript) en robot déguisé ; le vrai visiteur Chromium
(5 pages confirmées) n'est compté qu'en visiteur. Tableau de bord et *Audience* à 390 et 1440 px : affichage correct,
aucun défilement horizontal, aucune erreur JavaScript, aucun warning PHP.
**Référence** : PR #21 (branche `claude/visitors-no-requests-605re1`)
**Suites** : celles de l'entrée suivante.

---

## 2026-10-30 — Audience : robots écartés, clics sur le téléphone et le mail mesurés

**Demande** : 464 visiteurs en 30 jours et aucune vraie demande : problème de design ou de confiance ? Puis : compter
seulement les vrais navigateurs et mesurer les clics sur le téléphone, le mail et WhatsApp.

**Réalisé** :
- **Diagnostic** (capture de la supervision) : la plupart des « visiteurs » étaient des robots. 412 sur 464 en accès
  direct, seulement 10 venus de Google, des sources de spam (onoda-19es.blog, five.co.in, wnnkd.com, addurl.in,
  linkbuildingpack…), 17 % de mobiles seulement, la page *secteurs* presque aussi vue que l'accueil (robot qui ouvre
  toutes les pages) ; les « demandes » étaient elles aussi du spam (« traffic »). La mesure n'écartait que les robots
  qui se déclarent comme tels ; un visiteur est compté une fois par jour (464 = visiteurs-jours). Conclusion donnée au
  propriétaire : peu de vrais visiteurs, donc 0 demande n'est pas anormal ; le premier chantier est l'acquisition, puis
  les éléments de confiance (photo, avis, SIRET, photos réelles, délai de réponse, téléphone visible).
- **Mesure par le navigateur** : la page n'est plus comptée à sa génération. Elle contient un jeton signé (page,
  provenance, heure ; valable 12 h) que `main.js` renvoie en POST à l'adresse `mesure`, avec le jeton anti-CSRF de la
  session, une fois la page visible à l'écran. Les robots qui n'exécutent pas le JavaScript ou ne gardent pas le cookie
  de session ne sont plus comptés ; un même jeton ne compte qu'une page vue. L'adresse `mesure` répond toujours 204,
  sans redirection ni message.
- **Sites de spam** : une visite venue d'un site de spam de référent (liste et mots-clés dans `Audience::SOURCES_SPAM`)
  n'est pas comptée.
- **Clics de contact** : un clic sur un lien `tel:`, `mailto:` ou WhatsApp (`wa.me`, `api.whatsapp.com`) est enregistré
  (une fois par type et par page affichée). Nouveau bloc *Contacts directs* dans *Audience* ; les clics entrent dans le
  taux de contact (un visiteur qui clique sur le téléphone puis le mail compte une fois). Le site n'a pas encore de lien
  WhatsApp : il sera compté dès qu'il en aura un.
- **Pages métiers** comptées séparément (`secteurs/vtc` → « Métier : VTC & transport ») au lieu d'un seul « secteurs ».
- **Schéma version 3** : tables `pages_vues` et `clics_contact`, créées automatiquement au premier chargement après le
  déploiement. L'ancienne table `visites` est gardée (rien n'est effacé) mais n'est plus affichée : les chiffres
  repartent de zéro, avec la mention « Mesure par le navigateur depuis le … ».

**Fichiers / zones touchés** : `models/Supervision/Audience.class.php`, `models/Supervision/Supervision.model.php`,
`models/Installation.class.php`, `database.sql`, `index.php`, `controllers/MainController.controller.php`,
`controllers/SuperAdministrateur/Supervision.controller.php`, `views/common/template.php`, `public/Javascript/main.js`,
`views/SuperAdministrateur/supervision/audience.view.php`, `views/SuperAdministrateur/supervision/widgets/audience.php`,
`views/SuperAdministrateur/supervision/widgets/chiffres.php`, `README.md`, `docs/DEPLOIEMENT.md`, `docs/DECISIONS.md`,
`docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; en local (PHP 8.3, MariaDB en mode non strict comme la production), base au schéma 2 avec
des visites existantes : passage automatique au schéma 3, anciennes visites conservées. Afficher une page n'enregistre
plus rien ; la balise de mesure est absente pour un robot déclaré, une visite venue d'un site de spam et un super
administrateur connecté. Envois refusés sans rien enregistrer : jeton falsifié, jeton de plus de 12 h, jeton anti-CSRF
faux ou absent, pas de cookie de session, robot, GET, type inconnu, page vue rejouée ; envois valides enregistrés. Avec
Chromium (téléphone) : 5 pages parcourues → 5 pages vues (accueil, contact, métier, site internet) ; deux clics sur le
téléphone et un sur le mail → 1 clic téléphone et 1 clic mail. *Supervision* (tableau de bord et *Audience*) à 390 et
1440 px : affichage correct, taux de contact à 100 % pour un visiteur qui a cliqué deux fois, aucun défilement
horizontal, aucune erreur JavaScript, aucun warning PHP.
**Référence** : PR de la branche `claude/visitors-no-requests-605re1`
**Suites** : vérifications après fusion (voir « Points en suspens ») ; travailler l'acquisition (Google, Instagram,
Leboncoin avec `?utm_source=`) et les éléments de confiance du site.

---

## 2026-10-30 — Faille PHP « PHP2Shell » : version du serveur vérifiée, version de PHP masquée

**Demande** : faut-il mettre à jour PHP après l'annonce d'une faille PHP ? Puis masquer la version de PHP.

**Réalisé** :
- Faille « PHP2Shell » (CVE-2026-109618 et CVE-2026-109619, exécution de code à distance, exploitée) corrigée le
  2026-10-21 dans PHP 8.4.27. Le site en ligne répond `X-Powered-By: PHP/8.4.27` : Hostinger a déjà installé la
  version corrigée, rien à faire. Une autre faille (CVE-2026-115560) sera corrigée dans la prochaine version (8.4.28).
- Version de PHP masquée : `header_remove("X-Powered-By")` en tête de `index.php` ; le site n'indique plus sa
  version de PHP aux visiteurs (et aux robots qui cherchent des serveurs vulnérables).

**Fichiers / zones touchés** : `index.php`
**Vérifications** : `php -l` ; serveur PHP intégré avec `expose_php` activé : l'en-tête est présent sans la ligne et
absent avec ; accueil, contact, connexion et `sitemap.xml` en 200 sans l'en-tête.
**Référence** : PR #20 (branche `claude/https-injection-signup-a5ja6l`)
**Suites** : après fusion, vérifier que `https://webycloudy.com/` ne renvoie plus `X-Powered-By` ; contrôler que PHP
passe en 8.4.28 quand elle sortira (hPanel, *Configuration PHP*).

---

## 2026-10-30 — Correctif anti-robots en ligne, compte du robot supprimé

**Demande** : fusionner la PR #19 ; trouver le bouton *Supprimer* pour retirer le compte du robot.

**Réalisé** :
- PR #19 fusionnée dans `V2` (commit `9e479a0`). Le déploiement automatique Hostinger est parti seul : le nouveau
  formulaire d'inscription (contrôle du login, champ piège) était en ligne environ 20 s après la fusion.
- Sur téléphone, le bouton *Supprimer* de *Gestion complète* est dans la dernière colonne (*Action*) : il faut faire
  glisser le tableau vers la gauche pour le voir. Indiqué au propriétaire, qui a supprimé le compte du robot.
- Proposé de placer le bouton sous le login pour qu'il soit visible sans glisser ; le propriétaire réfléchit, ainsi
  qu'à étendre la suppression à d'autres comptes (attention : supprimer un client efface ses projets et documents).

**Fichiers / zones touchés** : Hostinger (déploiement de `V2`), base de production (compte du robot supprimé par le
propriétaire), `docs/HISTORIQUE.md`, `docs/DEPLOIEMENT.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : site en ligne lu depuis l'environnement de Claude Code : `creerCompte` sert le nouveau formulaire
(champ piège, `maxlength="30"`, motif du login) ; accueil, contact, connexion, *Site internet* et `sitemap.xml` en 200.
Aucun compte de test créé en production (un vrai mail serait parti). La suppression du robot est confirmée par le
propriétaire, pas vérifiée par Claude Code (pas d'accès à la base de production).
**Référence** : PR #19 (fusion `9e479a0`) ; PR de cette entrée
**Suites** : compte de test pour le mail de validation ; décisions sur le bouton *Supprimer* (voir « Points en suspens »).

---

## 2026-10-30 — Inscription : comptes de robots et mails de spam bloqués

**Demande** : un compte au login étrange, « * * * <a href="http://kariangroup.ru/go-na », est apparu dans
*Administration → Droits* ; le propriétaire demande s'il s'agit d'une injection, d'un problème de sécurité.

**Réalisé** :
- **Diagnostic** : pas d'injection réussie. Le login est encodé en HTML à l'enregistrement et les requêtes SQL sont
  préparées : la balise s'affiche en texte (c'est pour cela qu'on la voit) et n'est jamais exécutée. Le login est
  coupé à 50 caractères (encodé, il dépasse la colonne `login VARCHAR(50)` et MySQL le tronque sans erreur en
  production). C'est un **robot de spam** : il remplit le formulaire d'inscription avec un lien publicitaire comme
  login et l'adresse mail d'un tiers. Le site envoyait alors, depuis `info@webycloudy.com`, un mail « Bonjour
  <login> » contenant ce lien : le site servait de relais à spam, ce qui nuit à la réputation du domaine (mails de
  l'agence classés en indésirables). Le lien « Renvoyer le mail de validation » (`renvoyerMailValidation/…`)
  permettait en plus de renvoyer ce mail sans limite.
- **Login limité** à 3 à 30 caractères : lettres sans accent, chiffres, point, tiret, tiret bas (contrôle côté serveur
  et dans le navigateur, avec une aide sous le champ). Les comptes existants ne sont pas concernés.
- **Champ piège invisible** dans le formulaire d'inscription (comme celui du contact) : rempli, rien n'est créé ni
  envoyé.
- **Mail de validation sans le login** : « Bonjour, » puis le lien ; un login ne peut plus faire passer de texte dans
  un mail envoyé par le site. Ajout de « Si vous n'avez pas créé de compte, ignorez ce mail. »
- **Renvoi du mail de validation limité** : au plus un mail par quart d'heure et 3 renvois par jour pour un compte
  (compté dans le journal d'activité, nouvel événement « Mail de validation renvoyé »).
- **Suppression des comptes non validés** par le super administrateur : bouton *Supprimer* dans *Gestion complète*,
  uniquement sur les comptes client jamais validés (pas sur un compte validé, un administrateur ni son propre
  compte), avec confirmation ; projets, documents et demandes rattachés sont supprimés aussi ; trace au journal.

**Fichiers / zones touchés** : `index.php`, `controllers/Utilisateur/Utilisateur.controller.php`,
`controllers/SuperAdministrateur/SuperAdministrateur.controller.php`, `models/SuperAdministrateur/SuperAdministrateur.model.php`,
`models/Supervision/Journal.class.php`, `inc/content_creerCompte.php`, `views/SuperAdministrateur/gestionFullUtilisateur.view.php`,
`README.md`, `docs/DECISIONS.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; en local (PHP 8.3, MariaDB 10.11 en mode non strict comme la production) : le login
du robot, reproduit à l'identique, est bien tronqué à 50 caractères avant correction ; après correction, inscription
avec ce login refusée (aucun compte, aucun mail), champ piège rempli → rien créé, logins trop courts, trop longs, avec
espace, accent, `/` ou `:` refusés, `jean.dupont` accepté avec mail « Bonjour, » ; renvoi refusé juste après
l'inscription, 3 renvois maximum sur une journée, de nouveau possible le lendemain ; *Supprimer* présent sur les seuls
comptes non validés, suppression d'un compte validé ou de son propre compte refusée (même en forçant la requête),
compte du robot supprimé et tracé au journal ; pages d'administration, de supervision, d'accueil et de contact en 200
sans warning PHP ; Chromium à 390 et 1440 px : contrôle du login dans le navigateur, champ piège invisible,
confirmation avant suppression, aucun défilement horizontal, aucune erreur JavaScript.
**Référence** : PR #19 (branche `claude/https-injection-signup-a5ja6l`)
**Suites** : après fusion, supprimer le compte du robot et tester une inscription réelle (voir « Points en suspens »).

---

## 2026-10-08 — Search Console : erreurs 404 et pages en double corrigées

**Demande** : le propriétaire reçoit des mails de Google Search Console (« De nouvelles raisons empêchent l'indexation
des pages », motif *Introuvable (404)*, le 2026-10-07) ; comprendre le message et régler le problème.

**Réalisé** :
- **Diagnostic** : rapport *Indexation des pages* au 2026-10-04 : 8 pages indexées, 6 non indexées pour 3 motifs —
  *Introuvable (404)*, *Page en double sans URL canonique sélectionnée par l'utilisateur*, *Page avec redirection*.
  Google connaît encore les pages de l'ancien site statique V1 (`index.html`, `projets.html`) ; depuis la mise en ligne
  de la V2 le 2026-10-02 elles n'existent plus sur le serveur (vérifié par l'API de fichiers Hostinger) et répondaient
  en 404. Les doublons viennent de l'accueil servi sous plusieurs adresses (`/`, `/accueils`, `/?utm_source=…`)
  sans URL canonique. La V2 n'avait ni `robots.txt` ni plan du site.
- **Anciennes adresses redirigées (301)** dans `index.php` : `index.html`, `index.htm`, `accueil` → accueil ;
  `projets.html`, `projets` → *Site internet*, section réalisations.
- **URL canonique** sur chaque page publique (`<link rel="canonical">`, adresse `https://webycloudy.com/…`, sans
  paramètres) : `/`, `/accueils` et les liens `?utm_source=` comptent pour une seule page. Adresse réglable par
  `site_url` dans `config/config.php`.
- **`noindex`** sur les pages d'erreur, la connexion, la création de compte et les espaces privés.
- **Plan du site** `sitemap.xml` généré par le site (accueil, 4 prestations, contact, 12 pages métier ; un métier
  ajouté dans `inc/secteurs.php` y apparaît tout seul) et **`robots.txt`** qui le déclare et écarte les espaces
  privés et les validations de formulaire.
- *Page avec redirection* : normal (`http://`, `www.` et `secteurs` redirigent), rien à corriger.

**Fichiers / zones touchés** : `index.php`, `views/common/template.php`, `controllers/Visiteur/Visiteur.controller.php`,
`config/config.php`, `robots.txt`, `README.md`, `docs/DEPLOIEMENT.md`, `docs/DECISIONS.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; serveur PHP intégré (PHP 8.3, sans base) : `index.html`, `accueil` → 301 vers
l'accueil, `projets.html` → 301 vers `prestations/sites#realisations` ; `/`, `/accueils`, `/?utm_source=instagram`
→ canonique `https://webycloudy.com/` ; pages prestations, contact et métiers avec leur canonique ; `login`,
métier inconnu et page inexistante en `noindex` (404 pour les deux derniers) ; `sitemap.xml` valide avec 18 adresses ;
aucun warning PHP. Le site en ligne n'est pas joignable depuis l'environnement de Claude Code : la liste exacte des
adresses en 404 vue par Google n'a pas pu être lue (Search Console non connectée).
**Référence** : PR #18 (branche `ccr-841e1d28-qc81j9`)
**Suites** : après fusion, envoyer le sitemap dans Search Console et lancer « Valider la correction » sur le motif 404 ;
signaler toute autre adresse encore en 404.

---

## 2026-10-06 — Métiers : bandeau défilant à l'accueil et une page par métier

**Demande** : remplacer la grille de tuiles « Secteurs — Nous accompagnons tous les entrepreneurs » de l'accueil, qui
n'apportait pas grand-chose, par un bandeau qui défile en continu, horizontalement, avec chaque métier accompagné ;
étoffer le contenu de chaque métier (problématiques, solutions, apports) pour que le visiteur se sente concerné,
au lieu de tuiles qui menaient toutes au même formulaire. Avis demandé sur la présentation.

**Réalisé** :
- **12 métiers** décrits dans `inc/secteurs.php` : VTC & transport, BTP & artisans, restauration, commerce de
  proximité, e-commerce, beauté & bien-être, professions libérales, immobilier, sport & coaching, services à la
  personne, hôtellerie & tourisme, sociétés & start-up. Pour chacun : professions concernées, 4 problématiques,
  4 solutions reliées à une prestation existante (lancement, gestion, site, marketing), 3 gains.
- **Bandeau défilant** (`inc/partials/secteurs.php`) à la place de la grille : cartes sans photo de stock (les photos
  ne correspondaient pas toujours au métier), avec icône, métier, professions concernées et 3 problématiques.
  Défilement continu en boucle, pause au survol et au focus clavier, glissement au doigt, flèches pour avancer
  d'une carte, arrêt hors écran ; sans animation si le visiteur a demandé à réduire les mouvements.
- **Page par métier** `secteurs/{métier}` (ex. `secteurs/btp`) : en-tête propre au métier avec « Ce que nous
  réglons pour vous », « Vous vous reconnaissez ? » (4 problématiques), « Nos solutions » (avec lien vers la
  prestation), « Ce que vous y gagnez », formulaire de contact, puis les autres métiers en bandeau.
  `secteurs` seul renvoie vers le bandeau de l'accueil ; un métier inconnu donne une page 404.
- **« C'est mon cas »** sous chaque problématique : le sujet du formulaire est pré-rempli avec le métier et le
  problème (ex. « Demande de devis : BTP & artisans – Paiements en retard »), pour savoir d'emblée pourquoi la
  personne écrit. Le sujet est aussi pré-rempli avec le métier quand on arrive sur la page.
- En-tête des pages : boutons et encadré de droite paramétrables (`hero_boutons`, `hero_liste`), sans changement
  pour les pages existantes. Formulaire de contact : le sujet pré-rempli est coupé sans casser les accents.
- Aucun chiffre ni résultat inventé ; les exemples cités (Fiteos, Delta-Immo) sont de vraies réalisations.

**Fichiers / zones touchés** : `inc/secteurs.php`, `inc/partials/secteurs.php`, `inc/content_secteur.php`,
`views/Visiteur/secteur.view.php`, `inc/content_accueil.php`, `inc/header.php`, `inc/partials/contact_form.php`,
`controllers/Visiteur/Visiteur.controller.php`, `index.php`, `public/CSS/theme.css`, `public/Javascript/main.js`,
`README.md`, `docs/DECISIONS.md`
**Vérifications** : `php -l` ; en local (PHP 8.3, MariaDB) : accueil et les 12 pages métier en 200 sans warning PHP,
métier inconnu en 404, `secteurs` redirigé ; Chromium à 1440 et 390 px : aucun défilement horizontal de la page,
aucune erreur JavaScript, icônes toutes affichées, défilement automatique (~38 px/s), pause au survol, flèches,
boucle sans saut ; « C'est mon cas » pré-remplit bien le sujet.
**Référence** : PR de cette entrée (branche `claude/bandeau-metiers-fiches-le1kik`)
**Suites** : relire les textes des 12 métiers (ajouter, retirer ou renommer des métiers dans `inc/secteurs.php`) ;
après fusion, contrôler le bandeau sur téléphone (glissement au doigt) et sur ordinateur.

---

## 2026-10-06 — Réalisations : site démo Sweet Home BTP ajouté en quatrième carte

**Demande** : faire apparaître le site de démonstration Sweet Home parmi les sites exemples, en quatrième position,
avec une image comme les trois autres et le lien vers le site.

**Réalisé** :
- Informations reprises du dépôt GitHub `RENZOZ78/sweet-home-btp` (site Next.js « démonstrateur Weby Cloudy »,
  entreprise de bâtiment fictive) et de Hostinger (application Node.js en ligne sur
  `sweet-home-btp.webycloudy.com`, créée le 2026-10-06 ; une copie existe aussi sur `sweet-home-btp.webycloudy.fr`).
- 4e carte dans `inc/partials/realisations.php` (accueil et page *Site internet*) : catégorie « Bâtiment · site démo »,
  description qui dit clairement qu'il s'agit d'une démonstration, bouton « Voir le site » vers
  `https://sweet-home-btp.webycloudy.com/`.
- Image `img/sweet-home-btp-cap.jpg` : capture de l'accueil du site démo (issue de `docs/captures/` du dépôt
  Sweet Home), recadrée au format des vignettes (16:10), 116 Ko.
- Quatre cartes : grille repassée à 4 colonnes sur grand écran (2 sur tablette, 1 sur mobile).
- `DECISIONS.md` : exception au principe « uniquement de vraies réalisations » consignée (démo présentée comme telle).

**Fichiers / zones touchés** : `inc/partials/realisations.php`, `img/sweet-home-btp-cap.jpg`, `docs/DECISIONS.md`
**Vérifications** : `php -l` ; section rendue par le serveur PHP intégré avec `theme.css` et Bootstrap 5.3.3, capturée
dans Chromium à 1440 px (4 colonnes alignées) et 390 px (cartes empilées) : aucun défilement horizontal, aucune erreur
JavaScript, aucun warning PHP, image servie en 200. Pas de base MySQL dans l'environnement : page complète non
parcourue en local. `sweet-home-btp.webycloudy.com` n'est pas joignable depuis l'environnement de Claude Code
(politique réseau) : contrôler le lien sur le site en ligne.
**Référence** : PR de cette entrée (branche `claude/sweet-home-weblicoudi-demo-ek09ug`)
**Suites** : après fusion, cliquer sur « Voir le site » de Sweet Home BTP sur webycloudy.com.

---

## 2026-10-04 — Réalisations : lien Fiteos vers fiteos.click, Dofinvest retiré

**Demande** : vérifier que le lien vers le site de la salle de sport (Fiteos) pointe vers `fiteos.click` et non
vers l'adresse Netlify ; retirer le site de Dorine (Dofinvest, présenté « Dorine Invest » dans l'ancien site V1).

**Réalisé** :
- Le lien de Fiteos pointait encore vers l'adresse Netlify (`cocky-einstein-d0b9f5.netlify.app`) : remplacé par
  `https://fiteos.click/`. Le domaine est bien actif sur le compte Hostinger (vérifié par l'API).
- Carte Dofinvest retirée de la section « Réalisations » (accueil et page *Site internet*). L'image `img/dif-cap.png`
  est conservée dans le dépôt, elle n'est plus affichée.
- Trois cartes au lieu de quatre : grille passée de 4 à 3 colonnes sur grand écran pour éviter un trou.

**Fichiers / zones touchés** : `inc/partials/realisations.php`, `docs/DECISIONS.md`
**Vérifications** : `php -l` ; rendu de la section en ligne de commande (3 cartes, liens corrects, aucun warning).
`fiteos.click` n'est pas joignable depuis l'environnement de Claude Code (politique réseau) : contrôler le lien
sur le site en ligne.
**Référence** : PR de cette entrée (branche `claude/aerobic-dorine-links-m3ijve`)
**Suites** : Delta-Immo et Magic Food Panam pointent encore vers des adresses Netlify ; les remplacer si ces sites
ont un nom de domaine.

---

## 2026-10-03 — Espace de supervision du super administrateur

**Demande** : un compte super admin avec une vue d'ensemble de tout ce qui se passe sur le site et de toutes les
statistiques, avec un tableau de bord personnalisé et un accès personnalisé.

**Réalisé** :
- Le compte super-admin existant (`admin`) reçoit un espace dédié, **Supervision** (`supervision/...`), réservé
  au rôle `superAdministrateur`. Aucun nouveau compte ni mot de passe créé (rien à mettre dans le dépôt).
  Le rôle est relu en base à chaque page : un compte rétrogradé perd l'accès tout de suite.
- **Tableau de bord personnalisable** : 10 blocs (chiffres clés, points d'attention, activité récente,
  fréquentation, pages les plus vues, provenance, demandes, projets, comptes, état du site). Dans *Personnaliser* :
  blocs affichés, ordre, largeur, période par défaut (7 j, 30 j, 90 j, 12 mois), page d'arrivée après connexion
  (Supervision ou Administration). Préférences en base (table `preferences`).
- **Audience** : mesure interne des pages publiques, sans cookie, sans outil externe, sans IP conservée
  (empreinte anonyme qui change chaque jour). Visiteurs, pages vues, évolution, pages, provenance (Google,
  Instagram, Leboncoin… et `?utm_source=`), appareils, heures, taux de contact. Robots, administrateurs et pages
  privées exclus. Table `visites`.
- **Journal d'activité** : connexions et échecs (IP tronquée, tentatives répétées signalées), créations et
  suppressions de compte, demandes et réponses, projets, documents déposés et téléchargés, changements de rôle.
  Filtres par catégorie, compte et période. Table `journal`. Visites et journal purgés après 400 jours.
- **Comptes** : chaque compte avec rôle, validation, dernière connexion, connexions, échecs, projets, demandes,
  documents. **État du site** : HTTPS, affichage des erreurs PHP, dossier des documents, mail, versions PHP et base,
  date de la dernière mise à jour des fichiers, disque, taille des tables.
- **Mise à jour de la base automatique** : `Installation` tient une version de schéma (`storage/.schema`) ; au premier
  chargement après déploiement, les 3 nouvelles tables sont créées sans toucher aux données.
- Lien *Supervision* dans le menu et dans la navigation de l'administration (super-admin uniquement).

**Fichiers / zones touchés** : `controllers/SuperAdministrateur/Supervision.controller.php`, `models/Supervision/`,
`views/SuperAdministrateur/supervision/`, `inc/partials/supervision_nav.php`, `public/CSS/supervision.css`,
`index.php`, `database.sql`, `models/Installation.class.php`, `controllers/MainController.controller.php` (audience),
contrôleurs Visiteur, Utilisateur, Espace, Administrateur, SuperAdministrateur (journal), `inc/header.php`,
`inc/partials/admin_nav.php`, `.gitignore`, `README.md`, `docs/DEPLOIEMENT.md`, `docs/DECISIONS.md`
**Vérifications** : `php -l` ; en local (PHP 8.3, MariaDB 10.11) : mise à niveau d'une base au schéma de `V2`
(tables créées, données conservées) et installation neuve ; Chromium à 1440 et 390 px sur les 6 pages de
supervision : aucun défilement horizontal, aucune erreur JavaScript, aucun warning PHP ; accès refusé à un
administrateur simple, à un client, à un visiteur et à un super-admin rétrogradé en cours de session ;
personnalisation (ordre, largeur, période, page d'arrivée) et retour à l'origine ; POST sans jeton CSRF refusé ;
non-régression des parcours contact, création de compte, projet, dépôt et téléchargement de document, réponse,
demande client, pages client et administration, avec les événements bien inscrits au journal.
**Référence** : PR #37 vers `V2` (branche `claude/super-admin-dashboard-km2fp2`), fermée sans fusion ; reportée sur `V3` le 2026-12-04 (entrée ci-dessus)
**Suites** : voir « Points en suspens » (contrôle après déploiement, liens `utm_source`, accès partiel éventuel
pour les administrateurs). Les statistiques démarrent à la mise en ligne : pas d'historique avant.

---

## 2026-10-03 — Production bloquée depuis le 2 octobre : redéploiement et vérification de Hostinger

**Demande** : reprendre le projet du cycle animé, relire l'historique et vérifier que la connexion avec Hostinger
fonctionne (le propriétaire ne voyait toujours pas l'animation après les PR #9 et #10).

**Réalisé** :
- Connecteur Hostinger : **opérationnel** dans cette session (lecture des réglages Git, des fichiers et des crons).
  Le site lui-même reste inaccessible depuis l'environnement de Claude Code (politique réseau).
- Cause réelle trouvée : **le déploiement automatique ne partait plus depuis la PR #4** (2 octobre au matin).
  Sur le serveur, il n'y avait ni `CLAUDE.md`, ni `docs/`, ni `inc/partials/cycle.php`, et `template.php` était
  l'ancienne version. Les PR #5, #6, #7, #9 et #10 n'avaient jamais été mises en ligne. Ce n'était pas un problème
  de cache.
- Réglages Git vérifiés (dépôt `RENZOZ78/WEBY`, branche `V2`, racine du site, déploiement actif, installation
  GitHub active), puis ré-enregistrés à l'identique par l'API (`hosting_git_update-auto-deployment-settings`) :
  le déploiement est parti immédiatement.
- Après déploiement : `cycle.php`, `theme.css`, `main.js`, `template.php` (liens `?v=`) et `docs/HISTORIQUE.md`
  ont exactement la taille de la dernière version de `V2` (commit `10c73a6`, PR #10). La production est à jour.
- Contrôles annexes : aucune tâche cron sur le compte ; les fichiers `.md` (dont `docs/`) sont bien refusés par
  `.htaccess`, la documentation n'est donc pas lisible depuis le site.

**Fichiers / zones touchés** : Hostinger : redéploiement Git de `webycloudy.com` ; `docs/HISTORIQUE.md`,
`docs/DEPLOIEMENT.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : comparaison des fichiers du serveur avec `V2` par l'API de fichiers Hostinger (voir ci-dessus).
Rendu visuel du site en ligne non vérifiable depuis cet environnement.
**Référence** : PR de cette entrée (documentation uniquement)
**Suites** : le propriétaire vérifie le cycle animé sur https://webycloudy.com (téléphone et ordinateur). Après
chaque fusion dans `V2`, contrôler que le serveur a bien reçu la nouvelle version ; si non, redéployer comme
ci-dessus. Trouver pourquoi le déclenchement automatique ne part plus (webhook GitHub de Hostinger).

---

## 2026-10-03 — Feuille de style et script versionnés (anciens fichiers en cache)

**Demande** : après la fusion de la PR #9, le propriétaire ne voit pas l'animation sur le site.

**Réalisé** :
- Constat : `V2` contient bien la fusion (`82bb1b6`). Le site n'a pas pu être consulté depuis l'environnement de
  Claude Code (webycloudy.com bloqué par sa politique réseau ; connecteur Hostinger non autorisé).
- Cause probable traitée : `theme.css` et `main.js` étaient appelés sans numéro de version. Le navigateur, ou le
  cache de l'hébergeur, pouvait donc garder les anciens fichiers. Ils sont désormais appelés avec
  `?v=<date de modification>` (aussi les CSS et JS propres à une page). Le numéro change à chaque déploiement.
- La fusion de cette correction redéclenche aussi le déploiement automatique, au cas où le précédent ne serait
  pas parti.

**Fichiers / zones touchés** : `views/common/template.php`
**Vérifications** : `php -l` ; accueil, prestations et contact en local : liens versionnés, aucun warning PHP ;
cycle animé toujours affiché (390 et 1440 px), aucune erreur JavaScript.
**Référence** : PR #10
**Suites** : si l'animation n'apparaît toujours pas, vérifier dans hPanel (*Sites → webycloudy.com → Avancé →
Git*) que le dernier déploiement porte le commit de la fusion, et vider le cache du site (LiteSpeed / CDN).

---

## 2026-10-03 — Cycle animé : effet étincelant à chaque phase, proportions rééquilibrées

**Demande** : un effet plus étincelant, plus « magique », chaque fois que le signal arrive sur une phase, avec un
texte plus brillant sur la phase en cours ; pastilles et textes trop petits par rapport au cercle, à équilibrer.

**Réalisé** :
- À chaque arrivée du signal sur une phase :
  - gerbe d'étincelles et de petites étoiles projetées autour de la pastille ;
  - flash de lumière derrière la pastille, deux ondes de choc et un reflet qui traverse la pastille ;
  - le nom de la phase s'illumine, traversé par un reflet, puis reste lumineux tant que la phase est active ;
  - au centre, le titre apparaît dans un éclat (du flou à la lumière, puis une lueur à la couleur de la phase).
- La pastille active « respire » (halo qui pulse), et une traînée de comète suit le point lumineux pendant
  ses déplacements.
- Proportions :
  - pastilles nettement plus grandes (jusqu'à 90 px au lieu de 72) ;
  - noms des phases (jusqu'à 1,35 rem), prestations (jusqu'à 0,96 rem), titre central (jusqu'à 1,8 rem) et
    détail (jusqu'à 1,04 rem) agrandis ;
  - pastilles un peu écartées du centre ;
  - logo central devenu un grand aigle en filigrane derrière le texte, plus lumineux au bouclage du cycle.
- Deux titres et un détail resserrés pour tenir sur deux lignes à cette taille : « Donner vie à vos projets »
  (Création), « Accélérer votre essor » et « Vendre plus, et plus cher, avec méthode. » (Performance).
- Effets désactivés en mode « mouvement réduit ».

**Fichiers / zones touchés** : `inc/partials/cycle.php`, `public/CSS/theme.css`, `public/Javascript/main.js`,
`docs/CHARTE_GRAPHIQUE.md`
**Vérifications** : `php -l` ; Chromium à 320, 360, 390, 412, 430, 768, 992, 1200 et 1440 px. Pour chaque phase,
contrôle automatique qu'aucun texte du centre ne touche une pastille ou un libellé, et qu'aucun libellé ne touche
un autre libellé, une flèche, les badges, le menu ou le bandeau défilant. Aucun défilement horizontal, aucune
erreur JavaScript. Effets vérifiés image par image sur une vidéo ; pause au survol et mouvement réduit retestés.
**Référence** : PR #9, fusionnée dans `V2` le 2026-10-03 à la demande du propriétaire (« intègre-moi la dernière
version, elle est pas mal avec la lumière étincelante ») : déploiement automatique sur https://webycloudy.com.
**Suites** : contrôler le rendu sur le site en ligne (téléphone et ordinateur).

---

## 2026-10-03 — Cycle animé : les quatre temps Conception, Création, Gestion, Performance

**Demande** : suivre le cycle logique des choses — on commence par la conception, ensuite la création, ensuite la
gestion et la performance — avec des mots plus éloquents pour le cercle et ses étapes.

**Réalisé** :
- Le cercle passe de six prestations à **quatre phases**. La lecture commence en haut à gauche et se fait dans le
  sens des aiguilles d'une montre, comme une page. Ensuite, la croissance nourrit de nouveaux projets et le cycle
  recommence. Chaque phase porte son nom et ses deux prestations, placés à l'extérieur du cercle. Au centre
  s'affichent une promesse et une phrase de détail :

  | Phase | Prestations | Promesse | Détail |
  |---|---|---|---|
  | Conception | Étude de marché · Business plan | Donner forme à votre idée | Un projet étudié, chiffré et prêt à convaincre. |
  | Création | Statuts & Kbis · Site & identité | Donner vie à votre entreprise | Société immatriculée, image affirmée, site en ligne. |
  | Gestion | Devis & factures · Paie & RH | Gérer en toute sérénité | Administratif, paie et RH : nous gérons, vous validez. |
  | Performance | Stratégie marketing · Acquisition clients | Accélérer votre croissance | Une stratégie mesurable pour vendre plus, et plus cher. |

  Les formules « Nous gérons, vous validez » et « vendre plus, et plus cher » sont celles des pages Gestion et
  Marketing.
- Une couleur par phase, tirée de la charte : or, orange, cyan, violet. L'arc de progression se colore phase par
  phase, et le centre comme le point lumineux prennent la couleur de la phase en cours.
- Icônes : compas (conception), fusée (création), dossier (gestion), courbe de croissance (performance).
- Rythme : 3,6 s par phase, dont la moitié de pause ; un tour dure environ 14 s.
- Petits écrans : le logo du centre est masqué jusqu'à 425 px de large environ, il est déjà dans le menu. Le
  détail est masqué en dessous de 335 px. La marge au-dessus du cercle est augmentée sur mobile pour les libellés
  du haut.

**Fichiers / zones touchés** : `inc/partials/cycle.php`, `public/CSS/theme.css`, `public/Javascript/main.js`,
`docs/DECISIONS.md`, `docs/CHARTE_GRAPHIQUE.md`
**Vérifications** : `php -l` ; Chromium à 320, 360, 390, 412, 430, 768, 992, 1200 et 1440 px. Pour chaque phase,
contrôle automatique qu'aucun texte du centre ne touche une pastille ou un libellé, et qu'aucun libellé ne touche
un autre libellé, une flèche, les badges du hero (mobile) ou le menu (ordinateur). Aucun défilement horizontal,
aucune erreur JavaScript. Pause au survol, reprise et mouvement réduit retestés ; vidéo d'un tour vérifiée.
**Référence** : PR #9
**Suites** : validation par le propriétaire sur le site en ligne.

---

## 2026-10-03 — Cycle animé : textes plus parlants et plus professionnels

**Demande** : les textes du cercle ne sont pas assez parlants ni assez professionnels ; trouver des textes qui
suivent mieux la logique de ce qui est fait.

**Réalisé** :
- Chaque étape a maintenant trois niveaux de texte, repris du vocabulaire des pages prestations :
  - sous la pastille, **la prestation** telle qu'un client la cherche ;
  - au centre, **l'objectif atteint pour le client** ;
  - en dessous, **le détail concret** de ce qui est livré.
- Au centre, la phase s'affiche aussi : « 01 / 06 · LANCEMENT » en or, « 04 / 06 · CROISSANCE » en cyan.

  | Prestation | Objectif | Détail |
  |---|---|---|
  | Étude de marché | Valider votre idée | Analyse du marché, de la concurrence et de vos clients cibles |
  | Business plan | Convaincre votre banque | Prévisionnel financier sur 3 ou 5 ans et dossier de prêt |
  | Statuts & Kbis | Créer votre société | Choix du statut, immatriculation et aides ACRE / ARCE |
  | Site internet | Être visible en ligne | Site vitrine ou e-commerce, référencement Google et maintenance |
  | Marketing | Attirer vos clients | Plan d'action, image de marque, réseaux sociaux et publicité |
  | Gestion & RH | Déléguer votre gestion | Devis et factures, fiches de paie, contrats de travail |

- Icône de la première étape : loupe sur graphique (celle de l'étude de marché sur le site) au lieu de l'ampoule.
- Mise en page du centre adaptée aux titres plus longs (taille réduite, coupures équilibrées). Sur les téléphones
  de moins de 385 px de large (dont les Android à 360 px), le logo du centre est masqué : il est déjà dans le menu.
  En dessous de 335 px, le détail et le « / 06 » sont masqués aussi : il reste la phase et l'objectif.

**Fichiers / zones touchés** : `inc/partials/cycle.php`, `public/CSS/theme.css`, `public/Javascript/main.js`,
`docs/DECISIONS.md`, `docs/CONTEXTE_ACTIF.md`
**Vérifications** : `php -l` ; Chromium à 320, 360, 390, 768, 992, 1200 et 1440 px. Pour chacune des six étapes,
contrôle automatique qu'aucun texte du centre ne touche une pastille ou un libellé ; aucun défilement horizontal,
aucune erreur JavaScript. Pause au survol, reprise et mouvement réduit retestés ; vidéo d'un tour vérifiée.
**Référence** : PR #9
**Suites** : validation des textes par le propriétaire sur le site en ligne.

---

## 2026-10-03 — Cycle animé des prestations en haut de l'accueil

**Demande** : une animation de type motion design en haut de la page d'accueil, qui montre dans un ordre logique
tout le processus des activités (de l'idée à la création, puis à la gestion) et toutes les prestations, de façon
circulaire.

**Réalisé** :
- Nouveau visuel à droite du titre de l'accueil (`inc/partials/cycle.php`) : six étapes disposées en cercle,
  dans le sens des aiguilles d'une montre — **Imaginer** (idée, étude de marché), **Financer** (business plan,
  prêt bancaire), **Créer** (statuts, Kbis, ACRE), **Construire** (site internet, image de marque, SEO),
  **Promouvoir** (réseaux sociaux, publicité, prospects), **Gérer** (paie, RH, devis et factures) — puis retour
  à Imaginer. Or pour les étapes du pack Lancement, cyan pour celles du pack Croissance (charte).
- Mouvement : un point lumineux fait le tour, marque une pause sur chaque étape et l'allume ; un arc en dégradé
  le suit ; le centre (logo) affiche le numéro, le nom et le détail de l'étape. Le tour complet dure 17 s ; à la
  fin du tour, l'arc s'efface et le logo fait un petit rebond. Anneaux pointillés qui tournent lentement,
  flèches qui indiquent le sens. Apparition des étapes en cascade au chargement.
- Chaque étape est un lien vers la page de la prestation ; le survol ou le focus clavier d'une étape met le
  cycle en pause sur celle-ci. L'animation s'arrête quand le cycle n'est plus à l'écran ou que l'onglet est
  masqué, et reste immobile si l'utilisateur demande la réduction des mouvements.
- Le cycle remplace la photo, les deux cartes flottantes et la maquette de tableau de bord du hero de l'accueil :
  les chiffres illustratifs (+38 %, + 120 prospects, × 2,4) ne sont donc plus affichés (point en suspens réglé).
  Les pages prestations gardent leur visuel photo.
- Titre de l'accueil : les mots qui tournent (« votre chiffre d'affaires »…) passent maintenant à la ligne sur
  ordinateur au lieu de déborder de leur colonne (ils auraient chevauché le cycle entre 1100 et 1440 px).

**Fichiers / zones touchés** : `inc/partials/cycle.php` (nouveau), `inc/header.php`, `public/CSS/theme.css`,
`public/Javascript/main.js`, `docs/CHARTE_GRAPHIQUE.md`, `docs/CONTEXTE_ACTIF.md`, `docs/DECISIONS.md`, `README.md`
**Vérifications** : `php -l` ; accueil, prestations et contact sans warning PHP en local (PHP 8.3, sans base) ;
Chromium à 390, 992, 1100, 1200, 1280, 1440 et 1920 px : aucune erreur JavaScript, pas de défilement horizontal,
pas de chevauchement titre / cycle ; survol (pause puis reprise) et mouvement réduit testés ; vidéo du cycle
enregistrée et vérifiée image par image.
**Référence** : PR #9
**Suites** : faire valider l'ordre et les libellés des étapes par le propriétaire ; contrôler l'animation sur
le site en ligne après fusion (téléphone et ordinateur).

---

## 2026-10-02 — Charte graphique extraite du site

**Demande** : extraire la charte graphique (kit de marque) du site et l'ajouter au dépôt en bonne et due forme.

**Réalisé** :
- `docs/CHARTE_GRAPHIQUE.md` : logo, couleurs (bleu nuit, or, accents cyan / violet / rose), dégradés,
  typographies (Poppins, Inter), arrondis, ombres, composants, règles pour Instagram, Leboncoin et documents.
  Valeurs relevées dans `public/CSS/theme.css` et `inc/header.php` ; rien n'a été inventé ni modifié sur le site.
- Rédigé depuis Chat, qui n'a pas le droit d'écriture sur le dépôt : fichier remis au propriétaire, puis ajouté
  au dépôt par Claude Code avec cette entrée.
- Correction après la revue automatique de la PR : `logo_aigle.svg` n'est pas l'aigle seul, il contient aussi le
  nom « weby cloudy » sous l'aigle (vérifié par rendu du fichier). La charte le dit désormais, donne les couleurs
  du fichier (`#cc921f`, `#e6c584`), demande de ne pas réécrire le nom à côté hors site, et signale que
  `logo_aigle.png` / `logo_aigle2.png` portent l'ancien nom « Weby Weba Solutions ».

**Fichiers / zones touchés** : `docs/CHARTE_GRAPHIQUE.md`, `docs/CONTEXTE_ACTIF.md`, `README.md`
**Vérifications** : chaque valeur comparée aux variables `--wc-*` du thème en ligne ; fichiers du logo affichés
dans Chromium pour en voir le contenu ; documentation seule.
**Référence** : PR #7
**Suites** : fichier de l'aigle seul ; écriture officielle du nom dans le logo ; logo sur fond clair et
monochrome ; exports PNG du logo ; version claire pour les documents imprimés à valider.

---

## 2026-10-02 — Suivi partagé entre Claude Code, Cowork et Chat

**Demande** : que les projets Cowork et Chat de WebyCloudy prennent connaissance de ce qui a été fait et des
avancées, et que chaque avancée soit enregistrée dans les fichiers `.md` du dépôt (structure du même type que
celle de Sportmaniax).

**Réalisé** :
- `docs/CONTEXTE_ACTIF.md` : état du projet sur une page (situation, 3 priorités, hors site, sujets ouverts,
  rôle de chaque outil). Il sert aussi de tableau de bord : pas de fichier séparé, pour éviter les doublons.
- `docs/DECISIONS.md` : choix durables en vigueur, reconstitués depuis l'historique.
- `CLAUDE.md` : ordre de lecture et règles d'enregistrement étendus à Cowork et Chat, et au travail hors code.
- `README.md` : liens vers les deux nouveaux documents.

**Fichiers / zones touchés** : `docs/CONTEXTE_ACTIF.md`, `docs/DECISIONS.md`, `CLAUDE.md`, `README.md`
**Vérifications** : relecture ; aucun secret ; documentation seule, aucun fichier du site modifié.
**Référence** : PR « Suivi partagé » (réalisé depuis Cowork)
**Suites** : compléter le tableau « Hors site » du contexte actif ; coller la consigne de lecture dans les
instructions des projets Cowork et Chat.

---

## 2026-10-02 — Mise en place du journal et des consignes

**Demande** : enregistrer ce qui a été fait dans des fichiers `.md` sur GitHub, avec pour consigne de lire
l'historique avant chaque tâche et d'enregistrer chaque tâche réalisée.

**Réalisé** :
- `CLAUDE.md` à la racine : consignes lues automatiquement en début de session (lire l'historique avant d'agir,
  consigner chaque tâche, règles du projet).
- `docs/HISTORIQUE.md` (ce fichier) : journal reconstitué depuis l'audit initial, points en suspens.
- `docs/DEPLOIEMENT.md` : description de la production (Hostinger, base, déploiement Git, configuration, retour arrière).
- Lien vers ces documents ajouté dans le `README.md`.

**Fichiers / zones touchés** : `CLAUDE.md`, `docs/HISTORIQUE.md`, `docs/DEPLOIEMENT.md`, `README.md`
**Vérifications** : relecture ; aucun secret dans les fichiers ; les `.md` ne sont pas servis par le site
(`.htaccess` renvoie 403 sur `*.md`).
**Référence** : PR #5
**Suites** : —

---

## 2026-10-02 — Titre animé illisible sur mobile, téléphone et adresse pro

**Demande** : le titre de l'accueil est illisible sur mobile (capture fournie) ; afficher le numéro pro
06 52 47 37 99 ; utiliser une adresse professionnelle @webycloudy.com existante dans Hostinger.

**Réalisé** :
- Titre « Lancez et développez votre … » : le dégradé doré était appliqué au conteneur des mots qui tournent ;
  sur mobile le navigateur peignait le texte de tous les mots, même masqués, d'où une superposition illisible.
  Le dégradé est maintenant appliqué à chaque mot, les mots masqués sont en `visibility: hidden`, et l'ancien mot
  disparaît avant que le suivant n'apparaisse (`public/CSS/theme.css`, `public/Javascript/main.js`, `inc/header.php`).
- Téléphone : 06 52 47 37 99 (`config/config.php`).
- Deux boîtes existent sur le domaine (Hostinger Business Email) : `contact@` (quasi inutilisée) et `info@`
  (utilisée, avec redirections). Choix : **info@webycloudy.com**, affichée sur le site, destinataire des
  notifications, et expéditeur des mails du site (`From` + enveloppe `-f`, cohérent avec le SPF du domaine).

**Fichiers / zones touchés** : `public/CSS/theme.css`, `public/Javascript/main.js`, `inc/header.php`,
`config/config.php`, `config/config.local.example.php`, `controllers/Toolbox.class.php`
**Vérifications** : animation échantillonnée toutes les 50 ms pendant 12 s (mobile 412 px et ordinateur) :
jamais plus d'un mot visible ; numéro et adresse présents sur accueil, contact, prestations ; fichiers vérifiés
sur le serveur après déploiement.
**Référence** : PR #4 (commit `294f888`, fusion `ec60b41`)
**Suites** : tester l'envoi des mails en production.

---

## 2026-10-02 — Mise en ligne de la V2 sur webycloudy.com

**Demande** : mettre le nouveau site en ligne (feu vert du propriétaire), en faisant les 4 étapes :
base de données, sauvegarde de l'ancien site, déploiement, configuration.

**Réalisé** (détails dans [`DEPLOIEMENT.md`](DEPLOIEMENT.md)) :
- PHP du site passé de 7.4 à **8.4**.
- Base MySQL créée : `u181593296_webycloudy`, utilisateur `u181593296_weby`.
- Ancien site statique (V1) déplacé dans `domains/webycloudy.com/backup_v1` ; `public_html` recréé vide.
- Déploiement Git Hostinger configuré : dépôt `RENZOZ78/WEBY`, branche **`V2`**, racine de `public_html`,
  déploiement automatique à chaque fusion.
- `config/config.local.php` écrit sur le serveur (identifiants base + compte super-admin initial `admin`).
- Installation automatique exécutée : tables créées, compte super-admin créé, marqueur `storage/.installed` présent.
- Tâches cron temporaires utilisées pour les opérations serveur, toutes supprimées ensuite.

**Fichiers / zones touchés** : Hostinger (site webycloudy.com, base MySQL, déploiement Git, PHP)
**Vérifications** : contenu de `public_html` et de `storage/` vérifié par l'API Hostinger ; liste des crons vide.
**Référence** : PR #2 et #3 fusionnées dans `V2`
**Suites** : changer les mots de passe ; tester les mails ; supprimer `backup_v1` une fois la V2 validée.

---

## 2026-10-02 — Corrections de revue et installation automatique

**Demande** : traiter la revue automatique de la PR #2 avant la mise en ligne.

**Réalisé** :
- `storage/` ajouté aux chemins interdits du `.htaccess` (la règle ne le couvrait pas : un document client
  aurait pu être téléchargé sans connexion en connaissant son nom), plus `storage/.htaccess` qui refuse tout.
- Suppression de compte : projets, documents (fichiers inclus), demandes et messages du client supprimés dans
  une transaction, pour qu'un futur compte portant le même login n'hérite de rien.
- Installation automatique au premier lancement (`models/Installation.class.php`) : création des tables depuis
  `database.sql` et du compte super-admin défini dans `config/config.local.php`. Elle n'interrompt pas le site
  tant que la base n'est pas configurée (PR #3).
- `config/config.local.php` (non versionné) surcharge `config/config.php` ; modèle dans `config.local.example.php`.

**Référence** : commit `abb37af` (PR #2), PR #3

---

## 2026-10-01 — Images et animations

**Demande** : mettre des images et des animations professionnelles.

**Réalisé** :
- Les banques d'images et Canva étaient inaccessibles depuis l'environnement de travail : utilisation des photos
  déjà présentes dans le projet (`public/Assets/images/`, `img/`), choisies et cadrées.
- Hero : photo d'équipe, maquette de tableau de bord animée, halos de couleur, mot qui tourne, parallaxe ;
  bandeau défilant des prestations ; section « Secteurs » ; packs sur photo de fond ; cartes inclinables 3D ;
  compteurs animés ; trait des étapes ; bordure animée de l'offre vedette ; barre de progression de lecture ;
  connexion et inscription avec photo. Animations désactivées si l'utilisateur préfère les mouvements réduits.

**Référence** : commit `4175990` (PR #2)

---

## 2026-10-01 — Espace client, design sombre et nouvelles prestations

**Demande** : un espace client utile, un design sombre et coloré « pro qui donne envie », et les nouvelles
prestations fournies par le propriétaire (Pack Lancement & Financement, Pack Croissance).

**Réalisé** :
- **Espace client** (`compte/…`) : tableau de bord, suivi des projets par étapes (devis → en cours → validation →
  livré) avec message de l'agence, documents téléchargeables, demandes avec fil de messages.
- **Administration** (`administration/…`) : tableau de bord, demandes (le formulaire de contact crée une demande
  en base), réponse par mail et dans l'espace, projets par client, dépôt de documents, clients et droits.
- Nouvelles tables `projets`, `documents`, `demandes`, `messages` ; tables `produits` / `commandes` abandonnées.
  Documents stockés dans `storage/documents/` (hors web), servis après contrôle du propriétaire.
- **Design** sombre (bleu nuit, or du logo, cyan, violet), Bootstrap 5.3 en `data-bs-theme="dark"`.
- **Prestations** : business plan dès 299 € (prévisionnel seul 150 €), création de société dès 200 € + frais,
  gestion & administratif (RH dès 30 €), site internet dès 300 €, marketing & croissance dès 500 €.
  Nouvelles pages `prestations/lancement` et `prestations/gestion` ; anciennes adresses redirigées en 301.

**Référence** : commit `9a41745` (PR #2)
**Suites** : tarifs indicatifs à valider (voir « Points en suspens »).

---

## 2026-10-01 — Corrections de l'audit et première refonte

**Demande** : corriger toutes les erreurs de l'audit et améliorer le design.

**Réalisé** :
- Sécurité : suppression de l'affichage du hash du mot de passe à la connexion ; jeton CSRF sur tous les POST ;
  rôles vérifiés côté serveur (un admin ne peut plus se promouvoir) ; clé de validation non devinable ;
  session régénérée à la connexion ; cookie `httponly` / `SameSite=Lax` ; `.htaccess` bloquant le code.
- Bugs : super-admin qui écrasait le rôle avec le mail, page commandes vide, redirections `Location :`
  invalides, liens morts, page d'erreur sans message, formulaire de contact non traité, warnings PHP 8.4.
- Bootstrap 5.3 unifié, Font Awesome 6 gratuit, fichiers morts supprimés, `database.sql`, `README.md`, `.gitignore`.
- Contenu : faux logos clients (Spotify, Apple…) et galerie Unsplash factice retirés, remplacés par les vraies
  réalisations (Fiteos, Delta-Immo, Magic Food Panam, Dofinvest).

**Référence** : commit `d0d6131` (PR #2)

---

## 2026-09-30 — Audit initial

**Demande** : faire un audit de ce qui fonctionne ou non dans le projet.

**Constat** (site testé en local, PHP 8.4 + MariaDB) : pages publiques et gestion de compte de base
fonctionnelles ; super-admin qui corrompait la base ; page commandes vide ; redirections cassées ; hash du mot de
passe renvoyé au navigateur ; élévation de droits possible ; pas de CSRF ; clé de validation sur 4 chiffres ;
identifiants de base en dur ; pas de dump SQL ; Bootstrap 4 et 5 mélangés ; fichiers inutiles dans le dépôt.
Le site en ligne sur webycloudy.com était alors l'ancien site statique (V1), la V2 n'était pas déployée.
