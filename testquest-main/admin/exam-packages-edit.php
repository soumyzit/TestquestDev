<?php
include('include/configure.php');
if(!in_array("8", $explode_permistion))//100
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
$examids='';
if(isset($_POST['submit']) && $_POST['packages_id']!="")
{
	$packages_id= decrypt_string($_POST['packages_id']);
	
	if(!empty($_POST['exam_id']))
	{
		$count_exam_id=count($_POST['exam_id']);
		for($e=0; $e<$count_exam_id; $e++)
		{
			$examids.=$_POST['exam_id'][$e].',';
		}
		$exam_ids=substr($examids,0,-1);
	}
	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;
	$subcategories_id = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: false;
	$start_date = isset($_POST['start_date'])? $_POST['start_date']: false;
	$end_date = isset($_POST['end_date'])? $_POST['end_date']: false;
	$package_validity_days = isset($_POST['package_validity_days'])? $_POST['package_validity_days']: false;
	$exam_price = isset($_POST['exam_price'])? $_POST['exam_price']: false;

	$ribbon_status = isset($_POST['ribbon_status'])? $_POST['ribbon_status']: '0';
	
	$query_select_packages_description=mysqli_query($con,"SELECT * FROM packages_description where package_name='".mysqli_real_escape_string($con,$_POST['package_name'][$_SESSION['admin_languages_id']])."' and languages_id='".$_SESSION['admin_languages_id']."'");
	
	if(mysqli_num_rows($query_select_packages_description)>0)
	{		
		if($start_date!="")
		{			
			$start_date_create=date_convert($start_date);
		}
		if($end_date!="")
		{			
			$end_date_create=date_convert($end_date);
		}
		
		$query_insert_packages = "update packages set category_id='".$category_id."', subcategories_id='".$subcategories_id."', start_date='".$start_date_create."',  end_date='".$end_date_create."', package_validity_days='".$package_validity_days."', exam_price='".$exam_price."', exam_id='".$exam_ids."' where packages_id='".$packages_id."'";
		$result_packages=mysqli_query($con,$query_insert_packages);

		if($ribbon_status==1)
		{
			$query_packages_update=mysqli_query($con,"update packages set ribbon_status=1 where packages_id='".$packages_id."'");	

			for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
			{
				$query_ribbon_text = mysqli_query($con,"update packages_description set ribbon_text='".mysqli_real_escape_string($con,$_POST['ribbon_text'][$languages[$i]['id']])."' where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'");     
			}
		}
		else
		{
			$query_packages_update=mysqli_query($con,"update packages set ribbon_status=0 where packages_id='".$packages_id."'");


			for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
			{
				$query_ribbon_text = mysqli_query($con,"update packages_description set ribbon_text='' where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'");     
			}
		}		
		
		if($result_packages)
		{
			$message_success .=constant('TI_MESSAGE_PACKAGES_EDIT_SUCCESS_MESSAGE') ;
		}
		else
		{
			$error .= constant('TI_MESSAGE_PACKAGES_EDIT_ERROR') ;
		}	
	}
	else
	{
		if($start_date!="")
		{			
			$start_date_create=date_convert($start_date);
		}
		if($end_date!="")
		{			
			$end_date_create=date_convert($end_date);
		}	    
			
		$query_insert_packages = "update packages set category_id='".$category_id."', subcategories_id='".$subcategories_id."', start_date='".$start_date_create."',  end_date='".$end_date_create."', package_validity_days='".$package_validity_days."', exam_price='".$exam_price."',exam_id='".$exam_ids."' where packages_id='".$packages_id."'";

		$result_packages=mysqli_query($con,$query_insert_packages);

		for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_insert_exam = mysqli_query($con,"update packages_description set package_name='".mysqli_real_escape_string($con,$_POST['package_name'][$languages[$i]['id']])."' where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'");     
		}
		if($ribbon_status==1)
		{
			$query_packages_update=mysqli_query($con,"update packages set ribbon_status=1 where packages_id='".$packages_id."'");	

			for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
			{
				$query_ribbon_text = mysqli_query($con,"update packages_description set ribbon_text='".mysqli_real_escape_string($con,$_POST['ribbon_text'][$languages[$i]['id']])."' where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'");     
			}
		}
		else
		{
			$query_packages_update=mysqli_query($con,"update packages set ribbon_status=0 where packages_id='".$packages_id."'");


			for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
			{
				$query_ribbon_text = mysqli_query($con,"update packages_description set ribbon_text='' where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'");     
			}
		}






		if($result_packages)
		{
			$message_success .=constant('TI_MESSAGE_PACKAGES_EDIT_SUCCESS_MESSAGE') ;
		}
		else
		{
			$error .= constant('TI_MESSAGE_PACKAGES_EDIT_ERROR') ;
		}
	}	
}
if(!empty($_GET['pid']))
{
	$packages_id= decrypt_string($_GET['pid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM packages where packages_id='".$packages_id."'"));
	
	if(!empty($query_result['start_date']))
	{		
		$start_date=date_convert_fech_calender($query_result['start_date']);
	}
	if(!empty($query_result['end_date']))
	{		
		$end_date=date_convert_fech_calender($query_result['end_date']);
	}
}

?>

<script language="javascript" type="text/javascript">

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
	
	function getState(category_id) {		
		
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
	function getsubject(category_id,subcategory_id) {		
		var strURL="subject-find.php?category_id="+category_id+"&subcategory_id="+subcategory_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subjectdiv').innerHTML=req.responseText;						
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
	<!-- 
	function showMe (it, box) { 
	  var vis = (box.checked) ? "block" : "none"; 
	  document.getElementById(it).style.display = vis;
	} 
	//--> 
</script>

<script type="text/javascript"> 
	<!-- 
	function showMe_check (it, box) { 
	  var vis = (box.checked) ? "block" : "none"; 
	  document.getElementById(it).style.display = vis;
	} 
	//--> 
</script>
<script type="text/JavaScript">

<!--
function show(id)
{
     if (document.getElementById(id).style.display == 'none')
     {
          document.getElementById(id).style.display = '';
     }
}
//-->

<!--
function hide(id)
{
          document.getElementById(id).style.display = 'none';

}
//-->
</script>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-pa"></i><?php echo constant('TI_MAIN_HEADING_PACKAGES');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_PACKAGES');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form method="post" action="<?php $PHP_SELF ?>" class="form-horizontal validatable" enctype="multipart/form-data">
									<div class="padded">       
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_CATEGORY_NAME');?></label>
										<div class="controls">
											<select name="category_id" onChange="getState(this.value)">
											<option><?php echo constant('TI_DROPDOWN_EXAM_CATEGORY_NAME');?></option>  
												<?php
												$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['admin_languages_id']."' and categories_status=1");


												while($result_category=mysqli_fetch_array($query))
												{
												?>
												<option value="<?php echo $result_category['categories_id'];?>" <?php if($result_category['categories_id']==$query_result['category_id']){echo 'selected="selected"';}?>><?php echo $result_category['categories_name'];?></option>
												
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
										<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PACKAGENAME');?></label>
										<div class="controls">
											
											<?php
												for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
												{
													if(!empty($_GET['pid']))
													{
														$packages_id=decrypt_string($_GET['pid']);
														$query_result_package_name=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM packages_description where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'"));

													}
												?>
												<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">
												
												<input type="text" class="validate[required]" name="package_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGENAME');?>" value="<?php echo $query_result_package_name['package_name']?>"/><br/><br/>
												<?php														 
												}
												?>
										</div>
									</div>
								</div>



								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PACKAGESTARTDATE');?></label>
										<div class="controls">                                
											<input type="text" name="start_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGESTARTDATE');?>" value="<?php echo $start_date;?>"/>
										</div>
									</div>
								</div>

								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PACKAGEENDDATE');?></label>
										<div class="controls">                                
											<input type="text" name="end_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGEENDDATE');?>" value="<?php echo $end_date;?>"/>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PACKAGEVALIDITY');?></label>
										<div class="controls">
										   <input type="text"  name="package_validity_days" class="validate[required,custom[integer]]"  placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGEVALIDITY');?>" value="<?php echo $query_result['package_validity_days'];?>"/>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_CHOOSEEXAM');?></label>
										<div class="controls">


											<select name="exam_id[]" class="chzn-select" multiple>
												<option><?php echo constant('TI_DROPDOWN_PACKAGES_CHOOSEEXAM');?></option>
												<?php 
												$exam_id_array=explode(',',$query_result['exam_id']);
												$query_exam=mysqli_query($con,"SELECT main_exam.exam_id, main_exam.exam_status,main_exam_description.exam_name,main_exam_description.languages_id FROM main_exam INNER join main_exam_description ON main_exam.exam_id = main_exam_description.exam_id where languages_id='".$_SESSION['admin_languages_id']."' and exam_status=1 and sale_exam_without_packages_status=0");												
												while($result_exam=mysqli_fetch_array($query_exam))
												{
												?>										
												<option value="<?php echo $result_exam['exam_id'];?>" <?php if(in_array($result_exam['exam_id'], $exam_id_array)){echo 'selected="selected"';}?>><?php echo $result_exam['exam_name'].'&nbsp;('.$result_exam['exam_id'].')';?></option>
										  <?php } ?>
													
											</select>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PRICE');?></label>
										<div class="controls">
											<input type="text" name="exam_price" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PRICE');?>" value="<?php echo $query_result['exam_price'];?>"/><br>
											<?php echo constant('TI_INFORMATION_PACKAGES_CREATE');?>
											
										</div>
									</div>
								</div>			
					

						
							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_RIBBON_STATUS');?></label>
                                <div class="controls">
                                <input type="checkbox" name="ribbon_status"  value="1" <?php if($query_result['ribbon_status']==1){echo 'checked="checked"';}?> onclick="showMe('div1', this)" />
								</div>
                            </div>
                        </div>
						
						<div  id="div1">
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_RIBBON_TEXT');?></label>
									<div class="controls">
										<?php
										for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
										{
											if(!empty($_GET['pid']))
											{
												$packages_id=decrypt_string($_GET['pid']);
												$query_result_package_ribbon=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM packages_description where packages_id='".$packages_id."' and languages_id='".$languages[$i]['id']."'"));

											}

										?>
										<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">
										
										<input type="text" name="ribbon_text[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_RIBBON_TEXT');?>" value="<?php echo $query_result_package_ribbon['ribbon_text'];?>"/><br/><br/>
														
										
											<?php														 
										}
										?>
									</div>
								</div>
							</div>
						</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_PACKAGES_CREATE_PACKAGES_EDIT');?></button>
								<input type="hidden" value="Edit_packages" name="submit">
								<input type="hidden" value="<?php echo $_GET['pid'];?>" name="packages_id">
								<a href="exam-packages.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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