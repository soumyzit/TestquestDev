<?php
//include '../mysql_connection.php';
require_once "Classes/PHPExcel.php";










//$path="uploads/111.xlsx";
$path=$originalImage;
$reader= PHPExcel_IOFactory::createReaderForFile($path);
$excel_Obj = $reader->load($path);

	//Read Sheet 2
	$worksheet=$excel_Obj->getSheet('2');
	$colomncount = $worksheet->getHighestDataColumn();
	$rowcount = $worksheet->getHighestRow();
	$colomncount_number=PHPExcel_Cell::columnIndexFromString($colomncount);
	for($row=2;$row<=$rowcount;$row++)
	{
		$Info=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('0').$row)->getValue();
		 
		$QuestionId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('1').$row)->getValue();
		
		$SubjectsId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('2').$row)->getValue();
		
		$DifficultyLevel=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('3').$row)->getValue();
		
		$TotalQuestions=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('4').$row)->getValue();
		
		$AnswerType=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('5').$row)->getValue();
		 
		$QuestionType=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('6').$row)->getValue();
		 
		$TotalOptions=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('7').$row)->getValue(); 
		
		$QuestionStatus=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('8').$row)->getValue();
		
		$CenterId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('9').$row)->getValue();
		
		$CreateBy=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('10').$row)->getValue();
		
		$Approval=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('11').$row)->getValue();

		
		if($Info=='N')
		{
			$queryInsert=mysqli_query($con, "insert into question(subjects_id, difficulty_level, total_questions, answer_type, question_type, total_options, question_status, center_id, create_by, approval) values('".$SubjectsId."', '".$DifficultyLevel."', '".$TotalQuestions."', '".$AnswerType."', '".$QuestionType."', '".$TotalOptions."', '".$QuestionStatus."', '".$CenterId."', '".$CreateBy."', '".$Approval."')");
		}
		if($Info=='U')
		{
			$queryUpdate=mysqli_query($con, "update question set subjects_id='".$SubjectsId."', difficulty_level='".$DifficultyLevel."', total_questions='".$TotalQuestions."', answer_type='".$AnswerType."', question_type='".$QuestionType."', total_options='".$TotalOptions."', question_status='".$QuestionStatus."', center_id='".$CenterId."', create_by='".$CreateBy."', approval='".$Approval."' where question_id='".$QuestionId."'");			
		}		
	}
	
	//Read Sheet 3
	$worksheet=$excel_Obj->getSheet('3');
	$colomncount = $worksheet->getHighestDataColumn();
	$rowcount = $worksheet->getHighestRow();
	$colomncount_number=PHPExcel_Cell::columnIndexFromString($colomncount);
	for($row=2;$row<=$rowcount;$row++)
	{
		$Info=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('0').$row)->getValue();
		 
		$QuestionId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('1').$row)->getValue();
		
		$SubjectsId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('2').$row)->getValue();
		
		$LanguagesId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('3').$row)->getValue();
		
		$SubQuestionId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('4').$row)->getValue();
		
		$SubQuestion=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('5').$row)->getValue();
		 
		$Hint=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('6').$row)->getValue();
		 
		$Explanation=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('7').$row)->getValue(); 
		
		$Options1=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('8').$row)->getValue();
		
		$Options2=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('9').$row)->getValue();
		
		$Options3=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('10').$row)->getValue();
		
		$Options4=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('11').$row)->getValue();
		
		$Options5=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('12').$row)->getValue();
		
		$Options6=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('13').$row)->getValue();
		
		$Marks=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('14').$row)->getValue();
		
		$CorrectAnswer=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('15').$row)->getValue();		
		
		if($Info=='N')
		{
			
			
			$queryInsert=mysqli_query($con, "insert into question_audio_video_paragraph(question_id, subjects_id, languages_id, sub_question_id, sub_question, hint, explanation, options_1, options_2, options_3, options_4, options_5, options_6, Marks, correct_answer) values('".$QuestionId."', '".$SubjectsId."', '".$LanguagesId."', '".$SubQuestionId."', '".$SubQuestion."', '".$Hint."', '".$Explanation."', '".$Options1."', '".$Options2."', '".$Options3."', '".$Options4."', '".$Options5."', '".$Options6."', '".$Marks."', '".$CorrectAnswer."')");
		}
		if($Info=='U')
		{
			$QueryDelete=mysqli_query($con, "delete from question_audio_video_paragraph where question_id='".$QuestionId."'");
			
			//$queryInsert=mysqli_query($con, "insert into question_audio_video_paragraph(question_id, subjects_id, languages_id, sub_question_id, sub_question, hint, explanation, options_1, options_2, options_3, options_4, options_5, options_6, Marks, correct_answer) values('".$QuestionId."', '".$SubjectsId."', '".$LanguagesId."', '".$SubQuestionId."', '".$SubQuestion."', '".$Hint."', '".$Explanation."', '".$Options1."', '".$Options2."', '".$Options3."', '".$Options4."', '".$Options5."', '".$Options6."', '".$Marks."', '".$CorrectAnswer."')");
			
			$queryUpdate=mysqli_query($con, "update question_audio_video_paragraph set question_id='".$QuestionId."', subjects_id='".$SubjectsId."', languages_id='".$LanguagesId."', sub_question_id='".$SubQuestionId."', sub_question='".$SubQuestion."', hint='".$Hint."', explanation=".$Explanation."', options_1='".$Options1."', options_2='".$Options2."', options_3='".$Options3."', options_4='".$Options4."', options_5='".$Options5."', options_6='".$Options6."', Marks='".$Marks."', correct_answer='".$CorrectAnswer."' where question_id='".$QuestionId."' languages_id='".$LanguagesId."'");			
		}
	}
	
	//Read Sheet 4
	$worksheet=$excel_Obj->getSheet('4');
	$colomncount = $worksheet->getHighestDataColumn();
	$rowcount = $worksheet->getHighestRow();
	$colomncount_number=PHPExcel_Cell::columnIndexFromString($colomncount);
	for($row=2;$row<=$rowcount;$row++)
	{
		$Info=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('0').$row)->getValue();
		 
		$QuestionId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('1').$row)->getValue();
		
		$SubjectsId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('2').$row)->getValue();
		
		$LanguagesId=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('3').$row)->getValue();
		
		$MainQuestion=$worksheet->getCell(PHPExcel_Cell::stringFromColumnIndex('4').$row)->getValue();
		
		if($Info=='N')
		{
			$queryInsert=mysqli_query($con, "insert into question_description(question_id, subjects_id, languages_id, main_question) values('".$QuestionId."', '".$SubjectsId."', '".$LanguagesId."', '".$MainQuestion."')");
		}
		if($Info=='U')
		{
			//$QueryDelete=mysqli_query($con, "delete from question_description where question_id='".$QuestionId."'");
			
			//$queryInsert=mysqli_query($con, "insert into question_description(question_id, subjects_id, languages_id, main_question) values('".$QuestionId."', '".$SubjectsId."', '".$LanguagesId."', '".$MainQuestion."')");
			
			$queryUpdate=mysqli_query($con, "update question_description set question_id='".$QuestionId."', subjects_id='".$SubjectsId."', languages_id='".$LanguagesId."', main_question='".$MainQuestion."' where question_id='".$QuestionId."' and languages_id='".$LanguagesId."'");			
		}
	}
?>
