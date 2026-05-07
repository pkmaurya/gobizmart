<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

session_destroy();
session_start();
setFlash('success', 'You have been logged out.');
redirect('login');
