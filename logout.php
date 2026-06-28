<?php
require_once __DIR__ . '/config/init.php';

unset($_SESSION['admin']);
flash('success', 'Anda berhasil logout.', 'success');
redirect('login.php');
