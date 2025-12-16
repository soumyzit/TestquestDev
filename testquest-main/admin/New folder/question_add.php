<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
		if (isset($_POST['submit']) and $_POST['s_id']!="") 
		{ 				}
		if(!empty($_GET['subjects_id']))
		{
			$subjects_id= decrypt_string($_GET['subjects_id']);
		}

	
?>











<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"> <i class="icon-question-sign"></i><?php echo constant('TI_MAIN_HEADING_VIEWQUESTION');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING3_VIEWQUESTION');?></a>
					</li>
					
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
		<?php include("message.php");?>
				<div class="tab-pane active" id="add" style="padding: 5px">
				  <form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">	
				<div class="padded">  
					<div class="control-group">
						<label class="control-label"></label>
						<div class="controls">
							<div class="box closable-chat-box">
								<div class="box-content padded"></div>									
							</div>
						</div>
					</div>					 
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTION');?></label>
						<div class="controls">
						<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						<div class="box closable-chat-box">
							<div class="box-content">
								<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
								<div class="chat-message-box">

										<textarea  name="question[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION');?>"></textarea>
										<script>
										CKEDITOR.replace( "question[<?php echo $languages[$i]['id'];?>]");
										 CKEDITOR.config.allowedContent = true;
										</script> 


								</div>
								
							</div>
						</div>

						<?php														 
						}
						?>
						</div>
					</div>	
				</div>








				
			   <div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_ANSWER_TYPE');?></label>
						<div class="controls">
						 <select name="typeofquestion" class="validate[required]"  onchange="showDiv(this)" id="pr_bookingtype">
							<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_QUESTION_SELECT_ANSWER_TYPE');?></option>
							<option value="Single"><?php echo constant('TI_DROPDOWN_VIEWQUESTION_SINGLE_SELECTION');?></option>
							<option value="Multiple"><?php echo constant('TI_DROPDOWN_VIEWQUESTION_MULTIPLE_SELECTION');?></option>  	
							<option value="TrueFalse"><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TRUEFALSE_SELECTION');?></option> 
						</select> 
						</div>
					</div>
				</div>
				<div id="hidden_div_single" style="display: none;">
					<div class="padded">                   
					<div class="control-group">
					<div><?php echo constant('TI_LABEL_VIEWQUESTION_ENTER_CHOICES');?></div>
					<div class="CSSTableGenerator" >
					<table >
					<tr>
					<td>
					<?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?>  
					</td>
					<td >
					<?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?> 
					</td>
					<td>
					<?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?>
					</td>
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_A');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="A"></div></td>   
					<td>					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_a" class="validate[required]" rows="5" placeholder="Add Choices A"></textarea>
								<script>
								CKEDITOR.replace( 'option_a' );
								 CKEDITOR.config.allowedContent = true;
								</script>

							</div>
						</div>
					</div>					
					</td>   
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_B');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="B"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_b" class="validate[required]" rows="5" placeholder="Add Choices B"></textarea>
								<script>
								CKEDITOR.replace( 'option_b' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					
					</td>   
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_C');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="C"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_c" class="validate[required]" rows="5" placeholder="Add Choices C"></textarea>
								<script>
								CKEDITOR.replace( 'option_c' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>  
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_D');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="D"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_d" class="validate[required]" rows="5" placeholder="Add Choices D"></textarea>
								<script>
								CKEDITOR.replace( 'option_d' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_E');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="E"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_e" class="validate[required]" rows="5" placeholder="Add Choices E"></textarea>
								<script>
								CKEDITOR.replace( 'option_e' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_F');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="F"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_f" class="validate[required]" rows="5" placeholder="Add Choices F"></textarea>
								<script>
								CKEDITOR.replace( 'option_f' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_G');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="G"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_g" class="validate[required]" rows="5" placeholder="Add Choices G"></textarea>
								<script>
								CKEDITOR.replace( 'option_g' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_H');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="H"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_h" class="validate[required]" rows="5" placeholder="Add Choices H"></textarea>
								<script>
								CKEDITOR.replace( 'option_h' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_I');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="I"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="option_i" class="validate[required]" rows="5" placeholder="Add Choices I"></textarea>
								<script>
								CKEDITOR.replace( 'option_i' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_J');?></div></td>
					<td><div><input type="radio" name="correct_ans" value="J"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								<!-- 
								<textarea  name="option_j" class="validate[required]" rows="5" placeholder="Add Choices J"></textarea>
								<script>
								CKEDITOR.replace( 'option_j' );
								</script> -->
<select name="numDep" id="dropdown">
    <option value="">Please Select</option>
    <option value="0">0</option>
    <option value="1">1</option>
    <option value="2">2</option>
	<option value="3">3</option>
	<option value="4">4</option>
	<option value="5">5</option>
	<option value="6">6</option>
	
	
	</select>
<div id="textboxDiv"></div>
<script type="text/javascript">
$(document).ready(function() {
    $("#dropdown").change(function() {
        var selVal = $(this).val();
        $("#textboxDiv").html('');
        if(selVal > 0) {
            for(var i = 1; i<= selVal; i++) {
                $("#textboxDiv").append('<input type="text" name="textVal[]" value="" />');
            }
        }
    });
});
</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					</table>
					</div>
					</div>
					</div>
				</div>
				<div id="hidden_div_multiple" style="display: none;">
					<div class="padded">                   
					<div class="control-group">
					<div><?php echo constant('TI_LABEL_VIEWQUESTION_ENTER_CHOICES');?></div>
					<div class="CSSTableGenerator" >
					<table >
					<tr>
					<td>
					<?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?>  
					</td>
					<td >
					<?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?> 
					</td>
					<td>
					<?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?>
					</td>
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_A');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_A" value="A"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_a" class="validate[required]" rows="5" placeholder="Add Choices A"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_a' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					
					</td>   
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_B');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_B" value="B"></div></td>   
					<td>
					
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_b" class="validate[required]" rows="5" placeholder="Add Choices B"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_b' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>   
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_C');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_C" value="C"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_c" class="validate[required]" rows="5" placeholder="Add Choices C"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_c' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>  
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_D');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_D" value="D"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_d" class="validate[required]" rows="5" placeholder="Add Choices D"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_d' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_E');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_E" value="E"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_e" class="validate[required]" rows="5" placeholder="Add Choices E"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_e' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_F');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_F" value="F"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_f" class="validate[required]" rows="5" placeholder="Add Choices F"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_f' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_G');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_G" value="G"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_g" class="validate[required]" rows="5" placeholder="Add Choices G"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_g' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_H');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_H" value="H"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_h" class="validate[required]" rows="5" placeholder="Add Choices H"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_h' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_I');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_I" value="I"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_i" class="validate[required]" rows="5" placeholder="Add Choices I"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_i' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					<tr>
					<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_J');?></div></td>
					<td><div><input type="checkbox" name="correct_ans_J" value="J"></div></td>   
					<td>
					<div class="box closable-chat-box">
						<div class="box-content">
							<div class="chat-message-box">
								
								<textarea  name="check_option_j" class="validate[required]" rows="5" placeholder="Add Choices J"></textarea>
								<script>
								CKEDITOR.replace( 'check_option_j' );
								 CKEDITOR.config.allowedContent = true;
								</script>
							</div>
						</div>
					</div>	
					</td>          
					</tr>
					</table>
					</div>
					</div>
					</div>
				</div>	
				<div id="hidden_div_truefalse" style="display: none;">
				
					<div class="padded">                   
						<div class="control-group">
							<div><?php echo constant('TI_LABEL_VIEWQUESTION_ENTER_CHOICES');?></div>
							<div class="CSSTableGenerator" >
								<table >
									<tr>
										<td>
											<?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?>  
										</td>
										<td >
											<?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?> 
										</td>
										<td>
										<?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?>
										</td>
									</tr>
									<tr>
										<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_A');?></div></td>
										<td><div><input type="radio" name="correct_ans" value="A"></div></td>   
										<td>					
											<div class="box closable-chat-box">
											<div class="box-content">
											<div class="chat-message-box">

											<textarea  name="truefalse_option_a" class="validate[required]" rows="5" placeholder="Add Choices A"></textarea>
											<script>
											CKEDITOR.replace( 'truefalse_option_a');
											 CKEDITOR.config.allowedContent = true;
											</script>
											</div>
											</div>
											</div>					
										</td>   
									</tr>
									<tr>
										<td><div><?php echo constant('TI_LABEL_QUESTION_CHOICES_B');?></div></td>
										<td><div><input type="radio" name="correct_ans" value="B"></div></td>   
										<td>
											<div class="box closable-chat-box">
											<div class="box-content">
											<div class="chat-message-box">

											<textarea  name="truefalse_option_b" class="validate[required]" rows="5" placeholder="Add Choices B"></textarea>
											<script>
											CKEDITOR.replace( 'truefalse_option_b' );
											 CKEDITOR.config.allowedContent = true;
											</script>
											</div>
											</div>
											</div>	
										</td>   
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></label>
						<div class="controls">
							<input type="text" class="validate[required,custom[integer]]" name="marks" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>"/>
						</div>
					</div>
				</div>		
				<div class="form-actions">
					<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_VIEWQUESTION_ADD_QUESTION');?></button>
					<input type="hidden" value="Add Question" name="submit">
					<input type="hidden" value="<?php echo $s_id;?>" name="s_id">
					
				</div>
                 </form>                
                </div>                
			</div>
		
            
		</div>
	</div>
</div>
  </div>       
<?php include("copyright.php");?>           
</div>
</div>
</body> 
</html>