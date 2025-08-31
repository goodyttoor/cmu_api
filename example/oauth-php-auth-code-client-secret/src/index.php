<?php

echo "<h1>php get access token in authorization_code flow</h1>";

$url_template = '$auth_url?client_id=$client_id&response_type=code&redirect_uri=$redirect_uri&scope=$scope';

$vars = array(
    '$auth_url' => getenv('AUTH_URL'),
    '$client_id' => getenv('CLIENT_ID'),
    '$redirect_uri' => getenv('CALLBACK_URL'),
    '$scope' => getenv('SCOPE')
);

$url = strtr($url_template,$vars);

echo "<a href=\"$url\">Log in with CMU account</a>";
 