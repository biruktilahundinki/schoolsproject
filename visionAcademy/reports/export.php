<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has appropriate role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER, ROLE_TEACHER]);

// Include PDF library
require_once '../vendor/tecnickcom/tcpdf/tcpdf.php';

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get export parameters
$exportType = $_GET['type'] ?? '';
$classId = $_GET['class_id'] ?? '';
$subjectId = $_GET['subject_id'] ?? '';
$term = $_GET['term'] ?? '';
$academicYear = $_GET['academic_year'] ?? date('Y');

// Validate required parameters
if (empty($exportType) || empty($classId) || empty($subjectId) || empty($term)) {
    die("Error: Missing required parameters for export.");
}

// Validate user has access to this data
if (!hasPermission([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER])) {
    // For teachers, verify they teach this subject
    if (hasPermission([ROLE_TEACHER])) {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) 
                FROM class_subjects 
                WHERE class_id = ? AND subject_id = ? AND teacher_id = ?
            ");
            $stmt->execute([$classId, $subjectId, $_SESSION['teacher_id']]);
            $isAssigned = $stmt->fetchColumn();
            
            if (!$isAssigned) {
                die("Error: You are not authorized to export data for this subject.");
            }
        } catch (PDOException $e) {
            die("Error verifying teacher assignment: " . $e->getMessage());
        }
    } else {
        die("Error: You are not authorized to export this data.");
    }
}

// Fetch data for export
try {
    $stmt = $pdo->prepare("
        SELECT 
            s.id as student_id,
            s.student_id as student_code,
            u.first_name,
            u.last_name,
            g.continuous_assessment,
            g.final_exam,
            g.total_score,
            g.grade,
            g.comments,
            g.recorded_at,
            t.teacher_id,
            t_user.first_name as teacher_first_name,
            t_user.last_name as teacher_last_name,
            sub.subject_name,
            sub.subject_code,
            c.class_name,
            c.class_numeric,
            sec.section_name
        FROM students s
        JOIN users u ON s.user_id = u.id
        LEFT JOIN grades g ON s.id = g.student_id AND g.subject_id = ? AND g.term = ? AND g.class_id = ?
        LEFT JOIN subjects sub ON g.subject_id = sub.id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        LEFT JOIN teachers t ON g.recorded_by = t.id
        LEFT JOIN users t_user ON t.user_id = t_user.id
        WHERE s.class_id = ?
        ORDER BY sec.section_name, u.first_name, u.last_name
    ");
    $stmt->execute([$subjectId, $term, $classId, $classId]);
    $gradesData = $stmt->fetchAll();
    
    // Get class and subject details
    $stmt = $pdo->prepare("
        SELECT c.class_name, c.class_numeric, s.subject_name, s.subject_code
        FROM classes c, subjects s
        WHERE c.id = ? AND s.id = ?
    ");
    $stmt->execute([$classId, $subjectId]);
    $details = $stmt->fetch();
    
    $className = $details['class_name'] ?? 'Unknown Class';
    $classNumeric = $details['class_numeric'] ?? '';
    $subjectName = $details['subject_name'] ?? 'Unknown Subject';
    $subjectCode = $details['subject_code'] ?? 'N/A';
    
} catch (PDOException $e) {
    die("Error fetching data for export: " . $e->getMessage());
}

// Handle different export types
switch ($exportType) {
    case 'grades':
        exportToExcel($gradesData, $className, $classNumeric, $subjectName, $subjectCode, $term, $academicYear);
        break;
        
    case 'grades_pdf':
        exportToPDF($gradesData, $className, $classNumeric, $subjectName, $subjectCode, $term, $academicYear);
        break;
        
    default:
        die("Error: Unknown export type.");
}

// Function to export to Excel (CSV format)
function exportToExcel($data, $className, $classNumeric, $subjectName, $subjectCode, $term, $academicYear) {
    $filename = "Grades_Report_{$subjectCode}_Grade{$classNumeric}_{$term}_{$academicYear}.csv";
    
    // Set headers for CSV download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8 compatibility with Excel
    fputs($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
    
    // Write header row
    fputcsv($output, [
        'Section',
        'Student ID',
        'First Name',
        'Last Name',
        'CA Score (60%)',
        'Exam Score (40%)',
        'Total Score',
        'Grade',
        'Comments',
        'Graded By',
        'Graded On'
    ]);
    
    // Organize data by section
    $sections = [];
    foreach ($data as $row) {
        $section = $row['section_name'] ?? 'No Section';
        if (!isset($sections[$section])) {
            $sections[$section] = [];
        }
        $sections[$section][] = $row;
    }
    
    // Sort sections alphabetically
    ksort($sections);
    
    // Write data rows organized by section
    foreach ($sections as $sectionName => $sectionData) {
        // Add section header
        fputcsv($output, ["SECTION: $sectionName"]);
        
        // Write student data for this section
        foreach ($sectionData as $row) {
            $gradedBy = 'Not Graded';
            if (!empty($row['teacher_first_name'])) {
                $gradedBy = $row['teacher_first_name'] . ' ' . $row['teacher_last_name'];
            }
            
            fputcsv($output, [
                $sectionName,
                $row['student_code'] ?? 'N/A',
                $row['first_name'] ?? 'N/A',
                $row['last_name'] ?? 'N/A',
                $row['continuous_assessment'] ?? '',
                $row['final_exam'] ?? '',
                $row['total_score'] ?? '',
                $row['grade'] ?? '',
                $row['comments'] ?? '',
                $gradedBy,
                !empty($row['recorded_at']) ? date('Y-m-d H:i', strtotime($row['recorded_at'])) : ''
            ]);
        }
        
        // Add empty row between sections
        fputcsv($output, []);
    }
    
    fclose($output);
    exit;
}

// Function to export to PDF using TCPDF
function exportToPDF($data, $className, $classNumeric, $subjectName, $subjectCode, $term, $academicYear) {
    // Create new PDF document
    $pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Ambicho High School SIMS');
    $pdf->SetAuthor('Ambicho High School');
    $pdf->SetTitle("Grades Report - {$subjectName} - {$term} {$academicYear}");
    $pdf->SetSubject("Grades Report for {$className}");
    
    // Set default header data
    $pdf->SetHeaderData('', 0, "Ambicho High School", "Grades Report - {$subjectName}");
    
    // Set header and footer fonts
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
    
    // Set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
    
    // Set margins
    $pdf->SetMargins(15, 25, 15);
    $pdf->SetHeaderMargin(10);
    $pdf->SetFooterMargin(10);
    
    // Set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
    
    // Set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
    
    // Set some language-dependent strings
    $pdf->setLanguageArray([
        'a_meta_charset' => 'UTF-8',
        'a_meta_dir' => 'ltr',
        'a_meta_language' => 'en',
    ]);
    
    // Add a page
    $pdf->AddPage();
    
    // Set font
    $pdf->SetFont('helvetica', '', 10);
    
    // Report title and details
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, "GRADES REPORT", 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(0, 7, "{$subjectName} ({$subjectCode})", 0, 1, 'C');
    $pdf->Cell(0, 7, "Grade {$classNumeric} - {$className}", 0, 1, 'C');
    $pdf->Cell(0, 7, ucfirst(str_replace('term', 'Term ', $term)) . " {$academicYear}", 0, 1, 'C');
    
    $pdf->Ln(5);
    
    // Organize data by section
    $sections = [];
    foreach ($data as $row) {
        $section = $row['section_name'] ?? 'No Section';
        if (!isset($sections[$section])) {
            $sections[$section] = [];
        }
        $sections[$section][] = $row;
    }
    
    // Sort sections alphabetically
    ksort($sections);
    
    // Create table for each section
    foreach ($sections as $sectionName => $sectionData) {
        // Section header
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, "Section: {$sectionName}", 0, 1, 'L');
        $pdf->SetFont('helvetica', '', 10);
        
        // Table header
        $header = ['Student ID', 'Name', 'CA Score', 'Exam Score', 'Total', 'Grade', 'Comments'];
        $widths = [25, 40, 20, 20, 20, 15, 70];
        
        // Set fill color for header
        $pdf->SetFillColor(240, 240, 240);
        $pdf->SetTextColor(0);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.1);
        $pdf->SetFont('', 'B');
        
        // Header
        for ($i = 0; $i < count($header); $i++) {
            $pdf->Cell($widths[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Reset font
        $pdf->SetFont('', '');
        $pdf->SetFillColor(255, 255, 255);
        $fill = false;
        
        // Data
        foreach ($sectionData as $row) {
            // Check if we need a new page
            if ($pdf->GetY() > 180) {
                $pdf->AddPage();
                // Reprint header if new page
                $pdf->SetFillColor(240, 240, 240);
                $pdf->SetTextColor(0);
                $pdf->SetFont('', 'B');
                for ($i = 0; $i < count($header); $i++) {
                    $pdf->Cell($widths[$i], 7, $header[$i], 1, 0, 'C', 1);
                }
                $pdf->Ln();
                $pdf->SetFont('', '');
                $pdf->SetFillColor(255, 255, 255);
            }
            
            $pdf->Cell($widths[0], 6, $row['student_code'] ?? 'N/A', 'LR', 0, 'L', $fill);
            $pdf->Cell($widths[1], 6, ($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''), 'LR', 0, 'L', $fill);
            $pdf->Cell($widths[2], 6, $row['continuous_assessment'] ?? '', 'LR', 0, 'C', $fill);
            $pdf->Cell($widths[3], 6, $row['final_exam'] ?? '', 'LR', 0, 'C', $fill);
            $pdf->Cell($widths[4], 6, $row['total_score'] ?? '', 'LR', 0, 'C', $fill);
            
            // Set color based on grade
            $grade = $row['grade'] ?? '';
            switch ($grade) {
                case 'A': case 'A+':
                    $pdf->SetTextColor(0, 128, 0); // Green
                    break;
                case 'B': case 'B+':
                    $pdf->SetTextColor(0, 0, 255); // Blue
                    break;
                case 'C': case 'C+':
                    $pdf->SetTextColor(0, 0, 0); // Black
                    break;
                case 'D':
                    $pdf->SetTextColor(255, 165, 0); // Orange
                    break;
                case 'F':
                    $pdf->SetTextColor(255, 0, 0); // Red
                    break;
                default:
                    $pdf->SetTextColor(128, 128, 128); // Gray
            }
            
            $pdf->Cell($widths[5], 6, $grade, 'LR', 0, 'C', $fill);
            $pdf->SetTextColor(0); // Reset to black
            
            // Handle long comments with text wrapping
            $comments = $row['comments'] ?? '';
            $pdf->MultiCell($widths[6], 6, $comments, 'LR', 'L', $fill, 0);
            $pdf->Ln();
            
            $fill = !$fill;
        }
        
        // Closing line
        $pdf->Cell(array_sum($widths), 0, '', 'T');
        $pdf->Ln(10);
    }
    
    // Add summary information
    $pdf->SetFont('helvetica', '', 10);
    $pdf->Cell(0, 8, "Report generated on: " . date('Y-m-d H:i'), 0, 1, 'L');
    $pdf->Cell(0, 8, "Generated by: " . $_SESSION['first_name'] . ' ' . $_SESSION['last_name'], 0, 1, 'L');
    
    // Close and output PDF document
    $filename = "Grades_Report_{$subjectCode}_Grade{$classNumeric}_{$term}_{$academicYear}.pdf";
    $pdf->Output($filename, 'D');
    exit;
}
?>