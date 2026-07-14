<?php
session_start();
$_SESSION['filter_periode_id'] = 1;
$_SERVER['REQUEST_METHOD'] = 'GET';
$urlParts = ['', 'api', 'keuangan', 'get_report_data'];
require 'core/Router.php';
