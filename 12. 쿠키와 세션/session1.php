<?php
session_save_path('./session');
session_start();
$_SESSION['title'] = '세션1';
?>