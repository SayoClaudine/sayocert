<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../libs/fpdi/src/autoload.php';

use setasign\Fpdi\Fpdi;

//If coming from student selection page
//Save selected students in session and redirect to template page
 
if (isset($_POST['generate'])) {
    $_SESSION['selected_students'] = $_POST['student_ids'] ?? [];

    if (empty($_SESSION['selected_students'])) {
        die("No students selected.");
    }

    header("Location: templates.php");
    exit();
}

/**
 * STEP 2: After selecting template (coming from templates.php)
 */
$template_id = $_POST['template_id'] ?? 1;

// Choose PDF template file and coordinates
if ($template_id == 1) {
    $pdf_template_file = __DIR__ . "/../templates/TEMP1.pdf";
    $name_x = 150; $name_y = 79;
    $period_x = 100; $period_y = 96;
    $date_x = 60; $date_y = 130;

    $font_family = 'Times';
    $font_style  = 'B';
    $font_size   = 20;
    $text_color  = [255, 215, 0]; // Gold

} elseif ($template_id == 2) {
    $pdf_template_file = __DIR__ . "/../templates/TEMP2.pdf";
    $name_x = 130; $name_y = 93;
    $period_x = 78; $period_y = 110;
    $date_x = 35; $date_y = 150;

    $font_family = 'Arial';
    $font_style  = 'B';
    $font_size   = 18;
    $text_color  = [0, 102, 204]; // Blue

} else {
    die("Invalid template selected.");
}

// Check file exists
if (!file_exists($pdf_template_file)) {
    die("Template PDF not found.");
}

// Get selected students from session
$selected_students = $_SESSION['selected_students'] ?? [];

if (empty($selected_students)) {
    die("No students selected.");
}

// Create PDF
$pdf = new Fpdi();
$pdf->setSourceFile($pdf_template_file);
$template = $pdf->importPage(1);
$template_size = $pdf->getTemplateSize($template);

// Set font and color
$pdf->SetFont($font_family, $font_style, $font_size);
$pdf->SetTextColor($text_color[0], $text_color[1], $text_color[2]);

// Loop through students
foreach ($selected_students as $sid) {
    $stmt = $conn->prepare("SELECT fullname, startdate, enddate FROM students WHERE id=?");
    $stmt->bind_param("i", $sid);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();

    if (!$student) continue;

    // Calculate internship period
    $start = new DateTime($student['startdate']);
    $end   = new DateTime($student['enddate']);
    $diff  = $start->diff($end);

    $months = ($diff->y * 12) + $diff->m + ($diff->d > 0 ? 1 : 0);
    if ($months <= 0) $months = 1;

    $period = $months . " Month" . ($months > 1 ? "s" : "");

    // Add page
    $pdf->AddPage('L', [$template_size['width'], $template_size['height']]);
    $pdf->useTemplate($template, 0, 0, $template_size['width'], $template_size['height']);

    // Write data
    $pdf->SetXY($name_x, $name_y);
    $pdf->Write(10, strtoupper($student['fullname']));

    $pdf->SetXY($period_x, $period_y);
    $pdf->Write(10, $period);

    $pdf->SetXY($date_x, $date_y);
    $pdf->Write(10, date("F d, Y"));

    $insertStmt = $conn->prepare("INSERT INTO issued_attestations (template_id, student_id, printed, date_issued) VALUES (?, ?, 'no', NOW())
    ");
    $insertStmt->bind_param("ii", $template_id, $sid);
    $insertStmt->execute();
}


unset($_SESSION['selected_students']);


$pdf->Output("I", "certificates.pdf");
exit();
?>