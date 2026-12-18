<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/bootstrap.php';
$pdo=db();
$column=$pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='orders' AND column_name='tracking_token'");
$column->execute();
if (!(int)$column->fetchColumn()) $pdo->exec('ALTER TABLE orders ADD COLUMN tracking_token CHAR(64) NULL AFTER total');
$index=$pdo->prepare("SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='orders' AND index_name='uq_orders_tracking_token'");
$index->execute();
if (!(int)$index->fetchColumn()) $pdo->exec('ALTER TABLE orders ADD UNIQUE KEY uq_orders_tracking_token(tracking_token)');
fwrite(STDOUT,"Order tracking migration complete.\n");
