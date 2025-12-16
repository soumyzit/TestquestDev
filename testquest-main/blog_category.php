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
if(!isset($_GET['cat_id']))
{
	redirect_to('index.php');
}
?>
<?php include('header.php');?>
<div class="content-wrapper">
	<?php
	
	 if(isset($_GET['cat_id'])){ //Displaying Title header of Category
		$cat_id = $_GET['cat_id'];
		$query = "SELECT cat_title FROM blog_categories  WHERE cat_id ='".$cat_id."' and status=1";
		$get_category_header = mysqli_query($con, $query);
	
		$row = mysqli_fetch_assoc($get_category_header);
		$cat_title = $row['cat_title'];
		?>
			<div class="crumina-stunning-header crumina-stunning-header--small stunning-header--content-inline bg-orange-light">
				<div class="container">
					<div class="stunning-header-content c-white custom-color">
						<div class="inline-items">
							<h4 class="stunning-header-title"><?php echo $cat_title;?></h4>
						</div>
					</div>
				</div>
			</div>
		<?php
	 }
	?>

	

	<!-- ... end Stunning Header -->
<div class="header-spacer--blog"></div>

	<!-- Blog posts-->

	<div class="container">
		<div class="row">
			<div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
				<main class="main">


				
				<?php
				if(isset($_GET['cat_id'])){
                $per_page = 10;
                if(isset($_GET['page'])){
                    $page = $_GET['page'];
                    
                    $page_1 = ($page*$per_page)-$per_page;
                    }
                else{
                    $page = 1;
                    $page_1 = 0;
                }

				$cat_id = $_GET['cat_id'];
				$query="SELECT * FROM posts WHERE post_category_id = $cat_id AND post_status ='Publish'";
                $find_post_count =mysqli_query($con, $query);
                $post_count = mysqli_num_rows($find_post_count);
                $post_count = ceil($post_count/$per_page);
                
                $query = "SELECT * FROM posts WHERE post_category_id = $cat_id AND post_status ='Publish' ORDER BY post_id DESC LIMIT $page_1,$per_page";
                $get_all_posts = mysqli_query($con, $query);
                
                while($row = mysqli_fetch_assoc($get_all_posts)){
                    $post_id = $row['post_id'];
                    $post_title = $row['post_title'];
                    $post_author = $row['post_author'];
                    $post_date = date_convert_fech($row['post_date']);
					$nameOfDay = date('D', strtotime($post_date));
					$Year = date('Y', strtotime($post_date));
					$days = date('d', strtotime($post_date));

                    $post_image = $row['post_image'];
                    $post_content =substr($row['post_content'],0,220);
                    $post_views = $row['post_views'];
					$post_comment_count = $row['post_comment_count'];
					$query_categoriy =mysqli_fetch_array(mysqli_query($con,"SELECT * FROM blog_categories WHERE cat_id = '".$row['post_category_id']."'"));
                ?>
				

					<article class="hentry post post-standard has-post-thumbnail ">

						<div class="post-thumb">
							<img src="images/blog/<?php echo $post_image;?>" alt="post">
							<a href="images/blog/<?php echo $post_image;?>" class="link-image js-zoom-image">
								<svg class="utouch-icon utouch-icon-zoom-increasing-button-outline"><use xlink:href="#utouch-icon-zoom-increasing-button-outline"></use></svg>
							</a>
							<a href="blog_details.php?post_id=<?php echo $post_id; ?>" class="link-post">
								<svg class="utouch-icon utouch-icon-link-chain"><use xlink:href="#utouch-icon-link-chain"></use></svg>
							</a>
							<div class="overlay-standard overlay--dark"></div>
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

								<a href="blog_details.php?post_id=<?php echo $post_id; ?>" class="h5 post__title entry-title"><?php echo $post_title;?></a>

								<p class="post__text"><?php echo $post_content; ?></p>

								<div class="post-additional-info">
									<span class="post__author author vcard">
										 By
										<a href="#" class="fn"><?php echo $post_author; ?></a>

									</span>

									<span class="category">
										In
										<a href="16_news.html"><?php echo $query_categoriy['cat_title']?></a>
									</span>

									<span class="post__comments">
										<a href="#"><?php echo $post_comment_count;?> <span>Comments</span></a>
									</span>

									

								</div>

							</div>
						</div>

					</article>
					<?php } 
                    //Display No result
                    $count = mysqli_num_rows($get_all_posts);
                    if($count == 0 ){
                        
                        echo "<h1 class='text-center'>No Posts Found!</h1>";
                    }  
				}
					?>

				</main>

				<div class="row mb60">
					<div class="col-lg-12">
						<nav class="navigation">
						<?php
						for($i =1;$i <= $post_count;$i++){
							if($i == $page){
								echo "<a class='page-numbers current' href='blog_category.php?cat_id=$_GET[cat_id]&page=$i'><span>$i</span></a>";
							}
							else
							{
								echo "<a class='page-numbers' href='blog_category.php?cat_id=$_GET[cat_id]&page=$i'><span>$i</span></a>";
							}
							
						}
						?>							
						</nav>
					</div>
				</div>
			</div>


			<!-- Sidebar-->

			<?php include("blog_sidebar.php");?>

			<!-- End Sidebar-->

		</div>
	</div>

	<!-- End Blog posts-->

</div>

<!-- Footer -->

<?php include('footer.php');?>