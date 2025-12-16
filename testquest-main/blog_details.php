<?php 
error_reporting (E_ALL ^ E_NOTICE);
include("mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));
if($query_general_setting['Home_Page_Status']!=1)
{
	?>
		<script type="text/javascript">
		var url = 'index.php';
		window.location.href = url;
		</script>
	<?php
}
date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();
include('english.php');
include("admin/include/function.php");
if(basename(url())!="index.php" or basename(url())!="index.php?log=1"){
$explode_permistion=explode(",",$_SESSION['area_permistion']);
}

?>
<?php include('header.php');?>
<div class="crumina-stunning-header crumina-stunning-header--small stunning-header--content-inline bg-orange-light">
	<div class="container">
		<div class="stunning-header-content c-white custom-color">
			<div class="inline-items">
				<h4 class="stunning-header-title"><?php echo constant('TI_WEBSITE_BREADCRUMB_HEADING_BLOG');?></h4>
			</div>
		</div>
	</div>
</div>
<div class="content-wrapper">
<div class="header-spacer--blog"></div>

	<!-- Blog posts-->

	<div class="container">
		<div class="row">
			<div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
				
				<article class="hentry post post-standard has-post-thumbnail post-standard-details">
				<?php
					if(isset($_GET['post_id']))
					{
						$post_id = $_GET['post_id'];
						$query="UPDATE posts SET post_views = post_views + 1 WHERE post_id = $post_id";
						$get_post_view = mysqli_query($con,$query);
                    
						$query = "SELECT * FROM posts WHERE post_id ={$post_id} ";
						$get_all_posts = mysqli_query($con, $query);
                
						while($row = mysqli_fetch_assoc($get_all_posts)){
                    
						$post_title = $row['post_title'];
						$post_author = $row['post_author'];
						$post_date = date_convert_fech($row['post_date']);
						$nameOfDay = date('D', strtotime($post_date));
						$Year = date('Y', strtotime($post_date));
						$days = date('d', strtotime($post_date));

						$post_image = $row['post_image'];
						$post_content = $row['post_content'];
						$post_views = $row['post_views'];
						$post_comment_count = $row['post_comment_count'];
						$query_categoriy =mysqli_fetch_array(mysqli_query($con,"SELECT * FROM blog_categories WHERE cat_id = '".$row['post_category_id']."'"));
					?>

					<div class="post-thumb">
						
						<img src="images/blog/<?php echo $post_image;?>" alt="post">
						
					</div>

					<div class="post__content">
						
						<div class="post__date">

							<time class="published">
								<a href="#" class="number"><?php echo $days;?></a>
								<span class="month"><?php echo  date('F', strtotime($post_date))?> <?php echo $Year;?></span>
								<span class="day"><?php echo  date('l', strtotime($post_date))?></span>
							</time>

						</div>

						<div class="post__content-info">

							<h3 class="post__title entry-title"><?php echo $post_title; ?></h3>

							<div class="post-additional-info">
								<span class="post__author author vcard">
									By
									<a href="#" class="fn"><?php echo $post_author; ?></a>
								</span>
								<span class="category">
									In
									<a href="blog_category.php?cat_id=<?php echo $query_categoriy['cat_id']?>"><?php echo $query_categoriy['cat_title']?></a>
								</span>
								<span class="post__comments">
									<a href="#"><?php echo $post_comment_count;?><span> Comments</span></a>
								</span>
							</div>

						</div>
						<div style='text-align:justify'>
						<?php echo $post_content; ?>
						</div>
					</div>
				<?php } 
					
					}?>
				</article>
	<?php
$post_id = $_GET['post_id'];
$ids_array=array();
$query_posts = mysqli_query($con,"SELECT post_id FROM posts WHERE post_status = 'Publish'");
while($result_id=mysqli_fetch_array($query_posts))	
{
	$ids_array[]=$result_id['post_id'];
}
 $k = array_search($post_id, $ids_array); //$k = 1;
if($k==0 or $k<0)
{
	$links_prev="#";
}
else
{
	$links_prev="blog_details.php?post_id=".$ids_array[$k-1];
}

if($ids_array[$k+1]!="")
{	
	 $links_next="blog_details.php?post_id=".$ids_array[$k+1];
}
else
{
	 $links_next="#";
}

?>	


				<div class="pagination-arrow">
					<a href="<?php echo $links_prev?>" class="btn-next-wrap">
						<div class="btn-prev">
							<svg class="utouch-icon icon-hover utouch-icon-arrow-left-1"><use xlink:href="#utouch-icon-arrow-left-1"></use></svg>
							<svg class="utouch-icon utouch-icon-arrow-left1"><use xlink:href="#utouch-icon-arrow-left1"></use></svg>
						</div>
						<div class="btn-content">
							<div class="btn-content-title">&nbsp;&nbsp;Previous Post</div>
							<!-- <p class="btn-content-subtitle">Video Post Format...</p> -->
						</div>
						
					</a>

					<a href="<?php echo $links_next;?>" class="btn-prev-wrap">
						
						<div class="btn-content">
							<div class="btn-content-title">Next Post&nbsp;&nbsp;</div>
							<!-- <p class="btn-content-subtitle">Standard Post Format...</p> -->
						</div>
						<div class="btn-next">
							<svg class="utouch-icon icon-hover utouch-icon-arrow-right-1"><use xlink:href="#utouch-icon-arrow-right-1"></use></svg>
							<svg class="utouch-icon utouch-icon-arrow-right1"><use xlink:href="#utouch-icon-arrow-right1"></use></svg>
						</div>
					</a>

			

					

				</div>



			


			</div>


			<!-- Sidebar-->

			<?php include("blog_sidebar.php");?>

			<!-- End Sidebar-->

		</div>
	</div>

	<!-- End Blog posts-->

</div>

<?php include('footer.php');?>