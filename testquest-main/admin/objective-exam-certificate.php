<?php
include('include/configure.php');
if(!in_array("7.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
require_once('../tcpdf/config/lang/eng.php');
require_once('../tcpdf/tcpdf.php');

// create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor($query_general_setting['g_organization']);
$pdf->SetTitle($query_general_setting['g_organization']);
//$pdf->SetSubject($query_exam_name['exam_name']);
$pdf->SetKeywords($query_general_setting['g_keywords']);


// remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

//set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

//set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

//set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

//set some language-dependent strings
$pdf->setLanguageArray($l);

// ---------------------------------------------------------

// add a page
$pdf->AddPage();

// set font
$pdf->SetFont('helvetica', 'B', 20);

//$pdf->Write(0, 'Example of HTML Justification', '', 0, 'L', true, 0, false, false, 0);



if(!empty($_GET['eid']) and !empty($_GET['edy']) and !empty($_GET['estid']) and !empty($_GET['sid']) and !empty($_GET['token']))
{
	$exam_id= decrypt_string($_GET['eid']);
	$exam_date= decrypt_string($_GET['edy']);
	$exam_status_id= decrypt_string($_GET['estid']);
	$token=$_GET['token'];
	$student_id=decrypt_string($_GET['sid']);




}
$query_student=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM student where student_id='".$student_id."'"));

$query_exam_name=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['admin_languages_id']."'"));


$query_center=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM center where center_id='".$query_student['center_id']."'"));

$query_main_exam_status_result=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_status where exam_id='".$exam_id."' and id='".$exam_status_id."' and exam_date='".$exam_date."' and student_id='".$student_id."' and token='".$token."'"));



$html = '';

$html ='<style>
.background-table
{	
	 /*border:3px solid red;*/
}
.center
{
	text-align:center;
	padding-top:295px;
}
.left-one
{
	text-align:left;	
}
.right
{
	text-align:right;	
}
.padding-top
{
	
}
.blank_line_5
{
	height:5px;
}
.blank_line_10
{
	height:10px;
}
td.blank_line_1
{
	height:1px;
}
</style>';


$html .= '<table class="background-table" border="0" cellpadding="4" cellspacing="6"  width="666">';
$html .= '<tr><td class="center" colspan="2" style="height:20px">An ABC xxxx:xxxx Certified Organization & Registered by xxxxxxxxxxxxxx</td></tr>';
$html .= '<tr><td class="left-one" style="color:#905c34">ENROLLMENT NO.</td> <td class="right" style="color:#905c34">DATE</td></tr>';
$html .= '<tr><td class="left-one" style="color:#905c34">'.$query_student['account_number'].'</td><td class="right" style="color:#905c34">'.date_convert_fech($query_main_exam_status_result['exam_date']).'</td></tr>';
$html .= '</table>';

if($query_general_setting['g_certificate_logo']!="")
{
	$avatar_certificate_logo='<img src="../images/certificate_logo/'.$query_general_setting['g_certificate_logo'].'" height="70">';
}
else
{
	$avatar_certificate_logo='<img src="../images/default/Certificate Logo.png" height="70">'; 
}

$html .= '<table class="background-table" border="0" cellpadding="4" cellspacing="6" width="666">';
$html .= '<tr><td width="30"></td>';
$html .='<td width="150" height="70"><table border="0" cellpadding="0" cellspacing="0" height="70" width=""><tr><td></td></tr></table></td>';
$html .='<td width="20"></td><td width="218" height="70" align="center">'.$avatar_certificate_logo.'</td><td width="20"></td><td width="150" height="70" ><table border="0" cellpadding="0" cellspacing="0" height="70" width=""><tr><td></td></tr></table></td><td width="30"></td></tr>';
$html .= '</table> ';
$html .= '<table class="background-table" border="0" cellpadding="4" cellspacing="6"  width="666">';
$html .= '<tr><td width="120"></td><td class="center" width="400"><img src="../images/pdfbackground/certifi.png"></td><td width="120"></td></tr>';
$html .= '</table>';




$html .= '<table class="background-table" border="0" cellpadding="4" cellspacing="6"  width="600">';
$html .= '<tr><td width="120" height:20></td></tr>';
$html .= '</table>';

$html .= '<table class="background-table" border="0" cellpadding="2" cellspacing="0"  width="640">';
$html .= '<tr><td style="color:#111111;font-size:11pt">This is to certify that <b>'.strtoupper($query_student['first_name'].' '.$query_student['second_name'].''.$query_student['surname_name']).'</b>';

$html .= ' Date of Birth <b>'.date_convert_fech($query_student['birth_date']).'</b>';


$html .= ' Having Completed the <b>'.strtoupper($query_exam_name['exam_name']).'</b>';

$html .= ' at <b>'.strtoupper($query_center['institution_name']).'.</b></td></tr>';
$html .= '</table>';

$html .= '<table class="background-table" border="0" cellpadding="4" cellspacing="6"  width="600">';
$html .= '<tr><td width="120" height:20></td></tr>';
$html .= '</table>';

###################################################################################

$html .= '<table class="background-table" border="0" cellpadding="0" cellspacing="0"  width="666">';
$html .= '<tr><td width="120" height:10></td></tr>';
$html .= '</table>';



$html .= '<table class="" border="1" cellpadding="2" cellspacing="0"  width="640">';
$html .= '<tr>
<th align="center" width="80">Exam Name</th>
<th align="center" width="80">No. Of Attempts</th>
<th align="center" width="80">Marks</th>
<th align="center" width="80">Average</th>
<th align="center" width="80">Standard Deviation</th>
<th align="center" width="80">Z Score</th>
<th align="center" width="80">Standardised Score</th>
<th align="center" width="80">Negative Marks per Wrong Answer</th>
</tr>';

$query_exam_details=mysqli_query($con,"select * from main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."' and token='".$token."'" );
$i=0;
while($row_exam_details=mysqli_fetch_array($query_exam_details))
{ 
	$query_exam_name_details=mysqli_fetch_array(mysqli_query($con,"select exam_name from main_exam_description where exam_id='".$row_exam_details['exam_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

	$query_exam=mysqli_fetch_array(mysqli_query($con,"select after_exam_show_result from main_exam where exam_id='".$row_exam_details['exam_id']."'"));

	$html .= '<tr>';
	$html .= '<td align="center">'.$query_exam_name_details['exam_name'].'</td>';
	$html .= '<td align="center">'.OrdinalNumberSuffix($row_exam_details['noofattemps']).'</td>';
	$html .= '<td align="center">'.$row_exam_details['user_score']."/".$row_exam_details['total_score'].'</td>';
	$html .= '<td align="center">'.count_average($row_exam_details['exam_id']).'</td>';
	$html .= '<td align="center">'.Stand_Deviation($row_exam_details['exam_id']).'</td>	';
	$html .= '<td align="center">'.z_score($row_exam_details['user_score'],$row_exam_details['exam_id']).'</td>';
	$html .= '<td align="center">'.stanstandardised_score($row_exam_details['user_score'],$row_exam_details['exam_id']).'</td>';
	if($row_exam_details['neg_mark_status']==1)
	{
		$negative_marks= 'Marks:'.$row_exam_details['negative_mark'];
	}
	else
	{
		$negative_marks= 'Marks:0';
	}
	$html .= '<td align="center">'.$negative_marks.'</td>';

	$html .= '</tr>';
} 
$html .= '</table>';

$html .= '<table class="background-table" border="0" cellpadding="0" cellspacing="0"  width="666">';
$html .= '<tr><td width="120" height:10></td></tr>';
$html .= '</table>';





###################################################################################


$html .= '<table class="" border="1" cellpadding="2" cellspacing="0"  width="640">';
$html .= '<tr><th align="center" width="160">Topic</th><th align="center" width="160">Max Marks</th><th align="center" width="160">Marks Obtained</th><th align="center" width="160">No of Questions</th></tr>';

$query_mock_exam_tab=mysqli_query($con, "select * from main_exam_tab where exam_id='".$exam_id."'");	
while($result_mock_exam_tab=mysqli_fetch_array($query_mock_exam_tab))
{
	$subject_id= $result_mock_exam_tab['exam_tab_subject_id'];

	$result_subject=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM subjects_description where subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

	$query_mock_exam_to_question=mysqli_query($con, "select * from main_exam_to_question where exam_id='".$exam_id."' and subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."'");	
	$num_rows_Question=mysqli_num_rows($query_mock_exam_to_question);


	$query_question_MARKS=mysqli_fetch_array(mysqli_query($con, "select sum(Marks) as QuestionMarks from main_exam_to_question where exam_id='".$exam_id."' and subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."'"));
	$question_MARKS[]=$query_question_MARKS['QuestionMarks'];
	if($query_question_MARKS['QuestionMarks']=='')
	{
		$get_QuestionMarks= '0.00';
	}
	else
	{
		$get_QuestionMarks= number_format($query_question_MARKS['QuestionMarks'],2);
	}


	$result_mock_exam_result=mysqli_fetch_array(mysqli_query($con, "SELECT sum(Marks) as Marks FROM main_exam_result where exam_id='".$exam_id."' and student_id='".$student_id."' and subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."' and result=1 and token='".$token."'"));

	$marks[]=$result_mock_exam_result['Marks'];
	$Question[]=$num_rows_Question;	

	if($result_mock_exam_result['Marks']=='')
	{
		$get_marks= '0.00';
	}
	else
	{
		$get_marks= number_format($result_mock_exam_result['Marks'],2);
	}
	
	

	$html .= '<tr>';
	$html .= '<td>'.$result_subject['subject_name'].'</td>';	
	$html .= '<td align="center">'.$get_QuestionMarks.'</td>';
	$html .= '<td align="center">'.$get_marks.'</td>';
	
	$html .= '<td align="center">'.$num_rows_Question.'</td>';
	$html .= '</tr>';

	
 }
$html .= '<tr><td></td><td></td><td></td><td></td></tr>';

$html .= '<tr>';
$html .= '<td align="right">Total</td>';
$html .= '<td align="center">'.number_format(array_sum($question_MARKS),2).'</td>';
$html .= '<td align="center">'.number_format(array_sum($marks),2).'</td>';
$html .= '<td align="center">'.array_sum($Question).'</td>';
$html .= '</tr>';
$html .= '</table>';

$marks=array();	
	$Question=array();
$question_MARKS=array();	


###################################################################################
$html .= '<table class="background-table" border="0" cellpadding="0" cellspacing="0"  width="666">';
$html .= '<tr><td width="120"></td></tr>';
$html .= '</table>';
$html .= '<table class="background-table" border="0" cellpadding="0" cellspacing="0"  width="666">';
$html .= '<tr><td width="120"></td></tr>';
$html .= '</table>';
$html .= '<table class="background-table" border="0" cellpadding="0" cellspacing="0"  width="666">';
$html .= '<tr><td width="120"></td></tr>';
$html .= '</table>';


if($query_general_setting['g_signature']!="")
{
	$signature='<img src="../images/signature/'.$query_general_setting['g_signature'].'" height="70" width="100">';
}
else
{
	$signature='<img src="../images/default/signature.png" height="70" width="100">'; 
}


###################################################################################


$html .= '<table class="background-table" border="0" cellpadding="0" cellspacing="0"  width="640">';
$html .= '<tr><td class="left-one" style="padding-left:10pt">Date of Issue</td> <td class="right">Authorised Signatory</td></tr>';
$html .= '<tr><td class="left-one" >'.date_convert_fech($query_main_exam_status_result['exam_date']).'</td><td class="right">'.$signature.'</td></tr>';
$html .= '<tr><td class="left-one" style="padding-left:10pt"></td> <td class="right"></td></tr>';
$html .= '<tr><td class="left-one" ></td><td class="right">'.$query_general_setting['g_text_signature'].'</td></tr>';
$html .= '</table>';
###################################################################################

// get the current page break margin
$bMargin = $pdf->getBreakMargin();
// get current auto-page-break mode
$auto_page_break = $pdf->getAutoPageBreak();
// disable auto-page-break
$pdf->SetAutoPageBreak(false, 0);
// set bacground image
$img_file = 'img/pdf-background.jpg';
$pdf->Image($img_file, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
// restore auto-page-break status
$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
// set the starting point for the page content
$pdf->setPageMark();



// set core font->freesans,freesansb,freeserif,freeserifb
$pdf->SetFont('freesans', '', 10);

// output the HTML content

$pdf->writeHTML($html, true, false, true, false, '');


// reset pointer to the last page
$pdf->lastPage();

// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('tionlineexaminationsystem.com', 'I');

