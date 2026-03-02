<?php
session_start();
require_once "../config/db.php";

$generatedCount = 0;

// Get POST data from batch_students.php
$student_ids = $_POST['student_ids'] ?? [];
$batch_id = intval($_POST['batch_id'] ?? 0);
$template_id = $_POST['template_id'] ?? null;

// Validate students
if (empty($student_ids)) {
    die("No students selected. <a href='batch_students.php?batch_id=$batch_id'>Go back</a>");
}
include __DIR__ . "/../includes/sidebar.php";
    

// STEP 1: If no template selected, show buttons
if (!$template_id) {
    echo "<!DOCTYPE html>
    <html>
    <head>
    <title>Generate Attestation</title>
    </head>
    
    <body>
    <h2>Generate Attestation</h2>
    <form method='post' action='templates.php'>
        <!-- Pass students and batch to template page -->
        ".implode('', array_map(fn($sid)=>"<input type='hidden' name='student_ids[]' value='".intval($sid)."'>", $student_ids))."
        <input type='hidden' name='batch_id' value='$batch_id'>
        <button type='submit'>Choose Template</button>
    </form>

    <form method='post'>
        ".implode('', array_map(fn($sid)=>"<input type='hidden' name='student_ids[]' value='".intval($sid)."'>", $student_ids))."
        <input type='hidden' name='batch_id' value='$batch_id'>
        <input type='hidden' name='template_id' value=''> <!-- Can be blank or last used -->
        <button type='submit'>Generate Attestation</button>
    </form>
    </body>
    </html>";
    exit;
}

// STEP 2: Template selected → generate attestation
$template = $conn->query("SELECT * FROM templates WHERE id=".intval($template_id))->fetch_assoc();

echo "<!DOCTYPE html>
<html>
<head>
    
    <title>Generated Attestations</title>
    <style>
        body { font-family: Arial; padding:20px; background:#f4f4f4; }
        .attestation { border:2px dashed #2980b9; padding:15px; margin-bottom:20px; background:#fff; }
        .select-att { margin-top:10px; }
    </style>
</head>
<body>
<h2>Generated Attestations</h2>
<a href='templates.php?".http_build_query(['student_ids'=>$student_ids,'batch_id'=>$batch_id])."'>← Back to Templates</a><br><br>";

foreach ($student_ids as $sid) {
    $sid = intval($sid);
    $student = $conn->query("SELECT s.*, b.name AS batch_name 
                             FROM students s 
                             LEFT JOIN batches b ON s.batch_id = b.id 
                             WHERE s.id=$sid")->fetch_assoc();

    if ($student) {
        $placeholders = [
            "{{student_name}}" => $student['fullname'],
            "{{batch}}"        => $student['batch_name'] ?? '',
            "{{start_date}}"   => $student['startdate'],
            "{{end_date}}"     => $student['enddate'],
            "{{issue_date}}"   => date("d M Y")
        ];

        $content = str_replace(array_keys($placeholders), array_values($placeholders), $template['content']);

        // Insert into DB if not already inserted
        $stmt = $conn->prepare("INSERT INTO issued_attestations (student_id, template_id, content, issue_date) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $sid, $template_id, $content);
        $stmt->execute();
        $generatedCount++;

        // Display attestation
        echo "<div class='attestation'>
                <h3>Attestation for ".htmlspecialchars($student['fullname'])."</h3>
                $content
                <div class='select-att'>
                    <form method='get' action='print_attest.php' target='_blank'>
                        <input type='hidden' name='attest_id' value='".$stmt->insert_id."'>
                        <button type='submit'>Print Attestation</button>
                    </form>
                </div>
              </div>";
    }
}

echo "<p><strong>Total Generated: $generatedCount</strong></p>";
echo "<br><a href='batch_students.php?batch_id=$batch_id'>Back to Batch</a>";
echo "</body></html>";
?>
<?php
include __DIR__ . "/../includes/footer.php";
?>



