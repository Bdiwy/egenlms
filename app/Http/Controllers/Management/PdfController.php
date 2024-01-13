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
      $fpdf->AddPage();
  
      // Calculate the center position for the image
      $centerX = -0.5;
      $centerY = 0;

      $xPositionStudent = 122.5;
      $yPositionStuden = 127.5;

      $xPositionTeacher = 109.5;
      $yPositionTeacher = 160.5;

      $xPositionDate = 234.5;
      $yPositionDate = 145;
  
      // Add your content
      $fpdf->Image(URL::asset('assets/images/certificates.jpg'), $centerX, $centerY, 295, 191);
      $fpdf->Text($xPositionStudent, $yPositionStuden, $certificate->student_name);
      $fpdf->Text($xPositionTeacher, $yPositionTeacher,  $certificate->teacher_name);
      $fpdf->Text($xPositionDate, $yPositionDate,  $certificate->date_certificate);
      // يمكنك استخدام الحقول الأخرى في الشهادة حسب الحاجة
  
      // Set the Content-Disposition header to display the PDF in the browser
      header('Content-Disposition: inline; filename="example.pdf"');
  
      // Output the content to the browser
      $fpdf->Output('I');
  
      // Exit
      exit;
  }
  
}
