<?php
include('include/configure.php');
if(!in_array("12", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
?>

<script> 
function togglecheckboxes(master,group)
{ 
	var cbarray = document.getElementsByName(group); 
	for(var i = 0; i < cbarray.length; i++)
	{
		cbarray[i].checked = master.checked; 
	}
} 
</script>

<?php

if (isset($_POST['submit'])) 
{ 
	 if(!empty($_POST['cbg1']))
	 {
		$checkBox1 = implode(',', $_POST['cbg1']);		
		$checkBox= explode(',',$checkBox1);		
		$query=mysqli_query($con,"delete from noticestudent where notice_id='".decrypt_string($_REQUEST['nid'])."'");
		
		for ($i=0; $i<sizeof($checkBox); $i++)
		{
			$query_date=mysqli_fetch_array(mysqli_query($con,"select * from notice where notice_id='".decrypt_string($_REQUEST['nid'])."' "));

			$query_insert=mysqli_query($con,"insert into noticestudent (student_id, notice_id, admin_id, notice_date, center_id) values('".$checkBox[$i]."', '".decrypt_string($_REQUEST['nid'])."', '".$_SESSION['admin_id']."', '".$query_date['notice_date']."','0')"); 
			
		}
		if($query_insert)
		{
			$message_success .= constant('TI_MESSAGE_NOTICESTUDENT_SUCCESSFULLY');
		}
		else
		{
			$error .= constant('TI_MESSAGE_NOTICESTUDENT_ERROR');
			
		}			
    }
	else
	{	
		$message_success .= constant('TI_MESSAGE_NOTICESTUDENT_ERROR_SELECT_STUDENT_FIRST');
    }
  
}

?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-comment-dots"></i>
                        <?php echo constant('TI_MAIN_HEADING_NOTICESTUDENT');?> </h3>
                    </div>

                </div>
            </div>
        </div>
        
               <div class="container-fluid padded">
                <div class="box">

             <?php include("message.php");?>

	<div class="box-header">
    
		<ul class="nav nav-tabs nav-tabs-left">
			<li class="active">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo constant('TI_SUB_HEADING1_NOTICESTUDENT');?></a></li>
			
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
           
            <div class="tab-pane box active" id="list">
			<form action="notice-for-student.php?nid=<?php echo $_REQUEST['nid'];?>" method="post">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable-large responsive">

                	<thead>
                		<tr>
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICESTUDENT_CENTER_NAME');?></div></th> 
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICESTUDENT_STUDENT_NAME');?></div></th>  
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICESTUDENT_CATEGORY_NAME');?></div></th>				
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICESTUDENT_SUBCATEGORY_NAME');?></div></th> 
							
							<th>#</th>
						</tr>
					</thead>
                    <tbody>
						
                    <?php 
								$query=mysqli_query($con,"select * from student");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$query_student=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM noticestudent where notice_id='".decrypt_string($_REQUEST['nid'])."' and  student_id='".$row['student_id']."' "));									

									$query_center_name=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$row['center_id']."'"));


									$query_category_name=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$row['category_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));


									$query_subcategory_name=mysqli_fetch_array(mysqli_query($con,"select * from subcategories_description where subcategories_id='".$row['subcategories_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));



									$i++;
										
							?>
								<tr>
								
								<td><?php echo $query_center_name['institution_name'];?> </td>
								<td><?php echo ucfirst($row['first_name']).' '.$row['second_name'].' '.$row['surname_name'];?> </td>								
                                
								<td><?php echo $query_category_name['categories_name'];?> </td>
								<td><?php echo $query_subcategory_name['subcategories_name'];?> </td>
								<td align="center">
								
								<?php if($query_student['student_id']==$row['student_id']){?>
							     
								<input type="checkbox" id="cb1_1" class="cbgroup1" name="cbg1[]" value="<?php echo $row['student_id']?>" checked>
								<?php }else{?>
								<input type="checkbox" id="cb1_1" class="cbgroup1" name="cbg1[]" value="<?php echo $row['student_id']?>">
								<?php }?>
								
								</td>

							
								
								</tr>
						<?php } ?>  
						
					</tbody>
                </table>
				<div><input type="submit" value="<?php echo constant('TI_BUTTON_NOTICESTUDENT_SUBMIT');?>" name="submit" class="btn btn-gray">&nbsp;&nbsp;<a href="notice.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a> <span class="btn btn-blue" style="float:right"><?php echo constant('TI_BUTTON_NOTICESTUDENT_CHECKALL');?>&nbsp;&nbsp;<input type="checkbox" id="cbgroup1_master" onchange="togglecheckboxes(this,'cbg1[]')"></span></div>
				 </form>
			</div>
		</div>
	</div>
</div>
</div>   
   <?php include("copyright.php");?>  
</div>

</body>
</html>