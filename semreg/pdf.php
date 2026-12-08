<?php
require_once('fpdf.php');
include 'config.inc.php';

$submittedAdno = isset($_POST['admno']) ? trim((string)$_POST['admno']) : '';

function showLookupMessage($title, $message)
{
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>';
    echo '<style>body{margin:0;background:#f7f7fa;color:#25253e;font:16px/1.5 Arial,sans-serif}.card{max-width:600px;margin:12vh auto;padding:32px;background:#fff;border:1px solid #e5e5ed;border-radius:14px;text-align:center;box-shadow:0 12px 35px #28284e0d}h1{color:#2a2a53;font-size:24px}.message{color:#66677d}.actions{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:24px}.actions a{display:inline-block;padding:11px 17px;border-radius:8px;text-decoration:none;font-weight:bold}.primary{background:#2a2a53;color:#fff}.secondary{border:1px solid #d9d9e4;color:#3b3b75}@media(max-width:640px){.card{margin:7vh 16px;padding:25px 20px}}</style></head><body><main class="card"><h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1><p class="message">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><nav class="actions"><a class="primary" href="getstudent.html">Start semester registration</a><a class="secondary" href="printindex.html">Try another admission number</a></nav></main></body></html>';
    exit;
}

if ($submittedAdno === '') {
    showLookupMessage('Register before printing', 'Enter your admission number to find an application. If you have not registered for the semester, start your registration first.');
}

$conn = db_connect($db_host, $db_user, $db_pass) or die('Error connecting to database');
db_select_db($db_name, $conn);
$adno = db_real_escape_string($submittedAdno, $conn);
$result = db_query("SELECT * FROM registration WHERE admno='$adno'", $conn);
$row = $result ? db_fetch_row($result) : false;
db_close($conn);

if (!$row) {
    showLookupMessage('No registration application found', 'There is no semester registration on file for that admission number. If you have not registered for the semester, start your registration first.');
}

$nam = $row[1];
$adn = $row[2];
$roll = $row[3];
$br = $row[4];
$batch = $row[5];
$sem = $row[6];
$cat = $row[7];
$crdate = $row[8];
$crdts = $row[9];
$hosteller = $row[10];
$hosteldues = $row[11];
$scst = $row[12];
$presentad = $row[13];
$phonepresent = $row[14];
$permad = $row[15];
$phoneparent = $row[16];

class SemesterRegistrationPDF extends FPDF
{
    function TextValue($value)
    {
        $value = (string)$value;
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $value);
            if ($converted !== false) return $converted;
        }
        return preg_replace('/[^\x20-\x7E]/', '?', $value);
    }

    function Header()
    {
        $this->SetFillColor(226, 228, 238);
        $this->Rect(0, 0, 210, 34, 'F');
        $this->SetFillColor(201, 45, 73);
        $this->Rect(0, 0, 2, 34, 'F');
        $logo = dirname(__FILE__) . '/mec-logo.jpg';
        if (file_exists($logo)) {
            $this->SetFillColor(255, 255, 255);
            $this->Rect(13, 6, 22, 22, 'F');
            $this->Image($logo, 14, 6.5, 20, 21);
        }

        $this->SetTextColor(42, 42, 83);
        $this->SetXY(41, 8);
        $this->SetFont('Arial', 'B', 13);
        $this->Cell(125, 6, 'MODEL ENGINEERING COLLEGE', 0, 1, 'L');
        $this->SetX(41);
        $this->SetFont('Arial', '', 8.5);
        $this->Cell(125, 5, 'THRIKKAKARA  |  KOCHI, KERALA 682021', 0, 1, 'L');
        $this->SetX(41);
        $this->SetTextColor(102, 103, 125);
        $this->Cell(125, 5, 'Semester Registration Application  |  M.Tech', 0, 1, 'L');

        $this->SetFillColor(250, 235, 239);
        $this->Rect(174, 10, 23, 14, 'F');
        $this->SetTextColor(144, 40, 60);
        $this->SetFont('Arial', 'B', 8);
        $this->SetXY(174, 14.5);
        $this->Cell(23, 4, 'M.TECH', 0, 0, 'C');
        $this->SetTextColor(37, 37, 62);
    }

    function Footer()
    {
        $this->SetDrawColor(229, 229, 237);
        $this->Line(12, 282, 198, 282);
        $this->SetY(286);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(102, 103, 125);
        $this->Cell(130, 4, 'MODEL ENGINEERING COLLEGE  |  THRIKKAKARA', 0, 0, 'L');
        $this->Cell(56, 4, 'SEMESTER REGISTRATION', 0, 0, 'R');
    }

    function SectionBar($y, $title)
    {
        $this->SetFillColor(243, 242, 248);
        $this->Rect(12, $y, 186, 7, 'F');
        $this->SetFillColor(201, 45, 73);
        $this->Rect(12, $y, 1.2, 7, 'F');
        $this->SetXY(16, $y + 1.4);
        $this->SetFont('Arial', 'B', 8);
        $this->SetTextColor(42, 42, 83);
        $this->Cell(178, 4, strtoupper($title), 0, 0, 'L');
    }

    function FieldBox($x, $y, $w, $h, $label, $value, $multiline)
    {
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor(222, 223, 232);
        $this->Rect($x, $y, $w, $h, 'DF');
        $this->SetXY($x + 3, $y + 2);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(102, 103, 125);
        $this->Cell($w - 6, 3.5, $this->TextValue($label), 0, 0, 'L');
        $this->SetFont('Arial', 'B', 9);
        $this->SetTextColor(37, 37, 62);
        $this->SetXY($x + 3, $y + 6.1);
        if ($multiline) {
            $this->SetFont('Arial', '', 8.5);
            $this->MultiCell($w - 6, 4, $this->TextValue($value), 0, 'L');
        } else {
            $this->Cell($w - 6, 5, $this->TextValue($value), 0, 0, 'L');
        }
    }

    function SignatureLine($x, $y, $w, $label)
    {
        $this->SetDrawColor(158, 160, 177);
        $this->Line($x, $y, $x + $w, $y);
        $this->SetXY($x, $y + 2);
        $this->SetFont('Arial', '', 7.5);
        $this->SetTextColor(83, 84, 105);
        $this->Cell($w, 4, $this->TextValue($label), 0, 0, 'L');
    }
}

$pdf = new SemesterRegistrationPDF('P', 'mm', 'A4');
$pdf->SetTitle('Model Engineering College - Semester Registration');
$pdf->SetSubject('M.Tech Semester Registration Application');
$pdf->SetAuthor('Model Engineering College');
$pdf->SetMargins(12, 38, 12);
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();

$pdf->SetXY(12, 39);
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(42, 42, 83);
$pdf->Cell(186, 7, 'APPLICATION FOR SEMESTER REGISTRATION', 0, 1, 'C');
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(102, 103, 125);
$pdf->Cell(186, 4, 'EVEN SEMESTER  |  STUDENT COPY', 0, 1, 'C');

$pdf->SectionBar(54, 'Student and academic details');
$pdf->FieldBox(12, 62, 186, 12, 'NAME OF STUDENT', $nam, false);
$pdf->FieldBox(12, 76, 91, 12, 'ADMISSION NUMBER', $adn, false);
$pdf->FieldBox(106, 76, 92, 12, 'ROLL NUMBER', $roll, false);
$pdf->FieldBox(12, 90, 50, 14, 'BRANCH', $br, false);
$pdf->FieldBox(65, 90, 32, 14, 'BATCH', $batch, false);
$pdf->FieldBox(100, 90, 50, 14, 'SEMESTER', $sem, false);
$pdf->FieldBox(153, 90, 45, 14, 'CATEGORY', $cat, false);
$pdf->FieldBox(12, 106, 50, 14, 'CREDITS AS OF DATE', $crdate, false);
$pdf->FieldBox(65, 106, 38, 14, 'CREDITS EARNED', $crdts, false);
$pdf->FieldBox(106, 106, 27, 14, 'HOSTELLER', $hosteller, false);
$pdf->FieldBox(136, 106, 34, 14, 'HOSTEL DUES CLEARED', $hosteldues, false);
$pdf->FieldBox(173, 106, 25, 14, 'SC/ST/OEC', $scst, false);

$pdf->SectionBar(124, 'Address and contact details');
$pdf->FieldBox(12, 132, 132, 23, 'PRESENT ADDRESS (HOSTELLERS: FULL HOSTEL ADDRESS)', $presentad, true);
$pdf->FieldBox(147, 132, 51, 23, 'PHONE - PRESENT / HOSTEL', $phonepresent, false);
$pdf->FieldBox(12, 157, 132, 23, 'PERMANENT ADDRESS', $permad, true);
$pdf->FieldBox(147, 157, 51, 23, 'PHONE - PARENT', $phoneparent, false);

$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor(42, 42, 83);
$pdf->SetXY(12, 184);
$pdf->Cell(186, 4, 'STUDENT DECLARATION', 0, 1, 'L');
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(83, 84, 105);
$pdf->SetXY(12, 189);
$pdf->MultiCell(186, 4, 'I confirm that the particulars provided above are correct and complete.', 0, 'L');
$pdf->SignatureLine(12, 204, 105, 'Signature of student');
$pdf->SignatureLine(135, 204, 63, 'Date');

$pdf->SectionBar(214, 'Clearance of dues');
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(37, 37, 62);
$clearances = array('Library', 'Hostel', 'Accounts (A4 Section)', 'Fee receipt number and date');
$clearanceX = array(14, 59, 104, 151);
$clearanceW = array(42, 42, 44, 45);
for ($i = 0; $i < count($clearances); $i++) {
    $pdf->SetDrawColor(151, 153, 170);
    $pdf->Rect($clearanceX[$i], 225, 4, 4);
    $pdf->SetXY($clearanceX[$i] + 6, 224.7);
    $pdf->MultiCell($clearanceW[$i] - 6, 3.7, $pdf->TextValue($clearances[$i]), 0, 'L');
}
$pdf->SignatureLine(14, 239, 85, 'Clearance / receipt reference');
$pdf->SignatureLine(112, 239, 37, 'Amount (Rs.)');
$pdf->SignatureLine(155, 239, 43, 'Date');

$pdf->SectionBar(249, 'For office use');
$pdf->SetFont('Arial', '', 8.5);
$pdf->SetTextColor(37, 37, 62);
$pdf->SetXY(15, 260);
$pdf->Cell(46, 5, 'Eligible for semester:', 0, 0, 'L');
$pdf->SetDrawColor(151, 153, 170);
$pdf->Line(60, 265, 119, 265);
$pdf->SignatureLine(14, 272, 78, 'Staff advisor');
$pdf->SignatureLine(107, 272, 45, 'Head of department');
$pdf->SignatureLine(161, 272, 37, 'Principal');

$pdf->Output('Semester-Registration-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', $nam) . '.pdf', 'D');
?>
