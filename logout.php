<?php
include_once('../Lib/session.php');

Session::init();
Session::destroyPublic();
session_destroy();
header('Location: login.php');
exit;
?>
