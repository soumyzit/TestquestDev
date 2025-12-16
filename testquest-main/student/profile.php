<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';
if(isset($_POST['submit']) && $_POST['student_id']!="")
{	
	$first_name = isset($_POST['first_name'])? $_POST['first_name']: false;
	$second_name = isset($_POST['second_name'])? $_POST['second_name']: false;
	$surname_name = isset($_POST['surname_name'])? $_POST['surname_name']: false;
	$birth_date = isset($_POST['birth_date'])? $_POST['birth_date']: false;
	$mobile_no = isset($_POST['mobile_no'])? $_POST['mobile_no']: false;
	$address = isset($_POST['address'])? $_POST['address']: false;

	$country = isset($_POST['country'])? $_POST['country']: false;
	$state = isset($_POST['zone_id'])? $_POST['zone_id']: false;
	$center_id = isset($_POST['center_id'])? $_POST['center_id']: false;
	$student_id = isset($_POST['student_id'])? $_POST['student_id']: false;
	$username = isset($_POST['username'])? strtolower($_POST['username']): false;

	if($birth_date!="")
	{
		$dobexplode=explode("/",$birth_date);
		$dob_day=$dobexplode[1];
		$dob_month=$dobexplode[0];
		$dob_year=$dobexplode[2];
		$birthdat_date_create=$dob_year.'-'.$dob_month.'-'.$dob_day;
	}

 
	$query_select_student=mysqli_query($con,"SELECT * FROM student where student_id='".$student_id."'");
	if(mysqli_num_rows($query_select_student)>0)
	{

		$query_update_mysql_student=mysqli_query($con,"update student set first_name='{$first_name}',second_name='{$second_name}', surname_name='{$surname_name}', birth_date='{$birthdat_date_create}',mobile_no='{$mobile_no}', country='{$country}', state='{$state}',  username='{$username}', address='{$address}' where student_id='".$_POST['student_id']."'");	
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
								$query_update_center_logo=mysqli_query($con,"update student set avatar='".$imageNewname."' where student_id='".$_POST['student_id']."'");
							}
						}
					}
				}
			}
		if($query_update_mysql_student)
		{
			$message_success .= constant('TI_STUDENT_PROFILE_SUCCESSFULLY_MESSAGE');
		}
		else
		{
			$error .= constant('TI_STUDENT_PROFILE_MYSQL_ERROR');
		}
	
	}
	
}

if(!empty($_SESSION['student_id']))
{
	$student_id=$_SESSION['student_id'];
	$QueryResult=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$student_id."'"));
	if($QueryResult['birth_date']!="")
	{
		$exam_date_explode=explode("-",$QueryResult['birth_date']);			
		$exam_date=$exam_date_explode[1]."/".$exam_date_explode[2]."/".$exam_date_explode[0];
	}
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
	
	function getzone(country_id) {		
		
		var strURL="state_find.php?country_id="+country_id;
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
	
	function getcity(zone_id,country_id) {		
	
	var strURL="city_find.php?zone_id="+zone_id+"&country_id="+country_id;

	var req = getXMLHTTP();
	
	if (req) {
		
		req.onreadystatechange = function() {
			if (req.readyState == 4) {
				// only if "OK"
				if (req.status == 200) {						
					document.getElementById('citydiv').innerHTML=req.responseText;						
				} else {
					alert("There was a problem while using XMLHTTP:\n" + req.statusText);
				}
			}				
		}			
		
		req.open("GET", strURL, true);
		req.send(null);
	}		
}

function getblock(city_id,zone_id,country_id) {		
	
	var strURL="block_find.php?city_id="+city_id+"&zone_id="+zone_id+"&country_id="+country_id;

	var req = getXMLHTTP();
	
	if (req) {
		
		req.onreadystatechange = function() {
			if (req.readyState == 4) {
				// only if "OK"
				if (req.status == 200) {						
					document.getElementById('blockdiv').innerHTML=req.responseText;						
				} else {
					alert("There was a problem while using XMLHTTP:\n" + req.statusText);
				}
			}				
		}			
		
		req.open("GET", strURL, true);
		req.send(null);
	}		
}
function getcenter(block_id,city_id,zone_id,country_id) {		
	
	var strURL="center_find.php?city_id="+city_id+"&zone_id="+zone_id+"&country_id="+country_id+"&block_id="+block_id;

	var req = getXMLHTTP();
	
	if (req) {
		
		req.onreadystatechange = function() {
			if (req.readyState == 4) {
				// only if "OK"
				if (req.status == 200) {						
					document.getElementById('centerdiv').innerHTML=req.responseText;						
				} else {
					alert("There was a problem while using XMLHTTP:\n" + req.statusText);
				}
			}				
		}			
		
		req.open("GET", strURL, true);
		req.send(null);
	}		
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
		
		var strURL="subcategory_find.php?category_id="+category_id;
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


<script type="text/javascript">

$(document).ready(function() {
	$('#Loading').hide();    
});

function check_username(){

	var username = $("#username_check").val();
	if(username.length > 2){
		$('#Loading').show();
		$.post("check_username_availablity.php", {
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
<div class="main-content">

	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-user"></i><?php echo Constant('TI_MAIN_HEADING_STUDENT_PROFILE');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo Constant('TI_SUB_HEADING1_STUDENT_PROFILE');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">				              
					   <form action="<?php $PHP_SELF ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" class="form-horizontal validatable" target="_top" >

						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_FIRST_NAME');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="first_name" value="<?php echo $QueryResult['first_name'];?>"/>						
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SECOND_NAME');?></label>
								<div class="controls">						
								<input type="text" class="" name="second_name" value="<?php echo $QueryResult['second_name'];?>"/>						
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SURNAME');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="surname_name" value="<?php echo $QueryResult['surname_name'];?>"/>						
								</div>
							</div>
						</div>
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_DATEOFBIRTH');?></label>
								<div class="controls">								 
									<input type="text" name="birth_date"  class="validate[required,custom[dateFormat]] datepicker" readonly value="<?php echo $exam_date;?>"/>
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_PHONENO');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="mobile_no" value="<?php echo $QueryResult['mobile_no'];?>"/>						
								</div>
							</div>
						</div>	
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_STREET');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="address" value="<?php echo $QueryResult['address'];?>"/>						
								</div>
							</div>
						</div>	
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTRY');?></label>
								<div class="controls">
									<?php 
									$query_country=mysqli_query($con,"select * from country where status=1");
									?>
									<select name="country" onChange="getzone(this.value)"  class="validate[required]">
									<option value=""><?php echo constant('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_COUNTRY');?></option>
									<?php

									while($res_country=mysqli_fetch_array($query_country))
									{
										?>
										<option value="<?php echo $res_country['country_id'];?>" <?php if($res_country['country_id']==$QueryResult['country']){echo 'selected="selected"';}?>><?php echo $res_country['name']; ?></option>
										<?php
									}
									?>
									</select>
								</div>
							</div>
						</div>
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTY_STATE');?></label>
								<div class="controls" id="zonediv">								
									<?php
									$query=mysqli_query($con,"SELECT * from zone where status=1");
									?>
									<select name="zone_id" class="validate[required]" onChange="getcity(this.value,<?php echo $QueryResult['country'];?>)">
										<option value=""><?php echo constant('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_STATE');?></option>
										<?php while($row=mysqli_fetch_array($query)) { ?>
										<option value="<?php echo $row['zone_id']?>" <?php if($row['zone_id']==$QueryResult['state']){echo 'selected="selected"';}?>><?php echo ucfirst($row['name']);?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>						
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION');?></label>
								<div class="controls" id="centerdiv">	
								<?php
								$query=mysqli_query($con,"SELECT * from center where center_id = '".$QueryResult['center_id']."'");
								?>
								<select name="center_id" class="validate[required]" readonly>
									<option value=""><?php echo constant('TI_DROPDOWN_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION');?></option>
									<?php while($row=mysqli_fetch_array($query)) { 
									?>
									<option value="<?php echo $row['center_id']?>" <?php if($row['center_id']==$QueryResult['center_id']){echo 'selected="selected"';}?>><?php echo ucfirst($row['institution_name']);?></option> 
									<?php }  ?>
								</select>

								</div>
							</div>
							<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_AVATAR');?></label>
									<div class="controls" >
										<input type="file" class="" name="avatar" id="imgInp"/><br><b><?php echo constant('TI_INFORMATION_CENTER_AVATAR_LOGO');?></b>
									</div>
								</div>
								<?php if(!empty($QueryResult['avatar'])){?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls" style="width:210px;">
										<img id="blah" src="../images/student/avatar/<?php echo $QueryResult['avatar'];?>" alt="avatar" height="100" />
									</div>
								</div>
								<?php }?>
						</div>

						<!--<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_USER_NAME');?></label>
								<div class="controls">
								<div id="Info"></div>									
								   <input type="text" name="username" value="<?php echo $QueryResult['username'];?>" class="validate[required,minSize[8]]" onblur="return check_username();" id="username_check"/><span id="Loading"><img src="img/loader.gif" alt="" /></span>
								</div>
							</div>
						</div>-->


						<div class="form-actions">
							<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_STUDENT_PROFILE_EDIT');?></button>
							<input type="hidden" value="Edit Student Profile" name="submit">
						<input type="hidden" value="<?php echo $_SESSION['student_id'];?>" name="student_id">
						</div>
					</form>                 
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