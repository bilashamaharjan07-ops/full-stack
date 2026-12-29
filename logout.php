<?php
require 'session_config.php';
require 'blade.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;
