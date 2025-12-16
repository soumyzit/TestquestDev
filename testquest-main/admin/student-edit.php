<?php
include('include/configure.php');
if(!in_array("11", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
if(isset($_POST['submit']) && $_POST['student_id']!="")
{	
	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;	
	$subcategories_id = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: false;	
	$first_name = isset($_POST['first_name'])? $_POST['first_name']: false;	
	$second_name = isset($_POST['second_name'])? $_POST['second_name']: false;	
	$surname_name = isset($_POST['surname_name'])? $_POST['surname_name']: false;	
	$birth_date = isset($_POST['birth_date'])? $_POST['birth_date']: false;
	$center_id = isset($_POST['center_id'])? $_POST['center_id']: false;	
	$country = isset($_POST['country'])? $_POST['country']: false;	
	$state = isset($_POST['state'])? $_POST['state']: false;	
	$email_address = isset($_POST['email_address'])? $_POST['email_address']: false;	
	$username = isset($_POST['username'])? strtolower($_POST['username']): false;	
	
	
	$password = isset($_POST['password'])? $_POST['password']: false;	
	$encrypt_password = isset($_POST['password'])? password_hash($_POST['password'], PASSWORD_DEFAULT): false;
	
	$mail_activation=isset($_POST['mail_activation'])? $_POST['mail_activation']: false;
	
	
	
	$student_id = isset($_POST['student_id'])? decrypt_string($_POST['student_id']): false;

	
	if(!empty($birth_date))
	{		
		$birthdat_date_create=date_convert($birth_date);
	}

	$query_select_student=mysqli_query($con,"SELECT * FROM student where email_address='".$email_address."'");
	if(mysqli_num_rows($query_select_student)>0)
	{

		$query_update_mysql_student=mysqli_query($con,"update student set category_id='{$category_id}', subcategories_id='{$subcategories_id}', first_name='{$first_name}',second_name='{$second_name}', surname_name='{$surname_name}',birth_date='{$birthdat_date_create}',center_id='{$center_id}',country='{$country}',state='{$state}',password='{$password}',encrypt_password='{$encrypt_password}',mail_activation='{$mail_activation}' where student_id='".$student_id."'");
		if(!empty($_FILES['avatar']['name']))
		{		
			$img_dir="../images/student/avatar/";	
			list($width, $height, $type, $attr) = getimagesize($_FILES["avatar"]['tmp_name']);
			if($width<='200' && $height<='200')
			{
				$img = explode('.', $_FILES['avatar']['name']);	

				$img_type=$img[1];//image type(like jpg.png,gif,bmp)
				$extension_type = strtolower($img_type);

				if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
				{
					if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
					{
						$random_digit=rand(0000,9999);
						$imageNewname=$random_digit.$_FILES['avatar']['name'];
						$originalImage=$img_dir.$imageNewname;
						$fileupload=move_uploaded_file ($_FILES['avatar']['tmp_name'],$originalImage);
						if($fileupload)
						{
							$query_update_center_logo=mysqli_query($con,"update student set avatar='".$imageNewname."' where student_id='".$student_id."'");
						}
					}
				}
			}
		}
		if($query_update_mysql_student)
		{			
			$message_success .=constant('TI_MESSAGE_STUDENT_SUCCESSFULLY_EDIT');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_STUDENT_EDIT_ERROR');
		}
		
	}
	else
	{	
		$query_update_mysql_student=mysqli_query($con,"update student set category_id='{$category_id}', subcategories_id='{$subcategories_id}', first_name='{$first_name}',second_name='{$second_name}', surname_name='{$surname_name}',birth_date='{$birthdat_date_create}',center_id='{$center_id}',country='{$country}',state='{$state}',email_address='{$email_address}',password='{$password}',encrypt_password='{$encrypt_password}',mail_activation='{$mail_activation}' where student_id='".$student_id."'");
		if(!empty($_FILES['avatar']['name']))
		{		
			$img_dir="../images/student/avatar/";	
			list($width, $height, $type, $attr) = getimagesize($_FILES["avatar"]['tmp_name']);
			if($width<='200' && $height<='200')
			{
				$img = explode('.', $_FILES['avatar']['name']);	

				$img_type=$img[1];//image type(like jpg.png,gif,bmp)
				$extension_type = strtolower($img_type);

				if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
				{
					if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
					{
						$random_digit=rand(0000,9999);
						$imageNewname=$random_digit.$_FILES['avatar']['name'];
						$originalImage=$img_dir.$imageNewname;
						$fileupload=move_uploaded_file ($_FILES['avatar']['tmp_name'],$originalImage);
						if($fileupload)
						{
							$query_update_center_logo=mysqli_query($con,"update student set avatar='".$imageNewname."' where student_id='".$student_id."'");
						}
					}
				}
			}
		}
		if($query_update_mysql_student)
		{			
			$message_success .=constant('TI_MESSAGE_STUDENT_SUCCESSFULLY_EDIT');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_STUDENT_EDIT_ERROR');
		}
	}		
		
	
	
}
if(!empty($_GET['sid']))
{
	$student_id=decrypt_string($_GET['sid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$student_id."'"));
	if($query_result['birth_date']!="")
	{
		$exam_date=date_convert_fech_calender($query_result['birth_date']);		
	}
}
?>
		<script type="text/javascript">

$(document).ready(function() {
	$('#Loading').hide();    
});

function check_username(){

	var username = $("#username_check").val();
	if(username.length > 2){
		$('#Loading').show();
		$.post("check_student_name_availablity.php", {
			username: $('#username_check').val(),
		}, function(response){
			$('#Info').fadeOut();
			 $('#Loading').hide();
			setTimeout("finishAjax('Info', '"+escape(response)+"')", 450);
		});
		return false;
	}
}

function finishAjax(id, response){
 
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn(1000);
} 

</script>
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
	
	function getState(country_id) {		
		
		var strURL="state_find.php?country_id="+country_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('statediv').innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}
	function getSubcategory(category_id) {		
		
		var strURL="sub-category-find.php?category_id="+category_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subcategorydiv').innerHTML=req.responseText;						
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
					<h3 class="title"><i class="icon-male"></i><?php echo constant('TI_MAIN_HEADING_STUDENT');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_STUDENT');?></a>
					</li>
				</ul>
				<div style="float:right;margin-top:3px;margin-right:3px"><a href="student.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
                       <div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_CATEGORY_NAME');?></label>
                                <div class="controls">

									<select name="category_id" class="chzn-select" onChange="getSubcategory(this.value)">
									<option><?php echo constant('TI_DROPDOWN_EXAM_CATEGORY_NAME');?></option>  
									<?php

									$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$query_general_setting['g_language_default_id']."' and categories_status=1");
									while($result_category=mysqli_fetch_array($query))
									{
									?>
										<option value="<?php echo $result_category['categories_id'];?>" <?php if($result_category['categories_id']==$query_result['category_id']){echo "selected='selected'";}?>><?php echo $result_category['categories_name'];?></option>
											
									<?php }?>
                                                
                                    </select>
                                </div>
                            </div>
						</div>
					

						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUB_CATEGORY_NAME');?></label>
								 <div class="controls" id="subcategorydiv">
									<select name="subcategories_id" class="chzn-select">
									<?php
									$query_subcategory=mysqli_query($con,"SELECT subcategories.subcategories_id, subcategories.subcategories_status, subcategories.subjects_id, subcategories.categories_id, subcategories_description.subcategories_name, subcategories_description.languages_id FROM subcategories INNER join subcategories_description ON subcategories.subcategories_id = subcategories_description.subcategories_id where languages_id='".$_SESSION['admin_languages_id']."' and subcategories_status=1");
									?>
									<option ><?php echo constant('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY');?></option>
									<?php while($row=mysqli_fetch_array($query_subcategory)) { ?>
									<option value="<?php echo $row['subcategories_id']?>" <?php if($row['subcategories_id']==$query_result['subcategories_id']){echo 'selected="selected"';}?>><?php echo $row['subcategories_name'];?></option>
									<?php } ?>		
									</select>
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_FIRST_NAME');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="first_name" value="<?php echo $query_result['first_name']?>"/>						
								</div>
							</div>
						</div>



						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SECOND_NAME');?></label>
								<div class="controls">						
								<input type="text" class="" name="second_name" value="<?php echo $query_result['second_name']?>"/>						
								</div>
							</div>
						</div>

						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SURNAME');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="surname_name" value="<?php echo $query_result['surname_name']?>"/>						
								</div>
							</div>
						
						<div class="control-group">
							<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_AVATAR');?></label>
							<div class="controls" >
								<input type="file" class="" name="avatar" id="imgInp"/><br><b><?php echo constant('TI_INFORMATION_CENTER_AVATAR_LOGO');?></b>
							</div>
						</div>
						<?php if(!empty($query_result['avatar'])){?>
						<div class="control-group">
							<label class="control-label"></label>
							<div class="controls" style="width:210px;">
								<img id="blah" src="../images/student/avatar/<?php echo $query_result['avatar'];?>" alt="avatar" height="100" />
							</div>
						</div>
						<?php }?>
						</div>
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_DATEOFBIRTH');?></label>
								<div class="controls">
								 
									<input type="text" name="birth_date"  value="<?php echo $exam_date;?>"class="validate[required,custom[dateFormat]] datepicker"/>
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_NAME_OF_INSTITUTION');?></label>
								<div class="controls">
									<select name="center_id" class="validate[required]">
									<option value=""><?php echo constant('TI_DROPDOWN_REGISTRATION_CENTER_NAME');?></option> 
									<?php $query_center=mysqli_query($con,"select * from center where status=1");
										  while($center_result=mysqli_fetch_array($query_center))
										  {
											$query_country=mysqli_fetch_array(mysqli_query($con,"select * from country where country_id='".$center_result['country']."'"));

											$query_zone=mysqli_fetch_array(mysqli_query($con,"select * from zone where zone_id='".$center_result['state']."' and country_id='".$center_result['country']."'"));

											  ?>
												<option value="<?php echo $center_result['center_id'];?>" <?php if($center_result['center_id']==$query_result['center_id']){echo "selected='selected'";}?>><?php echo $center_result['institution_name'].'('.$query_zone['name'].', '.$query_country['name'].')';?></option>
													
										<?php }?>
									</select>
								</div>
							</div>
						</div>											

						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_COUNTRY');?></label>
								<div class="controls">
									<?php 
									$query_country=mysqli_query($con,"select * from country where status=1");
									?>
									<select name="country" onChange="getState(this.value)">
									<option value=""><?php echo constant("TI_DROPDOWN_STUDENT_PROFILE_STUDENT_COUNTRY")?></option>
									<?php
									while($res_country=mysqli_fetch_array($query_country))
									{
										?>
										<option value="<?php echo $res_country['country_id'];?>" <?php if($res_country['country_id']==$query_result['country']){echo "selected='selected'";}?>><?php echo $res_country['name']; ?></option>
										<?php
									}
									?>
									</select>
								</div>
							</div>
						</div>
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_COUNTY_STATE');?></label>
								<div class="controls" id="statediv">									
									<?php
									$query_state=mysqli_query($con,"select * from zone where country_id='".$query_result['country']."' and status=1");?>

									<select name="state"  class="validate[required]">	
										<option value=""><?php echo constant('TI_DROPDOWN_STUDENT_SELECT_ZONE');?></option>
										<?php
										while($res_state=mysqli_fetch_array($query_state))
										{
											?>
											<option value="<?php echo $res_state['zone_id'];?>" <?php if($res_state['zone_id']==$query_result['state']){echo "selected='selected'";}?>><?php echo $res_state['name']; ?></option>
											<?php
										}
										?>
									</select>
								</div>
							</div>
						</div>

						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_EMAIL_ADDRES');?></label>
								<div class="controls">
									<input type="text" class="validate[required,custom[email]]" name="email_address" value="<?php echo $query_result['email_address']?>"/>
								</div>
							</div>
						</div>


						<!--<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_USERNAME');?></label>
								<div class="controls">
								<div id="Info"></div>									
								   <input type="text" name="username" value="<?php echo $query_result['username']?>" class="validate[required,minSize[8]]" onblur="return check_username();" id="username_check"/><span id="Loading"><img src="img/loader.gif" alt="" /></span>
								</div>
							</div>
						</div>-->
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_PASSWORD');?></label>
								<div class="controls">
									<input type="text" name="password" class="validate[required]" value="<?php echo $query_result['password']?>"/>
								</div>
							</div>
						</div>	
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo "Activate Email (1-Yes/0-No)";?></label>
								<div class="controls">
									<input type="text" name="mail_activation" class="validate[required]" value="<?php echo $query_result['mail_activation']?>"/>
								</div>
							</div>
						</div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_STUDENT_EDIT_STUDENT');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
							<input type="hidden" value="<?php echo $_GET['sid'];?>" name="student_id">
                        </div>
                    </form>                
                </div>                
			</div>
			<!----CREATION FORM ENDS--->
            
		</div>
	</div>
</div>
</div>       
           <?php include("copyright.php");?>
		   </div>
	</div>
</body> 
</html>