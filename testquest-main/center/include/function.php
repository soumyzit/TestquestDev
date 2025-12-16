<?php
function favicon()
{
	global $con;
	$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select g_favicon from general_setting where g_id=1"));
	if(!empty($query_general_setting['g_favicon']))
	{		
		echo '<link rel="apple-touch-icon" sizes="57x57" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="60x60" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="72x72" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="76x76" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="114x114" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="120x120" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="144x144" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="152x152" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="apple-touch-icon" sizes="180x180" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="icon" type="image/png" sizes="192x192"  href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="icon" type="image/png" sizes="32x32" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="icon" type="image/png" sizes="96x96" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="icon" type="image/png" sizes="16x16" href="../images/logo/favicon/'.$query_general_setting['g_favicon'].'">';
		echo '<link rel="manifest" href="../favicon/manifest.json">';
	}
	else
	{		
		echo '<link rel="apple-touch-icon" sizes="57x57" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="60x60" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="72x72" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="76x76" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="114x114" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="120x120" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="144x144" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="152x152" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="apple-touch-icon" sizes="180x180" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="icon" type="image/png" sizes="192x192"  href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="icon" type="image/png" sizes="32x32" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="icon" type="image/png" sizes="96x96" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="icon" type="image/png" sizes="16x16" href="../images/logo/defaultfavicon/favicon.png">';
		echo '<link rel="manifest" href="../favicon/manifest.json">';	
	}
}
function walletBalance($walletAccountNumber)
{
		global $con;
		$stmt = $con->prepare('SELECT w_id, w_net_balance FROM wallet where w_account_number=? ORDER BY w_id DESC LIMIT 1');
		$stmt->bind_param('i', $walletAccountNumber);
		$stmt->execute(); 
		$stmt->store_result();
		$numRows=$stmt->num_rows;
		
		$stmt->execute(); 	
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();
		if($numRows > 0)
		{
			$currentBalace=$row['w_net_balance'];
			
		}
		else{
			$currentBalace='0';
		}	
		return $currentBalace;		
	}
function encrypt_string($input)
{
	$inputlen = strlen($input);
    $randkey = rand(1, 9); 
    $i = 0;
    while ($i < $inputlen)
    { 
        $inputchr[$i] = (ord($input[$i]) - $randkey);
        $i++; 
    } 	
    $encrypted = implode('.', $inputchr) . '.' . (ord($randkey)+50);
    return $encrypted;
}

function decrypt_string($input)
{
  $input_count = strlen($input); 
  $dec = explode(".", $input);
  $x = count($dec);
  $y = $x-1;
  $calc = $dec[$y]-50;
  $randkey = chr($calc);
  $i = 0;
  $real='';
  while ($i < $y)
  { 
    $array[$i] = $dec[$i]+$randkey; 
    $real .= chr($array[$i]);
    $i++;
  }; 
  $input = $real;
  return $input;
}

function add_my_google_analytics($g_google_analytics) 
{
?>
	<script type="text/javascript">
	  var _gaq = _gaq || [];
	  _gaq.push(['_setAccount', '<?php echo $g_google_analytics;?>']);
	  _gaq.push(['_trackPageview']);
	  (function() {
		var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
		ga.src = ('https:' == document.location.protocol ? 'https://ssl' :
	'http://www') + '.google-analytics.com/ga.js';
		var s = document.getElementsByTagName('script')[0];
	s.parentNode.insertBefore(ga, s);
	  })();
	</script> 
<?php
}

function redirect_to($location = NULL)
{
	if($location != NULL)
	{		
	?>
		<script type="text/javascript">
		var url = '<?php echo $location;?>';
		window.location.href = url;
		</script>
		<?php
		exit;
	}
}


function get_languages() {
	global $con;
    $languages = mysqli_query($con,"select languages_id, name, code, image, directory from languages order by sort_order");

    while ($result=mysqli_fetch_array($languages)) {
      $languages_array[] = array('id' => $result['languages_id'],'name' => $result['name'],'code' => $result['code'],'image' => $result['image'],'directory' => $result['directory']);
      
    }

    return $languages_array;
  }
 



function get_question_for_edit($question_id) {
	global $con;
	$languages = get_languages();	
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_description where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));
	?>
	<div class="box closable-chat-box">
		<div class="box-content">
			<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
			<div class="chat-message-box">

					<textarea  name="question[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION');?>"><?php echo $query_question_description['main_question'];?></textarea>
					<script>
					CKEDITOR.replace( "question[<?php echo $languages[$i]['id'];?>]");
					 CKEDITOR.config.allowedContent = true;
					</script> 
			</div>							
		</div>
	</div>

	<?php														 
	}
}


function get_video_question_for_edit($question_id) {
	global $con;
	$languages = get_languages();	
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_description where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));
	?>

		<video width="100%" height="100%" autoplay controls preload loop>
		<source src="../video/<?php echo $query_question_description['main_question'];?>" type="video/mp4">
		<source src="../video/<?php echo $query_question_description['main_question'];?>" type="video/ogg">
		Your browser does not support the video tag.
		</video> <br/><br/>
		<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/>
		<input type="file" accept="video/*"  name="question_<?php echo $languages[$i]['id'];?>"><br/><br/>

	<?php														 
	}
}


function get_audio_question_for_edit($question_id) {
	global $con;
	$languages = get_languages();	
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_description where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));
	?>	
		
		
		<audio controls loop>
		<source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/ogg">
		<source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/mpeg">
		Your browser does not support the audio element.
		</audio>  <br/><br/>
		<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/>
		<input type="file" accept="audio/*"  name="question_<?php echo $languages[$i]['id'];?>"><br/><br/>

	<?php														 
	}
}









function get_hint_for_edit($question_id) {
	global $con;
	$languages = get_languages();	
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_question_audio_video_paragraph=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));	
		?>

	<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
		<div class="box closable-chat-box">
			<div class="box-content">
				<div class="chat-message-box">
					<textarea  name="hint[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT');?>"><?php echo $query_question_audio_video_paragraph['hint']?></textarea>
					<script>
					CKEDITOR.replace( "hint[<?php echo $languages[$i]['id'];?>]");
					 CKEDITOR.config.allowedContent = true;
					</script> 
					
				</div>
			</div>
		</div>
	<?php															 
	}	
}

function get_explanation_for_edit($question_id) {
	global $con;
	$languages = get_languages();	
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_question_audio_video_paragraph=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));	
		?>

	<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
		<div class="box closable-chat-box">
			<div class="box-content">
				<div class="chat-message-box">
					<textarea  name="explanation[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION');?>"><?php echo $query_question_audio_video_paragraph['explanation']?></textarea>
					<script>
					CKEDITOR.replace( "explanation[<?php echo $languages[$i]['id'];?>]");
					CKEDITOR.config.allowedContent = true;
					</script> 
				</div>
			</div>
		</div>
	<?php															 
	}	
}


function get_marks_for_edit($question_id) {
	global $con;
	$languages = get_languages();	

	$query_question_audio_video_paragrap_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."'"));	
	?>
	<input type="text" class="validate[required,custom[integer]]" name="marks" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>" value="<?php echo $query_question_audio_video_paragrap_marks['Marks'];?>"/>
	<?php	
}




/* Create 10 digits random number */
function accountNumber()
{
	$number = substr(number_format(time() * rand(),0,'',''),0,10);
	$time=date("His", time());
	$accountnumber=$number + $time;
	return $accountnumber;
}




function smLanguage($lang){
	setcookie("StockManagerLanguage", $lang, time()+(3600*24*90));
	header("Location: http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
	exit;
}




	


function confirm_query($result_set) {
if(!$result_set) {
        die("datebase query failed." . mysql_error());
    }
}
 function url(){
  return sprintf(
    "%s://%s%s",
    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
    $_SERVER['HTTP_HOST'],
    $_SERVER['REQUEST_URI']
  );
}


function random_string($length) {
    $key = '';
    $keys = array_merge(range(0, 9), range('a', 'z'));

    for ($i = 0; $i < $length; $i++) {
        $key .= $keys[array_rand($keys)];
    }

    return $key;
}

function createRandomString($string_length, $character_set) {
  $random_string = array();
  for ($i = 1; $i <= $string_length; $i++) {
    $rand_character = $character_set[rand(0, strlen($character_set) - 1)];
    $random_string[] = $rand_character;
  }
  shuffle($random_string);
  return implode('', $random_string);
}

function validUniqueString($string_collection, $new_string, $existing_strings='') {
  if (!strlen($string_collection) && !strlen($existing_strings))
    return true;
  $combined_strings = $string_collection . ", " . $existing_strings;
  return (strlen(strpos($combined_strings, $new_string))) ? false : true;
}

function createRandomStringCollection($string_length, $number_of_strings, $character_set, $existing_strings = '') {
  $string_collection = '';
  for ($i = 1; $i <= $number_of_strings; $i++) {
    $random_string = createRandomString($string_length, $character_set);
    while (!validUniqueString($string_collection, $random_string, $existing_strings)) {
      $random_string = createRandomString($string_length, $character_set);
    }
    $string_collection .= ( !strlen($string_collection)) ? $random_string : ", " . $random_string;
  }
  return $string_collection;
}




function CountRows($table, $field = NULL, $value = NULL){
     
        if($field != NULL && $value != NULL){
            return mysqli_num_rows(mysqli_query($con,"SELECT * FROM `".$table."` WHERE `".$field."` = `".$value."`"))or die(mysql_error($con));
        }else{
            return mysqli_num_rows(mysqli_query($con,"SELECT * FROM `".$table."`"));   
        }
    }


function randomNumber($length) {
    $result = '';

    for($i = 0; $i < $length; $i++) {
        $result .= mt_rand(0, 9);
    }

    return date("Ymd").$result;
}








function url_origin( $s, $use_forwarded_host = false )
{
    $ssl      = ( ! empty( $s['HTTPS'] ) && $s['HTTPS'] == 'on' );
    $sp       = strtolower( $s['SERVER_PROTOCOL'] );
    $protocol = substr( $sp, 0, strpos( $sp, '/' ) ) . ( ( $ssl ) ? 's' : '' );
    $port     = $s['SERVER_PORT'];
    $port     = ( ( ! $ssl && $port=='80' ) || ( $ssl && $port=='443' ) ) ? '' : ':'.$port;
    $host     = ( $use_forwarded_host && isset( $s['HTTP_X_FORWARDED_HOST'] ) ) ? $s['HTTP_X_FORWARDED_HOST'] : ( isset( $s['HTTP_HOST'] ) ? $s['HTTP_HOST'] : null );
    $host     = isset( $host ) ? $host : $s['SERVER_NAME'] . $port;
    return $protocol . '://' . $host;
}

function full_url( $s, $use_forwarded_host = false )
{
    return url_origin( $s, $use_forwarded_host ) . $s['REQUEST_URI'];
}

$absolute_url = full_url( $_SERVER );





function OrdinalNumberSuffix($num) {
    if (!in_array(($num % 100),array(11,12,13))){
      switch ($num % 10) {
        // Handle 1st, 2nd, 3rd
        case 1:  return $num.'st';
        case 2:  return $num.'nd';
        case 3:  return $num.'rd';
      }
    }
    return $num.'th';
  }
function percentage_count($exam_id)
{	global $con;	
	
	$select_query=mysqli_fetch_array(mysqli_query($con, "select user_score,total_score FROM main_exam_status where exam_id='".$exam_id."'"));

	$percentage=(($select_query['user_score']*100)/$select_query['total_score']);	
	return number_format($percentage, 2);	

}

function count_average($exam_id)
{	global $con;	
	$select_query=mysqli_fetch_array(mysqli_query($con, "select avg(user_score) as marksavg FROM main_exam_status where exam_id='".$exam_id."'"));
	
	
	return number_format($select_query['marksavg'], 2);
	
	//echo $number_of_rows=mysqli_num_rows($select_query);

}
	// function to calculate the standard deviation 
	// of array elements 
	function Stand_Deviation($exam_id) 
	{ global $con;

		$select_query=mysqli_query($con, "select user_score FROM main_exam_status where exam_id='".$exam_id."'");
		$score_value=array();
		while($result=mysqli_fetch_array($select_query))
		{
			$score_value[]=$result['user_score'];
		}
		//$user_score_string=substr($score_value,0,-1);

		$arr=$score_value;
		
		$num_of_elements = count($arr); 
		
		$variance = 0.0; 
		
		
				// calculating mean using array_sum() method 
		$average = array_sum($arr)/$num_of_elements; 
		
		foreach($arr as $i) 
		{ 
			
			// sum of squares of differences between 
						// all numbers and means. 
			$variance += pow(($i - $average), 2); 
		} 

		return	number_format((float)sqrt($variance/$num_of_elements), 2); 
		 
	} 
	// Input array 
	//$arr = array(35,37,39,41,43,45,6,49,5,53,55,7,59,45,63,7,67,69,6,73,75,77,5,81,4,85,87,23); 

	

	function z_score($user_score,$exam_id)
	{
		global $con;
		$average=count_average($exam_id);
		$S_D=Stand_Deviation($exam_id);

		if($S_D>0)
		{
			$score=(($user_score-$average)/$S_D);
			return number_format($score,2);
		}
		else
		{
			return number_format('0',2);
		}
	}

function stanstandardised_score($user_score,$exam_id)
{
	global $con;
	$s_s=(z_score($user_score,$exam_id)*15)+100;
	return number_format($s_s,2);
}
function date_convert($start_date)
{
	$startdateexplode=explode("/",$start_date);
	$start_day=$startdateexplode[1];
	$start_month=$startdateexplode[0];
	$start_year=$startdateexplode[2];
	$start_date_create=$start_year.'-'.$start_month.'-'.$start_day;
	return $start_date_create;
}


function date_convert_fech($start_date)//
{
	$date_explode=explode("-",$start_date);									
	$date_month=$date_explode[1];
	$date_year=$date_explode[0];
	$date_day=$date_explode[2];
	$exam_date_format=$date_day.'-'.$date_month.'-'.$date_year;
	return $exam_date_format;
}
/* Create 10 digits random number */
function subjective_count_average($exam_id)
{	global $con;	
	$select_query=mysqli_fetch_array(mysqli_query($con, "select avg(user_score) as marksavg FROM descriptiv_main_exam_status where exam_id='".$exam_id."'"));
	
	
	return number_format($select_query['marksavg'], 2);
	
	//echo $number_of_rows=mysqli_num_rows($select_query);

}
function subjective_Stand_Deviation($exam_id) 
{ global $con;

	$select_query=mysqli_query($con, "select user_score FROM descriptiv_main_exam_status where exam_id='".$exam_id."'");
	$score_value=array();
	while($result=mysqli_fetch_array($select_query))
	{
		$score_value[]=$result['user_score'];
	}
	//$user_score_string=substr($score_value,0,-1);

	$arr=$score_value;
	
	$num_of_elements = count($arr); 
	
	$variance = 0.0; 
	
	
			// calculating mean using array_sum() method 
	$average = array_sum($arr)/$num_of_elements; 
	
	foreach($arr as $i) 
	{ 
		
		// sum of squares of differences between 
					// all numbers and means. 
		$variance += pow(($i - $average), 2); 
	} 

	return	number_format((float)sqrt($variance/$num_of_elements), 2); 
	 
} 

function subjective_z_score($user_score,$exam_id)
{
	global $con;
	$average=subjective_count_average($exam_id);
	$S_D=subjective_Stand_Deviation($exam_id);

	if($S_D>0)
	{
		$score=(($user_score-$average)/$S_D);
		return number_format($score,2);
	}
	else
	{
		return number_format('0',2);
	}
}

function subjective_stanstandardised_score($user_score,$exam_id)
{
	global $con;
	$s_s=(subjective_z_score($user_score,$exam_id)*15)+100;
	return number_format($s_s,2);
}
// Generate token
function GetToken($length){
     $token = "";
     $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
     $codeAlphabet.= "abcdefghijklmnopqrstuvwxyz";
     $codeAlphabet.= "0123456789";
     $max = strlen($codeAlphabet); // edited

    for ($i=0; $i < $length; $i++) {
        $token .= $codeAlphabet[rand(0, $max-1)];
    }

    return $token;
}


function date_convert_fech_calender($start_date)//
{
	$date_explode=explode("-",$start_date);									
	$date_month=$date_explode[1];
	$date_year=$date_explode[0];
	$date_day=$date_explode[2];
	$exam_date_format=$date_month.'/'.$date_day.'/'.$date_year;
	return $exam_date_format;
}
function QuestionMarksSum($CenterId, $SubjectsId, $LanguagesId)
{
	global $con;
	$question_total_marks=mysqli_query($con,"SELECT question.question_id, SUM(question_audio_video_paragraph.Marks) as total_mark FROM question INNER join question_audio_video_paragraph ON question.question_id=question_audio_video_paragraph.question_id where question_audio_video_paragraph.subjects_id='".$SubjectsId."' and question_audio_video_paragraph.languages_id='".$LanguagesId."' and question.center_id='".$CenterId."' and question.create_by=1");
	$result=mysqli_fetch_array($question_total_marks);
	if($result['total_mark']>0)
	{
		return $result['total_mark'];
	}
	else
	{
		return '0';
	}
}

function TotalQuestionInSubject($CenterId, $SubjectsId)
{
	global $con;
	$query_question=mysqli_query($con,"select sum( total_questions ) as totalquestion from question where subjects_id='".$SubjectsId."' and create_by=1  and center_id='".$CenterId."'");

	$result=mysqli_fetch_array($query_question);
	if($result['totalquestion']>0)
	{
		return $result['totalquestion'];
	}
	else
	{
		return '0';
	}
}

function avatar($CenterID)
{
	global $con;
	$query_center=mysqli_query($con,"select avatar from center where center_id='".$CenterID."'");
	$result=mysqli_fetch_array($query_center);
	if(!empty($result['avatar']))
	{
		return $result['avatar'];
	}
	else
	{
		return '0';
	}
}
function CenterDetails($CenterID)
{
	global $con;
	$query_center=mysqli_query($con,"select * from center where center_id='".$CenterID."'");
	$result=mysqli_fetch_array($query_center);

	$CenterArrayValue=array($result['name'],$result['institution_name'],$result['phoneno'],$result['avatar'],$result['logo'],$result['adress'],$result['country'],$result['state'],$result['email_address']);
	return $CenterArrayValue;
        
}
?>