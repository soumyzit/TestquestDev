<?php
include('include/configure.php');
if(!in_array("9", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';
if(isset($_POST['submit']) and $_POST['center_id']!="")
{		
	$name = isset($_POST['name'])? $_POST['name']: false;
	$institution_name = isset($_POST['institution_name'])? $_POST['institution_name']: false;
	$adress = isset($_POST['adress'])? $_POST['adress']: false;
	$about_center = isset($_POST['about_center'])? $_POST['about_center']: false;
	$country = isset($_POST['country'])? $_POST['country']: false;
	$state = isset($_POST['state'])? $_POST['state']: false;
	$phoneno = isset($_POST['phoneno'])? $_POST['phoneno']: false;
	$email_address = isset($_POST['email_address'])? $_POST['email_address']: false;
	$username = isset($_POST['username'])? $_POST['username']: false;
	$center_id = isset($_POST['center_id'])? decrypt_string($_POST['center_id']): false;

	$sql = "SELECT email_address FROM center WHERE email_address='".$email_address."'";
	$result = mysqli_query($con,$sql);
	if(mysqli_num_rows($result) >0)
	{
		$query=mysqli_query($con,"update center set name='{$name}', institution_name='{$institution_name}', adress='{$adress}', about_center='{$about_center}', country='{$country}', state='{$state}', phoneno='{$phoneno}', username='{$username}' where center_id='".$center_id."'");

		if(!empty($_FILES['logo']['name']))
			{		
				$img_dir="../images/center/logo/";	
				list($width, $height, $type, $attr) = getimagesize($_FILES["logo"]['tmp_name']);
				if($width<='200' && $height<='200')
				{
					$img = explode('.', $_FILES['logo']['name']);	

					$img_type=$img[1];//image type(like jpg.png,gif,bmp)
					$extension_type = strtolower($img_type);

					if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
					{
						if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
						{
							$random_digit=rand(0000,9999);
							$imageNewname=$random_digit.$_FILES['logo']['name'];
							$originalImage=$img_dir.$imageNewname;
							$fileupload=move_uploaded_file ($_FILES['logo']['tmp_name'],$originalImage);
							if($fileupload)
							{
								$query_update_center_logo=mysqli_query($con,"update center set logo='".$imageNewname."' where center_id='".$center_id."'");
							}
						}
					}
				}
			}
			if(!empty($_FILES['avatar']['name']))
			{		
				$img_dir="../images/center/avatar/";	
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
								$query_update_center_logo=mysqli_query($con,"update center set avatar='".$imageNewname."' where center_id='".$center_id."'");
							}
						}
					}
				}
			}






		if($query)
		{
			$message_success .= constant('TI_MESSAGE_CENTER_SUCCESSFULLY_EDIT');
		}
		else
		{
		$error .= constant('TI_MESSAGE_CENTER_EDITERROR');
		}		
	}
	else
	{		
		$query=mysqli_query($con,"update center set name='{$name}', institution_name='{$institution_name}', adress='{$adress}', about_center='{$about_center}', country='{$country}', state='{$state}', phoneno='{$phoneno}', username='{$username}', email_address='{$email_address}' where center_id='".$center_id."'");
		if(!empty($_FILES['logo']['name']))
		{		
			$img_dir="../images/center/logo/";	
			list($width, $height, $type, $attr) = getimagesize($_FILES["logo"]['tmp_name']);
			if($width<='200' && $height<='200')
			{
				$img = explode('.', $_FILES['logo']['name']);	

				$img_type=$img[1];//image type(like jpg.png,gif,bmp)
				$extension_type = strtolower($img_type);

				if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
				{
					if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
					{
						$random_digit=rand(0000,9999);
						$imageNewname=$random_digit.$_FILES['logo']['name'];
						$originalImage=$img_dir.$imageNewname;
						$fileupload=move_uploaded_file ($_FILES['logo']['tmp_name'],$originalImage);
						if($fileupload)
						{
							$query_update_center_logo=mysqli_query($con,"update center set logo='".$imageNewname."' where center_id='".$center_id."'");
						}
					}
				}
			}
		}
		if(!empty($_FILES['avatar']['name']))
		{		
			$img_dir="../images/center/avatar/";	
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
							$query_update_center_logo=mysqli_query($con,"update center set avatar='".$imageNewname."' where center_id='".$center_id."'");
						}
					}
				}
			}
		}
		if($query)
		{
			$message_success .= constant('TI_MESSAGE_CENTER_SUCCESSFULLY_EDIT');
		}
		else
		{
		$error .= constant('TI_MESSAGE_CENTER_EDITERROR');
		}		   
	}
}
if(!empty($_GET['cid']))
{
	$center_id=decrypt_string($_GET['cid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$center_id."'"));
	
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
		$.post("center-username-availablity.php", {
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
		
		var strURL="zone-find.php?country_id="+country_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('zonediv').innerHTML=req.responseText;						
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
					<h3 class="title"><i class="icon-building"></i><?php echo constant('TI_MAIN_HEADING_CENTER');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_CENTER');?></a>
					</li>
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
                        
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_NAME_2');?></label>
									<div class="controls">					
									   <input type="text" name="name" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_NAME_2');?>"  value="<?php echo $query_result['name'];?>"/>
									</div>
								</div>
							</div>
                            <div class="padded"> 
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_NAME_OF_INSTITUTION');?></label>
									<div class="controls">
										<input type="text" class="validate[required]"  name="institution_name" value="<?php echo $query_result['institution_name'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_NAME_OF_INSTITUTION');?>"/>
									</div>
								</div>                             
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_ADDRESS');?></label>
									<div class="controls">
										<div class="box closable-chat-box">
											<div class="box-content">
												<div class="chat-message-box">
													<textarea name="adress" id="ttt" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_ADDRESS');?>" class="validate[required]"><?php echo $query_result['adress'];?></textarea>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTER_ABOUT_US');?></label>
									<div class="controls">
										<div class="box closable-chat-box">
											<div class="box-content">
												<div class="chat-message-box">
													<textarea name="about_center" id="ttt" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTER_ABOUT_US');?>" ><?php echo $query_result['about_center'];?></textarea>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTRY');?></label>
									<div class="controls">
										<?php 
										$query_country=mysqli_query($con,"select * from country where status=1");
										?>
										<select name="country" onChange="getState(this.value)"  class="validate[required]">
										<option value=""><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTRY_OPTION');?></option>
										<?php
										while($res_country=mysqli_fetch_array($query_country))
										{
										?>
										<option value="<?php echo $res_country['country_id'];?>" <?php if($res_country['country_id']==$query_result['country']){echo 'selected="selected"';}?>><?php echo $res_country['name']; ?></option>
										<?php
										}
										?>
										</select>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTY_STATE');?></label>
									<div class="controls" id="zonediv">
									<?php
									$query_state=mysqli_query($con,"select * from zone where status=1");
									?>
										<select name="state"  class="validate[required]">
											<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE');?></option>
											<?php
											while($res_state=mysqli_fetch_array($query_state))
											{
												?>
												<option value="<?php echo $res_state['zone_id'];?>" <?php if($res_state['zone_id']==$query_result['state']){echo 'selected="selected"';}?>><?php echo $res_state['name']; ?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_PHONE');?></label>
									<div class="controls">
										<input type="text" class="validate[required]" name="phoneno" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTER_CENTER_PHONE');?>" value="<?php echo $query_result['phoneno'];?>"/>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_EMAIL_ADDRES');?></label>
									<div class="controls">
										<input type="text" class="validate[required,custom[email]]" name="email_address" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_EMAIL_ADDRES');?>" value="<?php echo $query_result['email_address'];?>" />
									</div>
								</div>
								
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_LOGO_ADD');?></label>
									<div class="controls" style="width:210px;">
										<input type="file" class="" name="logo" id="imgInp" /><br><b><?php echo constant('TI_INFORMATION_CENTER_AVATAR_LOGO');?></b>
									</div>
								</div>
								<?php if(!empty($query_result['logo'])){?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls" style="width:210px;">
										<img id="blah" src="../images/center/logo/<?php echo $query_result['logo'];?>" alt="Logo" height="100" />
									</div>
								</div>
								<?php }?>								

								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_AVATAR');?></label>
									<div class="controls" style="width:210px;">
										<input type="file" class="" name="avatar" id="imgInp"/><br><b><?php echo constant('TI_INFORMATION_CENTER_AVATAR_LOGO');?></b>
									</div>
								</div>
								<?php if(!empty($query_result['avatar'])){?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls" style="width:210px;">
										<img id="blah" src="../images/center/avatar/<?php echo $query_result['avatar'];?>" alt="avatar" height="100" />
									</div>
								</div>
								<?php }?>
								
												
							
							
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CENTER_EDIT_CENTER');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
							<input type="hidden" value="<?php echo $_GET['cid'];?>" name="center_id">
							<a href="center.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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