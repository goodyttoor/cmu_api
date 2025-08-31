<?php
session_start();

echo $_SESSION['nonce'];
echo "<hr>";
$id_token = $_POST['id_token'];
echo $id_token;
echo "<hr>";

// Decode the ID token without using php-jwt
list($header, $payload, $signature) = explode('.', $id_token);

// Base64 decode the header and payload
$decoded_header = json_decode(base64_decode($header), true);
$decoded_payload = json_decode(base64_decode($payload), true);

echo '<pre>';
echo "Header:\n";
print_r($decoded_header);
echo "\nPayload:\n";
print_r($decoded_payload);
echo '</pre>';