<?php
require_once __DIR__ . '/config/bootstrap.php';
session_unset();
session_destroy();
header('Location: index.php');
exit;
