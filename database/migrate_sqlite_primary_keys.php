<?php

$databasePath = $argv[1] ?? dirname(__DIR__) . '/tsaradia.db';
if (!is_file($databasePath)) {
  throw new RuntimeException("Base SQLite introuvable : $databasePath");
}

$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$quoteIdentifier = static fn(string $identifier): string =>
  '"' . str_replace('"', '""', $identifier) . '"';

$tables = $pdo->query(
  "SELECT name, sql FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

$targets = [];
foreach ($tables as $table) {
  $tableName = $table['name'];
  $columns = $pdo->query('PRAGMA table_info(' . $quoteIdentifier($tableName) . ')')->fetchAll(PDO::FETCH_ASSOC);
  $primaryKeys = array_values(array_filter($columns, static fn(array $column): bool => (int)$column['pk'] > 0));

  if (count($primaryKeys) === 1 && strtoupper($primaryKeys[0]['type']) === 'SERIAL') {
    $targets[] = [
      'name' => $tableName,
      'sql' => $table['sql'],
      'primaryKey' => $primaryKeys[0]['name'],
      'columns' => $columns,
    ];
  }
}

if (!$targets) {
  echo "Aucune migration nécessaire.\n";
  exit(0);
}

$targetNames = array_column($targets, 'name');
$quotedNames = implode(', ', array_map(static fn(string $name): string => $pdo->quote($name), $targetNames));
$dependentObjects = $pdo->query(
  "SELECT sql FROM sqlite_master
   WHERE type IN ('index', 'trigger') AND sql IS NOT NULL AND tbl_name IN ($quotedNames)"
)->fetchAll(PDO::FETCH_COLUMN);

$pdo->exec('PRAGMA foreign_keys = OFF');

try {
  $pdo->beginTransaction();

  foreach ($targets as $target) {
    $name = $target['name'];
    $temporaryName = '__migrate_' . $name;
    $quotedName = $quoteIdentifier($name);
    $quotedTemporaryName = $quoteIdentifier($temporaryName);

    $createSql = preg_replace(
      '/^CREATE TABLE\s+(?:IF NOT EXISTS\s+)?' . preg_quote($name, '/') . '\s*\(/i',
      'CREATE TABLE ' . $quotedTemporaryName . ' (',
      $target['sql'],
      1,
      $matched
    );
    if ($matched !== 1 || !is_string($createSql)) {
      throw new RuntimeException("Impossible de préparer la table $name.");
    }

    $createSql = preg_replace('/\bSERIAL\s+PRIMARY\s+KEY\b/i', 'INTEGER PRIMARY KEY AUTOINCREMENT', $createSql);
    if (!is_string($createSql)) {
      throw new RuntimeException("Impossible de convertir la clé primaire de $name.");
    }
    $pdo->exec($createSql);

    $columnNames = [];
    $selectExpressions = [];
    foreach ($target['columns'] as $column) {
      $quotedColumn = $quoteIdentifier($column['name']);
      $columnNames[] = $quotedColumn;
      $selectExpressions[] = $column['name'] === $target['primaryKey']
        ? "COALESCE($quotedColumn, rowid)"
        : $quotedColumn;
    }

    $pdo->exec(
      'INSERT INTO ' . $quotedTemporaryName . ' (' . implode(', ', $columnNames) . ') '
      . 'SELECT ' . implode(', ', $selectExpressions) . ' FROM ' . $quotedName
    );
    $pdo->exec('DROP TABLE ' . $quotedName);
    $pdo->exec('ALTER TABLE ' . $quotedTemporaryName . ' RENAME TO ' . $quotedName);
  }

  foreach ($dependentObjects as $sql) {
    $pdo->exec($sql);
  }

  $violations = $pdo->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC);
  if ($violations) {
    throw new RuntimeException('La migration a révélé des références étrangères invalides.');
  }

  $pdo->commit();
  $pdo->exec('PRAGMA foreign_keys = ON');
  echo count($targets) . " tables migrées; données conservées.\n";
} catch (Throwable $error) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }
  $pdo->exec('PRAGMA foreign_keys = ON');
  throw $error;
}
