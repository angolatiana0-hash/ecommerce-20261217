<?php
// Exécuter depuis la racine du projet : php database/init.php

$dossierData = __DIR__ . '/../data';
$fichierDb   = $dossierData . '/shop.db';
$fichierSql  = __DIR__ . '/../sql/schema.sql';

if (!is_dir($dossierData)) {
    mkdir($dossierData, 0777, true);
}

$pdo = new PDO('sqlite:' . $fichierDb);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = file_get_contents($fichierSql);
$pdo->exec($sql);

echo "Base créée et initialisée : data/shop.db\n";