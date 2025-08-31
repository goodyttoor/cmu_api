<?php
session_start(); 
$json = json_decode($_SESSION['access_token']);



// Get basic info
$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => getenv('BASICINFO_URL'),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => [    
    "Authorization: Bearer ".$json->access_token,    
  ],
]);

$basic_info = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  echo $_SESSION['access_token'];
  echo "<hr>";
  echo $basic_info;
  echo "<hr>";
  echo "<a href='logout.php'>Logout</a>";
}
