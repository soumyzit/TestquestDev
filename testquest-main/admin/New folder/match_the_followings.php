<?php
include('include/configure.php');
$languages = get_languages();
$total_options=$_GET['total_options']+1;
?>
<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS');?></label>
		<div class="controls">
<table cellpadding="0" cellspacing="0" border="0" class="QuestionTableGenerator responsive">
							
							<?php
							for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
							{
								if($i==0)
							?>
								<tr><td>
									
									
									
									<?php echo constant('TI_LABEL_VIEWQUESTION_LEFT_TITLE');?><br/><input type="text" class="validate[required]" name="left_title[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_LEFT_TITLE');?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/></td>

									<td><?php echo constant('TI_LABEL_VIEWQUESTION_RIGHT_TITLE');?><br/><input type="text" class="validate[required]" name="right_title[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_RIGHT_TITLE');?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/></td>									<td></td>
								 
									
								</tr>
							<?php														 
							}
							?>




<?php
for ($j = 1, $r = $total_options; $j < $r; $j++) 
{
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
	?>
		<tr>
			<td> <?php echo constant('TI_LABEL_VIEWQUESTION_LEFT_OPTION').$j;?><br/><input type="text" class="validate[required]" name="option_left_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_LEFT_OPTION').$j;?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/></td>

			<td><?php echo constant('TI_LABEL_VIEWQUESTION_RIGHT_OPTION').$j;?><br/><input type="text" class="validate[required]" name="option_right_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_RIGHT_OPTION').$j;?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/></td>


			<td>
			<?php if($i==0){?>
			<?php echo constant('TI_LABEL_VIEWQUESTION_ANSWER_OPTION').$j;?><br/>
			
			<select name="answer_option_<?php echo $j;?>">
			<?php 
				for ($k = 1, $l = $total_options; $k < $l; $k++)
				{
				?>
					<option value="<?php echo $k;?>"><?php echo $k;?></option>
				<?php
				}
				
			?>
			</select>			
			
			<!-- <input type="text" class="validate[required]" name="answer_option_<?php echo $j;?>" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_ANSWER_OPTION'). $j;?>"/> -->
			<?php }?>
			
			</td>
		 
			
		</tr>
	<?php														 
	}
}
?>

								
							
						</table>
						</div>
					</div>