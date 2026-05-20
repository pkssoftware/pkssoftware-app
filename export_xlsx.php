<?php 
declare(strict_types=1); 
 
use PhpOffice\PhpSpreadsheet\Spreadsheet; 
use PhpOffice\PhpSpreadsheet\Writer\Xlsx; 
 
require 'vendor/autoload.php'; 
 
// DB config 
$host = 'localhost'; 
$user = 'root'; 
$pass = ''; 
$db   = 'pkssoftware'; 
$table = 'sowdata'; 
 
// Connect (mysqli) 
$mysqli = new mysqli($host, $user, $pass, $db); 
if ($mysqli->connect_errno) { 
    http_response_code(500); 
    echo 'Database connection failed: ' . $mysqli->connect_error; 
    exit; 
} 
 
// Query - explicitly list columns for predictable order 
$columns = ['id','sow_number','customer_id','created_at']; // adjust 
$colList = implode(',', array_map(fn($c)=>"`$c`", $columns)); 
$sql = "SELECT $colList FROM `$table`"; 
if (!$result = $mysqli->query($sql)) { 
    http_response_code(500); 
    echo 'Query error: ' . $mysqli->error; 
    exit; 
} 
 
// Create spreadsheet and populate header row 
$spreadsheet = new Spreadsheet(); 
$sheet = $spreadsheet->getActiveSheet(); 
 
// Header row 
$colIndex = 1; 
foreach ($columns as $col) { 
    $sheet->setCellValueByColumnAndRow($colIndex++, 1, $col); 
} 
 
// Data rows 
$rowIndex = 2; 
while ($row = $result->fetch_assoc()) { 
    $colIndex = 1; 
    foreach ($columns as $col) { 
        $sheet->setCellValueExplicitByColumnAndRow($colIndex++, $rowIndex, $row[$col]); 
    } 
    $rowIndex++; 
} 
 
// Optional: auto-size columns 
$highestColumn = $sheet->getHighestColumn(); 
foreach (range(1, \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn)) as $col) { 
    $sheet->getColumnDimensionByColumn($col)->setAutoSize(true); 
} 
 
// Send as downloadable file 
$filename = 'export_' . date('Ymd_His') . '.xlsx'; 
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); 
header('Content-Disposition: attachment; filename="'. $filename .'"'); 
header('Cache-Control: max-age=0'); 
 
$writer = new Xlsx($spreadsheet); 
$writer->save('php://output'); 
 
// Clean up 
$mysqli->close(); 
exit; 