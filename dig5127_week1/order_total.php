<?php

$itemName = "Latte";
$itemPrice = 4.25;
$quantity = 3;

$totalCost = $itemPrice * $quantity;

echo "<h2>Order Cost Calculator</h2>";
echo "Item: $itemName<br>";
echo "Price per item: $itemPrice<br>";
echo "Quantity: $quantity<br>";
echo "<strong>Total Cost: $totalCost</strong>";
?>