# Contexte actif — WebyCloudy

**Point d'entrée unique** pour tout assistant (Claude Code, Cowork, Chat) et pour le propriétaire.
À lire en premier, avant toute tâche ou tout conseil. Doit rester **court** (une page) : l'ancien part dans
[`HISTORIQUE.md`](HISTORIQUE.md), les choix durables dans [`DECISIONS.md`](DECISIONS.md).

Dernière mise à jour : 2026-12-04 — par Claude Code (assistant vocal ElevenLabs)

> Ce dépôt est **public** : ne rien écrire ici de confidentiel (mots de passe, données clients, chiffres privés).

## Situation actuelle

- **Site** : V3 en ligne sur https://webycloudy.com depuis le 2026-11-22 (PHP 8.4 / MySQL, Hostinger,
  branche `V3` déployée automatiquement ; `V2` gardée en secours). Détails : [`DEPLOIEMENT.md`](DEPLOIEMENT.md).
- **Contenu du site** : vitrine de l'agence, prestations (lancement & financement, gestion, site internet,
  marketing & croissance), une page par métier accompagné (12 métiers, `secteurs/…`), espace client, administration et supervision du super admin. Le sitemap public contient les 12 pages métier et l'espace client a été consulté en production ; l'administration et la supervision restent à contrôler avec un accès autorisé.
- **Phase** : suivi de la V3 après mise en ligne (envoi réel du formulaire, espace client, avatar), puis acquisition.
- **V3** (2026-11-22) : corrections de l'audit design ([`audits/2026-11-21-audit-design.md`](audits/2026-11-21-audit-design.md)),
  PR #25 à #33 : « 95 % » retirés, devis et appel mis en avant, barre « Appeler / Devis » sur mobile, accueil
  raccourci, menu des 12 métiers, pages légales complètes, style épuré avec or premium.
- **Assistant vocal** (2026-12-04) : widget ElevenLabs sur les pages publiques ; chaque conversation avec
  coordonnées devient une demande dans l'administration, avec alerte mail et Telegram (réglages dans `DEPLOIEMENT.md`).
- **Charte graphique** : [`CHARTE_GRAPHIQUE.md`](CHARTE_GRAPHIQUE.md) — à suivre pour tout visuel (site, Instagram,
  Leboncoin, documents).

## Priorités en cours (3 maximum)

1. **Finir les contrôles de production** : notification du formulaire de contact à vérifier dans Hostinger ;
   inscription, mail de validation Gmail et connexion client validés le 2026-12-02. Contrôler chaque déploiement.
   La rotation des mots de passe est laissée de côté à la demande du propriétaire le 2026-12-02.
2. **Valider les contenus** : tarifs indicatifs, cycle animé de l'accueil (4 phases), textes des 12 métiers, photos réelles.
3. **Nettoyer** : fichiers inutiles déployés (`.idea/`, `.vscode/`, `node_modules/`), `backup_v1`, anciennes copies
   sur `webycloudy.fr` / `.xyz`.

Le détail à cocher est dans « Points en suspens » de [`HISTORIQUE.md`](HISTORIQUE.md) — ne pas le recopier ici.

## Hors site (marque, acquisition)

État daté ; « inaccessible » ne signifie pas absence d'activité :

| Sujet | État | Dernière avancée |
|---|---|---|
| SEO | Search Console accessible ; 19 pages indexées, 32 non indexées dans la vue d'ensemble consultée le 2026-12-02 | Sitemap sans www envoyé et lu le 2026-12-02 : « Opération effectuée », 20 pages découvertes ; ancien sitemap www de 2023 encore en erreur |
| Instagram | Compte signalé existant dans le bilan du 2026-11-30 ; publications et statistiques non vérifiées ici | 2026-12-02 : Metricool ne donne accès qu'à Sportmaniax ; connecter la marque WebyCloudy et confirmer l'URL du profil |
| Leboncoin | Annonces et statistiques privées non accessibles ; activité actuelle non établie | Bilan du 2026-11-30 : présence publique non identifiée avec certitude ; fournir le lien du profil ou des annonces pour le suivi |
| Acquisition / conversion | Très peu de vrais visiteurs : les 464 « visiteurs » d'octobre étaient surtout des robots ; aucune vraie demande confirmée dans cet ancien relevé | 2026-10-30 : audience comptée par le navigateur et clics téléphone / mail mesurés, robots comptés à part (en ligne, PR #21) ; les 2 « demandes » reçues étaient du spam : filtre anti-spam et suppression des demandes (en ligne, PR #23) ; priorité : amener du trafic, puis renforcer la confiance |

Le bilan programmé « Bilan WebyCloudy » lit désormais explicitement `RENZOZ78/WEBY` sur `V3` (consigne modifiée
et relue le 2026-12-02 ; fréquence conservée : lundi 15 h 12, heure française).

## Sujets ouverts / à trancher

- **Après la mise en ligne de la V3** : avatar du bloc « Qui sommes-nous ? » à fournir (bloc masqué d'ici là) ;
  TVA et durée de conservation des demandes : rien à afficher pour le moment (décision du 2026-11-22).
- Lien entre ce site (agence, `webycloudy.com`) et la plateforme de documents IA (projet Firebase
  `weby-cloudy-prod`, autre dépôt) : deux produits distincts sous le même nom — positionnement à clarifier.

## Qui fait quoi

| Outil | Rôle | Écrit dans le dépôt ? |
|---|---|---|
| Claude Code | code, mise en ligne, Hostinger | oui, par PR vers `V3` (la production) |
| Cowork | pilotage, contenus, marketing, fichiers locaux | oui, par PR vers `V3` (fichiers `docs/` uniquement sauf demande) |
| Chat | réflexion, rédaction, stratégie | lit ; fait consigner ses conclusions par Cowork ou Claude Code |
