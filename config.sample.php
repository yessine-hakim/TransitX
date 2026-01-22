<?php

class config
{
    const HCAPTCHA_SECRET = 'YOUR_HCAPTCHA_SECRET_HERE';
    const SMTP_HOST = 'YOUR_SMTP_HOST';
    const SMTP_PORT = 587;
    const SMTP_USER = 'YOUR_SMTP_USER';
    const SMTP_PASSWORD = 'YOUR_SMTP_PASSWORD';
    const SMTP_FROM_EMAIL = 'YOUR_FROM_EMAIL';
    const SMTP_FROM_NAME = 'TransitX';
    private static $pdo = null;

    public static function getConnexion()
    {
        if (!isset(self::$pdo)) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=localhost;dbname=YOUR_DB_NAME_HERE',
                    'YOUR_USERNAME_HERE',
                    'YOUR_PASSWORD_HERE',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (Exception $e) {
                die('Erreur: ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
