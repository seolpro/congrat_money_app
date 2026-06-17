<?php
require_once __DIR__ . '/lib/auth.php';
require_login();
$pdo = db();

$type = $_GET['type'] ?? 'received';

if ($type === 'spent') {
    $filename = 'spent_congrat_money_'.date('Ymd').'.csv';
    header('Content-Type: text/csv; charset=CP949');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    $out=fopen('php://output','w');
    fputcsv($out, array_map('csv_cell',['일자','경조대상','구분','경조내용','관계','금액','수단','메모']));
    $rows=$pdo->query("SELECT * FROM cong2_spent ORDER BY COALESCE(event_date,created_at) DESC,id DESC")->fetchAll();
    foreach($rows as $r){
        fputcsv($out, array_map('csv_cell',[ymd($r['event_date']),$r['recipient_name'],$r['event_type'],$r['event_content'],$r['relation_label'],(string)$r['amount'],$r['method'],$r['memo']]));
    }
    exit;
}

$filename = 'received_congrat_money_'.date('Ymd').'.csv';
header('Content-Type: text/csv; charset=CP949');
header('Content-Disposition: attachment; filename="'.$filename.'"');
$out=fopen('php://output','w');
fputcsv($out, array_map('csv_cell',['받은일자','경조대상','구분','경조일자','경조내용','보낸사람','관계','금액','수단','메모']));
$rows=$pdo->query("SELECT * FROM cong2_received ORDER BY COALESCE(paid_at,event_date,created_at) DESC,id DESC")->fetchAll();
foreach($rows as $r){
    fputcsv($out, array_map('csv_cell',[ymd($r['paid_at']),$r['target_name'],$r['event_type'],ymd($r['event_date']),$r['event_content'],$r['payer_name'],$r['relation_label'],(string)$r['amount'],$r['method'],$r['memo']]));
}
exit;
