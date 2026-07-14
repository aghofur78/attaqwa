<?php
session_start();
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SESSION['filter_periode_id'] = 1;
$_POST['action'] = 'get_report_data';
require 'api/keuangan.php';
