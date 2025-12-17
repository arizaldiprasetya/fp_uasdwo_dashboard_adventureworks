<?php
$chart = $_GET['chart'] ?? '1';

switch ($chart) {
    case '1': include 'charts1.php'; break;
    case '2': include 'charts2.php'; break;
    case '3': include 'charts3.php'; break;
    case '4': include 'charts4.php'; break;
    case '5': include 'charts5.php'; break;
    default : include 'charts1.php';
}