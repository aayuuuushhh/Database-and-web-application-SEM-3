<?php

// 1. Constants and Starting Order Values
define("CAFE_NAME", "Campus Café");
define("DELIVERY_FEE", 1.50);
define("CAN_VIEW_ORDER", 1); // Bitwise permission flag

$firstName = "John";
$lastName = "Smith";
$numberOfCoffees = 12;     
$pricePerCoffee = 4.00;    
$hasStudentCard = false;    
$orderNumber = 100;
$loyaltyPoints = 10;

// 2. String and Increment Operators
$fullName = $firstName . " " . $lastName;
$currentOrderNo = ++$orderNumber; 

// 3. Arithmetic and Assignment Operators
$subtotal = $numberOfCoffees * $pricePerCoffee;
$orderTotal = $subtotal + DELIVERY_FEE;
$loyaltyPoints += 5; 

// 4. Comparison, Logical, Ternary, and Bitwise Checks
$withinBudget = ($orderTotal <= 20) ? "Yes (Within 20 budget)" : "No (Exceeds 20 budget)";
$discountStatus = ($hasStudentCard && $numberOfCoffees >= 3) ? "Student discount applies" : "No discount";
$orderType = ($numberOfCoffees >= 10) ? "Bulk order" : "Standard order";
$userPermissions = CAN_VIEW_ORDER;
$canView = ($userPermissions & CAN_VIEW_ORDER) ? "Allowed" : "Denied";

// 5. HTML Output
echo "<h2>" . CAFE_NAME . " - Order #$currentOrderNo</h2>";
echo "<p><strong>Customer:</strong> $fullName</p>";
echo "<p><strong>Order Type:</strong> $orderType ($numberOfCoffees coffees @ $pricePerCoffee)</p>";
echo "<p><strong>Subtotal:</strong> $subtotal | <strong>Delivery Fee:</strong> " . DELIVERY_FEE . " | <strong>Order Total:</strong> $orderTotal</p>";
print "<p><strong>Within Budget (<= 20):</strong> $withinBudget</p>";
print "<p><strong>Discount Status:</strong> $discountStatus</p>";
echo "<p><strong>Updated Loyalty Points:</strong> $loyaltyPoints</p>";
echo "<p><strong>View Order Permission:</strong> $canView</p>";
?>