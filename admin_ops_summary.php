<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);
$conn = db();

$out = [
  'today_income'=>0,
  'today_patients'=>0,
  'today_finalized_results'=>0,
  'today_barcodes_total'=>0,
  'today_material_cost'=>0,
  'barcodes_by_analyst'=>[]
];

$today = date('Y-m-d');

try{
  $st=$conn->prepare("SELECT COALESCE(SUM(total),0) s, COUNT(*) c FROM bookings WHERE DATE(created_at)=?");
  $st->bind_param('s',$today); 
  $st->execute(); 
  $r=$st->get_result()->fetch_assoc();
  $out['today_income']=(float)($r['s']??0); 
  $out['today_patients']=(int)($r['c']??0);
}catch(Throwable $e){}

try{
  $st=$conn->prepare("SELECT COUNT(*) c FROM results_final WHERE finalized_at IS NOT NULL AND DATE(finalized_at)=?");
  $st->bind_param('s',$today); 
  $st->execute(); 
  $r=$st->get_result()->fetch_assoc();
  $out['today_finalized_results']=(int)($r['c']??0);
}catch(Throwable $e){}

try{
  $res=$conn->query("SELECT COALESCE(a.name,'غير معروف') name, COUNT(*) c
                    FROM barcode_print_logs l 
                    LEFT JOIN analysts a ON a.id=l.analyst_id
                    WHERE DATE(l.printed_at)=CURDATE()
                    GROUP BY l.analyst_id, a.name 
                    ORDER BY c DESC");
  $total=0; 
  $rows=[]; 
  while($x=$res->fetch_assoc()){ 
    $x['c']=(int)$x['c']; 
    $total+=$x['c']; 
    $rows[]=$x; 
  }
  $out['today_barcodes_total']=$total; 
  $out['barcodes_by_analyst']=$rows;
}catch(Throwable $e){}

// مجموع المواد المصروفة اليوم (من booking_material_usage)
try{
  $st=$conn->prepare("
    SELECT COALESCE(SUM(material_cost_total + labor_cost_total + overhead_cost_total), 0) AS total
    FROM booking_material_usage
    WHERE DATE(finalized_at) = ?
  ");
  $st->bind_param('s',$today);
  $st->execute();
  $r=$st->get_result()->fetch_assoc();
  $out['today_material_cost']=(float)($r['total']??0);
}catch(Throwable $e){}

json_out(['ok'=>true,'summary'=>$out]);
