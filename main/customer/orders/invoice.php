<?php
require('../../../assets/fpdf/fpdf.php');
include('../../../config/connection.php'); // Add your connection file

class InvoicePDF extends FPDF
{
    function Header()
    {
        $pageWidth = $this->GetPageWidth();
        $imageWidth = 30;
        $margin = 10;
        $position = $pageWidth - $margin - $imageWidth;

        $this->Image('../../../assets/img/logo1.jpg', $position, 10, $imageWidth);
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'MJ Beauty', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);

        $this->Cell(0, 6, '123 Eme Street, Caloocan City', 0, 1, 'C');
        $this->Cell(0, 6, 'Phone: 123 456 789 | Email: mjbeauty@gmail.com', 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Thank you for shopping with MJ Beauty!', 0, 0, 'C');
        $this->Ln(5);
        $this->Cell(0, 10, 'Generated on ' . date('Y-m-d H:i:s'), 0, 0, 'C');
    }
}

$pdf = new InvoicePDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

$order_id = $_GET['odrid'];

$orderQuery = "SELECT order_details.*, products.product_name
FROM order_details
INNER JOIN products ON order_details.product_id = products.product_id
WHERE md5(order_id) = '$order_id'";

$orderTable = $con->query($orderQuery);

$orderCustomerQuery = "SELECT * FROM order_customers
WHERE md5(order_id) = '$order_id'
LIMIT 1";

$customerQueryFetch = $con->query($orderCustomerQuery);


$transaction_idQuery = "SELECT transaction_id FROM payments
WHERE md5(order_id) = '$order_id'
LIMIT 1";
$transaction_idQueryFetch = $con->query($transaction_idQuery);
// Fetch Transaction ID
$transaction_id = 'N/A';
if ($transaction_idQueryFetch->num_rows > 0) {
    $transactionRow = $transaction_idQueryFetch->fetch_assoc();
    $transaction_id = $transactionRow['transaction_id'];
}


// Add table headers
$headerWidth = 170;
$pageWidth = $pdf->GetPageWidth();
$leftMargin = ($pageWidth - $headerWidth) / 2;


$rowC = $customerQueryFetch->fetch_assoc();


if ($customerQueryFetch-> num_rows == 0) {
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetTextColor(255, 0, 0);
    $pdf->Cell(0, 10, 'Warning: The customer has not paid yet.', 0, 1, 'C');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(5);
    $customer_name = 'N/A';
    $customer_address = 'N/A';
    $invoice_no = 'N/A';

}else{


$pdf->SetX($leftMargin);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(85, 10, 'Invoice To:', 0, 0);
$pdf->Cell(85, 10, 'Invoice Details:', 0, 1);

$customer_name = $rowC['first_name'] .' '. $rowC['last_name'];
$customer_address =  $rowC['street_address'] .', '. $rowC['brgy'] .', '. $rowC['city'];
$invoice_no = $rowC['order_id'];}

$pdf->SetFont('Arial', '', 10);
$pdf->SetX($leftMargin);
$pdf->Cell(85, 6, 'Customer Name: ' . $customer_name, 0, 0);
$pdf->Cell(85, 6, 'Invoice #: ' .$invoice_no, 0, 1);

$pdf->SetX($leftMargin);
$pdf->Cell(85, 6, 'Address: ' . $customer_address, 0, 0);
$pdf->Cell(85, 6, 'Date: ' . date('Y-m-d'), 0, 1);

//TRANSACTION ID
$pdf->SetX($leftMargin);
$pdf->Cell(85, 6, 'Transaction ID: ' . $transaction_id, 0, 1);

$pdf->Ln(10);

$tableWidth = 170;
$leftMargin = ($pageWidth - $tableWidth) / 2;

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetX($leftMargin);
$pdf->Cell(10, 8, '#', 1, 0, 'C');
$pdf->Cell(80, 8, 'Product', 1, 0, 'C');
$pdf->Cell(20, 8, 'Quantity', 1, 0, 'C');
$pdf->Cell(30, 8, 'Unit Price', 1, 0, 'C');
$pdf->Cell(30, 8, 'Amount', 1, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$total = 0;
if ($orderTable->num_rows > 0) {
    $index = 1;
    while ($row = $orderTable->fetch_assoc()) {
        $line_total = $row['product_quantity'] * $row['product_price'];
        $total += $line_total;

        $pdf->SetX($leftMargin);
        $pdf->Cell(10, 8, $index, 1, 0, 'C');
        $pdf->Cell(80, 8, $row['product_name'], 1, 0);
        $pdf->Cell(20, 8, $row['product_quantity'], 1, 0, 'C');
        $pdf->Cell(30, 8, number_format($row['product_price'], 2), 1, 0, 'C');
        $pdf->Cell(30, 8, number_format($line_total, 2), 1, 1, 'C');
        $index++;
    }
}

$pdf->SetX($leftMargin);
$pdf->Cell(110, 8, '', 0, 0);
$pdf->Cell(30, 8, 'Total Amount', 1, 0, 'C');
$pdf->Cell(30, 8, number_format($total, 2), 1, 1, 'C');

$pdf->Output('D', 'invoice.pdf');
?>
