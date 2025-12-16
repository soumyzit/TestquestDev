<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
?>
  

	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                       <i class="fas fa-book-reader"></i>
					<?php echo constant('TI_MAIN_HEADING_EBOOK');?> </h3>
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
						<?php echo constant('TI_SUB_HEADING1_EBOOK');?></a>
						</li>					
					</ul>
				</div>
				<div class="box-content padded">
					<div class="tab-content">           
						<div class="tab-pane box active" id="list">
						<?php 
						$query=mysqli_query($con,"SELECT ebook.ebook_id, ebook.ebook_category, ebook.ebook_subcategory, ebook.ebook_status, ebook.ebook_by_admin,  ebook.ebook_by_center, ebook.ebook_create, ebook.book_for_center, ebook.book_for_student, ebook.open_flip_book,  ebook_description.ebook_name, ebook_description.ebook_cove_image, ebook_description.ebook_PDF, ebook_description.languages_id, catigories_description.categories_name, subcategories_description.subcategories_name FROM ebook INNER join ebook_description ON ebook.ebook_id = ebook_description.ebook_id INNER join catigories_description on ebook.ebook_category=catigories_description.categories_id INNER join subcategories_description on ebook.ebook_subcategory=subcategories_description.subcategories_id where ebook_description.languages_id='".$_SESSION['center_languages_id']."' and catigories_description.languages_id='".$_SESSION['center_languages_id']."' and subcategories_description.languages_id='".$_SESSION['center_languages_id']."' and ebook.ebook_status=1 and ebook.book_for_center=1");
						if(mysqli_num_rows($query)>0)
						{?>
							<div id="bookshelf_five" class="bs-container" style="padding-top:20px">       
							<section> 
							<?php
							while($row=mysqli_fetch_array($query))
							{ 
								if($row['open_flip_book']==1)
								{?>
									<div class="bs-shelf-image">    
									<a href="e-book-flip.php?ebid=<?php echo encrypt_string($row['ebook_id']);?>" target="_blank"><img src="../images/book/cover/<?php echo $row['ebook_cove_image']?>" alt=""></a> 
									<div class="bs-textbox">
										<p><?php echo $row['ebook_name']?></p>                      
									</div>
								</div>
								<?php }
								else
								{?>
								<div class="bs-shelf-image">    
									<a href="download.php?action=downloadfile&file=../images/book/pdf/<?php echo $row['ebook_PDF']?>"><img src="../images/book/cover/<?php echo $row['ebook_cove_image']?>" alt=""></a> 
									<div class="bs-textbox">
										<p><?php echo $row['ebook_name']?></p>                      
									</div>
								</div>

								<?php }
							 } ?>
							<div class="bs-shelf-image"></div>
							</section>
							</div> 
							<script>
							$('#bookshelf_five').bookshelf({
							max_width:200,
							max_height:300,
							space:20,
							color:"#dd9933",width:1080,
							});

							</script>
							<!-- end start bookshelf -->

						<?php }
						else
						{
							echo "E book is not avaliable. Please wait......... or contact for admin or center";
						}
						?>

						</div>	
					</div>
				</div>
			</div> 
		</div>       
		<?php include("copyright.php");?>        
	</div>
</div>
</body>