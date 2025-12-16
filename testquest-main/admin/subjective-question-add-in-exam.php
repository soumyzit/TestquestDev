<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
//include('include/main-header.php');
//include('include/left-menu.php');
$message_success='';
$error='';

if(!empty($_GET['sid']))
{
	$subjects_id= decrypt_string($_GET['sid']);
	$query_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM subjects_description where subjects_id='".$subjects_id."' and languages_id='".$_SESSION['admin_languages_id']."'"));
	$text_box_id="txtSel_".$subjects_id;
}

?>	
<script type="text/javascript"
  src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>

<script language="javascript">
function selValue()
{

	var val = '';
	for(i=1;i<=frmPopup.hdnLine.value;i++)
	{
		if(eval("frmPopup.Chk"+i+".checked")==true)
		{
			val = val + eval("frmPopup.Chk"+i+".value") + ',';
		}
		
	}
	var newStr = val.slice(0, -1);
	
	window.opener.document.getElementById("<?php echo $text_box_id;?>").value = newStr;
	window.close();
}
</script>

<style type="text/css">
table.blueTable {
	margin:0 auto;
	clear:both;
	width:100%;
	margin-top:20px;
	margin-bottom:20px;
}
table.blueTable thead th {
	padding: 0;
	height: 30px;
	line-height: 30px;
	font-weight: 400;
	color: #666666;
	cursor: pointer;
	font-size: 12px;
}
table.blueTable tfoot th {
	padding:3px 18px 3px 10px;
	font-weight:600;
}
table.blueTable td {
	padding:7px 11px;
}
table.blueTable td.center,table.blueTable td.blueTables_empty {
	text-align:center;
}
table.blueTable tbody tr td {
	border-left:1px solid #eaebef;
}
table.blueTable thead tr th {
	border-left:1px solid #EAEDF1;
	border-bottom:1px solid #EAEDF1;
	border-top:1px solid #EAEDF1;

	background: #f3f4f8;
}
table.blueTable tbody tr td:first-child {
	border-left:none;
}
table.blueTable thead tr {
	background:#fff;
	background-size:100%;
}
table.blueTable thead tr th:first-child {
	border-left:none;
}
table.blueTable thead tr:first-child {
	margin:0;
	padding:0;
	border-top:none;
}
table.blueTable tr {
	border-top:1px solid #eaebef;
}
table.blueTable tr:nth-child(even) {
  background: #f3f4f8;
}
/* Hide the browser's default checkbox */
.container_amit {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
.container_amit input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}
/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 25px;
  width: 25px;
  background-color: #7087a3;
}

/* On mouse-over, add a grey background color */
.container_amit:hover input ~ .checkmark {
  background-color: #20b26e;
}

/* When the checkbox is checked, add a blue background */
.container_amit input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the checkmark when checked */
.container_amit input:checked ~ .checkmark:after {
  display: block;
}

/* Style the checkmark/indicator */
.container_amit .checkmark:after {
  left: 9px;
  top: 5px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
}
</style>


<body class="">
		<div id="main_body">		
			<div class="container">
				<div>
					<div style="margin-top:10px">
						<div class="">
							<div class="container-fluid padded">
								<div class="box">									
									<div class="box-header">
										<ul class="nav nav-tabs nav-tabs-left">					
<li class="active"><a href="#add" data-toggle="tab"><i class="fas fa-question-circle"></i> <?php echo constant("TI_HEADING_SUBJECTIVE_QUESTION_ADD_IN_EXAM_SUBJECT")."&nbsp;<i class='fas fa-long-arrow-alt-right'></i>&nbsp;".$query_subject['subject_name'];?></a></li>
										</ul>				
									</div>
									<div class="box-content padded">
										<div class="tab-content"> 
											<div class="tab-pane active" id="add" style="padding: 5px">
												<div class="box-content">
													
<form id="frmPopup" action="" method="post" name="frmPopup">
<table cellpadding="0" cellspacing="0" border="0"  class="blueTable responsive">
<thead>
<tr>
<th><div><?php echo constant('TI_TABLE_HEADING_SELECT_QUESTION_CHECKBOX');?></div></th>
<th><div><?php echo constant('TI_BUTTON_MAIN_EXAM_ADD_POPOUP_ADD_QUESTION_IDS');?></div></th>
<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></div></th>

</tr>
</thead>
<tbody>
<?php 			
$query=mysqli_query($con,"SELECT * FROM descriptive_question where subjects_id='".$subjects_id."'  order by question_id DESC");
$i=0;
while($row=mysqli_fetch_array($query))
{ 	
	$i++;
	$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_question_description where question_id='".$row['question_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));


?>
<tr>
<td style="vertical-align: super;">
<label class="container_amit"><input type="checkbox" name="Chk<?php echo $i;?>" id="Chk<?php echo $i;?>" class="cbgroup1"  value="<?php echo $row['question_id']?>"><span class="checkmark"></span>
</label>
</td>

<td style="vertical-align: super;"><?php echo $row['question_id']?></td>
<td>


<table border="0" width="100%">
<?php

if($row['answer_type']=='104')// 504=Subjective type question
{?>
<tr>
<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;<?php echo $i;?></td>
<td style="text-align:justify"><?php echo $query_question_description['question'];?></td>
</tr>
<tr>
<td><?php echo constant('TI_LABEL_VIEWQUESTION_ANSWER_DESCRIPTIVE');?></td>
<td>
	<?php echo $query_question_description['answer'];?>
</td>
</tr>
<tr>
<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
<td><?php echo $row['Marks'];?></td>
</tr>



<?php }?>
</table>
</td>
</tr>
<?php
} 
?>                                
</tbody>
</table>

<div class="form-actions">

<input name="hdnLine" type="hidden" value="<?php echo $i;?>">

<input name="btnSelect" type="button" class="btn btn-gray" value="<?php echo constant('TI_BUTTON_ADD_QUESTION');?>" onClick="JavaScript:selValue();">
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
				</div>
			</div>
		</div>
	</body> 
















	