<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'superadmin';
$_SESSION['role'] = 'superadmin';
session_write_close();
echo "Session set!";
