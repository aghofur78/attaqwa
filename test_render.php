<?php
session_start();
$_SESSION['user_id'] = 1;
require 'core/Security.php';
require 'core/Database.php';
require 'core/Router.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['url'] = 'dashboard';
$r = new Router();
$r->dispatch($_GET['url']);
