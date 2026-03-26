<?php
// ============================================================
// logout.php — Destroy Session & Redirect
// ============================================================
require_once 'config/db.php';

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to home
redirect('index.php');
