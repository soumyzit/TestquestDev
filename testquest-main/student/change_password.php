<?php
include('include/configure.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
//print_R($_SESSION);
$message_success="";
$error="";
if (isset($_POST['submit'])) 
   {
	 
		if((!isset($_POST['old_pass'])) || (empty($_POST['old_pass']))){
			$error .=  constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_CURRENT_PASSWORD_EMPTY');
		} elseif ((!isset($_POST['new_pass'])) || (empty($_POST['new_pass']))) {
			$error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_NEW_PASSWORD_EMPTY');
		} elseif((!isset($_POST['con_pass'])) || (empty($_POST['con_pass']))) {
			$error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_CONFIRM_PASSWORD_EMPTY');
		} elseif($_POST['new_pass'] != $_POST['con_pass']) {
			$error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_PASSWORD_MATCH');
		 
		}
		else
	    {
			$student_id=$_SESSION['student_id'];
			$old_pass = encrypt($_POST['old_pass']);
			$new_pass = $_POST['new_pass'];
			$con_pass = $_POST['con_pass'];
			if($new_pass == $con_pass)
			{
				$query = "SELECT * from student WHERE encrypt_password ='".$old_pass."' AND student_id='".$student_id."'";	
				$result_set = mysqli_query($con,$query);
				if(mysqli_num_rows($result_set) == 1) 
				{
					$query = "UPDATE student SET password='".$_POST['new_pass']."', encrypt_password ='".encrypt($_POST['new_pass'])."' WHERE student_id='".$student_id."' ";					
					$result = mysqli_query($con,$query);
					if ($result) 
					{
							$message_success .=  constant('TI_MESSAGE_CHANGEPASSWORD_SUCCESSFULLY');
							session_destroy();	
							redirect_to('index.php?log=1');
							exit;
					} 
					else
					{
					 $error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR');
					 $error .=  mysqli_error($con);
					}
				}
			  else 
			   {
				$error .= constant('TI_MESSAGE_CHANGEPASSWORD_CURRENT_PASSWORD_WRONG');
			   }
			}
			else
			{
				$error .=  mysqli_error($con);
			}
	   }	

	} 
	
?>
 <div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-edit"></i>
                         <?php echo constant('TI_MAIN_HEADING_CHANGEPASSWORD');?> </h3>
                    </div>

                </div>
            </div>
        </div>
                       
                    <div class="container-fluid padded">
<div class="box">
	<div class="box-header">
    
		<ul class="nav nav-tabs nav-tabs-left">

			<li class="active">
            	<a href="#list" data-toggle="tab"><i class="icon-lock"></i> 
					<?php echo constant('TI_SUB_HEADING1_CHANGEPASSWORD');?></a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
	<?php include("message.php");?>
		<div class="tab-content">
			<div class="tab-pane box active" id="list" style="padding: 5px">
                <div class="box-content padded">
					<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
			
		
							 <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CHANGEPASSWORD_CURRENT_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" class="validate[required]" name="old_pass" value=""/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CHANGEPASSWORD_NEW_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" class="validate[required]" name="new_pass" value=""/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CHANGEPASSWORD_CONFIRM_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" class="validate[required]" name="con_pass" value=""/>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CHANGEPASSWORD_UPDATE_PASSWORD');?></button>
								<input type="hidden" value="Add new user" name="submit">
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