<?php

/* =========================
   DATABASE CONFIGURATION
   ========================= */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'foodie_db');

/* =========================
   ERROR HANDLING (PROD SAFE)
   ========================= */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    /* =========================
       CREATE CONNECTION
       ========================= */

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    /* =========================
       SET CHARSET (EMOJI SUPPORT)
       ========================= */

    $conn->set_charset("utf8mb4");

} catch (Exception $e) {

    /* =========================
       ERROR DISPLAY (DEV MODE)
       ========================= */

    die("
        <h3 style='color:red;'>❌ Database Connection Failed</h3>
        <pre>" . $e->getMessage() . "</pre>
    ");
}

?>