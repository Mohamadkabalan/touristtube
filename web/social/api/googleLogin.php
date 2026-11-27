<?php
ini_set('display_errors', 1);
require_once("heart.php");
//include_once ("../src/facebook.php");
header('Content-type: application/json');
$submit_post_get = array_merge($request->query->all(),$request->request->all());

$client_type = isset($submit_post_get['client_type']) ? $submit_post_get['client_type'] : CLIENT_ANDROID;
$access_token = $submit_post_get['access_token'];

$access_token = '{"access_token":"' . getenv('GOOGLE_ACCESS_TOKEN') . '","token_type":"Bearer","expires_in":3598,"id_token":"' . getenv('GOOGLE_ID_TOKEN') . '","created":1445086932}';
//$access_token = "";
$client_id = "298211353457-j3f9djilrsbbjdvspb840barkqthcg7u.apps.googleusercontent.com";
$client_secret = getenv('GOOGLE_CLIENT_SECRET');

//$redirect_uri = "http://tt.com/social/api/googleLogin.php";

$client = new Google_Client();
$client->setClientId($client_id);
$client->setClientSecret($client_secret);
$client->addScope("email");
$client->addScope("profile");
//$authUrl = $client->createAuthUrl();
//echo $authUrl;exit;
//try{
//    $token_data = $client->verifyIdToken($access_token)->getAttributes();
//    print_r($token_data);exit;
//}
//catch(Exception $ex){
//    echo $ex->getMessage();
//    exit;
//}

try{
$client->setAccessToken($access_token);
}
catch(Exception $ex){
    echo $ex->getMessage();
    exit;
}

//print_r($client);
//echo "test";

try{
$service = new Google_Service_Oauth2($client);

$user = $service->userinfo->get();
}
catch(Exception $ex){
    echo $ex->getMessage();
    exit;
}
echo json_encode($user);exit;

$id = $user->id;
$name = $user->name;
$email = $user->email;
$link = $user->link;
$picture = $user->picture;