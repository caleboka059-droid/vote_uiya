<?php
// Test simple : est-ce que les fichiers existent ?
$ok = true;
foreach (['index.html', 'css/style.css', 'js/vote.js', 'php/api.php'] as $f) {
    if (!file_exists(__DIR__ . '/../' . $f)) {
        echo "MANQUANT : $f\n";
        $ok = false;
    }
}
// Test syntaxe PHP
exec('php -l ' . __DIR__ . '/../php/api.php', $out, $code);
if ($code !== 0) $ok = false;

echo $ok ? "TOUS LES TESTS OK\n" : "TESTS ECHOUES\n";
exit($ok ? 0 : 1);
?>