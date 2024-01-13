<?php

namespace App\Http\Controllers\Management;

use Codedge\Fpdf\Fpdf\Fpdf;
use App\Models\Certificates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;

class PdfController extends Controller
{
  public function index($id)
  {
    $certificate = Certificates::find($id);
    if (!$certificate) {
      abort(404);
    }

    $fpdf = new Fpdf('L', 'mm', array(294, 190.5)); // استخدم أبعاد A4

    // Set font
    $fpdf->SetFont('Arial', 'B', 15);

    // Add a page

    // Calculate the center position for the image
    $centerX = -0.5;
    $centerY = 0;

    $xPositionStudent = 0;
    $yPositionStuden = 70;

    $xPositionTeacher = 40;
    $yPositionTeacher = 7;

    $xPositionDate = 40;
    $yPositionDate = 7;

    $xPositionDescription = 170;
    $yPositionDescription = 8;

    // Add your content
    $fpdf->AddPage();
    $fpdf->Image(URL::asset('assets/images/certificates.jpg'), $centerX, $centerY, 295, 191);

    $fpdf->SetTextColor(0, 0, 0);
    $fpdf->SetFont('helvetica', 'B', 28);
    $fpdf->SetY(84);
    $fpdf->Cell($xPositionStudent, $yPositionStuden, $certificate->student_name, 0, 2, 'C');

    $fpdf->SetTextColor(0, 0, 0);
    $fpdf->SetFont('helvetica', 'B', 12);
    $fpdf->SetY(156);
    $fpdf->SetX(132);
    $fpdf->Cell($xPositionTeacher, $yPositionTeacher, $certificate->teacher_name, 0, 1, 'C');

    $fpdf->SetTextColor(135, 135, 135);
    $fpdf->SetFont('Times', '', 11);
    $fpdf->SetY(130);
    $fpdf->SetX(63);
    $fpdf->MultiCell($xPositionDescription, $yPositionDescription, $certificate->description, 0, 'C');

    $fpdf->SetTextColor(0, 0, 0);
    $fpdf->SetFont('helvetica', 'B', 12);
    $fpdf->SetY(140);
    $fpdf->SetX(-69);
    $fpdf->Cell($xPositionDate, $yPositionDate, $certificate->date_certificate, 0, 2, 'C');

    // يمكنك استخدام الحقول الأخرى في الشهادة حسب الحاجة

    // Set the Content-Disposition header to display the PDF in the browser
    header('Content-Disposition: inline; filename="example.pdf"');

    // Output the content to the browser
    $fpdf->Output('I');

    // Exit
    exit;
  }
}
