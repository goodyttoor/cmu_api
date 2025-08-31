<?php
session_start();

$response = json_decode($_SESSION['response'], true);

$verification_uri = $response['verification_uri'];
$qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($verification_uri);

echo '<img src="' . $qrCodeUrl . '" alt="QR Code">';
echo "<h1>".$response['user_code']."</h1>";
echo "<p>".$response['message']."</p>";

$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => getenv('TOKEN_URL'),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => http_build_query([
    'client_id' => getenv('CLIENT_ID'),
    'grant_type' => 'urn:ietf:params:oauth:grant-type:device_code',
    'device_code' => $response['device_code']
  ]),
  CURLOPT_HTTPHEADER => [
    "Accept: */*",
    "Content-Type: application/x-www-form-urlencoded",
    "User-Agent: Thunder Client (https://www.thunderclient.com)"
  ],
]);

$access_token_response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo $err;
} else {
    $access_token_response = json_decode($access_token_response, true);
    if (isset($access_token_response['access_token'])) {
        //echo "Access Token: " . $access_token_response['access_token'];
        $_SESSION['access_token'] = $access_token_response['access_token'];
    } else {
        echo json_encode($access_token_response);
    }
}
?>

<script>
  // Check if the access token is present in the session
  const accessToken = <?php echo json_encode($_SESSION['access_token'] ?? null); ?>;
  if (!accessToken) {
    setTimeout(function(){
      window.location.reload(1);
    }, 10000);
  } else {
    // Redirect to the next step/page
    window.location.href = 'userinfo.php';
  }
</script>
