<?php
// Test simple : est-ce que les fichiers existent ?
$ok = true;
foreach (['index.html', 'vote.js', 'php/api.php'] as $f) {
    if (!file_exists(__DIR__ . '/../' . $f)) {
        echo "MANQUANT : $f\n";
        $ok = false;
    } else {
        echo "OK : $f\n";
    }
}
// Test syntaxe PHP
exec('php -l "' . __DIR__ . '/../php/api.php"', $out, $code);
if ($code !== 0) {
    echo "ERREUR SYNTAXE php/api.php\n";
    $ok = false;
}

echo $ok ? "TOUS LES TESTS OK\n" : "TESTS ECHOUES\n";
exit($ok ? 0 : 1);
?>