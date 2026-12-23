<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {

    if (!isset($_SESSION["user_id"])) {

        header("Location: login.php");
        exit();

    }
}

function requireRole($role) {

    requireLogin();

    if (!isset($_SESSION["role"]) ||
        $_SESSION["role"] !== $role) {

        http_response_code(403);

        require "forbidden.php";

        exit();

    }
}