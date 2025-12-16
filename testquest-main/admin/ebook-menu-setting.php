<?php
include('include/configure.php');
if(!in_array("16.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';

if(isset($_POST['submit']))
{	
	$g_flip_book_menu_download = isset($_POST['g_flip_book_menu_download'])? $_POST['g_flip_book_menu_download']: 0;	

	$g_flip_book_menu_prev_page = isset($_POST['g_flip_book_menu_prev_page'])? $_POST['g_flip_book_menu_prev_page']: 0;

	$g_flip_book_menu_next_page = isset($_POST['g_flip_book_menu_next_page'])? $_POST['g_flip_book_menu_next_page']: 0;

	$g_flip_book_menu_zoom_in = isset($_POST['g_flip_book_menu_zoom_in'])? $_POST['g_flip_book_menu_zoom_in']: 0;

	$g_flip_book_menu_zoom_out = isset($_POST['g_flip_book_menu_zoom_out'])? $_POST['g_flip_book_menu_zoom_out']: 0;	

	$g_flip_book_menu_zoom_auto = isset($_POST['g_flip_book_menu_zoom_auto'])? $_POST['g_flip_book_menu_zoom_auto']: 0;

	$g_flip_book_menu_show_all_pages = isset($_POST['g_flip_book_menu_show_all_pages'])? $_POST['g_flip_book_menu_show_all_pages']: 0;

	$g_flip_book_menu_full_normal_screen = isset($_POST['g_flip_book_menu_full_normal_screen'])? $_POST['g_flip_book_menu_full_normal_screen']: 0;

	

	$query_update_general_setting=mysqli_query($con,"update general_setting set g_flip_book_menu_download='".$g_flip_book_menu_download."', g_flip_book_menu_prev_page='".$g_flip_book_menu_prev_page."', g_flip_book_menu_next_page='".$g_flip_book_menu_next_page."', g_flip_book_menu_zoom_in='".$g_flip_book_menu_zoom_in."',	g_flip_book_menu_zoom_out='".$g_flip_book_menu_zoom_out."', g_flip_book_menu_zoom_auto='".$g_flip_book_menu_zoom_auto."', g_flip_book_menu_show_all_pages='".$g_flip_book_menu_show_all_pages."', g_flip_book_menu_full_normal_screen='".$g_flip_book_menu_full_normal_screen."' where g_id=1");	

	if($query_update_general_setting)
	{
		$message_success .= constant('TI_MESSAGE_EBOOK_MENU_SETTING_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_EBOOK_MENU_SETTING_ERROR');
	}
	
}
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));

	
?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-book-reader"></i><?php echo constant('TI_MAIN_HEADING_EBOOK_MENU_SETTING');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_EBOOK_MENU_SETTING');?></a>
					</li>
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
                        <div class="padded">
							
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_DOWNLOAD');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_download" <?php if( $query_general_setting['g_flip_book_menu_download']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_PREV_PAGE');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_prev_page" <?php if( $query_general_setting['g_flip_book_menu_prev_page']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_NEXT_PAGE');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_next_page" <?php if( $query_general_setting['g_flip_book_menu_next_page']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_ZOOM_IN');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_zoom_in" <?php if( $query_general_setting['g_flip_book_menu_zoom_in']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	


							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_ZOOM_OUT');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_zoom_out" <?php if( $query_general_setting['g_flip_book_menu_zoom_out']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	


							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_ZOOM_AUTO');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_zoom_auto" <?php if( $query_general_setting['g_flip_book_menu_zoom_auto']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_SHOW_ALL_PAGES');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_show_all_pages" <?php if( $query_general_setting['g_flip_book_menu_show_all_pages']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EBOOK_MENU_SETTING_FULL_NORMAL_SCREEN');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_flip_book_menu_full_normal_screen" <?php if( $query_general_setting['g_flip_book_menu_full_normal_screen']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	
										
							
                         
							            
							
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_GENERAL_SETTING_UPDATE');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
                        </div>
                    </form>                
                </div>                
			</div>
            
		</div>
	</div>
</div>
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah').attr('src', e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imgInp").change(function(){
        readURL(this);
    });
</script>            </div>       
    <?php include("copyright.php");?>        
	</div>
	</div>
</body> 
</html>