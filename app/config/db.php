<?php

declare(strict_types=1);

$rootDir   = dirname(__DIR__, 2);
$baseDir   = $rootDir . '/base';
$dbFile    = $config['database']['file_path'] ?? ($baseDir . '/animalert.sqlite');
$scriptSql = $baseDir . '/script.sql';
$seedFile  = $baseDir . '/seed.sql';

if (!is_dir(dirname($dbFile))) {
    mkdir(dirname($dbFile), 0775, true);
}

$dbExists = file_exists($dbFile);

$initPdo = new PDO('sqlite:' . $dbFile);
$initPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$initPdo->exec('PRAGMA foreign_keys = ON;');

if (!$dbExists) {
    if (file_exists($scriptSql)) {
        $sql = file_get_contents($scriptSql);
        if ($sql !== false && trim($sql) !== '') {
            $initPdo->exec($sql);
        }
    }

    if (file_exists($seedFile)) {
        $seedSql = file_get_contents($seedFile);
        if ($seedSql !== false && trim($seedSql) !== '') {
            $initPdo->exec($seedSql);
        }
    }
}

$initPdo = null;