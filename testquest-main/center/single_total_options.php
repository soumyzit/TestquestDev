<?php
include('include/configure.php');
$languages = get_languages();
$total_options=$_GET['total_options']+1;
?>



		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_OPTIONS');?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
	
		
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q < $m; $q++) 
				{
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center"><input type="radio" name="Answer" value="<?php echo $q;?>"></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
	
				?>
				
					<td>
						


					<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
					<div class="chat-message-box">

					<textarea rows="5" cols="50" name="option_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"></textarea>
						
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
		
	</table>
	</div>
					</div>
		<br><br>
	
	
	
	
	
