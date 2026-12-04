<?php

session_start();
require_once "koneksi.php";
$_SESSION = [];

session_destroy();
header("location: login.php");
