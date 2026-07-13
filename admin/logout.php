<?php
require __DIR__ . '/../config.php';
requireLogin();
session_destroy();
redirect('/admin/login.php');
