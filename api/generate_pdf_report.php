<?php
require('../fpdf.php');
require_once('../config.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->Cell(0,10,'Transaction Report',0,1,'C');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }

    function FancyTable($header, $data)
    {
        $this->SetFillColor(230, 230, 230);
        $this->SetTextColor(0);
        $this->SetDrawColor(128, 128, 128);
        $this->SetLineWidth(.3);
        $this->SetFont('','B');
        $w = array(15, 60, 35, 35, 35);
        for($i=0;$i<count($header);$i++)
            $this->Cell($w[$i],7,$header[$i],1,0,'C',true);
        $this->Ln();
        $this->SetFillColor(245, 245, 245);
        $this->SetTextColor(0);
        $this->SetFont('');
        $fill = false;
        $totalSum = 0;
        foreach($data as $row)
        {
            $this->Cell($w[0],6,$row['id'],'LR',0,'L',$fill);
            $this->Cell($w[1],6,$row['items'],'LR',0,'L',$fill);
            $this->Cell($w[2],6,'PHP '.number_format($row['total_amount'], 2),'LR',0,'R',$fill);
            $this->Cell($w[3],6,$row['date_created'],'LR',0,'L',$fill);
            $this->Ln();
            $fill = !$fill;
            $totalSum += $row['total_amount'];
        }
        $this->Cell(array_sum($w),0,' ','T');
        $this->Ln();
        $this->SetFont('','B');
        $this->Cell($w[0] + $w[1], 8, 'Total', 0, 0, 'R');
        $this->Cell($w[2], 8, 'PHP '.number_format($totalSum, 2), 0, 0, 'R');
    }
}

$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;

$sql = "SELECT o.id, o.total_amount, o.date_created, GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, 'x)') SEPARATOR ', ') as items
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id";

$params = [];
$types = '';

if ($start_date && $end_date) {
    $sql .= " WHERE o.date_created BETWEEN ? AND ?";
    $types .= 'ss';
    $params[] = $start_date . ' 00:00:00';
    $params[] = $end_date . ' 23:59:59';
} elseif ($start_date) {
    $sql .= " WHERE o.date_created >= ?";
    $types .= 's';
    $params[] = $start_date . ' 00:00:00';
} elseif ($end_date) {
    $sql .= " WHERE o.date_created <= ?";
    $types .= 's';
    $params[] = $end_date . ' 23:59:59';
}

$sql .= " GROUP BY o.id ORDER BY o.date_created DESC";

$orders = [];
if ($stmt = mysqli_prepare($link, $sql)) {
    if ($start_date || $end_date) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($link);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->SetFont('helvetica','',10);
$pdf->AddPage();

$header = array('ID', 'Items', 'Total', 'Date');
$pdf->FancyTable($header, $orders);

$pdf->Output();
?>