
<?php
// Étape 5 : connexion à la base de données.
// Ce fichier permet à tous les fichiers PHP d'utiliser MySQL.

/**
 * Fonction getDb()
 *
 * Son rôle :
 * - Se connecter à la base de données MySQL.
 * - Ouvrir la connexion une seule fois.
 * - Réutiliser cette connexion à chaque appel.
 *
 * PDO permet à PHP de communiquer avec MySQL.
 */

function getDb(): PDO
{
    // static permet de conserver la connexion entre les appels.
    // Au premier appel, $pdo vaut null.
    static $pdo = null;

    // Si aucune connexion n'existe, on la crée.
    if ($pdo === null) {

        // Récupération des paramètres de connexion.
        $config = require __DIR__ . '/../config.php';

        // TODO 1 : Construction du DSN.
        // host : adresse du serveur MySQL.
        // port : port utilisé par MySQL (3306).
        // dbname : nom de la base de données (pokedex).
        // charset : encodage UTF-8 pour les caractères spéciaux.

        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";

        // Création de la connexion PDO.
        $pdo = new PDO($dsn, $config['user'], $config['password'], [

            // Les erreurs SQL seront signalées sous forme d'exceptions.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Les résultats SQL seront retournés sous forme de tableaux associatifs.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        ]);
    }

    // On retourne la connexion PDO.
    return $pdo;
}
