<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header-main-exam.php');
if(!empty($_GET['eid'])and !empty($_GET['token']))
{
	$exam_id= decrypt_string($_GET['eid']);
	$token= $_GET['token'];

	$token_status = "select id from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'";
	$check_token_status=mysqli_num_rows(mysqli_query($con,$token_status));
	if($check_token_status ==1)
	{
		$exam_finish_time =mysqli_fetch_array(mysqli_query($con, "select * from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'"));
		if($exam_finish_time['on_exam_spend_time_by_children']!="")
		{
			$to_time = strtotime($exam_finish_time['exam_start_time']);
			$from_time = strtotime($exam_finish_time['on_exam_spend_time_by_children']);
			$spend_time= round(abs($from_time - $to_time) / 60,2);

			$Query_main_exam = mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam where exam_id='".$exam_id."' and exam_status='1'"));
			$total_exam_time=$Query_main_exam['exam_duration'];
			$blance_time=round($total_exam_time-$spend_time);

			$min='+'.$blance_time.' minutes';
			$current_date_time= date("Y-m-d H:i:s");
			$exam_finish_time=date("Y-m-d H:i:s", strtotime($min));
			$exam_finish_time_duplicate=date("M d, Y H:i:s", strtotime($exam_finish_time));

			$query_update=mysqli_query($con,"update descriptiv_main_exam_status set exam_start_time='".$current_date_time."', exam_finish_time='".$exam_finish_time."', exam_finish_time_duplicate='".$exam_finish_time_duplicate."', on_exam_spend_time_by_children='' where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'");
			
			$exam_finish_time =mysqli_fetch_array(mysqli_query($con, "select exam_finish_time_duplicate from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'"));

			$examfinishtime=$exam_finish_time['exam_finish_time_duplicate'];
		}
		else
		{
			$examfinishtime=$exam_finish_time['exam_finish_time_duplicate'];
		}
	}
	else
	{
		$query_descriptive_main_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam where exam_id='".$exam_id."'"));

		$min='+'.$query_descriptive_main_exam['exam_duration'].' minutes';
		$current_date_time= date("Y-m-d H:i:s");
		$exam_finish_time=date("Y-m-d H:i:s", strtotime($min));
		$exam_finish_time_duplicate=date("M d, Y H:i:s", strtotime($exam_finish_time));

		
		
		$query_descriptive_main_exam['questions_id'];		
		$questions_id_explode=explode(',',$query_descriptive_main_exam['questions_id']);
		$count_questions_id=count($questions_id_explode);//total querstion

		$query_descriptive_main_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT exam_name FROM descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));
		
		$marks_array=array();
		for($sum=0; $sum<$count_questions_id; $sum++)
		{
			$query_descriptive_question_marks=mysqli_fetch_array(mysqli_query($con,"SELECT Marks FROM descriptive_question where question_id='".$questions_id_explode[$sum]."'"));
			$marks_array[]=$query_descriptive_question_marks['Marks'];
		
		}
		$total_marks=array_sum($marks_array);// total marks

		$passing_percentage=$query_descriptive_main_exam['passing_percentage'];
		$need_passing_score=(($total_marks*$passing_percentage)/100);//passing sore

		$query_no_of_attemps_exam = "select max(noofattemps) from descriptiv_main_exam_status where  exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";
		$result_no_of_attemps_exam = mysqli_query($con,$query_no_of_attemps_exam);

		$row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
		$no_of_attemps_exam = $row_no_of_attemps_exam[0]+1;

		$query_insert=mysqli_query($con,"insert into descriptiv_main_exam_status (category_id, subcategory_id, subject_choose, exam_id, center_id, student_id, exam_date, status, noofattemps, user_score, passing_score, total_score, total_question, exam_start_time, exam_finish_time,exam_finish_time_duplicate, on_exam_spend_time_by_children, token, student_rank) values('".$query_descriptive_main_exam['category_id']."', '".$query_descriptive_main_exam['subcategories_id']."', '".$query_descriptive_main_exam['subject_choose']."', '".$query_descriptive_main_exam['exam_id']."', '".$_SESSION['center_id']."', '".$_SESSION['student_id']."', now(), 1, '".$no_of_attemps_exam."', '0', '".$need_passing_score."', '".$total_marks."', '".$count_questions_id."',  '".$current_date_time."', '".$exam_finish_time."', '".$exam_finish_time_duplicate."','','".$token."','0')");
		$last_insert_id_for_main_exam_status=mysqli_insert_id($con);

		$exam_finish_time =mysqli_fetch_array(mysqli_query($con, "select exam_finish_time_duplicate from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."' and id='".$last_insert_id_for_main_exam_status."'"));

		$examfinishtime=$exam_finish_time['exam_finish_time_duplicate'];// use for timer
		
	}

}


if(!empty($_GET['eid']) and !empty($_GET['token']))
{
		$exam_id= decrypt_string($_GET['eid']);	
		$query_descriptive_main_exam=mysqli_fetch_array(mysqli_query($con,"SELECT subject_choose,exam_duration,questions_id,faculty_id FROM descriptive_main_exam where exam_id='".$exam_id."'"));
		
		$query_descriptive_main_exam['questions_id'];		
		$questions_id_explode=explode(',',$query_descriptive_main_exam['questions_id']);
		$count_questions_id=count($questions_id_explode);
		
		$query_descriptive_main_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT exam_name FROM descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));
		
		$marks_array=array();
		for($sum=0; $sum<$count_questions_id; $sum++)
		{
			$query_descriptive_question_marks=mysqli_fetch_array(mysqli_query($con,"SELECT Marks FROM descriptive_question where question_id='".$questions_id_explode[$sum]."'"));
			$marks_array[]=$query_descriptive_question_marks['Marks'];
		
		}
		$total_marks=array_sum($marks_array);
}
?>
<script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
<script type="text/javascript" src="demo/js/jquery.plugin.min.js"></script>
<script type="text/javascript" src="demo/js/jquery.countdown.min.js"></script> 
<script src="http://code.responsivevoice.org/responsivevoice.js"></script>
<style>
.countdown-row {
	clear: both;
	width: 100%;
	padding: 0px 2px;
	text-align: center;
}
.countdown-show1 .countdown-section {
	width: 98%;
}
.countdown-show2 .countdown-section {
	width: 48%;
}
.countdown-show3 .countdown-section {
	width: 32.5%;
}
.countdown-show4 .countdown-section {
	width: 24.5%;
}
.countdown-show5 .countdown-section {
	width: 19.5%;
}
.countdown-show6 .countdown-section {
	width: 16.25%;
}
.countdown-show7 .countdown-section {
	width: 14%;
}
.countdown-section {
	display: block;
	float: left;
	font-size: 80%;
	text-align: center;
}
.countdown-amount {
    font-size: 200%;
}
.countdown-period {
    display: block;
}
.countdown-descr {
	display: block;
	width: 100%;
}
</style>


<div class="">  
<br>

<div class="container-fluid padded">       
	<div class="row-fluid">
		<div class="span9">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-reorder"></i>&nbsp;Questions</span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">							
						<table style="width:100%;vertical-align:top"  class="table table-normal">
							<tr>
								<td style="vertical-align:top">						
									<?php
									$ink=1;	
									for($t=0; $t<$count_questions_id; $t++)
									{									
										$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT question,question_id FROM descriptive_question_description where question_id='".$questions_id_explode[$t]."' and languages_id='".$_SESSION['student_languages_id']."'"));
									?>
		
		
	
													
<div <?php if($ink==1){}else{echo 'style="display: none;"';}?> id="<?php echo $exam_id;?>_<?php echo $ink;?>" class="display_question">

<form name="<?php echo $questions_id_explode[$t];?>" action="#" method='post' id='<?php echo $questions_id_explode[$t];?>'>
	<div class="span12">
		<div class="span6"> <?php echo constant("TI_LABEL_MAIN_EXAM_QUESTION_NO");?> <?php echo $ink;?></div>
		<div class="span6" style="text-align:right;font-weight:400"><?php echo constant('TI_SUB_HEADING1_MAINEXAM_MARKS')?>&nbsp;<?php echo $marks_array[$t];?></div>
	</div>	

	<table class="answeers" border="0" width="100%">
		<tr>
			<td><?php echo $query_question_description['question'];?></td>
	
		</tr>
	</table>	
	
	<table class="answeers" border="0" width="100%">					
	<tbody>
	<tr>
	<td style="width:20px"><?php echo constant("TI_LABEL_MAIN_EXAM_ANSWER").$ink;?></td>
	<td>
	<?php
	
		
	$query_user_correct_answer=mysqli_fetch_array(mysqli_query($con,"select user_answer FROM descriptive_main_exam_result where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."' and question_id='".$questions_id_explode[$t]."'"));
	
	
	$userAnswer=!empty($query_user_correct_answer['user_answer'])? $query_user_correct_answer['user_answer']:'';
	




	?>
			<div class="chat-message-box">
			<textarea name="Answer_descriptive_<?php echo $questions_id_explode[$t];?>" rows="15" placeholder="<?php echo constant("TI_PLACEHOLDER_MAIN_EXAM_ANSWER");?>"><?php echo $userAnswer;?></textarea>
			</div>

	
	
	</td>
	</tr>
	</table>




				<table width="100%">
													<tr>
													
<td>


<div id="prev-<?php echo $ink;?>" class="btn btn-green"><?php echo constant('TI_PREVIOUS_BUTTON');?></div></td>									

													
<?php if($ink<$count_questions_id){?>													
<td style="text-align:right;"><input type="submit" name="submit" value="<?php echo constant('TI_MARK_FOR_SAVE_NEXT_BUTTON');?>" id="next-<?php echo $ink;?>" class="btn btn-green" /></td>
<?php } else {?>	

<td style="text-align:right;"><input type="submit" name="submit" value="<?php echo constant('TI_MARK_FOR_SAVE_BUTTON');?>" id="next-<?php echo $ink;?>" class="btn btn-green" /></td>

<?php } ?>

													</tr>
													</table>


	</form>
</div>	

		<?php										
														
					$ink++;									

													}
													?>
												</td>
											</tr>
											<tr>
												<td>
									
													
												</td>
											</tr>
										</table>
											
								
						</div>
					</div>
				</div>
			</div>
            <!---CALENDAR ENDS-->
            
			<!---TO DO LIST STARTS-->
		<div class="span3">
				
		
				<div class="box">
					<div class="box-header">
						<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_LABEL_QUESTION_TIME_LEFT');?></span>
					</div>
					<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
						<div class="box-section news with-icons">
							<table align="center" width="100%" border="0" valign="top" style="vertical-align:top">
								<tr>									
									<td>
										<div id="timer">
											<div id="maincount"></div>
										</div>
										<style>
										#timer-beep {
										  position: absolute;
										  top: -100000em;
										}
										</style>

										<div class="timer22" style="display:none">
											<span class="minutes">11</span>:<span class="seconds">00</span>
										</div>
										<audio id="timer-beep">
										  <source src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/41203/beep.mp3"/>
										  <source src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/41203/beep.ogg" />
										</audio>
										<?php
										$exam_sound_time =mysqli_fetch_array(mysqli_query($con, "select exam_finish_time from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'"));
										$finish_time_for_sound_array=explode(":",$exam_sound_time['exam_finish_time']);
										$finish_time_for_sound=$finish_time_for_sound_array['1'];
										$diff =strtotime($exam_sound_time['exam_finish_time'])-strtotime(date("G:i:s"));
										$beeptime=$diff-600;//60*10=600,10=10 min, 60= 1 min
										//$beeptime=10;
										?>








									</td>
								</tr>
							</table>
									
						</div>
					</div>
				</div>
				
				<div class="box">
					<div class="box-header">
						<span class="title"><i class="icon-question-sign"></i>&nbsp;<?php echo $query_descriptive_main_exam_description['exam_name'];?></span>
					</div>
					<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
						<div class="box-section news with-icons">
							<table align="center" width="100%" border="0" valign="top" style="vertical-align:top">
								<tr>
									<td colspan="2" class="news-title" valign="top"> <?php echo constant('TI_LABEL_QUESTION_EXAM');?> <?php echo $query_descriptive_main_exam_description['exam_name'];?></td>
								</tr>
								
								<tr>
								<td class="news-title" style="padding:0px"><?php echo constant('TI_LABEL_QUESTION_DURATION');?></td>
								<td class="news-title" style="padding:0px"><?php echo $query_descriptive_main_exam['exam_duration'];?> <?php echo constant('TI_LABEL_QUESTION_MIN');?></td>
								</tr>
								<tr>
								<td class="news-title" style="padding:0px"><?php echo constant('TI_LABEL_TOTAL_QUESTIONS');?></td>
								<td class="news-title" style="padding:0px"><?php echo $count_questions_id;?></td>
								</tr>
								<tr>
								<td class="news-title" style="padding:0px"><?php echo constant('TI_LABEL_TOTAL_MARKS');?></td>
								<td class="news-title" style="padding:0px"><?php echo $total_marks;?></td>
								</tr>
							</table>							
						</div>
					</div>
				</div>
			
			
		
				<div class="box">
					<div class="box-header">
						<span class="title"><i class="icon-question-sign"></i>&nbsp;<?php echo constant('TI_LABEL_QUESTION_PALETTE');?></span>
					</div>
					<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
						<div class="box-section news with-icons">
							<div class="number-plate">
								<?php										
								for($r=1; $r<=$count_questions_id; $r++)
								{								
								?>
								<li id="number-<?php echo $exam_id;?>_<?php echo $r;?>" onclick="showQuestion('#<?php echo $exam_id;?>_<?php echo $r;?>');" class="btn bg-primary numbers z-answered" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_TOOLTIP_HEADING_PRACTILCE_EXAM_QUESTION').$r;?>"><?php echo $r;?>  </li>
								
								<?php } ?>
							
							</div>

							<div id="output_question"></div>




							<div style="text-align:center">
								<table align="center" width="100%" border="0" valign="top" style="vertical-align:top">
								<tr>
								<td style="text-align:center">
								<script>
								function myFunction() {
									document.getElementById("FinishExam").submit();
								}
								</script>
								<form method='post' id='FinishExam' action="subjective-exam-finish.php?eid=<?php echo $_GET['eid'];?>&token=<?php echo $_GET['token'];?>">

								<input id="finish" class="btn btn-red" value="<?php echo constant('TI_BUTTON_PRACTILCE_EXAM_FINISH');?>" name="Finish"  onclick="myFunction()" type="button">
								</form>
								</td>
								</tr>
								</table>
							</div>
						</div>
					</div>
				</div>				
			</div>
			


       </div>
   </div>
 </div>
 <script type="text/javascript">
$(document).ready(function() {
	$("form").submit(function() {
		// Getting the form ID
		var  formID = $(this).attr('id');		
		var formDetails = $('#'+formID);
		$.ajax({
			type: "POST",
			url: 'subjective-exam-question-submit.php?id='+formID+'&token=<?php echo $_GET["token"]?>&exam_id=<?php echo $_GET["eid"]?>',
			data: formDetails.serialize(),
			success: function (data) {	
				// Inserting html into the result div
				$('#output_question').html(data);
				$(".display_question:visible").next().fadeIn(1000).prev().hide();

			},
			error: function(jqXHR, text, error){
            // Displaying if there are any errors
            	$('#output_question').html(error);           
        }
    });
		return false;
	});
});
</script>	


<script>


$(document).ready(function(){	


sendRequest();

  function sendRequest(){
      $.ajax({      
		url: "subjective-exam-time-spend.php?eid=<?php echo $_GET['eid']?>&token=<?php echo $_GET['token'];?>",
        success: 
          function(data){
           $('#listposts').html(data); //insert text of test.php into your div
           
        },

        complete: function() {
       // Schedule the next request when the current one's complete
       setInterval(sendRequest, 45000); // The interval set to 5 seconds
     }

    });

  };







	document.onkeydown = function (e) {
        return (e.which || e.keyCode) != 116;
    };
	
	$(document).bind('contextmenu',function(e){
        e.preventDefault();
      });
		
   updateSummary();
    $(".display_question").each(function(e) {
           if (e != 0)
               $(this).hide();
       });
	
// for Next Button		
var i;
for (i = 1; i <= '<?php echo $count_questions_id;?>'; i++) {
//text += "The number is " + i + "<br>";


$("#next-"+ i).click(function(){
   		$("#prev-"+ i).show();
   		var  numberPlateId ="#"+"number-"+$(".display_question:visible").attr('id');
		
//alert(numberPlateId);
   		if(($(".display_question:visible table input:radio:checked").length == 0)&&($(".display_question:visible table input:checkbox:checked").length == 0))
   		$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('n-answered');
   		else
   		$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('q-answered');		
           if ($(".display_question:visible").next().length != 0)
			{
			   //alert();

			   next().fadeIn(1000).prev().hide();
               //$(".display_question:visible").next().fadeIn(1000).prev().hide();
			}
           else 
			{
               next().fadeIn(1000).prev().hide();
   			//$(this).hide();
           }
   		updateSummary();
           return false;
       });

	
}

  // for mark for review Button
var kk;
for (kk = 1; kk <= '<?php echo $count_questions_id;?>'; kk++) {
   	
   	$("#mnext-"+kk).click(function(){
   		$("#prev-"+kk).show();
   		
   		var  numberPlateId ="#"+"number-"+$(".display_question:visible").attr('id');
		
   
		 if(($(".display_question:visible table input:radio:checked").length == 0)&&($(".display_question:visible table input:checkbox:checked").length == 0))
		{					
   			$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('mns-answered');
		}
		else
		{			
   			$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('m-answered');
   		}


        if ($(".display_question:visible").next().length != 0)
		{	
			next().fadeIn(1000).prev().hide();
			//$(".display_question:visible").next().fadeIn(1000).prev().hide();
		}
        else
		{
			   
              //$(this).hide();
           }
   		updateSummary();
           return false;
       });

}


// for pervious Button
var jj;
for (jj = 1; jj <= '<?php echo $count_questions_id;?>'; jj++) {
   
       $("#prev-"+jj).click(function(){
   		$("#next").show();
           if ($(".display_question:visible").prev().length != 0)
               $(".display_question:visible").prev().fadeIn(1000).next().hide();
           else {
              
   			//$(this).hide();
           }
   		updateSummary();
           return false;
       });

}

 var tt;
for (tt = 1; tt <= '<?php echo $count_questions_id;?>'; tt++) {
	
   	  $("#clearAnswer-"+tt).click(function(){
   		//$("#next").show();
   		var  numberPlateId ="#"+"number-"+$(".display_question:visible").attr('id');
		
   		if($(".display_question:visible table input:radio:checked").length != 0)
   		{
   		$(".display_question:visible table input:radio:checked").removeAttr("checked");
   			$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('z-answered');
   		}
		else if ($(".display_question:visible table input:checkbox:checked").length != 0)
		{
			$(".display_question:visible table input:checkbox:checked").removeAttr("checked");
   			$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('z-answered');
		}
   		else
		  {
   			alert('<?php echo constant("TI_MAIN_EXAM_ERROR_NO_ANSWER_SELECTED")?>');
		  }
           
   		updateSummary();
           return false;
       });
   
}
    var mins=60;
   		 var sec = 60;
   		
   			//intilizetimer();



   
   });
   
   function showSubjectQuestions(id){
   $('.display_question').hide();
   $('#'+id+'_1').fadeIn(1000);
   }
   
   function showQuestion_tab(id){
   
   
   $('.display_question').hide();
   $(id).fadeIn(1000);
   }

   function showQuestion(id){
   
   $('.display_question').hide();
   $(id).fadeIn(1000);
   }
   
   function updateSummary()
   {
   	$(".am-answered").text($(".number-plate .m-answered").length);
   	$(".az-answered").text($(".number-plate .z-answered").length);
   	$(".an-answered").text($(".number-plate .n-answered").length);
   	$(".aq-answered").text($(".number-plate .q-answered").length);
	$(".amns-answered").text($(".number-plate .mns-answered").length);

	
   }
   

            $(document).ready(function () {
             liftoffTime = new Date("<?php echo $examfinishtime;?>");//finish time
            $("#maincount").countdown({
                until: liftoffTime,
                format: 'HMS',
                serverSync: serverTime,
                alwaysExpire: true,
                onExpiry: liftOff
            });
           function serverTime() {
                var time = null;
                $.ajax({
                    url: "/demo/ServerTimes",
                    async: false, dataType: 'text',
                    success: function (text) {
                        time = new Date(text);
                    }, error: function (http, message, exc) {
                        time = new Date();
                    }
                });
                return time;
            }

            function liftOff() {
                //window.location = 'result.php';

					alert('<?php echo constant("TI_EXAM_TIME_FINISH_ALERT");?>');
   					$('#finish').removeAttr('onclick');
   					$('#finish').click();
   					//$('form').submit();
					 document.getElementById("FinishExam").submit();
            }
        });

$.fn.timer22 = function( callback ) {
	callback = callback || function() {};
	return this.each(function() {
		var $timer = $( this ),
			$minutesEl = $timer.find( '.minutes' ),
			$secondsEl = $timer.find( '.seconds' ),
			interval = 1000,
			timer = null,
			start = <?php echo $beeptime;?>,
			minutesText = $minutesEl.text(),
			minutes = ( minutesText[0] == '0' ) ? minutesText[1] : minutesText[0],
			m = Number( minutes );
			
			timer = setInterval(function() {
				start--;
				if( start == 0 ) {
					start = 60;
					
					$secondsEl.text( '00' );
					
					m--;
					
					if( m == 0 ) {
						clearInterval( timer );
						$minutesEl.text( '00' );
						callback();
						
					}
				} else {
				
					if( start >= 10 ) {
				
						$secondsEl.text( start.toString() );
				
					} else {
				
						$secondsEl.text( '0' + start.toString() );
					
				
					}
					if( minutes.length == 2 ) {
						$minutesEl.text( m.toString() );
					} else {
						if( m == 1 ) {
							$minutesEl.text( '00' );	
						} else {
							$minutesEl.text( '0' + m.toString() );
						}
					}
				
				}
			
			}, interval);
	
	});

};

$(function() {
	$( '.timer22' ).timer22(function() {
		//document.getElementById( 'timer-beep' ).play();
		responsiveVoice.speak("Ten Minuts Left", "UK English Male", {pitch: 1},{rate: 1},{volume: 1});



	});

});


                    </script> 
	   
		   
	   
		   

    <?php include("copyright.php");?>         
	</div>

</body>
 <link href="css/question.css" media="screen" rel="stylesheet" type="text/css" />
</html>