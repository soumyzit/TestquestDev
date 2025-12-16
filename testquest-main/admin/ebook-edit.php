<?php
include('include/configure.php');
if(!in_array("19", $explode_permistion))//100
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
if(isset($_POST['submit']) && $_POST['ebid']!="")
{	
	$ebid = isset($_POST['ebid'])? decrypt_string($_POST['ebid']): 0;
	$ebook_category = isset($_POST['category_id'])? $_POST['category_id']: 0;
	$ebook_subcategory = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: 0;
	$book_for_student = isset($_POST['book_for_student'])? $_POST['book_for_student']: 0;
	$book_for_center = isset($_POST['book_for_center'])? $_POST['book_for_center']: 0;
	$open_flip_book = isset($_POST['open_flip_book'])? $_POST['open_flip_book']: 0;
	
	$result_book=mysqli_query($con,"update ebook set ebook_category='".$ebook_category."', ebook_subcategory='".$ebook_subcategory."', book_for_student='".$book_for_student."', book_for_center='".$book_for_center."', open_flip_book='".$open_flip_book."' where ebook_id='".$ebid."'");


	$random_digit=rand(0000,9999);
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{			
		$file_name='ebook_cove_image_'.$languages[$i]['id'];
		$file_ebook_pdf='ebook_PDF_'.$languages[$i]['id'];
		
		if(!empty($_POST['ebook_name'][$languages[$i]['id']]))
		{	

			$query_question_description = mysqli_query($con,"update ebook_description set  ebook_name='".$_POST['ebook_name'][$languages[$i]['id']]."'  where ebook_id='".$ebid."' and languages_id='".$languages[$i]['id']."'");
		}
		
		if(!empty($_FILES[$file_name]['name']))
		{

			$img_dir="../images/book/cover/";
			$coverfilename=$random_digit.$_FILES[$file_name]['name'];
			$originalImage=$img_dir.$coverfilename;		
			$fileupload=move_uploaded_file ($_FILES[$file_name]['tmp_name'],$originalImage);

			$query_question_description = mysqli_query($con,"update ebook_description set  ebook_cove_image='".$coverfilename."'  where ebook_id='".$ebid."' and languages_id='".$languages[$i]['id']."'");
		}
		

		if(!empty($_FILES[$file_ebook_pdf]['name']))
		{

			$img_dir="../images/book/pdf/";
			$bookfilename=$random_digit.$_FILES[$file_ebook_pdf]['name'];
			$originalbookImage=$img_dir.$bookfilename;		
			$fileupload=move_uploaded_file ($_FILES[$file_ebook_pdf]['tmp_name'],$originalbookImage);

			$query_question_description = mysqli_query($con,"update ebook_description set  ebook_PDF= '".$bookfilename."'  where ebook_id='".$ebid."' and languages_id='".$languages[$i]['id']."'");
		}
		
		
	}	
	if($result_book)
	{
		$message_success .=constant('TI_MESSAGE_EBOOK_BOOK_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_EBOOK_BOOK_EDIT_ERROR');
	}


	




	
	
}
if($_GET['ebid']!="")
{
	$ebook_id=decrypt_string($_GET['ebid']);
	$query_ebook_result=mysqli_fetch_array(mysqli_query($con,"SELECT ebook.ebook_id, ebook.ebook_category, ebook.ebook_subcategory, ebook.ebook_status, ebook.ebook_by_admin,  ebook.ebook_by_center, ebook.ebook_create, ebook.book_for_center, ebook.book_for_student, ebook.open_flip_book,  ebook_description.ebook_name, ebook_description.ebook_cove_image, ebook_description.ebook_PDF, ebook_description.languages_id, catigories_description.categories_name, subcategories_description.subcategories_name FROM ebook INNER join ebook_description ON ebook.ebook_id = ebook_description.ebook_id INNER join catigories_description on ebook.ebook_category=catigories_description.categories_id INNER join subcategories_description on ebook.ebook_subcategory=subcategories_description.subcategories_id where ebook_description.languages_id='".$_SESSION['admin_languages_id']."' and ebook.ebook_id='".$ebook_id."' and catigories_description.languages_id='".$_SESSION['admin_languages_id']."' and subcategories_description.languages_id='".$_SESSION['admin_languages_id']."'"));	

	//$query=mysqli_query($con,"SELECT * FROM ebook where ebook_id='".$ebook_id."'");
	//$result=mysqli_fetch_array($query);
	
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
	



	
</script>  


<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-book-reader"></i><?php echo constant('TI_MAIN_HEADING_EBOOK');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_EBOOK');?></a>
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
											<select name="category_id" onChange="getState(this.value)" class="validate[required]">
											<option value="" ><?php echo constant('TI_DROPDOWN_EXAM_CATEGORY_NAME');?></option>  
												<?php
												$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['admin_languages_id']."' and categories_status=1");


												while($result_category=mysqli_fetch_array($query))
												{
												?>
												<option value="<?php echo $result_category['categories_id'];?>" <?php if($result_category['categories_id']==$query_ebook_result['ebook_category']){ echo 'selected="selected"';}?>><?php echo $result_category['categories_name'];?></option>
												
												<?php }?>
											</select>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUB_CATEGORY_NAME');?></label>
										 <div class="controls" id="subcategorydiv">
											<select name="subcategories_id" class="validate[required]" >	
											<?php
											$query_subcategory=mysqli_query($con,"SELECT subcategories.subcategories_id, subcategories.subcategories_status, subcategories.subjects_id, subcategories.categories_id, subcategories_description.subcategories_name, subcategories_description.languages_id FROM subcategories INNER join subcategories_description ON subcategories.subcategories_id = subcategories_description.subcategories_id where languages_id='".$_SESSION['admin_languages_id']."' and subcategories_status=1");
											?>
											<option ><?php echo constant('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY');?></option>
											<?php while($rowResult=mysqli_fetch_array($query_subcategory)) { ?>
											<option value="<?php echo $rowResult['subcategories_id']?>" <?php if($rowResult['subcategories_id']==$query_ebook_result['ebook_subcategory']){echo 'selected="selected"';}?>><?php echo $rowResult['subcategories_name'];?></option>
											<?php } ?>		
											</select>		
											
										</div>
									</div>
								</div>	
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EBOOK_BOOK_TITLE');?></label>
										<div class="controls">
										<?php
										for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
										{
											$query_ebook_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM ebook_description where ebook_id='".$ebook_id."' and languages_id='".$languages[$i]['id']."'"));
										?>
										<input type="text" class="validate[required]" name="ebook_name[<?php echo $languages[$i]['id'];?>]" value="<?php echo $query_ebook_description['ebook_name']?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EBOOK_BOOK_TITLE');?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
										<?php													
										}
										?>

										</div>
									</div>
								</div>

						
						<div class="padded"> 
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_EBOOK_BOOK_COVER_IMAGE');?></label>
								<div class="controls">						
									<?php
									for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
									{
										$query_ebook_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM ebook_description where ebook_id='".$ebook_id."' and languages_id='".$languages[$i]['id']."'"));
									?>
									<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/>
									<input type="file" accept="video/*"  name="ebook_cove_image_<?php echo $languages[$i]['id'];?>"><br/><br/>
									
									<?php if(!empty($query_ebook_description['ebook_cove_image'])){?>
									<img src="../images/book/cover/<?php echo $query_ebook_description['ebook_cove_image']?>" width="100"><br/><br/>

									<?php			
									}
									}
									?>			
								</div>
							</div>														
						</div>

						<div class="padded">  
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_EBOOK_BOOK_PDF_FILE');?></label>
								<div class="controls">						
									<?php
									for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
									{
										$query_ebook_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM ebook_description where ebook_id='".$ebook_id."' and languages_id='".$languages[$i]['id']."'"));
									?>
									<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">

									<a data-toggle="modal" href="download.php?action=downloadfile&file=../images/book/pdf/<?php echo $query_ebook_description['ebook_PDF'];?>"class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DOWNLOAD');?>"><i class="fas fa-download"></i></a>									
									<br/>
									<input type="file" accept="video/*"  name="ebook_PDF_<?php echo $languages[$i]['id'];?>"><br/><br/>
									<?php														 
									}
									?>			
								</div>
								
							</div>							
						</div>
						<div class="padded">
							<div class="control-group">
								
								<label class="control-label"><?php echo constant('TI_LABEL_EBOOK_BOOKS_FOR_STUDENT');?></label>
								<div class="controls">
									<input type="checkbox" name="book_for_student" value="1" <?php if( $query_ebook_result['book_for_student']=="1"){echo 'checked';}?>>
								</div>
							</div>
						</div>
						<div class="padded">
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_EBOOK_BOOKS_FOR_CENTER');?> </label>
								<div class="controls">
									<input type="checkbox" name="book_for_center" value="1" <?php if( $query_ebook_result['book_for_center']=="1"){echo 'checked';}?>>
								</div>
							</div>
						</div>
						<div class="padded">
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_EBOOK_BOOK_OPEN_FLIP_BOOK');?> </label>
								<div class="controls">
									<input type="checkbox" name="open_flip_book" value="1" <?php if( $query_ebook_result['open_flip_book']=="1"){echo 'checked';}?>>
								</div>
							</div>
						</div>			
						
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EBOOK_BOOK_EDIT');?></button>
								<input type="hidden" value="Edit_book" name="submit">
								<input type="hidden" value="<?php echo $_GET['ebid'];?>" name="ebid">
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