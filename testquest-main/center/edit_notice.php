<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
if(isset($_POST['submit'])&& $_POST['notice_id']!="")
{	
	$notice_id=decrypt_string($_POST['notice_id']);
	$notice_date = isset($_POST['notice_date'])? $_POST['notice_date']: false;	
	if($notice_date!="")
	{
		$dobexplode=explode("/",$notice_date);
		$dob_day=$dobexplode[1];
		$dob_month=$dobexplode[0];
		$dob_year=$dobexplode[2];
		$notice_date_from=$dob_year.'-'.$dob_month.'-'.$dob_day;
	}

	$query_update_notice = mysqli_query($con,"update notice set notice_date='".$notice_date_from."' where notice_id='".$notice_id."'"); 
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
	{	

		$query_update_subcategory_desc = mysqli_query($con,"UPDATE notice_description SET notice_subject='".mysqli_real_escape_string($con,$_POST['notice_subject'][$languages[$i]['id']])."', notice='".mysqli_real_escape_string($con,$_POST['notice'][$languages[$i]['id']])."' where notice_id='".$notice_id."' and languages_id='".$languages[$i]['id']."'");  
    }	
	if($query_update_notice)
	{
		$message_success .=constant('TI_MESSAGE_NOTIC_SUCCESSFULLY_EDIT') ;;
	}
	else
	{
		$error .= constant('TI_MESSAGE_NOTICE_ERROR') ;
	}
	
}
if($_GET['notice_id']!="")
{
	$notice_id=decrypt_string($_GET['notice_id']);
	$query=mysqli_query($con,"select * from notice where notice_id='".$notice_id."'");	
	$result=mysqli_fetch_array($query);

	if($result['notice_date']!="")
	{
		$date=explode("-",$result['notice_date']);    
		$date_day=$date[2];
		$date_month=$date[1];
		$date_year=$date[0];
		$date_edit_notice=$date_month.'/'.$date_day.'/'.$date_year;
	}
}

?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-edit"></i><?php echo constant('TI_MAIN_HEADING_NOTICE');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-wrench"></i><?php echo constant('TI_SUB_HEADING1_NOTICE');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_NOTICE_NOTICE_SUBJECT');?> </label>
                                <div class="controls">
                                <?php
								for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
								{
									if($_GET['notice_id']!="")
									{
										$notice_id=decrypt_string($_GET['notice_id']);
										$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM notice_description where notice_id='".$notice_id."' and languages_id='".$languages[$i]['id']."'"));

									}
								?>                                   

									<input type="text" class="validate[required]" name="notice_subject[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_NOTICE_SUBJECT');?>" value="<?php echo $query_result['notice_subject']?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>


								<?php } ?>
                                </div>
                            </div>	
							
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_NOTICE_DATE');?></label>
                                <div class="controls">
                                    <input type="text" name="notice_date"  class="validate[required,custom[dateFormat]] datepicker" value="<?php echo $date_edit_notice;?>"  placeholder="<?php echo constant('TI_PLACEHOLDER_NOTICE_DATE');?>"/>
                                </div> 
                            </div>

                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_NOTICE_NOTICE');?></label>
                                <div class="controls">
                                     <div class="box closable-chat-box">
                                        <div class="box-content">
                                               <?php
											for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
											{
												if($_GET['notice_id']!="")
												{
												$notice_id=decrypt_string($_GET['notice_id']);
												$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM notice_description where notice_id='".$notice_id."' and languages_id='".$languages[$i]['id']."'"));

												}
											?>  
											<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
											<div class="chat-message-box">

											<textarea rows="5" cols="50" name="notice[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_NOTICE_NOTICE');?>"><?php echo $query_result['notice'];?></textarea>
											</div>	<br/>
											<?php } ?>  
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


						<div class="form-actions">
							<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_NOTICE_EDIT_NOTICE');?></button>


							<a href="notice.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
							<input type="hidden" value="Edit Notice" name="submit">
							<input type="hidden" value="<?php echo encrypt_string($result['notice_id']);?>" name="notice_id">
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