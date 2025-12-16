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
$name_exam="";


if (isset($_POST['submit'])) 
{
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
	
	$query_select_packages_description=mysqli_query($con,"SELECT * FROM packages_description where package_name='".$_POST['package_name'][$_SESSION['admin_languages_id']]."' and languages_id='".$_SESSION['admin_languages_id']."'");
	if(mysqli_num_rows($query_select_packages_description)>0)
	{
		$error .= constant('TI_MESSAGE_PACKAGES_PACKAGES_ERROR_ALLREADY_EXIT') ;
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


		$query_insert_packages = "INSERT INTO packages (category_id, subcategories_id, start_date,end_date, package_validity_days, exam_id, exam_price ,packages_status, ribbon_status)VALUES('".$category_id."', '".$subcategories_id."', '".$start_date_create."', '".$end_date_create."', '".$package_validity_days."', '".$exam_ids."', '".$exam_price."',1,'".$ribbon_status."')";
		$result_packages=mysqli_query($con,$query_insert_packages);
		$lastinsert_id=mysqli_insert_id($con);
		if($lastinsert_id)
		{
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
			{
				$query_insert_exam = mysqli_query($con,"INSERT INTO packages_description (packages_id, languages_id, package_name, ribbon_text) VALUES('".$lastinsert_id."','".$languages[$i]['id']."','".mysqli_real_escape_string($con,$_POST['package_name'][$languages[$i]['id']])."','".mysqli_real_escape_string($con,$_POST['ribbon_text'][$languages[$i]['id']])."')");     
			}
		}
		if($result_packages)
		{
			$message_success .=constant('TI_MESSAGE_PACKAGES_SUCCESSFULLY') ;;
		}
		else
		{
			$error .= constant('TI_MESSAGE_PACKAGES_ERROR') ;
		}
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
					<h3 class="title">
					<i class="icon-paw"></i>
					<?php echo constant('TI_MAIN_HEADING_PACKAGES');?> </h3>
				</div>
			</div>
		</div>
	</div>
    <div class="container-fluid padded">
		<div class="box">
			<div class="box-header">  
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_PACKAGES');?></a>
					</li>
					<li>
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_PACKAGES');?>	</a> 
					</li>
				</ul>        
			</div>
			<div class="box-content padded">
				<div class="tab-content">          
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                			<thead>
								<tr>	
								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_PACKAGE_NAME') ?></div></th>
								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_CATEGORY_NAME') ?></div></th> 
								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_SUBCATEGORY_NAME') ?></div></th> 
								
								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_START_DATE') ?></div></th>
								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_END_DATE') ?></div></th>

								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_VALIDITY_DAYS') ?></div></th>
								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_PACKAGES_PRICE') ?></div></th>

								<th><div><?php echo constant('TI_TABLE_HEADING_PACKAGES_INCLUDE_EXAM') ?></div></th>

							
								<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>


								</tr>
							</thead>
							<tbody>
							<?php 


							$query=mysqli_query($con,"SELECT packages.packages_id, packages.category_id, packages.subcategories_id, packages.start_date,packages.end_date,packages.end_date, packages.package_validity_days,packages.exam_id, packages.exam_price, packages. packages_status, packages_description.package_name, packages_description.languages_id FROM packages INNER join packages_description ON packages.packages_id = packages_description.packages_id where languages_id='".$_SESSION['admin_languages_id']."'");

							$i=0;
							while($row=mysqli_fetch_array($query))
							{ 

								$query_category_name=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$row['category_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$query_subcategory_name=mysqli_fetch_array(mysqli_query($con,"select * from subcategories_description where subcategories_id='".$row['subcategories_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$query_packages_name=mysqli_fetch_array(mysqli_query($con,"select * from packages_description where packages_id='".$row['packages_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$start_date= $row['start_date'];
								$end_date= $row['end_date'];
								
								$i++;										
							?>
								<tr>
								<td><?php echo $query_packages_name['package_name'];?> </td>
								<td><?php echo $query_category_name['categories_name'];?></td>
								<td><?php echo $query_subcategory_name['subcategories_name'];?> </td>
								
								<td>
									<?php if($start_date!="")
									{
										echo date_convert_fech($start_date);
									}?>
								
								</td>
								<td>
									<?php if($end_date!="")
									{
										echo date_convert_fech($end_date);
									}?>
								
								</td>
								<td><?php echo $row['package_validity_days'];?> </td>
								<td><?php echo $row['exam_price'];?> </td>
								<td><?php 
									
								
									 $exam_id_explode=explode(",",$row['exam_id']);
									 $count_exam_ids=count($exam_id_explode);
									for($y=0; $y<$count_exam_ids; $y++)
									{
										$query_exam_name=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$exam_id_explode[$y]."' and languages_id='".$_SESSION['admin_languages_id']."'"));
										$name_exam.=$query_exam_name['exam_name'].',';
									}
									echo substr($name_exam,0,-1);
									$name_exam="";
								
								?> </td>


								


								<td>
								<?php
								if($row['packages_status']==1)
								{?>

								<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('exam-packages-status.php?pid=<?php echo encrypt_string($row['packages_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
							<?php }
								else
								{?>
									
								<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('exam-packages-status.php?pid=<?php echo encrypt_string($row['packages_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
							<?php }?>
							 
									<a data-toggle="modal" href="exam-packages-edit.php?pid=<?php echo encrypt_string($row['packages_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('exam-packages-delete.php?pid=<?php echo encrypt_string($row['packages_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>

					
								</td>
							

								

								
								</tr>
							<?php } ?>	                              
							</tbody>
						</table>
					</div>  
					<div class="tab-pane box" id="add" style="padding: 5px">
						<div class="box-content">
							<?php include("message.php");?>
                			<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">					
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
												<option value="<?php echo $result_category['categories_id'];?>"><?php echo $result_category['categories_name'];?></option>
												
												<?php }?>
											</select>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUB_CATEGORY_NAME');?></label>
										 <div class="controls" id="subcategorydiv">
											<select name="subcategory_id" class="chzn-select">	
												<option><?php echo constant('TI_DROPDOWN_EXAM_SELECT_CATEGORY_FIRST');?></option>			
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

										?>
										<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">
										
										<input type="text" class="validate[required]" name="package_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGENAME');?>"/><br/><br/>
														
										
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
								    <input type="text" name="start_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGESTARTDATE');?>"/>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PACKAGEENDDATE');?></label>
                                <div class="controls">                                
								    <input type="text" name="end_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGEENDDATE');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PACKAGEVALIDITY');?></label>
                                <div class="controls">
                                   <input type="text"  name="package_validity_days" class="validate[required,custom[integer]]"  placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PACKAGEVALIDITY');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_CHOOSEEXAM');?></label>
                                <div class="controls">
                                    <select name="exam_id[]" class="chzn-select" multiple>
										<option><?php echo constant('TI_DROPDOWN_PACKAGES_CHOOSEEXAM');?></option> <?php 
										$query_exam=mysqli_query($con,"SELECT main_exam.exam_id, main_exam.exam_status,main_exam_description.exam_name,main_exam_description.languages_id FROM main_exam INNER join main_exam_description ON main_exam.exam_id = main_exam_description.exam_id where languages_id='".$_SESSION['admin_languages_id']."' and exam_status=1 and sale_exam_without_packages_status=0");
										while($result_exam=mysqli_fetch_array($query_exam))
										{
										?>										
										<option value="<?php echo $result_exam['exam_id'];?>"><?php echo $result_exam['exam_name'].'&nbsp;('.$result_exam['exam_id'].')';?></option>
								  <?php } ?>
											
                                    </select>
                                </div>
                            </div>
                        </div>					
						
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_PRICE');?></label>
								<div class="controls">
									<input type="text" name="exam_price" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_PRICE');?>"/>
									<br><?php echo constant('TI_INFORMATION_PACKAGES_CREATE');?>
								</div>
							</div>
						</div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_RIBBON_STATUS');?></label>
                                <div class="controls">
                                <input type="checkbox" name="ribbon_status"  value="1" onclick="showMe('div1', this)" />
								</div>
                            </div>
                        </div>
						
						<div  id="div1" style="display:none">
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_PACKAGES_RIBBON_TEXT');?></label>
									<div class="controls">
										<?php
										for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
										{

										?>
										<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">
										
										<input type="text" class="validate[required]" name="ribbon_text[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_PACKAGES_RIBBON_TEXT');?>"/><br/><br/>
														
										
											<?php														 
										}
										?>
									</div>
								</div>
							</div>
						</div>
						
						
						
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_PACKAGES_CREATE_PACKAGES');?></button>
							<input type="hidden" value="Add new package" name="submit">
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

<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CLOSE');?></button>
    </div>
</div>


<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
     
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>






<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_PACKAGES_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL ACTIVE STATUS CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_CATEGORY_DELETE');?></div>
    <div class="modal-footer">
    	<a href="exam_status.php?packages_id=<?php echo $row['packages_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="exam_status.php?packages_id=<?php echo $row['packages_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>






<script>
function modal_questions_paper(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="question_add.php?e_id='+param2+'&g_id='+param3+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}

function modal_status_active(param1)
{	
	document.getElementById('active_link').href = param1;
}

function modal_status_deactive(param1)
{	
	document.getElementById('deactive_link').href = param1;
}

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_question_profile(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="viewquestion.php?q_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}

</script>
</html>