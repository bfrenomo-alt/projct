<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);
$conn = db();

$ym = trim((string)($_GET['ym'] ?? ''));
if(!preg_match('/^\d{4}-\d{2}$/', $ym)) $ym = date('Y-m');

$settings = [
  'clinic_share_percent'=>50,
  'analyst_bonus_percent'=>20,
  'deduct_material_costs'=>1,
  'deduct_labor_costs'=>0,
  'deduct_overhead_costs'=>0,
  'minimum_bonus_threshold'=>0,
];

try {
  $res = $conn->query("SELECT setting_key, setting_value FROM incentive_settings");
  while($r = $res->fetch_assoc()) {
    if(array_key_exists($r['setting_key'],$settings)) {
      $settings[$r['setting_key']] = (float)$r['setting_value'];
    }
  }
} catch (Throwable $e) {}

$sql = "SELECT a.id, a.name,
  COALESCE((SELECT SUM(b.total) FROM bookings b WHERE b.analyst_id=a.id AND DATE_FORMAT(b.created_at,'%Y-%m')=?),0) AS gross_income,
  COALESCE((SELECT SUM(COALESCE(tc.material_cost,0))
            FROM bookings b2
            JOIN booking_tests bt ON bt.booking_id=b2.id
            LEFT JOIN test_costs tc ON tc.test_id=bt.test_id
            WHERE b2.analyst_id=a.id AND DATE_FORMAT(b2.created_at,'%Y-%m')=?),0) AS material_cost_total,
  COALESCE((SELECT SUM(COALESCE(tc.labor_cost,0))
            FROM bookings b3
            JOIN booking_tests bt3 ON bt3.booking_id=b3.id
            LEFT JOIN test_costs tc ON tc.test_id=bt3.test_id
            WHERE b3.analyst_id=a.id AND DATE_FORMAT(b3.created_at,'%Y-%m')=?),0) AS labor_cost_total,
  COALESCE((SELECT SUM(COALESCE(tc.overhead_cost,0))
            FROM bookings b4
            JOIN booking_tests bt4 ON bt4.booking_id=b4.id
            LEFT JOIN test_costs tc ON tc.test_id=bt4.test_id
            WHERE b4.analyst_id=a.id AND DATE_FORMAT(b4.created_at,'%Y-%m')=?),0) AS overhead_cost_total
  FROM analysts a ORDER BY a.id ASC";

try {
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('ssss',$ym,$ym,$ym,$ym);
  $stmt->execute();
  $res = $stmt->get_result();
  
  $rows = [];
  while($r = $res->fetch_assoc()){
    $gross = (float)$r['gross_income'];
    $m = (float)$r['material_cost_total'];
    $l = (float)$r['labor_cost_total'];
    $o = (float)$r['overhead_cost_total'];
    
    $net = $gross;
    if((int)$settings['deduct_material_costs'] === 1) $net -= $m;
    if((int)$settings['deduct_labor_costs'] === 1) $net -= $l;
    if((int)$settings['deduct_overhead_costs'] === 1) $net -= $o;
    if($net < 0) $net = 0;
    
    $clinic_share = round($net * ((float)$settings['clinic_share_percent']/100), 2);
    $bonus = ($net >= (float)$settings['minimum_bonus_threshold']) ? round($net * ((float)$settings['analyst_bonus_percent']/100), 2) : 0;
    
    $rows[] = [
      'analyst_id'=>(int)$r['id'], 
      'name'=>$r['name'],
      'gross_income'=>$gross, 
      'material_cost_total'=>$m, 
      'labor_cost_total'=>$l, 
      'overhead_cost_total'=>$o,
      'net_basis'=>$net, 
      'clinic_share'=>$clinic_share, 
      'analyst_bonus'=>$bonus
    ];
  }
  
  json_out(['ok'=>true,'ym'=>$ym,'settings'=>$settings,'rows'=>$rows]);
} catch (Throwable $e) {
  json_out(['ok'=>false,'msg'=>'خطأ DB'],500);
}
