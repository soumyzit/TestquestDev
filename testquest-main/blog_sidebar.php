<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
				<aside aria-label="sidebar" class="sidebar sidebar-right">

					

					

					<aside class="widget w-category">
						<h5 class="widget-title"><?php echo constant("TI_WEBSITE_HEADING_BLOG_CATEGORIES");?></h5>
						<ul class="category-list">
							 <?php
                    
                                $query = "SELECT * FROM blog_categories where status=1";
                                $get_categories = mysqli_query($con, $query);

                                while($row = mysqli_fetch_assoc($get_categories)){
                                    $sidebar_cat_id = $row['cat_id'];
                                    $sidebar_cat_title = $row['cat_title'];

                                echo "<li><a href='./blog_category.php?cat_id=$sidebar_cat_id'>{$sidebar_cat_title}</a></li>";
                                }

                               ?>
						</ul>
					</aside>

				</aside>
			</div>

			<!-- End Sidebar-->
