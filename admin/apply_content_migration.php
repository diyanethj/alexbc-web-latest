<?php
// One-time CLI migration making the catalogue and full team profile editable from DB.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/bootstrap.php';
$pdo=db();
$pdo->exec("CREATE TABLE IF NOT EXISTS client_industries (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL UNIQUE,
 sort_order INT NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
function ensure_column(PDO $pdo,string $table,string $column,string $definition): void {
    $q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name=? AND column_name=?');
    $q->execute([$table,$column]);
    if (!(int)$q->fetchColumn()) $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
}
$columns=[
 'products'=>['full_name'=>'VARCHAR(190) NULL'],
 'team_members'=>['phone'=>'VARCHAR(40) NULL'],
];
foreach($columns as $table=>$items)foreach($items as $column=>$definition)ensure_column($pdo,$table,$column,$definition);
$pdo->exec("UPDATE clients SET industry='Other' WHERE TRIM(industry)=''");
$pdo->exec("INSERT IGNORE INTO client_industries(name,sort_order,is_active)
 SELECT DISTINCT industry,0,1 FROM clients WHERE TRIM(industry)<>'' ORDER BY industry");
$sortIndex=$pdo->prepare("SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='clients' AND index_name='uq_clients_industry_sort'");
$sortIndex->execute();
if (!(int)$sortIndex->fetchColumn()) {
    $duplicates=$pdo->query('SELECT industry,sort_order,COUNT(*) AS total FROM clients GROUP BY industry,sort_order HAVING COUNT(*)>1 LIMIT 1')->fetch();
    if ($duplicates) {
        fwrite(STDERR,"Cannot add per-industry unique client order: industry '{$duplicates['industry']}' has duplicate sort order {$duplicates['sort_order']}. Resolve that duplicate in Admin > Clients, then rerun this migration.\n");
        exit(1);
    }
    $pdo->exec('ALTER TABLE clients ADD UNIQUE KEY uq_clients_industry_sort (industry,sort_order)');
}
$pdo->exec("INSERT IGNORE INTO site_settings(setting_key,setting_value) VALUES
 ('site_url','https://www.alexbc.lk'),('city','Colombo, Sri Lanka'),('whatsapp_number','94768036368'),
 ('tea_contact_phone','070 758 8621'),('tea_contact_phone_raw','0707588621'),('tea_whatsapp_number','0707588621'),('show_sample_products','1')");
$fullNames=['BOP-PACKET'=>'Broken Orange Pekoe','BOP-BAGS'=>'Broken Orange Pekoe','BOPF-PACKET'=>'Broken Orange Pekoe Fannings','BOPF-BAGS'=>'Broken Orange Pekoe Fannings','GREEN-PACKET'=>'Pure Ceylon Green Tea','GREEN-BAGS'=>'Pure Ceylon Green Tea','CHAI-PACKET'=>'Spiced Ceylon Tea','CHAI-BAGS'=>'Spiced Ceylon Tea'];
$update=$pdo->prepare("UPDATE products SET full_name=? WHERE sku=? AND (full_name IS NULL OR full_name='')");
foreach($fullNames as $sku=>$full)$update->execute([$full,$sku]);
fwrite(STDOUT,"Content migration complete. Catalogue and managed expert records are synchronized.\n");
