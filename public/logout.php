<?php
require_once __DIR__ . '/includes/auth.php';
session_destroy();
header('Location: ' . u('/login.php'));
exit;
