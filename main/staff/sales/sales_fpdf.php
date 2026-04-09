<?php
require('../../../assets/fpdf/fpdf.php');
include('../../../config/connection.php');

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Sales Report', 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . ' of {nb}', 0, 0, 'C');
    }
}

$stmt = "SELECT order_id, user_id, order_total, order_status, created_at FROM orders ORDER BY created_at DESC";
$result = $con->query($stmt);

$header = ['#', 'Order ID', 'User ID', 'Order Status', 'Order Date', 'Order Total'];

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$cellWidths = [10, 30, 30, 40, 50, 30];
$totalTableWidth = array_sum($cellWidths);
$startX = ($pdf->GetPageWidth() - $totalTableWidth) / 2;

$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetX($startX);
foreach ($header as $index => $col) {
    $pdf->Cell($cellWidths[$index], 7, $col, 1, 0, 'C', true);
}
$pdf->Ln();

$pdf->SetTextColor(0, 0, 0);

$counter = 1;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->SetX($startX);
        $pdf->Cell($cellWidths[0], 7, $counter, 1, 0, 'C');
        $pdf->Cell($cellWidths[1], 7, $row['order_id'], 1, 0, 'C');
        $pdf->Cell($cellWidths[2], 7, $row['user_id'], 1, 0, 'C');
        $pdf->Cell($cellWidths[3], 7, $row['order_status'], 1, 0, 'C');
        $pdf->Cell($cellWidths[4], 7, $row['created_at'], 1, 0, 'C');
        $pdf->Cell($cellWidths[5], 7, number_format($row['order_total'], 2), 1, 0, 'C');
        $pdf->Ln();
        $counter++;
    }
} else {
    $pdf->SetX($startX);
    $pdf->Cell(array_sum($cellWidths), 7, 'No data available', 1, 0, 'C');
}

$pdf->Output('D', 'Sales_Report.pdf');
exit;
?>
