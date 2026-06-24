<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

User::logout();
redirect(ADMIN_URL . '/login.php');