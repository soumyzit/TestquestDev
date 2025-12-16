<?php
include('../admin/include/configure.php');
$languages = get_languages();
$category_id=intval($_GET['category_id']);

$query=mysqli_query($con,"SELECT subcategories.subcategories_id, subcategories.subcategories_status, subcategories.subjects_id, subcategories.categories_id, subcategories_description.subcategories_name, subcategories_description.languages_id FROM subcategories INNER join subcategories_description ON subcategories.subcategories_id = subcategories_description.subcategories_id where languages_id='".$query_general_setting['g_language_default_id']."' and categories_id='".$category_id."' and subcategories_status=1");

?>
<select name="subcategories_id" onchange="getsubject(<?php echo $category_id;?>,this.value)">
<option ><?php echo constant('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY');?></option>
<?php while($row=mysqli_fetch_array($query)) { ?>
<option value="<?php echo $row['subcategories_id']?>"><?php echo $row['subcategories_name'];?></option>
<?php } ?>
</select>
