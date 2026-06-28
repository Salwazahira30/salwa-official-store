<?php
require_once __DIR__ . '/../config/init.php';

if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

redirect('login.php');
