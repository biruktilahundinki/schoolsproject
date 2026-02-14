<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

// Get export parameters
$exportType = $_GET['type'] ?? '';
$studentId = $_GET['student_id'] ?? '';
$academicYear = $_GET['academic_year'] ?? date('Y');
$classId = $_GET['class_id'] ?? '';
$term = $_GET['term'] ?? '';
$search = $_GET['search'] ?? '';

// Validate export type
$allowedTypes = ['transcript', 'transcript_pdf', 'report_cards', 'report_cards_pdf'];
if (!in_array($exportType, $allowedTypes)) {
    die("Invalid export type.");
}

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

try {
    if (strpos($exportType, 'transcript') !== false) {
        exportTranscript($exportType, $studentId, $academicYear, $pdo);
    } elseif (strpos($exportType, 'report_cards') !== false) {
        exportReportCards($exportType, $classId, $term, $academicYear, $search, $studentId, $pdo);
    }
} catch (Exception $e) {
    error_log("Export error: " . $e->getMessage());
    die("Error generating export: " . $e->getMessage());
}

function exportTranscript($exportType, $studentId, $academicYear, $pdo) {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT 
            s.id, s.student_id, s.date_of_birth, s.gender, s.address, s.phone,
            s.guardian_name, s.guardian_phone, s.guardian_relation,
            s.enrollment_date,
            u.first_name, u.last_name, u.profile_picture,
            c.class_name, c.class_numeric,
            sec.section_name
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN classes c ON s.class_id = c.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        WHERE s.id = ?
    ");
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();

    if (!$student) {
        die("Student not found.");
    }

    // Get all grades for the student
    $stmt = $pdo->prepare("
        SELECT 
            g.*, 
            s.subject_name, s.subject_code,
            c.class_name, c.class_numeric,
            t.teacher_id,
            u.first_name as teacher_first_name, 
            u.last_name as teacher_last_name
        FROM grades g
        JOIN subjects s ON g.subject_id = s.id
        JOIN classes c ON g.class_id = c.id
        LEFT JOIN teachers t ON g.recorded_by = t.id
        LEFT JOIN users u ON t.user_id = u.id
        WHERE g.student_id = ?
        ORDER BY c.class_numeric, g.term, s.subject_name
    ");
    $stmt->execute([$studentId]);
    $allGrades = $stmt->fetchAll();

    if (empty($allGrades)) {
        die("No grade records found for this student.");
    }

    // Organize grades by class and term
    $gradesByClassTerm = [];
    $classHistory = [];
    $termStats = [];
    $overallStats = [
        'total_credits' => 0,
        'total_grade_points' => 0,
        'total_subjects' => 0
    ];

    foreach ($allGrades as $grade) {
        $classId = $grade['class_id'];
        $term = $grade['term'];
        
        if (!isset($gradesByClassTerm[$classId])) {
            $gradesByClassTerm[$classId] = [];
            $classHistory[$classId] = [
                'class_name' => $grade['class_name'],
                'class_numeric' => $grade['class_numeric']
            ];
        }
        
        if (!isset($gradesByClassTerm[$classId][$term])) {
            $gradesByClassTerm[$classId][$term] = [];
        }
        
        $gradesByClassTerm[$classId][$term][] = $grade;
    }

    // Calculate GPA and statistics
    foreach ($gradesByClassTerm as $classId => $terms) {
        foreach ($terms as $term => $grades) {
            $termTotalPoints = 0;
            $termTotalCredits = 0;
            $termTotalSubjects = count($grades);
            
            foreach ($grades as $grade) {
                $gradeLetter = $grade['grade'] ?? 'F';
                $gradePoints = isset(GRADE_SCALE[$gradeLetter]) ? GRADE_SCALE[$gradeLetter]['points'] : 0;
                $credits = 1;
                
                $termTotalPoints += $gradePoints * $credits;
                $termTotalCredits += $credits;
            }
            
            $termGPA = $termTotalCredits > 0 ? round($termTotalPoints / $termTotalCredits, 2) : 0;
            
            $termStats[$classId][$term] = [
                'gpa' => $termGPA,
                'total_subjects' => $termTotalSubjects,
                'total_credits' => $termTotalCredits,
                'total_points' => $termTotalPoints
            ];
            
            $overallStats['total_credits'] += $termTotalCredits;
            $overallStats['total_grade_points'] += $termTotalPoints;
            $overallStats['total_subjects'] += $termTotalSubjects;
        }
    }

    $cumulativeGPA = $overallStats['total_credits'] > 0 ? 
        round($overallStats['total_grade_points'] / $overallStats['total_credits'], 2) : 0;

    // Get principal info
    $stmt = $pdo->prepare("
        SELECT u.first_name, u.last_name 
        FROM users u
        WHERE u.role = 'director' AND u.status = 'active'
        LIMIT 1
    ");
    $stmt->execute();
    $principal = $stmt->fetch();

    if ($exportType === 'transcript_pdf') {
        exportTranscriptPDF($student, $gradesByClassTerm, $classHistory, $termStats, $overallStats, $cumulativeGPA, $principal, $academicYear);
    } else {
        exportTranscriptExcel($student, $gradesByClassTerm, $classHistory, $termStats, $overallStats, $cumulativeGPA, $principal, $academicYear);
    }
}

function exportTranscriptExcel($student, $gradesByClassTerm, $classHistory, $termStats, $overallStats, $cumulativeGPA, $principal, $academicYear) {
    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="transcript_' . $student['student_id'] . '_' . date('Y-m-d') . '.xls"');
    header('Cache-Control: max-age=0');
    
    // Create Excel content
    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; }
            .header { text-align: center; margin-bottom: 20px; }
            .student-info { margin-bottom: 20px; }
            .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            .table th, .table td { border: 1px solid #000; padding: 8px; text-align: left; }
            .table th { background-color: #f2f2f2; font-weight: bold; }
            .summary { background-color: #f9f9f9; padding: 15px; margin-bottom: 20px; }
            .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>';
    
    // School Header
    $html .= '
    <div class="header">
        <h2>AMBICHO HIGH SCHOOL</h2>
        <h3>Hossana, Ethiopia</h3>
        <h4>OFFICIAL ACADEMIC TRANSCRIPT</h4>
        <p>Academic Year: ' . htmlspecialchars($academicYear) . '</p>
    </div>';
    
    // Student Information
    $html .= '
    <div class="student-info">
        <table class="table">
            <tr>
                <th colspan="4" style="background-color: #e9ecef;">STUDENT INFORMATION</th>
            </tr>
            <tr>
                <th>Student Name:</th>
                <td>' . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) . '</td>
                <th>Student ID:</th>
                <td>' . htmlspecialchars($student['student_id']) . '</td>
            </tr>
            <tr>
                <th>Date of Birth:</th>
                <td>' . (!empty($student['date_of_birth']) ? date('M j, Y', strtotime($student['date_of_birth'])) : 'N/A') . '</td>
                <th>Gender:</th>
                <td>' . (!empty($student['gender']) ? ucfirst($student['gender']) : 'N/A') . '</td>
            </tr>
            <tr>
                <th>Enrollment Date:</th>
                <td>' . (!empty($student['enrollment_date']) ? date('M j, Y', strtotime($student['enrollment_date'])) : 'N/A') . '</td>
                <th>Current Class:</th>
                <td>' . htmlspecialchars($student['class_name']) . '</td>
            </tr>
        </table>
    </div>';
    
    // Academic Summary
    $html .= '
    <div class="summary">
        <table class="table">
            <tr>
                <th colspan="4" style="background-color: #e9ecef;">ACADEMIC SUMMARY</th>
            </tr>
            <tr>
                <th>Total Subjects</th>
                <th>Total Credits</th>
                <th>Cumulative GPA</th>
                <th>Academic Standing</th>
            </tr>
            <tr>
                <td style="text-align: center;">' . $overallStats['total_subjects'] . '</td>
                <td style="text-align: center;">' . $overallStats['total_credits'] . '</td>
                <td style="text-align: center;">' . $cumulativeGPA . '</td>
                <td style="text-align: center;">' . getAcademicStanding($cumulativeGPA) . '</td>
            </tr>
        </table>
    </div>';
    
    // Academic Performance by Class and Term
    foreach ($gradesByClassTerm as $classId => $terms) {
        $className = $classHistory[$classId]['class_name'];
        
        foreach ($terms as $term => $grades) {
            $termDisplay = ucfirst(str_replace('term', 'Term ', $term));
            $termGPA = isset($termStats[$classId][$term]) ? $termStats[$classId][$term]['gpa'] : 0;
            
            $html .= '
            <div class="performance-section">
                <table class="table">
                    <tr>
                        <th colspan="8" style="background-color: #e9ecef;">
                            ' . htmlspecialchars($className) . ' - ' . $termDisplay . ' (GPA: ' . $termGPA . ')
                        </th>
                    </tr>
                    <tr>
                        <th>Subject</th>
                        <th>Subject Code</th>
                        <th>Continuous Assessment</th>
                        <th>Final Exam</th>
                        <th>Total Score</th>
                        <th>Grade</th>
                        <th>Grade Points</th>
                        <th>Teacher</th>
                    </tr>';
            
            foreach ($grades as $grade) {
                $gradePoints = getGradePoints($grade['grade'] ?? 'F');
                $teacherName = !empty($grade['teacher_first_name']) ? 
                    htmlspecialchars($grade['teacher_first_name'] . ' ' . $grade['teacher_last_name']) : 'N/A';
                
                $html .= '
                    <tr>
                        <td>' . htmlspecialchars($grade['subject_name']) . '</td>
                        <td>' . htmlspecialchars($grade['subject_code']) . '</td>
                        <td>' . (!empty($grade['continuous_assessment']) ? htmlspecialchars($grade['continuous_assessment']) : 'N/A') . '</td>
                        <td>' . (!empty($grade['final_exam']) ? htmlspecialchars($grade['final_exam']) : 'N/A') . '</td>
                        <td>' . (!empty($grade['total_score']) ? htmlspecialchars($grade['total_score']) : 'N/A') . '</td>
                        <td>' . (!empty($grade['grade']) ? htmlspecialchars($grade['grade']) : 'N/A') . '</td>
                        <td>' . $gradePoints . '</td>
                        <td>' . $teacherName . '</td>
                    </tr>';
            }
            
            $html .= '
                </table>
            </div>';
        }
    }
    
    // Grading Scale
    $html .= '
    <div class="grading-scale">
        <table class="table">
            <tr>
                <th colspan="4" style="background-color: #e9ecef;">GRADING SCALE</th>
            </tr>
            <tr>
                <th>Grade</th>
                <th>Score Range</th>
                <th>Grade Points</th>
                <th>Description</th>
            </tr>';
    
    foreach (GRADE_SCALE as $grade => $scale) {
        $descriptions = [
            'A+' => 'Excellent', 'A' => 'Very Good',
            'B+' => 'Good', 'B' => 'Satisfactory',
            'C+' => 'Fair', 'C' => 'Average',
            'D' => 'Below Average', 'F' => 'Fail'
        ];
        
        $html .= '
            <tr>
                <td>' . $grade . '</td>
                <td>' . $scale['min'] . ' - ' . $scale['max'] . '%</td>
                <td>' . $scale['points'] . '</td>
                <td>' . ($descriptions[$grade] ?? 'N/A') . '</td>
            </tr>';
    }
    
    $html .= '
        </table>
    </div>';
    
    // Footer
    $html .= '
    <div class="footer">
        <table class="table" style="border: none;">
            <tr>
                <td style="border: none; text-align: center; width: 33%;">
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto 10px;"></div>
                    <strong>Registrar</strong><br>
                    ' . htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) . '
                </td>
                <td style="border: none; text-align: center; width: 33%;">
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto 10px;"></div>
                    <strong>Date Issued</strong><br>
                    ' . date('F j, Y') . '
                </td>
                <td style="border: none; text-align: center; width: 33%;">
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto 10px;"></div>
                    <strong>School Principal</strong><br>
                    ' . (!empty($principal) ? htmlspecialchars($principal['first_name'] . ' ' . $principal['last_name']) : 'N/A') . '
                </td>
            </tr>
        </table>
        <p style="margin-top: 20px;">
            This is an official transcript issued by Ambicho High School.<br>
            Generated on: ' . date('F j, Y, g:i a') . ' | Ambicho High School Student Information Management System
        </p>
    </div>';
    
    $html .= '</body></html>';
    
    echo $html;
    exit;
}

function exportTranscriptPDF($student, $gradesByClassTerm, $classHistory, $termStats, $overallStats, $cumulativeGPA, $principal, $academicYear) {
    // For PDF export, we'll use a simple HTML to PDF approach
    // In a production environment, you might want to use a library like TCPDF or Dompdf
    
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="transcript_' . $student['student_id'] . '_' . date('Y-m-d') . '.pdf"');
    
    // Simple HTML content that can be printed as PDF
    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
            .student-info { margin-bottom: 30px; }
            .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
            .table th, .table td { border: 1px solid #000; padding: 8px; text-align: left; }
            .table th { background-color: #f2f2f2; font-weight: bold; }
            .summary { background-color: #f9f9f9; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; }
            .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #666; }
            .page-break { page-break-after: always; }
            @media print {
                body { margin: 0; }
                .no-print { display: none; }
            }
        </style>
    </head>
    <body>';
    
    // School Header
    $html .= '
    <div class="header">
        <h1>AMBICHO HIGH SCHOOL</h1>
        <h2>Hossana, Ethiopia</h2>
        <h3>OFFICIAL ACADEMIC TRANSCRIPT</h3>
        <p><strong>Academic Year:</strong> ' . htmlspecialchars($academicYear) . '</p>
    </div>';
    
    // Student Information
    $html .= '
    <div class="student-info">
        <table class="table">
            <tr>
                <th colspan="4" style="background-color: #e9ecef; text-align: center;">STUDENT INFORMATION</th>
            </tr>
            <tr>
                <th width="25%">Student Name:</th>
                <td width="25%">' . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) . '</td>
                <th width="25%">Student ID:</th>
                <td width="25%">' . htmlspecialchars($student['student_id']) . '</td>
            </tr>
            <tr>
                <th>Date of Birth:</th>
                <td>' . (!empty($student['date_of_birth']) ? date('M j, Y', strtotime($student['date_of_birth'])) : 'N/A') . '</td>
                <th>Gender:</th>
                <td>' . (!empty($student['gender']) ? ucfirst($student['gender']) : 'N/A') . '</td>
            </tr>
            <tr>
                <th>Enrollment Date:</th>
                <td>' . (!empty($student['enrollment_date']) ? date('M j, Y', strtotime($student['enrollment_date'])) : 'N/A') . '</td>
                <th>Current Class:</th>
                <td>' . htmlspecialchars($student['class_name']) . '</td>
            </tr>
        </table>
    </div>';
    
    // Academic Summary
    $html .= '
    <div class="summary">
        <table class="table">
            <tr>
                <th colspan="4" style="background-color: #e9ecef; text-align: center;">ACADEMIC SUMMARY</th>
            </tr>
            <tr>
                <th width="25%" style="text-align: center;">Total Subjects</th>
                <th width="25%" style="text-align: center;">Total Credits</th>
                <th width="25%" style="text-align: center;">Cumulative GPA</th>
                <th width="25%" style="text-align: center;">Academic Standing</th>
            </tr>
            <tr>
                <td style="text-align: center; font-size: 16px; font-weight: bold;">' . $overallStats['total_subjects'] . '</td>
                <td style="text-align: center; font-size: 16px; font-weight: bold;">' . $overallStats['total_credits'] . '</td>
                <td style="text-align: center; font-size: 16px; font-weight: bold;">' . $cumulativeGPA . '</td>
                <td style="text-align: center; font-size: 14px; font-weight: bold;">' . getAcademicStanding($cumulativeGPA) . '</td>
            </tr>
        </table>
    </div>';
    
    // Academic Performance
    $pageCount = 0;
    foreach ($gradesByClassTerm as $classId => $terms) {
        $className = $classHistory[$classId]['class_name'];
        
        foreach ($terms as $term => $grades) {
            $termDisplay = ucfirst(str_replace('term', 'Term ', $term));
            $termGPA = isset($termStats[$classId][$term]) ? $termStats[$classId][$term]['gpa'] : 0;
            
            $html .= '
            <div class="performance-section">
                <table class="table">
                    <tr>
                        <th colspan="8" style="background-color: #e9ecef; text-align: center;">
                            ' . htmlspecialchars($className) . ' - ' . $termDisplay . ' (GPA: ' . $termGPA . ')
                        </th>
                    </tr>
                    <tr>
                        <th width="20%">Subject</th>
                        <th width="10%">Code</th>
                        <th width="12%">CA Score</th>
                        <th width="12%">Exam Score</th>
                        <th width="10%">Total</th>
                        <th width="8%">Grade</th>
                        <th width="10%">Points</th>
                        <th width="18%">Teacher</th>
                    </tr>';
            
            foreach ($grades as $grade) {
                $gradePoints = getGradePoints($grade['grade'] ?? 'F');
                $teacherName = !empty($grade['teacher_first_name']) ? 
                    htmlspecialchars($grade['teacher_first_name'] . ' ' . $grade['teacher_last_name']) : 'N/A';
                
                $html .= '
                    <tr>
                        <td>' . htmlspecialchars($grade['subject_name']) . '</td>
                        <td>' . htmlspecialchars($grade['subject_code']) . '</td>
                        <td>' . (!empty($grade['continuous_assessment']) ? htmlspecialchars($grade['continuous_assessment']) : 'N/A') . '</td>
                        <td>' . (!empty($grade['final_exam']) ? htmlspecialchars($grade['final_exam']) : 'N/A') . '</td>
                        <td>' . (!empty($grade['total_score']) ? htmlspecialchars($grade['total_score']) : 'N/A') . '</td>
                        <td style="text-align: center;">' . (!empty($grade['grade']) ? htmlspecialchars($grade['grade']) : 'N/A') . '</td>
                        <td style="text-align: center;">' . $gradePoints . '</td>
                        <td>' . $teacherName . '</td>
                    </tr>';
            }
            
            $html .= '
                </table>
            </div>';
            
            $pageCount++;
            // Add page break after every 2 terms to avoid very long pages
            if ($pageCount % 2 == 0) {
                $html .= '<div style="page-break-after: always;"></div>';
            }
        }
    }
    
    // Grading Scale (on a new page if needed)
    $html .= '<div style="page-break-before: always;"></div>
    <div class="grading-scale">
        <table class="table">
            <tr>
                <th colspan="4" style="background-color: #e9ecef; text-align: center;">GRADING SCALE REFERENCE</th>
            </tr>
            <tr>
                <th width="15%">Grade</th>
                <th width="25%">Score Range</th>
                <th width="15%">Grade Points</th>
                <th width="45%">Description</th>
            </tr>';
    
    foreach (GRADE_SCALE as $grade => $scale) {
        $descriptions = [
            'A+' => 'Excellent', 'A' => 'Very Good',
            'B+' => 'Good', 'B' => 'Satisfactory',
            'C+' => 'Fair', 'C' => 'Average',
            'D' => 'Below Average', 'F' => 'Fail'
        ];
        
        $html .= '
            <tr>
                <td style="text-align: center;">' . $grade . '</td>
                <td style="text-align: center;">' . $scale['min'] . ' - ' . $scale['max'] . '%</td>
                <td style="text-align: center;">' . $scale['points'] . '</td>
                <td>' . ($descriptions[$grade] ?? 'N/A') . '</td>
            </tr>';
    }
    
    $html .= '
        </table>
    </div>';
    
    // Footer
    $html .= '
    <div class="footer">
        <table style="width: 100%; border: none; margin-top: 50px;">
            <tr>
                <td style="width: 33%; text-align: center; border: none;">
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto 10px;"></div>
                    <strong>Registrar</strong><br>
                    ' . htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) . '
                </td>
                <td style="width: 33%; text-align: center; border: none;">
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto 10px;"></div>
                    <strong>Date Issued</strong><br>
                    ' . date('F j, Y') . '
                </td>
                <td style="width: 33%; text-align: center; border: none;">
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto 10px;"></div>
                    <strong>School Principal</strong><br>
                    ' . (!empty($principal) ? htmlspecialchars($principal['first_name'] . ' ' . $principal['last_name']) : 'N/A') . '
                </td>
            </tr>
        </table>
        <p style="margin-top: 30px; font-size: 10px;">
            <strong>Official Transcript</strong><br>
            This document is an official transcript issued by Ambicho High School.<br>
            Any alteration invalidates this transcript.<br>
            Generated on: ' . date('F j, Y, g:i a') . ' | Ambicho High School Student Information Management System
        </p>
    </div>';
    
    $html .= '</body></html>';
    
    // For a production environment, you would use a PDF library here
    // For now, we'll output HTML that can be printed as PDF
    echo $html;
    exit;
}

function exportReportCards($exportType, $classId, $term, $academicYear, $search, $studentId, $pdo) {
    // This function would handle report card exports
    // Implementation similar to transcript exports but for report cards
    
    // For now, we'll just show a message
    if ($exportType === 'report_cards_pdf') {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="report_cards_' . date('Y-m-d') . '.pdf"');
    } else {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="report_cards_' . date('Y-m-d') . '.xls"');
    }
    
    echo "Report card export functionality would be implemented here.";
    exit;
}

// Helper functions
function getGradePoints($grade) {
    return isset(GRADE_SCALE[$grade]) ? GRADE_SCALE[$grade]['points'] : 0;
}

function getAcademicStanding($gpa) {
    if ($gpa >= 3.5) return 'First Class Honors';
    if ($gpa >= 3.0) return 'Second Class Upper';
    if ($gpa >= 2.5) return 'Second Class Lower';
    if ($gpa >= 2.0) return 'Pass';
    return 'Probation';
}

function getGradeColor($grade) {
    switch ($grade) {
        case 'A+': case 'A': return 'success';
        case 'B+': case 'B': return 'primary';
        case 'C+': case 'C': return 'info';
        case 'D': return 'warning';
        case 'F': return 'danger';
        default: return 'secondary';
    }
}
?>