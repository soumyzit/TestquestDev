<?php
include('include/configure.php');
if (!in_array("2", $explode_permistion)) {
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
	// Handle File Upload
	$qr_filename = '';
	if (isset($_FILES['payment_qr']) && $_FILES['payment_qr']['error'] == 0) {
		$target_dir = "payment_qr/";
		if (!file_exists($target_dir)) {
			mkdir($target_dir, 0755, true);
		}

		$file_tmp = $_FILES['payment_qr']['tmp_name'];
		$file_name = basename($_FILES['payment_qr']['name']);
		$file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
		$allowed = ['jpg', 'jpeg', 'png', 'gif'];

		if (in_array($file_ext, $allowed)) {
			$qr_filename = uniqid("qr_", true) . "." . $file_ext;
			$target_file = $target_dir . $qr_filename;

			if (!move_uploaded_file($file_tmp, $target_file)) {
				$error .= "Error uploading QR code file.<br/>";
			}
		} else {
			$error .= "Invalid QR code file type.<br/>";
		}
	}

	// Insert category
	$query_insert_category = mysqli_query($con, "INSERT INTO catigories (categories_status) VALUES('1')");
	$lastinsert_id = mysqli_insert_id($con);

	if ($query_insert_category && $lastinsert_id) {
		foreach ($languages as $lang) {
			$lang_id = $lang['id'];
			$category_name = htmlspecialchars($_POST['category_name'][$lang_id]);
			mysqli_query($con, "INSERT INTO catigories_description (categories_id, languages_id, categories_name, payment_qr) VALUES('$lastinsert_id','$lang_id','$category_name','$qr_filename')");
		}
		$message_success .= constant('TI_MESSAGE_CATEGORY_SUCCESSFULLY');
	} else {
		$error .= constant('TI_MESSAGE_CATEGORY_ERROR');
	}
}
?>

<!-- HTML layout continues -->
<div class="main-content">
	<div class="container-fluid">
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
						<i class="icon-linode"></i>
						<?php echo constant('TI_MAIN_HEADING_CATEGORY'); ?>
					</h3>
				</div>
			</div>
		</div>

		<div class="container-fluid padded">
			<div class="box">
				<?php include("message.php"); ?>
				<div class="box-header">
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_CATEGORY'); ?></a>
						</li>
						<li>
							<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_CATEGORY'); ?></a>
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
											<div><?php echo constant('TI_TABLE_HEADING_CATEGORY_CATEGORY_NAME'); ?></div>
										</th>
										<th>
											<div>QR Code</div>
										</th>
										<th>
											<div><?php echo constant('TI_TABLE_HEADING_OPTIONS'); ?></div>
										</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$query = mysqli_query($con, "SELECT catigories.categories_id, catigories.categories_status, catigories_description.categories_name, catigories_description.payment_qr FROM catigories INNER JOIN catigories_description ON catigories.categories_id = catigories_description.categories_id WHERE languages_id='" . $_SESSION['admin_languages_id'] . "'");

									while ($row = mysqli_fetch_array($query)) {
									?>
										<tr>
											<td><?php echo $row['categories_name']; ?></td>
											<td>
												<?php if (!empty($row['payment_qr'])) { ?>
													<a href="payment_qr/<?php echo $row['payment_qr']; ?>" target="_blank">
														<img src="payment_qr/<?php echo $row['payment_qr']; ?>" alt="QR Code" width="60" height="60" style="object-fit:contain;" />
													</a>
												<?php } else { ?>
													<span>No QR</span>
												<?php } ?>
											</td>

											

											<td align="center">
												<?php if ($row['categories_status'] == 1) { ?>
													<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('category-status.php?cid=<?php echo encrypt_string($row['categories_id']); ?>')" class="btn btn-green btn-small"><i class="fas fa-lock-open"></i></a>
												<?php } else { ?>
													<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('category-status.php?cid=<?php echo encrypt_string($row['categories_id']); ?>')" class="btn btn-gold btn-small"><i class="fas fa-lock"></i></a>
												<?php } ?>
												<a href="category-edit.php?cid=<?php echo encrypt_string($row['categories_id']); ?>" class="btn btn-gray btn-small"><i class="fas fa-pencil-alt"></i></a>
												<a href="#modal-delete" data-toggle="modal" onclick="modal_delete('category-delete.php?cid=<?php echo encrypt_string($row['categories_id']); ?>')" class="btn btn-red btn-small"><i class="fas fa-trash-alt"></i></a>
											</td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>

						<div class="tab-pane box" id="add" style="padding: 5px">
							<div class="box-content">
								<form action="" method="post" enctype="multipart/form-data" class="form-horizontal validatable" target="_top">
									<div class="padded">
										<div class="control-group">
											<label class="control-label"><?php echo constant('TI_LABEL_CATEGORY_NAME_CATEGORY_NAME'); ?></label>
											<div class="controls">
												<?php
												foreach ($languages as $lang) {
												?>
													<input type="text" class="validate[required]" name="category_name[<?php echo $lang['id']; ?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_CATEGORY_CATEGORYNAME'); ?>" />
													&nbsp;&nbsp;<img src="include/languages/<?php echo $lang['directory']; ?>/images/<?php echo $lang['image']; ?>" title="<?php echo $lang['name']; ?>"><br><br>
												<?php } ?>

												<label>Upload Payment QR:</label><br>
												<input type="file" name="payment_qr" accept=".jpg,.jpeg,.png,.gif" />
											</div>
										</div>
									</div>
									<div class="form-actions">
										<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CATEGORY_ADD_CATEGORY'); ?></button>
										<input type="hidden" name="submit" value="Add new Category">
									</div>
								</form>
							</div>
						</div>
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
	<div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_CATEGORY_DELETE'); ?></div>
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