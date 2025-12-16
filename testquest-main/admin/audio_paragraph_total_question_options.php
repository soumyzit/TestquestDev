<?php
include('include/configure.php');
$languages = get_languages();
$answer_type=$_GET['answer_type'];
$total_questions=$_GET['total_questions']+1;
$total_options=$_GET['total_options']+1;

if($answer_type=='101')//Radio Button Type
{
	
	for ($j = 1, $r = $total_questions; $j < $r; $j++) 
	{
	?>
		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
		<tr>
		<td>
		<?php 
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
			{
			?>
				
				

				<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION')."&nbsp;".$j;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

				<div class="chat-message-box">
				<textarea rows="5" cols="50" name="question_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>"></textarea>
				</div>		
					

			
				
			<?php														 
			}
			?>
		</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						

						<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT')."&nbsp;".$j;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

						<div class="chat-message-box">
							<textarea  name="hint_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>"></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						

						<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION')."&nbsp;".$j;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="explanation_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>"></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q < $m; $q++) 
				{
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center"><input type="radio" name="Answer_<?php echo $j;?>" value="<?php echo $q;?>"></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
	
				?>
				
					<td>
						<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?><i class="icon-long-arrow-right"></i><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
						<textarea rows="5" cols="50" name="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"></textarea>
						</div>	
						
					</td>
				
				<?php 
					}
						?>
							</tr>
							
							</table><!-- second end -->
						<?php
				}?>
			
		</td>
		</tr>
		<tr>
		<td>
		<input type="text" class="validate[required,custom[integer]]" name="marks_<?php echo $j;?>" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>"/>
		</td>
		</tr>
	</table>
	</div>
					</div>
		<br><br>
	
	
	
	
	
<?php }

}


 if($answer_type=='102')//Check Box Button Type
{
	for ($j = 1, $r = $total_questions; $j < $r; $j++) 
	{
	?>
		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
		<tr>
		<td>
		<?php 
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
			{				
			?>
				
							
				<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').'&nbsp;'.$j;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
				<div class="chat-message-box">

				<textarea rows="5" cols="50" name="question_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>"></textarea>
				</div>		
				
			<?php														 
			}
			?>
		</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{
								
						?>
					

						<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').'&nbsp;'.$j;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="hint_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>"></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{
							
						?>
						<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION')."&nbsp;".$j;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="explanation_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>"></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q < $m; $q++) 
				{
					
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center"><input type="checkbox" name="Answer_<?php echo $j;?>_<?php echo $q;?>" value="<?php echo $q;?>"></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
						
	
				?>
				
					<td>
						<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?><i class="icon-long-arrow-right"></i><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
						<textarea rows="5" cols="50" name="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"></textarea>
						
					</td>
				
				<?php 
					}
						?>
							</tr>
							
							</table><!-- second end -->
						<?php
				}?>
			
		</td>
		</tr>
		<tr>
		<td>
	
		 <input type="text" class="validate[required,custom[integer]]" name="marks_<?php echo $j;?>" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>" />
		</td>
		</tr>
	</table>
	</div>
					</div>
		<br><br>
	
	
	
	
	
<?php }

}
 ?>