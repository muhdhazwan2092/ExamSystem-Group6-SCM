<?php
require 'config.php';
if (!empty($_SESSION['user'])) audit($db, 'LOGOUT', null);
$_SESSION = [];
session_destroy();
session_start();
flash('You have been logged out.');
redirect('index.php');
