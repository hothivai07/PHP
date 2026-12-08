<?php
session_start(); 
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    $index = $_POST['index'] ?? '';
    $productName = trim($_POST['productName'] ?? '');
    $productPrice = $_POST['productPrice'] ?? '';
    $isValid = $productName !== '' && is_numeric($productPrice) && $productPrice >= 0;
    if ($action === 'add' && $isValid) {
        $_SESSION['products'][] = ['name' => $productName, 'price' => $productPrice];
    } elseif ($action === 'update' && $isValid && isset($_SESSION['products'][$index])) {
        $_SESSION['products'][$index] = ['name' => $productName, 'price' => $productPrice];
    } elseif ($action === 'delete' && isset($_SESSION['products'][$index])) {
        unset($_SESSION['products'][$index]);
    }
}
header("Location: index.php");
exit;