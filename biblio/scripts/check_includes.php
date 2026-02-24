<?php
// Vérifie que les fichiers inclus existent
$root = __DIR__ . '/..';
$fail = [];
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($files as $f) {
    if (!$f->isFile()) continue;
    $path = $f->getRealPath();
    if (pathinfo($path, PATHINFO_EXTENSION) !== 'php') continue;
    $content = file_get_contents($path);
    if (preg_match_all('/(include|include_once|require|require_once)\s*\(?\s*["\'](.+?)["\']\s*\)?\s*;/', $content, $m, PREG_SET_ORDER)) {
        foreach ($m as $inc) {
            $incPath = $inc[2];
            // Résolution basique : chemins relatifs à partir du fichier
            $candidate = realpath(dirname($path) . '/' . $incPath);
            if (!$candidate) {
                // Essayer __DIR__ style
                if (strpos($incPath, '__DIR__') !== false) continue; // ignore for complex cases
                $fail[] = [$path, $incPath];
            }
        }
    }
}
if (empty($fail)) {
    echo "OK: Tous les includes simples référencent des fichiers existants.\n";
    exit(0);
}
foreach ($fail as $f) {
    echo "Fichier manquant référencé: " . $f[1] . " dans -> " . $f[0] . "\n";
}
exit(2);
