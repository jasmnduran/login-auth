<?php
session_start();
require 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId(clientId: '329994807347-s8k5mdaa16mus96s48bgcm7v0d0t5pkm.apps.googleusercontent.com');
$client->setClientSecret(clientSecret: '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');
$client->setRedirectUri(redirectUri: 'http://localhost/login-auth/oauth2callback.php');
$client->addScope(scope_or_scopes: "email");
$client->addScope(scope_or_scopes: "profile");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode(code: $_GET['code']);
    if (!isset($token['error'])) {
        $client->setAccessToken(token: $token['access_token']);
        $google_oauth = new Google_Service_Oauth2(clientOrConfig: $client);
        $google_account_info = $google_oauth->userinfo->get();
        $_SESSION['email'] = $google_account_info->email;
        $_SESSION['name'] = $google_account_info->name;
        header(header: 'Location: welcome.php');
        exit();
    } else {
        // more descriptive error for debugging
        echo "Error logging in with Google: " . htmlspecialchars(string: $token['error']) . "\n";
        if (isset($token['error_description'])) {
            echo htmlspecialchars(string: $token['error_description']);
        }
    }
} else {
    header(header: 'Location: index.php');
    exit();
}