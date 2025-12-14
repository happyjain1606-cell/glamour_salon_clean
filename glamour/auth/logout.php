<?php
require_once __DIR__ . '/../inc/helpers.php';
session_unset();
session_destroy();
header('Location: /index.php');
exit;
