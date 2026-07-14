<?php
$_SERVER['REQUEST_URI'] = '/attaqwa/dashboard';
$_SERVER['REQUEST_METHOD'] = 'GET';
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['filter_periode_id'] = 1;
require 'index.php';
