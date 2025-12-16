<?php
include('include/configure.php');
if(!in_array("12", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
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
		
		$query=mysqli_query($con,"delete from noticecenter where notice_id='".decrypt_string($_REQUEST['nid'])."'");
		
		for ($i=0; $i<sizeof($checkBox); $i++)
		{
			$query_date=mysqli_fetch_array(mysqli_query($con,"select * from notice where notice_id='".decrypt_string($_REQUEST['nid'])."' "));

			$query_insert=mysqli_query($con,"insert into noticecenter (center_id,notice_id,notice_date) values('".$checkBox[$i]."','".decrypt_string($_REQUEST['nid'])."','".$query_date['notice_date']."')");
		}
		if($query_insert)
		{
		$message_success .= constant('TI_MESSAGE_NOTICECENTER_SUCCESSFULLY');
		}
		else
		{
			$error .= constant('TI_MESSAGE_NOTICECENTER_ERROR');
			
		}
			
    }
 else
	{
	
	$message_success .= constant('TI_MESSAGE_NOTICECENTER_ERROR_SELECT_CENTER_FIRST');

    }
  
}

?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-comment-dots"></i>
                        <?php echo constant('TI_MAIN_HEADING_NOTICECENTER');?> </h3>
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
					<?php echo constant('TI_SUB_HEADING1_NOTICECENTER');?></a></li>
			
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
           
            <div class="tab-pane box active" id="list">
			<form action="notice-for-center.php?nid=<?php echo $_REQUEST['nid'];?>" method="post">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable-large responsive">
                	<thead>
                		<tr>
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICECENTER_CENTER_NAME');?></div></th> 
							
							<th>#</th>							
							
						</tr>
					</thead>
                    <tbody>
							
                    <?php 
								$query=mysqli_query($con,"select * from center");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$query_center=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM noticecenter where notice_id='".decrypt_string($_REQUEST['nid'])."' and  center_id='".$row['center_id']."' "));
									
									$i++;
										
							?>
								<tr>
								<td><?php echo ucfirst($row['institution_name']);?> </td>
								<td align="center">
								
								<?php if($query_center['center_id']==$row['center_id']){?>
							     
								<input type="checkbox" id="cb1_1" class="cbgroup1" name="cbg1[]" value="<?php echo $row['center_id']?>" checked>
								<?php }else{?>
								<input type="checkbox" id="cb1_1" class="cbgroup1" name="cbg1[]" value="<?php echo $row['center_id']?>">
								<?php }?>
								
								</td>
								
								</tr>
						<?php } ?>            
					</tbody>
                </table>
				<div><input type="submit" value="<?php echo constant('TI_BUTTON_NOTICECENTER_SUBMIT');?>" name="submit" class="btn btn-gray">&nbsp;&nbsp;<a href="notice.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a><span class="btn btn-blue" style="float:right"><?php echo constant('TI_BUTTON_NOTICESTUDENT_CHECKALL');?>&nbsp;&nbsp;<input type="checkbox" id="cbgroup1_master" onchange="togglecheckboxes(this,'cbg1[]')"></span></div>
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