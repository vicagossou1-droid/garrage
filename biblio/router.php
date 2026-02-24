<?php
// Router pour le serveur de développement PHP
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Fichiers/dossiers réels à servir directement
$file = __DIR__ . $request_uri;

// Si c'est un fichier ou dossier existant, le servir
if (is_file($file)) {
    return false; // Laisser PHP servir le fichier
}

if (is_dir($file)) {
    return false;
}

// Pour les autres requêtes, servir index.php
$_GET['path'] = $request_uri;
include __DIR__ . '/index.php';
