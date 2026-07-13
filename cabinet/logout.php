<?php
require __DIR__ . '/../config.php';
unset($_SESSION['customer_id'], $_SESSION['customer_name']);
redirect('/');
