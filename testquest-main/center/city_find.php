<?php
include('include/configure.php');

$zone_id=intval($_GET['zone_id']);
$query=mysqli_query($con,"SELECT * FROM city WHERE zone_id=".$zone_id." and status=1 order by name");

?>
<select name="city_id"  class="chzn-select">
<option >Please select City</option>
<?php while($row=mysqli_fetch_array($query)) { ?>
<option value=<?php echo $row['id']?>><?php echo ucfirst($row['name']);?></option>
<?php } ?>
</select>
