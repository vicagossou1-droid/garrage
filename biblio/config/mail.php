<?php
/**
 * Configuration mail (si vous voulez utiliser SMTP, remplissez ces valeurs)
 * NOTE: Ne commitez pas d'identifiants réels en production. Utilisez plutôt des variables d'environnement.
 */
if (!defined('MAIL_HOST')) {
    define('MAIL_HOST', 'smtp.example.com');
    define('MAIL_PORT', 587);
    define('MAIL_USERNAME', 'user@example.com');
    define('MAIL_PASSWORD', 'change_me');
    define('MAIL_FROM', 'akvaservice.tg@gmail.com');
    define('MAIL_FROM_NAME', 'Ma Bibliothèque');
    define('MAIL_SMTP_SECURE', 'tls'); // 'tls' ou 'ssl' ou ''
    define('MAIL_ENABLED', false); // mettre à true si SMTP configuré
}
