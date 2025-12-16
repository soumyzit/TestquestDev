<?php
include('include/configure.php');
if (!in_array("5", $explode_permistion)) //100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success = '';
$error = '';
if (isset($_POST['submit'])) {
	$category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '0';
	$page_name = isset($_POST['page_name']) ? $_POST['page_name'] : '';
	if (!empty($_POST['subject_id'])) {
		$subject_id = "";
		@$subject_select = $_POST['subject_id'];
		if (is_array($subject_select)) {
			foreach ($subject_select as $key => $val) {
				$subject_id .= "$val,";
			}
		}
		$subject = substr($subject_id, 0, -1);
	} else {
		$subject = '';
	}

	$query_insert_subcategory = mysqli_query($con, "INSERT INTO subcategories (subcategories_status,subjects_id,categories_id,subcategory_icon,page_name) VALUES('1','" . $subject . "','" . $category_id . "','','" . $page_name . "')");
	$lastinsert_id = mysqli_insert_id($con);

	if ($query_insert_subcategory) {
		if ($query_insert_subcategory) {
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++) {
				$query_insert_subcategory_des = mysqli_query($con, "INSERT INTO subcategories_description (subcategories_id, languages_id, subcategories_name) VALUES('" . $lastinsert_id . "','" . $languages[$i]['id'] . "','" . mysqli_real_escape_string($con, $_POST['subcategories_name'][$languages[$i]['id']]) . "')");
			}
		}
	}
	if (!empty($_FILES['subcategory_icon']['name']) and isset($lastinsert_id)) {
		$current_time = date("Y_m_d_h_i_s");
		$filename = $current_time . '_' . $_FILES['subcategory_icon']['name'];
		$img_dir = "../images/subcategory-icon/";
		$img = explode('.', $_FILES['subcategory_icon']['name']);
		$img_type = $img[1]; //image type(like jpg.png,gif,bmp)
		$extension_type = strtolower($img_type);
		if (in_array($extension_type, array('jpg', 'jpeg', 'gif', 'png', 'pdf'))) {
			if ($extension_type == 'jpg' || $extension_type == 'jpeg' || $extension_type == 'gif' || $extension_type == 'png' || $extension_type == 'pdf') {
				$originalImage = $img_dir . $filename;
				$fileupload = move_uploaded_file($_FILES['subcategory_icon']['tmp_name'], $originalImage);
				if ($fileupload) {
					$Query_Update_subcategories = mysqli_query($con, "update subcategories set subcategory_icon='" . $filename . "' where subcategories_id='" . $lastinsert_id . "'");
				}
			}
		}
	}


	if ($query_insert_subcategory) {
		$message_success .= constant('TI_MESSAGE_SUBCATEGORY_SUCCESSFULLY');
	} else {
		$error .=  constant('TI_MESSAGE_SUBCATEGORY_ERROR');
	}
}


?>
<div class="main-content">
	<div class="container-fluid">
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
						<i class="icon-cubes"></i>
						<?php echo constant('TI_MAIN_HEADING_SUBCATEGORY'); ?>
					</h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<?php include("message.php"); ?>
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_SUBCATEGORY'); ?></a>
					</li>
					<li>
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_SUBCATEGORY'); ?></a>
					</li>
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
							<thead>
								<tr>
									<th>
										<div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_CATEGORY_NAME'); ?></div>
									</th>
									<th>
										<div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_SUBCATEGORY_NAME'); ?></div>
									</th>
									<th>
										<div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_ICON'); ?></div>
									</th>

									<th>
										<div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_SUBJECT_NAME'); ?></div>
									</th>

									<th>
										<div><?php echo constant('TI_TABLE_HEADING_OPTIONS'); ?></div>
									</th>
								</tr>
							</thead>
							<tbody>
								<?php

								$query = mysqli_query($con, "SELECT subcategories.subcategories_id, subcategories.subcategories_status, subcategories.subcategory_icon, subcategories.subjects_id, subcategories.categories_id, subcategories_description.subcategories_name, subcategories_description.languages_id FROM subcategories INNER join subcategories_description ON subcategories.subcategories_id = subcategories_description.subcategories_id where languages_id='" . $_SESSION['admin_languages_id'] . "'");

								while ($row = mysqli_fetch_array($query)) {
									$query_category = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM catigories_description where categories_id='" . $row['categories_id'] . "' and languages_id='" . $_SESSION['admin_languages_id'] . "'"));
									$Multi_subject_name = "";
								?>
									<tr>
										<td><?php echo $query_category['categories_name']; ?></td>
										<td><?php echo $row['subcategories_name']; ?></td>
										<td>
											<?php if ($row['subcategory_icon'] != "") { ?>
												<img src="../images/subcategory-icon/<?php echo $row['subcategory_icon']; ?>" width="24px" height="24px">
											<?php } ?>

										</td>
										<td><?php

												if ($row['subjects_id'] != "") {
													$subject_id_explode = explode(",", $row['subjects_id']);
													$subject_id_length = count($subject_id_explode);

													for ($j = 0; $j < $subject_id_length; $j++) {
														$query_subject = mysqli_fetch_array(mysqli_query($con, "select * from subjects_description where subjects_id='" . $subject_id_explode[$j] . "' and languages_id='" . $_SESSION['admin_languages_id'] . "'"));
														$Multi_subject_name .= $query_subject['subject_name'] . ", ";
													}
													echo $subject_name = substr($Multi_subject_name, 0, -2);
												}

												?></td>

										<td align="center">
											<?php
											if ($row['subcategories_status'] == 1) { ?>

												<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('sub-category-status.php?scid=<?php echo encrypt_string($row['subcategories_id']); ?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE'); ?>"><i class="fas fa-lock-open"></i></a>
											<?php } else { ?>

												<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('sub-category-status.php?scid=<?php echo encrypt_string($row['subcategories_id']); ?>')" class="btn btn-gold btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE'); ?>"><i class="fas fa-lock"></i></a>
											<?php } ?>
											<a data-toggle="modal" href="sub-category-edit.php?scid=<?php echo encrypt_string($row['subcategories_id']); ?>" class="btn btn-gray btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_EDIT'); ?>"><i class="fas fa-pencil-alt"></i></a>

											<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('sub-category-delete.php?scid=<?php echo encrypt_string($row['subcategories_id']); ?>')" class="btn btn-red btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_DELETE'); ?>"><i class="fas fa-trash-alt"></i></a>

											<!-- <a data-toggle="modal" href="create-page.php?scid=<?php echo encrypt_string($row['subcategories_id']); ?>" class="btn btn-gray btn-small"><?php echo 'Page'; ?></a> -->
										</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>

					<div class="tab-pane box" id="add" style="padding: 5px">
						<div class="box-content">
							<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
								<div class="padded">
									<div class="control-group">
										<label class="control-label"><?php echo constant("TI_LABEL_SUBCATEGORY_SUBJECT_NAME"); ?></label>
										<div class="controls">

											<select name="subject_id[]" class="chzn-select" multiple>
												<option><?php echo constant('TI_DROPDOWN_SUBCATEGORY_QUESTION_SELECT_SUBJECT_NAME'); ?></option>
												<?php
												$query = mysqli_query($con, "SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='" . $_SESSION['admin_languages_id'] . "' and subjects_status=1");

												while ($result_subject = mysqli_fetch_array($query)) {
												?>
													<option value="<?php echo $result_subject['subjects_id']; ?>"><?php echo $result_subject['subject_name']; ?></option>

												<?php } ?>
											</select>
										</div>
									</div>
								</div>
								<div class="padded">
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_CATEGORY_NAME'); ?></label>
										<div class="controls">
											<select name="category_id" class="chzn-select">
												<option><?php echo constant('TI_DROPDOWN_CATEGORY_NAME'); ?></option>
												<?php

												$query_category = mysqli_query($con, "SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='" . $_SESSION['admin_languages_id'] . "' and categories_status=1");

												while ($result_category = mysqli_fetch_array($query_category)) {
												?>
													<option value="<?php echo $result_category['categories_id']; ?>"><?php echo $result_category['categories_name']; ?></option>

												<?php } ?>

											</select>
										</div>
									</div>
								</div>
								<div class="padded">
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_SUBCATEGORY_NAME'); ?></label>
										<div class="controls">
											<?php
											for ($i = 0, $n = sizeof($languages); $i < $n; $i++) {

											?>
												<input type="text" class="validate[required]" name="subcategories_name[<?php echo $languages[$i]['id']; ?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_SUBCATEGORY_SUBCATEGORYNAME'); ?>" />&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory']; ?>/images/<?php echo $languages[$i]['image'] ?>" title="<?php echo $languages[$i]['name'] ?>"><br /><br />

											<?php
											}
											?>
										</div>
									</div>
								</div>

								<div class="padded">
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_SUBCATEGORY_ICON'); ?></label>
										<div class="controls">
											<input type="file" name="subcategory_icon">
										</div>
									</div>
								</div>

								<div class="padded">
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_SUBCATEGORY_PAGENAME'); ?></label>
										<div class="controls">
											<input type="text" name="page_name">
										</div>
									</div>
								</div>






								<div class="form-actions">
									<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_SUBCATEGORY_ADD_SUBCATEGORY'); ?></button>
									<input type="hidden" value="Add new SubCategory" name="submit">
								</div>
							</form>
						</div>
					</div>
					<!----CREATION FORM ENDS--->

				</div>
			</div>
		</div>
	</div>
	<?php include("copyright.php"); ?>
</div>
</div>




</body>

<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
	<div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA'); ?></div>
	<div class="modal-footer">
		<!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT'); ?></button> -->
		<button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE'); ?></button>
	</div>
</div>
<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION'); ?></h6>
	</div>
	<div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_SUBCATEGORY_DELETE'); ?></div>
	<div class="modal-footer">
		<a href="#" id="delete_link" class="btn btn-red"><?php echo constant('TI_BUTTON_CONFIRME'); ?></a>
		<button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL'); ?></button>
	</div>
</div>


<!-----------HIDDEN MODAL ACTIVE STATUS CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION'); ?></h6>
	</div>
	<div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE'); ?></div>
	<div class="modal-footer">
		<a href="#" id="active_link" class="btn btn-red"><?php echo constant('TI_BUTTON_CONFIRME'); ?></a>
		<button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL'); ?></button>
	</div>
</div>


<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION'); ?></h6>
	</div>
	<div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_DEACTIVE'); ?></div>
	<div class="modal-footer">
		<a href="#" id="deactive_link" class="btn btn-red"><?php echo constant('TI_BUTTON_CONFIRME'); ?></a>
		<button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL'); ?></button>
	</div>
</div>






<script>
	function modal(param1, param2, param3) {
		document.getElementById('modal-body').innerHTML =
			'<iframe id="frame1" src="category-edit.php?c_id=' + param2 + '" width="100%" height="100%" frameborder="0"></iframe>';
		document.getElementById('modal-tablesLabel').innerHTML = param1.replace("_", " ");
	}

	function modal_delete(param1) {
		document.getElementById('delete_link').href = param1;
	}

	function modal_status_active(param1) {
		document.getElementById('active_link').href = param1;
	}

	function modal_status_deactive(param1) {
		document.getElementById('deactive_link').href = param1;
	}
</script>

</html>