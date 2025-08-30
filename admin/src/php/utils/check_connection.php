<?php

require_once(__DIR__ . '/all_includes.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    echo "Non autorisé - Redirection...";
    header("Location: /Techno%20internet/ConcessionnaireB/index_.php?page=login.php");
    exit();
}
