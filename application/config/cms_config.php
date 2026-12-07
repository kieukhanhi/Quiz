<?php

$config['site_name'] = 'Hệ thống trắc nghiệm';
$config['High_score'] = 280;
$config['Exceptional'] = 280;
$config['target_dir'] = 'uploads/';
$config['video_dir'] = 'video/';
$config['sales_target'] = 80;
$config['knowledge_testing'] = 20;
$config['score'] = 1;
$config['percent'] = 100;
$config['protocol'] = "smtp";
$config['smtp_host'] = getenv('QUIZ_SMTP_HOST') ?: '';
$config['smtp_port'] = (int) (getenv('QUIZ_SMTP_PORT') ?: 587);
$config['smtp_user'] = getenv('QUIZ_SMTP_USER') ?: ''; 
$config['from_email'] = getenv('QUIZ_SMTP_FROM') ?: '';
$config['from_name'] = "fonterra";
$config['smtp_pass'] = getenv('QUIZ_SMTP_PASSWORD') ?: '';
$config['charset'] = "utf-8";
$config['mailtype'] = "html";
$config['newline'] = "\r\n";

$config['smtp_crypto'] = getenv('QUIZ_SMTP_CRYPTO') ?: 'tls';
