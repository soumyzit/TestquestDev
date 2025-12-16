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
		{ 
		}
		if(!empty($_GET['subjects_id']))
		{
			$subjects_id= decrypt_string($_GET['subjects_id']);
		}

	
?>

<script>
 function getXMLHTTP() { 
		var xmlhttp=false;	
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}
		 	
		return xmlhttp;
    }
	
	function getOptions(total_options) {		
		
		var strURL="match_the_followings.php?total_options="+total_options;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('total_options_show').innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}
	
</script>  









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
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING3_VIEWQUESTION').constant('TI_SUB_HEADING3_VIEWQUESTION_TYPE_1');?></a>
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
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></label>
						<div class="controls">
						<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
							<div class="box closable-chat-box">
								<div class="box-content">
									<div class="chat-message-box">
										<textarea  name="hint[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT');?>"></textarea>
										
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
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></label>
						<div class="controls">
						<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
							<div class="box closable-chat-box">
								<div class="box-content">
									<div class="chat-message-box">
										<textarea  name="explanation[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION');?>"></textarea>
										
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
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></label>
						<div class="controls">
							<select name="difficulty_level">								
								<option value="Easy"><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_EASY');?></option>
								<option value="Medium"><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM');?></option>
								<option value="Hard"><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_HARD');?></option>
							</select>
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

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_TOTAL_OPTIONS');?></label>
						<div class="controls">
								<select name="total_options" onChange="getOptions(this.value)">
									<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_OPTIONS');?></option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
									<option value="6">6</option>
									<option value="7">7</option>
									<option value="8">8</option>
									<option value="9">9</option>
									<option value="10">10</option>
									
								</select>
						</div>
					</div>
				</div>	
				

				<div class="padded">                   
					<div class="control-group" id="total_options_show">
						
					</div>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_VIEWQUESTION_ADD_QUESTION');?></button>
					<input type="hidden" value="Add Question" name="submit">
					<input type="hidden" value="<?php echo $_REQUEST['subjects_id'];?>" name="s_id">
					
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