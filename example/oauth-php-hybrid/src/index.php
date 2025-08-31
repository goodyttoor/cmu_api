<?php
session_start();
$_SESSION['nonce'] = random_int(100000,999999);
echo "<h1>php oidc</h1>";

$url_template = '$auth_url?client_id=$client_id&response_type=code id_token&redirect_uri=$redirect_uri&scope=$scope&response_mode=form_post&nonce=$nonce';

$vars = array(
    '$auth_url' => getenv('AUTH_URL'),
    '$client_id' => getenv('CLIENT_ID'),
    '$redirect_uri' => getenv('CALLBACK_URL'),
    '$scope' => getenv('SCOPE'),
    '$nonce' => $_SESSION['nonce']
);

$url = strtr($url_template,$vars);

echo "<a href=\"$url\">Log in with CMU account</a>";
 