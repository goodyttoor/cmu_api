<?php
session_start();

unset($_SESSION['access_token']);

$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => getenv('AUTH_URL'),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => http_build_query([
    'client_id' => getenv('CLIENT_ID'),
    'scope' => getenv('SCOPE')
  ]),
  CURLOPT_HTTPHEADER => [
    "Accept: */*",
    "Content-Type: application/x-www-form-urlencoded",
    "User-Agent: Thunder Client (https://www.thunderclient.com)"
  ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  $_SESSION['response'] =  $response;
  header('Location: /authorize.php');
}