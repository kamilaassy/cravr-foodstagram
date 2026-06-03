<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
header('Location: '.(isLoggedIn() ? BASE_URL.'/feed.php' : BASE_URL.'/login.php'));
exit;
