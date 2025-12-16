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

function encrypt_string($input)
{
	$inputlen = strlen($input);// Counts number characters in string $input
    $randkey = rand(1, 9); // Gets a random number between 1 and 9 
    $i = 0;
    while ($i < $inputlen)
    { 
        $inputchr[$i] = (ord($input[$i]) - $randkey);//encrpytion 
        $i++; // For the loop to function
    } 
	//Puts the $inputchr array togtheir in a string with the $randkey add to the end of the string
    $encrypted = implode('.', $inputchr) . '.' . (ord($randkey)+50);
    return $encrypted;
}

function decrypt_string($input)
{
  $input_count = strlen($input); 
  $dec = explode(".", $input);// splits up the string to any array
  $x = count($dec);
  $y = $x-1;// To get the key of the last bit in the array 
  $calc = $dec[$y]-50;
  $randkey = chr($calc);// works out the randkey number 
  $i = 0;
  $real='';
  while ($i < $y)
  { 
    $array[$i] = $dec[$i]+$randkey; // Works out the ascii characters actual numbers
    $real .= chr($array[$i]); //The actual decryption 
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
					
				</div>
			</div>
		</div>
	<?php															 
	}	
}


function smLanguage($lang){
	setcookie("StockManagerLanguage", $lang, time()+(3600*24*90));
	header("Location: http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
	exit;
}


function mysql_prep($value) {
	
	return $value;	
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
/*function currencyConverter($currency_from,$currency_to,$currency_input){
    $yql_base_url = "http://query.yahooapis.com/v1/public/yql";
    $yql_query = 'select * from yahoo.finance.xchange where pair in ("'.$currency_from.$currency_to.'")';
    $yql_query_url = $yql_base_url . "?q=" . urlencode($yql_query);
    $yql_query_url .= "&format=json&env=store%3A%2F%2Fdatatables.org%2Falltableswithkeys";
    $yql_session = file_get_contents($yql_query_url);
    $yql_json =  json_decode($yql_session,true);
    $currency_output = (float) $currency_input*$yql_json['query']['results']['rate']['Rate'];

    return $currency_output;
}*/


function currencyConverterNew($currency_from,$currency_to,$currency_input){
    $yql_base_url = "http://query.yahooapis.com/v1/public/yql";
    $yql_query = 'select * from yahoo.finance.xchange where pair in ("'.$currency_from.$currency_to.'")';
    $yql_query_url = $yql_base_url . "?q=" . urlencode($yql_query);
    $yql_query_url .= "&format=json&env=store%3A%2F%2Fdatatables.org%2Falltableswithkeys";
    $yql_session = curl_init($yql_query_url);
    curl_setopt($yql_session, CURLOPT_RETURNTRANSFER,true);
    $yqlexec = curl_exec($yql_session);
    $yql_json =  json_decode($yqlexec,true);
    $currency_output = (float) $currency_input*$yql_json['query']['results']['rate']['Rate'];
    return $currency_output;
}


function yahoofinance_convert($from, $to, $currency_input) {
$url = 'http://finance.yahoo.com/d/quotes.csv?e=.csv&f=sl1d1t1&s='. $from . $to .'=X';
$handle = @fopen($url, 'r');
 
if ($handle) {
$result = fgets($handle, 4096);
fclose($handle);
}
$return = explode(',',$result);
$to_value = $return[1] * $currency_input;
 
return $to_value;
}
/* Create 10 digits random number */
function accountNumber()
{
	$number = substr(number_format(time() * rand(),0,'',''),0,10);
	$time=date("His", time());
	$accountnumber=$number + $time;
	return $accountnumber;
}
function GetPageName()
{
$page = basename($_SERVER['PHP_SELF']); // Get script filename without any path information
$page = str_replace( array( '.php', '.htm', '.html' ), '', $page ); // Remove extensions
$page = str_replace( array('-', '_'), ' ', $page); // Change underscores/hyphens to spaces
$page = ucwords( $page ); // uppercase first letter of every word
return $page;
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
?>