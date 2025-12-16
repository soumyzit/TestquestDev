<?php

function yahoofinance_convert($from, $to, $currency_input)
{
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
  $currency_code_from=$_POST["currency_code_from"];
  $currency_code_to=$_POST["currency_code_to"];
  $amount=$_POST["amount"];


$conversion= yahoofinance_convert($currency_code_from, $currency_code_to, $amount);


echo '<h3 class="title" style="color:#818484">Value of '.$currency_code_from.' '.$amount.' is '.$currency_code_to.' '.$conversion.'</h3>';

 
 

?>