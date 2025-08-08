<?php
require_once __DIR__ . "/vendor/autoload.php";

use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$log = new Logger("Pogrammer Zaman Now");
$log->pushHandler(new StreamHandler("application.log"), Logger::INFO);

$log->info("Hello Monolog");
$log->info("Selamat Belajar Composer");
