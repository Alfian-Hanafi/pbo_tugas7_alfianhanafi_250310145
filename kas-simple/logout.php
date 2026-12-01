<?php
require_once __DIR__ . '/config.php';

(new Auth())->logout();
header('Location: login.php');
exit;
