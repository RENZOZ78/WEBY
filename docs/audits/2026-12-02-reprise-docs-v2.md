# Reprise des brouillons de documentation V2 — 2026-12-02

Les PR ci-dessous visent l'ancienne production V2. Elles ne doivent pas y être fusionnées.
Leur contenu utile est conservé ici ou dans les fichiers associés avant fermeture ; leurs branches restent disponibles.
Les faits historiques proviennent des brouillons et ne constituent pas une nouvelle vérification serveur.

## PR #8 — Docs : charte graphique intégrée dans Canva

Source : https://github.com/RENZOZ78/WEBY/pull/8 ; tête conservée : `06d59a692c520370224a888ffa78c8e52ed95850`.

### Objet

Intégrer dans le compte Canva la charte graphique consignée sur GitHub (`docs/CHARTE_GRAPHIQUE.md`).

### Fait dans Canva (dossier historique `webycloudy`)

- `webycloudy / logo` : logo en 1200 px sur fond transparent, et version sur bleu nuit.
- `webycloudy / Charte graphique` (nouveau sous-dossier) : planche de marque et Doc « Charte graphique — WebyCloudy ».

### Dans le dépôt

- `docs/marque/` : les deux exports du logo, rendus depuis `logo_aigle.svg` sans retouche, et la planche de marque.
- `docs/CHARTE_GRAPHIQUE.md` : nouvelle section « Dans Canva » (où sont les fichiers, valeurs à saisir dans le kit de marque).
- `docs/HISTORIQUE.md`, `docs/CONTEXTE_ACTIF.md`, `docs/DECISIONS.md` mis à jour.

### Reste à faire

- Le **kit de marque Canva** se remplit à la main (le connecteur ne permet pas de le modifier). Les valeurs sont dans la charte, section 8.
- Un dossier Canva `WebyCloudy` vide à la racine peut être supprimé.

### Vérifications

Documentation et images seulement : aucun fichier du site n'est modifié. Les images ont été relues après le rendu. Les imports Canva sont au statut « success ».

## PR #12 — Docs : déploiement automatique en panne, redéploiement manuel consigné

Source : https://github.com/RENZOZ78/WEBY/pull/12 ; tête conservée : `840a453fd42f6ffe394d2b8590d679b1aad9a42c`.

### Constat

Test fait avec la fusion de la PR #11 : plus de cinq minutes après, le serveur avait toujours les fichiers de la PR #10. **Le déclenchement automatique par GitHub ne fonctionne pas**, alors que les réglages Git de Hostinger sont corrects et que l'installation GitHub est active.

### Intervention sur Hostinger

Déploiement relancé à la main (réglages Git ré-enregistrés à l'identique par l'API). Contrôle : `docs/HISTORIQUE.md`, `docs/DEPLOIEMENT.md` et `docs/CONTEXTE_ACTIF.md` sont identiques à `V2` (commit `c57bfb8`) sur le serveur.

### Cette PR (documentation uniquement)

- `docs/HISTORIQUE.md` : entrée du test et point en suspens « déploiement automatique en panne ».
- `docs/DEPLOIEMENT.md` : redéployer à la main après chaque fusion, tant que la panne n'est pas réglée.
- `docs/CONTEXTE_ACTIF.md` : priorité 1 et situation mises à jour.

Après fusion, cette PR devra elle aussi être redéployée à la main.

## PR #14 — Docs : supervision mise en ligne (PR #13), déploiement relancé à la main

Source : https://github.com/RENZOZ78/WEBY/pull/14 ; tête conservée : `c5433accd3a8a61d7f9cc2fbc51e4e8c5101aea9`.

Documentation uniquement (aucun code).

- PR #13 fusionnée dans `V2` (`dba9746`).
- Le déploiement automatique Hostinger n'est pas parti : relancé en ré-enregistrant les réglages Git à l'identique.
- Contrôle après redéploiement : fichiers de la supervision identiques à `V2` ; `storage/.schema` et `storage/.sel` créés, donc base mise à niveau.
- Mise à jour de `docs/HISTORIQUE.md` (nouvelle entrée, points en suspens), `docs/DEPLOIEMENT.md` (dernier déploiement contrôlé) et `docs/CONTEXTE_ACTIF.md`.

## PR #24 — Docs : filtre anti-spam du contact en ligne (PR #23)

Source : https://github.com/RENZOZ78/WEBY/pull/24 ; tête conservée : `958080390ebe6941fd6f91e5f7be25673afe86b7`.

Consigne la mise en ligne de la PR #23 (fusion `9912889`) dans `docs/HISTORIQUE.md` et `docs/CONTEXTE_ACTIF.md`.

Vérifié sur le site en ligne :
- le formulaire de contact porte le champ d'heure d'ouverture ;
- les pages principales et `sitemap.xml` répondent en 200 ;
- `administration/suppressionDemande` sans session renvoie vers la connexion.

Aucun message de test n'a été envoyé en production : ce test est laissé au propriétaire.

Uniquement de la documentation : aucun effet sur le site.

## Réserves sur les visuels de la PR #8

Les trois PNG d'origine sont récupérés dans `docs/marque/` par leur SHA Git (octets inchangés).
La planche de marque date du 2026-10-02 : sa palette précède les décisions de novembre.
Elle reste une archive, pas la charte actuelle. `docs/CHARTE_GRAPHIQUE.md` et le thème V3 font foi.
Les emplacements Canva ci-dessus sont rapportés par le brouillon historique ; ils n'ont pas été revérifiés dans Canva le 2026-12-02.
Le kit Canva reste à vérifier et à actualiser avec la charte V3.
