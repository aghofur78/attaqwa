<?php
$_GET['action'] = 'list';
$_SERVER['REQUEST_METHOD'] = 'GET';
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['filter_periode_id'] = 1;
$_SESSION['filter_periode_mulai'] = '2020-01-01';
$_SESSION['filter_periode_selesai'] = '2030-12-31';

require 'core/Database.php';
require 'core/Security.php';

$urlParts = ['api', 'berita', 'list'];
require 'api/berita.php';
