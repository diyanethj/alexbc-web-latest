<?php
require __DIR__.'/bootstrap.php';
require_admin();
if (!in_array($_SESSION['admin_role']??'', ['owner','admin'], true)) { http_response_code(403); exit('Only administrators can edit homepage counters.'); }
$pdo=db();
$definitions=[
    'employees'=>['label'=>'Number of Employees','value'=>'1580','format'=>'number'],
    'green_leaf'=>['label'=>"Green Leaf KG's",'value'=>'31011668','format'=>'million'],
    'made_tea'=>['label'=>"Made Tea KG's",'value'=>'6609627','format'=>'million'],
    'revenue'=>['label'=>'Total Revenue LKR','value'=>'9390310022','format'=>'billion'],
    'assets'=>['label'=>'Total Assets LKR','value'=>'4419806043','format'=>'billion'],
];
$query=$pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key=?');
$query->execute(['homepage_counters']);$saved=json_decode((string)$query->fetchColumn(),true);if(!is_array($saved))$saved=[];
foreach($definitions as $key=>&$item){if(isset($saved[$key])&&is_array($saved[$key]))$item=array_merge($item,$saved[$key]);}unset($item);
$error='';
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
    csrf_check();$new=[];
    try{
        foreach($definitions as $key=>$default){
            $label=trim(is_string($_POST['label'][$key]??null)?$_POST['label'][$key]:'');
            $value=trim(is_string($_POST['value'][$key]??null)?$_POST['value'][$key]:'');
            $format=(string)($_POST['format'][$key]??'number');
            if($label===''||mb_strlen($label)>80)throw new RuntimeException('Each counter label is required and must be 80 characters or fewer.');
            if(!is_numeric($value)||(float)$value<0||(float)$value>1000000000000000)throw new RuntimeException('Counter values must be positive numbers.');
            if(!in_array($format,['number','million','billion'],true))throw new RuntimeException('Choose a valid display format.');
            $new[$key]=['label'=>$label,'value'=>$value,'format'=>$format];
        }
        $save=$pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $save->execute(['homepage_counters',json_encode($new,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
        flash('Homepage counters saved.');header('Location: homepage_counters.php');exit;
    }catch(Throwable $exception){$error=$exception instanceof PDOException?'Could not save homepage counters. Check the database and try again.':$exception->getMessage();$saved=$new?:$saved;}
}
foreach($definitions as $key=>&$item)if(isset($saved[$key])&&is_array($saved[$key]))$item=array_merge($item,$saved[$key]);unset($item);
admin_header('Homepage counters');
echo '<section class="panel"><h2>Homepage impact counters</h2><p class="muted">Update the labels and values shown in the homepage impact section. Client count is calculated from active client records and cannot be manually changed here.</p><div class="counter-auto-note"><strong>Number of Clients</strong><span>Automatic count of active clients in Admin &gt; Clients</span></div>';
if($error!=='')echo '<p class="flash" style="background:#fff4f2;border-color:#f4c9c7;color:#a83a37">'.e($error).'</p>';
echo '<form method="post"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><div class="counter-edit-grid">';
foreach($definitions as $key=>$item){echo '<fieldset class="counter-edit"><legend>'.e(ucwords(str_replace('_',' ',$key))).'</legend><label class="field">Display label<input name="label['.e($key).']" maxlength="80" required value="'.e($item['label']).'"></label><label class="field">Value<input name="value['.e($key).']" type="number" min="0" step="any" required value="'.e($item['value']).'"></label><label class="field">Display as<select name="format['.e($key).']">';foreach(['number'=>'Full number','million'=>'Millions (M)','billion'=>'Billions (B)'] as $format=>$label)echo '<option value="'.e($format).'" '.($item['format']===$format?'selected':'').'>'.e($label).'</option>';echo '</select></label></fieldset>';}
echo '</div><button type="submit">Save counters</button></form></section>';
admin_footer();
