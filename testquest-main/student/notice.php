<?php
include('include/configure.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';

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
	
	function getnotice(notice_id) {
		
		var strURL="read_notice.php?notice_id="+notice_id;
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

<body>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-list-ol"></i>
					<?php echo constant('TI_MAIN_HEADING_NOTICE');?></h3>
				</div>
			</div>
		</div>
	</div>        
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo constant('TI_SUB_HEADING1_NOTICE');?></a></li>
				</ul>        
			</div>
			<div class="box-content padded">
				<div class="tab-content">					
					<div class="tab-pane active" id="list">
						<div class="accordion" id="accordion1">
							<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
								<thead>
									<tr>
										
										<th><div>#</div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_NOTICE_NOTICE') ?></div></th>
									</tr>
								</thead>
								<tbody>
								<?php 
								$i=1;
								$query=mysqli_query($con,"select noticestudent.ns_id, noticestudent.student_id, noticestudent.notice_id as nsid, noticestudent.notice_date as nsdate, noticestudent.read_unread_notice,	noticestudent.admin_id, noticestudent.center_id, notice.notice_date, notice.notice_status, notice_description.notice_subject, notice_description.notice from noticestudent INNER join notice ON noticestudent.notice_id=notice.notice_id JOIN notice_description ON notice.notice_id = notice_description.notice_id where noticestudent.student_id='".$_SESSION['student_id']."' and  notice_description.languages_id='".$_SESSION['student_languages_id']."' ORDER BY noticestudent.ns_id DESC ");




								while($row=mysqli_fetch_array($query))
								{ 
								?>  							
									<tr>
										
										<td><?php echo $row['notice_subject'];?></td>

										<td>
											
											<div class="accordion-group">
												<div class="accordion-heading" onclick="getnotice(<?php echo $row['nsid']; ?>)">
													<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion1" href="#collapse<?php echo $i;?>">
														<i class="icon-rss icon-1x"></i>&nbsp;&nbsp;
														<?php if($row['read_unread_notice']==1){?>
														<b style="color:#7087A3;font-size:15px"><?php echo $row['notice_subject'];?></b>
														<?php } else{?>
														<?php echo $row['notice_subject'];?>
														<?php }?>
														<span style="float:right;"><?php echo date_convert_fech($row['nsdate']);?></span>
													</a>
												</div>
												<div id="collapse<?php echo $i;?>" class="accordion-body collapse ">
													<div class="accordion-inner">					<?php
														if($row['admin_id']!=0 or $row['center_id']==0)
														{
														?>
														<div class="btn-group">
															<a data-toggle="modal" href="#" class="btn btn-green btn-normal"> <?php echo constant('TI_BUTTON_NOTICE_BY_ADMIN');?> </a>
														</div>
														<?php }	else{ ?>
														<div class="btn-group">
															<a data-toggle="modal" href="#" class="btn btn-red btn-normal"><?php echo constant('TI_BUTTON_NOTICE_BY_CENTER');?> </a>
														</div>
														<?php } ?>
														<div class="btn-group">
															<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('notice_delete.php?notice_id=<?php echo $row['nsid'];?>')" class="btn btn-gray btn-normal"><i class="icon-trash"></i> <?php echo constant('TI_BUTTON_DELETE_NOTICE');?> </a>
														</div>
														<div style="margin-top:4px"><?php echo $row['notice'];?></div>
													</div>
												</div>
											</div>                       
											
										</td>
									</tr>
									<?php $i++; } ?>							
								</tbody>
							</table>							
						</div>
					</div>            
				</div>
			</div>
		</div>
	</div>       
	<?php include("copyright.php");?>  
	</div>
</div>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_NOTICE_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<script>
function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}
</script>
</body>