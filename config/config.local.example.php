<?php
  /**
   * Exemple de configuration locale : copier ce fichier en config/config.local.php
   * et renseigner les identifiants. config.local.php n'est jamais versionne.
   */
  return [
    "db_host" => "127.0.0.1",
    "db_name" => "u000000000_webycloudy",
    "db_user" => "u000000000_weby",
    "db_pass" => "mot-de-passe-de-la-base",
    "mail_contact" => "info@webycloudy.com",
    //mot de passe de la boîte info@webycloudy.com (hPanel → Emails) : les mails du site partent alors par SMTP
    "smtp_pass" => "mot-de-passe-de-la-boite-mail",
    //compte super administrateur cree au premier lancement si la table est vide de super admin
    "admin_login" => "admin",
    "admin_mail" => "info@webycloudy.com",
    "admin_password" => "a-changer-des-la-premiere-connexion",
    //paiement en ligne (Stripe, tableau de bord -> Developpeurs -> Cles API et Webhooks)
    //cle secrete (sk_test_... pour les essais, sk_live_... en production) et secret de signature du webhook (whsec_...)
    "stripe_secret_key" => "",
    "stripe_webhook_secret" => "",
  ];
