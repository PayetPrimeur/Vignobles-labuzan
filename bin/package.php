<?php
$root = dirname(__DIR__);
$dest = $root . '/a-envoyer-ovh';
$cfg  = $root . '/config-ovh.php';

function rrmdir(string $d): void
{
    if (!is_dir($d)) return;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
    rmdir($d);
}

function copy_tree(string $from, string $to, callable $keep): void
{
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
    foreach ($it as $f) {
        $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($from) + 1));
        if (!$keep($rel, $f->isDir())) continue;
        $target = $to . '/' . $rel;
        if ($f->isDir()) { @mkdir($target, 0755, true); continue; }
        @mkdir(dirname($target), 0755, true);
        copy($f->getPathname(), $target);
    }
}

$fresh = false;
if (!is_file($cfg)) {
    $key = bin2hex(random_bytes(16));
    $pass = substr(strtr(base64_encode(random_bytes(9)), '+/', 'xy'), 0, 12);
    $txt = str_replace('__INSTALL_KEY__', $key, (string)file_get_contents($root . '/app/config.sample.php'));
    $txt = str_replace("'env' => 'dev',", "'env' => 'preprod',", $txt);
    $txt = str_replace("'preprod_password' => '',", "'preprod_password' => '$pass',", $txt);
    $txt = str_replace("'site_url' => 'http://localhost:8001',", "'site_url' => 'https://nouveau.vignobles-labuzan.fr',", $txt);
    $txt = preg_replace("~    'db' => \[\n        'driver' => 'sqlite',\n.*?\n    \],\n~s", "    'db' => [\n        'driver' => 'mysql',\n        'host'   => 'A-REMPLIR.mysql.db',\n        'name'   => 'A-REMPLIR',\n        'user'   => 'A-REMPLIR',\n        'pass'   => 'A-REMPLIR',\n    ],\n", $txt, 1);
    $txt = str_replace("    'mail' => ['driver' => 'log'],\n", "    'mail' => [\n        'driver'     => 'smtp',\n        'host'       => 'ssl0.ovh.net',\n        'port'       => 465,\n        'encryption' => 'ssl',\n        'user'       => 'contact@vignobles-labuzan.fr',\n        'pass'       => 'A-REMPLIR',\n        'from'       => 'contact@vignobles-labuzan.fr',\n        'from_name'  => 'Vignobles Labuzan',\n    ],\n", $txt);
    file_put_contents($cfg, $txt);
    $fresh = true;
}

$conf = (string)file_get_contents($cfg);
$noMail = false;
if (!$fresh) {
    $conf = (string)preg_replace_callback("~    'mail' => \[\n.*?\n    \],\n~s", function ($m) use (&$noMail) {
        if (!str_contains($m[0], 'A-REMPLIR')) return $m[0];
        $noMail = true;
        return "    'mail' => ['driver' => 'log'],\n";
    }, $conf, 1);
    if (str_contains($conf, 'A-REMPLIR')) {
        echo "\nconfig-ovh.php contient encore des A-REMPLIR (base de donnees) : completez-le, enregistrez, puis relancez preparer-ovh.bat.\n";
        exit(2);
    }
}

rrmdir($dest);
mkdir($dest, 0755, true);
$skipTop = fn(string $rel) => !str_starts_with(basename($rel), '.') || in_array(basename($rel), ['.htaccess', '.ovhconfig', '.gitkeep'], true);
copy_tree($root . '/app', $dest . '/app', fn($rel) => $rel !== 'config.php' && $skipTop($rel));
copy_tree($root . '/bin', $dest . '/bin', fn($rel) => $rel === 'init.php');
copy_tree($root . '/www', $dest . '/www', fn($rel) => $skipTop($rel) && (!str_starts_with($rel, 'uploads/') || in_array($rel, ['uploads/.htaccess', 'uploads/.gitkeep'], true)));
@mkdir($dest . '/storage/logs', 0755, true);
copy($root . '/storage/.htaccess', $dest . '/storage/.htaccess');
touch($dest . '/storage/logs/.gitkeep');
file_put_contents($dest . '/config.php', $conf);

echo "\nDossier pret : a-envoyer-ovh\n";
if ($noMail) echo "Attention : mot de passe de contact@ non renseigne, les e-mails du site ne partiront pas (formulaires enregistres dans l'admin).\n";
if ($fresh) {
    preg_match("/'install_key' => '([^']+)'/", (string)file_get_contents($cfg), $m);
    preg_match("/'preprod_password' => '([^']*)'/", (string)file_get_contents($cfg), $p);
    echo "\nPREMIERE FOIS : le fichier config-ovh.php vient d'etre cree.\n";
    echo "  Cle d'installation : " . ($m[1] ?? '') . "\n";
    echo "  Mot de passe du site de test : " . ($p[1] ?? '') . "\n";
    echo "Completez maintenant config-ovh.php (base de donnees, e-mail), puis relancez preparer-ovh.bat.\n";
    exit(2);
}
