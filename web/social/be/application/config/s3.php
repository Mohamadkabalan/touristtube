<?php
/*
| -------------------------------------------------------------------
| Amazon S3 Configuration
| -------------------------------------------------------------------
*/

$config["accessKey"] = getenv('AWS_ACCESS_KEY_ID');
$config["secretKey"] = getenv('AWS_SECRET_ACCESS_KEY');
$config["useSSL"] = FALSE;
