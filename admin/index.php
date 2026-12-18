<?php
require __DIR__ . '/bootstrap.php'; require_admin();
$pdo=db();
$stats=[];
foreach (['site_pages','products','categories','clients','client_industries','consultancy_services','team_members','contact_messages','orders','admins'] as $table) { try { $stats[$table]=(int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn(); } catch (Throwable $e) { $stats[$table]=0; } }
admin_header('Dashboard');
echo '<div class="cards">'; foreach($stats as $label=>$n) echo '<section class="card"><span>'.e(ucwords(str_replace('_',' ',$label))).'</span><strong>'.$n.'</strong></section>'; echo '</div>';
echo '<section class="panel"><h2>Recent orders</h2><div class="scroll"><table><tr><th>Reference</th><th>Customer</th><th>Total</th><th>Status</th><th>Created</th></tr>';
foreach($pdo->query('SELECT id,reference,customer_name,total,status,created_at FROM orders ORDER BY id DESC LIMIT 10') as $r) echo '<tr><td><a href="manage.php?type=orders">'.e($r['reference']).'</a></td><td>'.e($r['customer_name']).'</td><td>Rs '.number_format((float)$r['total'],2).'</td><td>'.e($r['status']).'</td><td>'.e($r['created_at']).'</td></tr>';
echo '</table></div></section>'; admin_footer();
