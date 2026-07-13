<?php
require __DIR__ . '/../config.php';

$orderNumber = $_GET['order'] ?? '';
$paper = $_GET['paper'] ?? 'A4';

if (empty($orderNumber)) {
    http_response_code(400);
    echo 'Order number required';
    exit;
}

$stmt = db()->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    echo 'Order not found';
    exit;
}

$orderFolder = __DIR__ . '/../uploads/orders/' . $orderNumber . '/';
$mockupFront = $orderFolder . 'mockup_front.png';
$mockupBack = $orderFolder . 'mockup_back.png';
$hasFront = file_exists($mockupFront);
$hasBack = file_exists($mockupBack);
$hasMockup = $hasFront || $hasBack;
$designPath = !empty($order['design_file']) ? __DIR__ . '/../' . $order['design_file'] : '';

if (!$hasMockup && (empty($designPath) || !file_exists($designPath))) {
    http_response_code(404);
    echo 'Design not found';
    exit;
}

define('FPDF_FONTPATH', __DIR__ . '/../font/');
require __DIR__ . '/../vendor/tfpdf.php';

class GangSheetPDF extends tFPDF {
    function Header() {}
    function Footer() {}
}

function fitImage($pdf, $imgPath, $boxX, $boxY, $boxW, $boxH) {
    $size = getimagesize($imgPath);
    if (!$size) { $pdf->Image($imgPath, $boxX, $boxY, $boxW, $boxH); return; }
    $imgW = $size[0];
    $imgH = $size[1];
    $ratio = $imgW / $imgH;
    if ($boxW / $boxH > $ratio) {
        $h = $boxH;
        $w = $h * $ratio;
    } else {
        $w = $boxW;
        $h = $w / $ratio;
    }
    $x = $boxX + ($boxW - $w) / 2;
    $y = $boxY + ($boxH - $h) / 2;
    $pdf->Image($imgPath, $x, $y, $w, $h);
}

$pdf = new GangSheetPDF('P', 'mm', $paper);
$pdf->AddFont('Arial', '', 'arial.ttf', true);
$pdf->AddFont('Arial', 'B', 'arialbd.ttf', true);
$pdf->SetCreator('VOKRA DTF Print');
$pdf->SetTitle("Заказ {$orderNumber}");
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();

$pageW = $pdf->GetPageWidth();
$pageH = $pdf->GetPageHeight();
$m = 10;
$uW = $pageW - $m * 2;
$accentR = 230; $accentG = 126; $accentB = 34;

// ===== HEADER =====
$pdf->SetFillColor(30, 30, 40);
$pdf->Rect($m, $m, $uW, 18, 'F');
$pdf->SetFillColor($accentR, $accentG, $accentB);
$pdf->Rect($m, $m + 18, $uW, 1, 'F');

$logoPath = __DIR__ . '/../assets/img/logo_for_pdf.png';
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, $m + 4, $m + 4, 38, 9);
}

$pdf->SetFont('Arial', 'B', 15);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY($m + 48, $m + 1);
$pdf->Cell($uW - 52, 8, "ЗАКАЗ #{$orderNumber}", 0, 0, 'R');

$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(180, 180, 190);
$pdf->SetXY($m + 48, $m + 9);
$pdf->Cell($uW - 52, 6, date('d.m.Y H:i'), 0, 0, 'R');

// ===== INFO ROW =====
$infoY = $m + 22;
$halfW = ($uW - 4) / 2;

// Customer
$pdf->SetFillColor(248, 248, 250);
$pdf->SetDrawColor(230, 230, 235);
$pdf->SetLineWidth(0.2);
$pdf->Rect($m, $infoY, $halfW, 24, 'DF');
$pdf->SetFillColor($accentR, $accentG, $accentB);
$pdf->Rect($m, $infoY, $halfW, 4.5, 'F');
$pdf->SetFont('Arial', 'B', 6.5);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY($m + 3, $infoY + 0.3);
$pdf->Cell($halfW - 6, 4, iconv('UTF-8', 'UTF-8', 'КЛИЕНТ'), 0, 0);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(30, 30, 40);
$pdf->SetXY($m + 4, $infoY + 6);
$pdf->Cell($halfW - 8, 5, $order['customer_name'], 0, 1);

$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);
$pdf->SetXY($m + 4, $infoY + 12);
$pdf->Cell($halfW - 8, 4, "Тел: {$order['customer_phone']}", 0, 1);
if ($order['customer_telegram']) {
    $pdf->SetXY($m + 4, $infoY + 16);
    $pdf->Cell($halfW - 8, 4, "Telegram: @{$order['customer_telegram']}", 0, 1);
}

// Params
$rightX = $m + $halfW + 4;
$pdf->SetFillColor(248, 248, 250);
$pdf->Rect($rightX, $infoY, $halfW, 24, 'DF');
$pdf->SetFillColor($accentR, $accentG, $accentB);
$pdf->Rect($rightX, $infoY, $halfW, 4.5, 'F');
$pdf->SetFont('Arial', 'B', 6.5);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY($rightX + 3, $infoY + 0.3);
$pdf->Cell($halfW - 6, 4, iconv('UTF-8', 'UTF-8', 'ПАРАМЕТРЫ'), 0, 0);

$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);

$r1y = $infoY + 6;
$pdf->SetXY($rightX + 4, $r1y);
$pdf->Cell(18, 4, iconv('UTF-8', 'UTF-8', 'Изделие:'), 0, 0);
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor(30, 30, 40);
$pdf->Cell($halfW / 2 - 22, 4, $order['product_name'], 0, 0);
$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);
$pdf->Cell(18, 4, iconv('UTF-8', 'UTF-8', 'Цвет:'), 0, 0);
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor(30, 30, 40);
$pdf->Cell($halfW / 2 - 22, 4, $order['garment_color'], 0, 1);

$r2y = $r1y + 5;
$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);
$pdf->SetXY($rightX + 4, $r2y);
$pdf->Cell(18, 4, iconv('UTF-8', 'UTF-8', 'Размер:'), 0, 0);
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor($accentR, $accentG, $accentB);
$pdf->Cell($halfW / 2 - 22, 4, $order['garment_size'], 0, 0);
$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);
$pdf->Cell(18, 4, iconv('UTF-8', 'UTF-8', 'Принт:'), 0, 0);
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor($accentR, $accentG, $accentB);
$pdf->Cell($halfW / 2 - 22, 4, $order['print_size'], 0, 1);

$r3y = $r2y + 5;
$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);
$pdf->SetXY($rightX + 4, $r3y);
$pdf->Cell(18, 4, iconv('UTF-8', 'UTF-8', 'Кол-во:'), 0, 0);
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor($accentR, $accentG, $accentB);
$pdf->Cell($halfW / 2 - 22, 4, "{$order['quantity']} шт.", 0, 0);
$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(100, 100, 110);
$pdf->Cell(18, 4, iconv('UTF-8', 'UTF-8', 'Место:'), 0, 0);
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor(30, 30, 40);
$pdf->Cell($halfW / 2 - 22, 4, $order['print_location'], 0, 1);

// ===== MOCKUP =====
$mockupY = $infoY + 30;
$footerH = 10;
$footerGap = 6;
$mockupH = $pageH - $mockupY - $m - $footerH - $footerGap;

// Section label
$pdf->SetFillColor(240, 240, 243);
$pdf->Rect($m, $mockupY, $uW, 6, 'F');
$pdf->SetFont('Arial', 'B', 7);
$pdf->SetTextColor(30, 30, 40);
$pdf->SetXY($m + 3, $mockupY + 1);
$pdf->Cell(40, 4, iconv('UTF-8', 'UTF-8', 'МАКЕТ ИЗДЕЛИЯ'), 0, 0);
$pdf->SetFont('Arial', '', 6.5);
$pdf->SetTextColor(140, 140, 150);
$pdf->SetXY($m + 46, $mockupY + 1);
$pdf->Cell($uW - 52, 4, $order['product_name'] . '  —  ' . $order['garment_color'] . '  —  ' . $order['garment_size'], 0, 1);

$contentY = $mockupY + 7;
$contentH = $mockupH - 7;
$gap = 6;
$pad = 3;

if ($hasFront && $hasBack) {
    $half = ($uW - $gap) / 2;

    // Front cell
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetDrawColor(225, 225, 230);
    $pdf->SetLineWidth(0.2);
    $pdf->Rect($m, $contentY, $half, $contentH, 'DF');
    $pdf->SetFillColor(52, 152, 219);
    $pdf->Rect($m, $contentY, $half, 6, 'F');
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetXY($m + 3, $contentY + 0.8);
    $pdf->Cell($half - 6, 4, iconv('UTF-8', 'UTF-8', 'ПЕРЕД (ЛИЦЕВАЯ)'), 0, 0);
    fitImage($pdf, $mockupFront, $m + $pad, $contentY + 7, $half - $pad * 2, $contentH - 9);

    // Back cell
    $backX = $m + $half + $gap;
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetDrawColor(225, 225, 230);
    $pdf->Rect($backX, $contentY, $half, $contentH, 'DF');
    $pdf->SetFillColor(231, 76, 60);
    $pdf->Rect($backX, $contentY, $half, 6, 'F');
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetXY($backX + 3, $contentY + 0.8);
    $pdf->Cell($half - 6, 4, iconv('UTF-8', 'UTF-8', 'СПИНА (ОБРАТНАЯ)'), 0, 0);
    fitImage($pdf, $mockupBack, $backX + $pad, $contentY + 7, $half - $pad * 2, $contentH - 9);

} elseif ($hasFront) {
    $singleW = $uW * 0.55;
    $singleX = $m + ($uW - $singleW) / 2;
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetDrawColor(225, 225, 230);
    $pdf->Rect($singleX, $contentY, $singleW, $contentH, 'DF');
    $pdf->SetFillColor(52, 152, 219);
    $pdf->Rect($singleX, $contentY, $singleW, 6, 'F');
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetXY($singleX + 3, $contentY + 0.8);
    $pdf->Cell($singleW - 6, 4, iconv('UTF-8', 'UTF-8', 'ПЕРЕД (ЛИЦЕВАЯ)'), 0, 0);
    fitImage($pdf, $mockupFront, $singleX + $pad, $contentY + 7, $singleW - $pad * 2, $contentH - 9);

} else {
    $singleW = $uW * 0.55;
    $singleX = $m + ($uW - $singleW) / 2;
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetDrawColor(225, 225, 230);
    $pdf->Rect($singleX, $contentY, $singleW, $contentH, 'DF');
    $pdf->SetFillColor(231, 76, 60);
    $pdf->Rect($singleX, $contentY, $singleW, 6, 'F');
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetXY($singleX + 3, $contentY + 0.8);
    $pdf->Cell($singleW - 6, 4, iconv('UTF-8', 'UTF-8', 'СПИНА (ОБРАТНАЯ)'), 0, 0);
    fitImage($pdf, $mockupBack, $singleX + $pad, $contentY + 7, $singleW - $pad * 2, $contentH - 9);
}

// Comment
if ($order['comment']) {
    $commentY = $pageH - $m - $footerH - $footerGap - 9;
    $pdf->SetFillColor(255, 248, 230);
    $pdf->SetDrawColor($accentR, $accentG, $accentB);
    $pdf->SetLineWidth(0.2);
    $pdf->Rect($m, $commentY, $uW, 8, 'DF');
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor($accentR, $accentG, $accentB);
    $pdf->SetXY($m + 3, $commentY + 1);
    $pdf->Cell(22, 5, iconv('UTF-8', 'UTF-8', 'КОММЕНТАРИЙ:'), 0, 0);
    $pdf->SetFont('Arial', '', 6.5);
    $pdf->SetTextColor(100, 80, 40);
    $pdf->Cell($uW - 28, 5, mb_substr($order['comment'], 0, 120), 0, 1);
}

// ===== FOOTER =====
$footerY = $pageH - $m - $footerH;
$pdf->SetFillColor(30, 30, 40);
$pdf->Rect($m, $footerY, $uW, $footerH, 'F');
$pdf->SetFillColor($accentR, $accentG, $accentB);
$pdf->Rect($m, $footerY, $uW, 0.8, 'F');

$pdf->SetFont('Arial', 'B', 6);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY($m + 4, $footerY + 2);
$pdf->Cell($uW / 2, 4, "VOKRA DTF Print Studio", 0, 0, 'L');

$pdf->SetFont('Arial', '', 5.5);
$pdf->SetTextColor(180, 180, 190);
$footerR = date('d.m.Y H:i') . "  |  {$orderNumber}  |  {$order['product_name']}  |  {$order['garment_color']}  |  {$order['garment_size']}";
$pdf->SetXY($m + $uW / 2, $footerY + 2);
$pdf->Cell($uW / 2 - 4, 4, $footerR, 0, 0, 'R');

// ===== SAVE & OUTPUT =====
$pdfFolder = UPLOAD_DIR . 'orders/' . $orderNumber . '/';
if (!is_dir($pdfFolder)) {
    mkdir($pdfFolder, 0755, true);
}
$pdfPath = $pdfFolder . "gang_sheet_{$paper}.pdf";
$pdf->Output($pdfPath, 'F');

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="order_{$orderNumber}.pdf"');
header('Content-Length: ' . filesize($pdfPath));
readfile($pdfPath);
exit;
