<?php
session_start();

define('BASE_URL', '/SistemaEStudantes');

header('Cache-Control: no-store, no-cache, must-revalidate');

if (!isset($_SESSION['admin'])) {
    header('Location: ' . BASE_URL . '/Admin/login.php');
    exit;
}