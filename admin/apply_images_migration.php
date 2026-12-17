<?php
// One-time CLI migration for an existing configured database.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/bootstrap.php';
$pdo = db();
$tables = ['categories','products','clients','team_members','page_sections'];
$pdo->beginTransaction();
try {
    foreach ($tables as $table) {
        $statement = $pdo->prepare("UPDATE `$table` SET image=CONCAT('images/uploads/',SUBSTRING(image,8)) WHERE image LIKE 'images/%' AND image NOT LIKE 'images/uploads/%'");
        $statement->execute();
        fwrite(STDOUT, $table . ': ' . $statement->rowCount() . " image path(s) updated\n");
    }
    $pdo->exec("INSERT IGNORE INTO site_settings(setting_key,setting_value) VALUES('site_logo','images/uploads/Logo/Alexbc Logo.png')");
    $cleanup = $pdo->prepare("DELETE FROM clients WHERE name LIKE '%alex_site_h(%' AND image LIKE '%alex_site_h(%'");
    $cleanup->execute();
    if ($cleanup->rowCount() > 0) fwrite(STDOUT, 'Removed ' . $cleanup->rowCount() . " template placeholder client record(s)\n");
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Migration failed; database changes were rolled back. Check that schema.sql has been imported.\n");
    exit(1);
}
