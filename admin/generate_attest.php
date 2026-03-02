<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// --- STEP 1: Listen for student selection ---
if (isset($_POST['generate'])) {
    $selected_students = $_POST['student_ids'] ?? [];

    if (empty($selected_students)) {
        die("Please select at least one student");
    }

    $_SESSION['selected_students'] = $selected_students;
    header("Location: templates.php");
    exit();
}
if (isset($_GET['template_id'])) {
    $template_id = intval($_GET['template_id']);
    $student_ids = $_SESSION['selected_students'] ?? [];

    if (empty($student_ids)) {
        die("No students selected. Please go back and select students first.");
    }

    $stmt = $conn->prepare("SELECT * FROM templates WHERE id = ?");
    $stmt->bind_param("i", $template_id);
    $stmt->execute();
    $template = $stmt->get_result()->fetch_assoc();

    if (!$template) {
        die("Template not found");
    }

    // Now generate attestation here
}

    // Generate for each student
    foreach ($student_ids as $sid) {
        $s = $conn->prepare("SELECT fullname, startdate, enddate FROM students WHERE id=?");
        $s->bind_param("i", $sid);
        $s->execute();
        $student = $s->get_result()->fetch_assoc();

        if (!$student) continue;

        // Date calculation
        $start = new DateTime($student['startdate']);
        $end   = new DateTime($student['enddate']);
        $diff  = $start->diff($end);
        $months = ($diff->y * 12) + $diff->m + ($diff->d > 0 ? 1 : 0);
        if ($months <= 0) $months = 1;
        $period = $months . " Month(s)";

        // Replace placeholders
        $issue_date = date("Y-m-d"); // Format for DB
        $replace = [
            '{{student_name}}' => strtoupper($student['fullname']),
            '{{period}}'       => $period,
            '{{issue_date}}'   => date("d M Y", strtotime($issue_date))
        ];

        $finalHTML = str_replace(array_keys($replace), array_values($replace), $template['content']);

        //Added is_printed column
        // We use '0' for is_printed because it's newly generated, not yet sent to a printer.
        $is_printed = 0; 
        $ins = $conn->prepare("INSERT INTO issued_attestations (student_id, template_id, content, issue_date, printed) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param("iissi", $sid, $template_id, $finalHTML, $issue_date, $is_printed);
        $ins->execute();
    }

    // Cleanup and redirect
    unset($_SESSION['selected_students']);
    header("Location: attest_view.php?success=1");
    exit();
?>