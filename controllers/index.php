<?php

require 'functions.php';
require 'Database.php';


$groceries_db = new Database();

$groceries = $groceries_db->query("SELECT * from grocery_list");

if (!is_array($groceries)) {
    $groceries = [];
}

$totalCost = array_reduce($groceries, function($count, $item) {
    return $count + $item['itemTotalCost'];
}, 0);


require 'views\index.view.php';

