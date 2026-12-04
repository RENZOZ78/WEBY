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
    //assistant vocal : secret du webhook ElevenLabs et bot Telegram @Webycloudy_Bot (voir docs/DEPLOIEMENT.md)
    "elevenlabs_webhook_secret" => "secret-du-webhook-elevenlabs",
    "telegram_bot_token" => "jeton-du-bot-telegram",
    "telegram_chat_id" => "identifiant-de-la-conversation",
    //compte super administrateur cree au premier lancement si la table est vide de super admin
    "admin_login" => "admin",
    "admin_mail" => "info@webycloudy.com",
    "admin_password" => "a-changer-des-la-premiere-connexion",
  ];
