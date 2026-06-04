<?php

require 'functions.php';
require 'Database.php';
require 'Validator.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $validator = new Validator();

    $item_name = htmlspecialchars($_POST['name']);
    $item_price = htmlspecialchars($_POST['price']);
    $item_quantity = htmlspecialchars($_POST['quantity']);

    

    if (!$validator->string($item_name, 1, 67)){
        $errors['name'] = 'The name must be between 1 and 67 characters!';
    }

    if (!$validator->decimal($item_price, 0.01, 1000)){
        $errors['price'] = 'The price must a number be between 0.01 and 1000 eddies!';
    }

    if (!$validator->integer($item_quantity, 1, 420)){
        $errors['quantity'] = 'The quantity must be a number between 1 and 420!';
    }

    if (empty($errors)){
        $db = new Database();
        $sql = 'INSERT INTO grocery_list (itemName, itemPrice, itemQuantity) VALUES (?, ?, ?)';
        $db->query($sql, [$item_name, $item_price, $item_quantity]);

        header('location: /');
        exit;
    }
}

require 'views\create.view.php';
