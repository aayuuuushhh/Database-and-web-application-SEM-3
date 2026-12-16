<?php
require "header.php";
// part 1 Set Up the Booking Data
$customerName = "David Smith";          
$customerAge = 70;                      
$ticketPrice = 38.00;                   
$numberOfTickets = 4;                   
$isCinemaMember = true;                 

$interestedFilms = [
    "Doomsday",
    "Spiderman",
    "The Batman"
];

$discountCode = null;

echo "<h2>Cinema Booking Details</h2>";
echo "Customer Name: " . $customerName . "<br>";
echo "Customer Age: " . $customerAge . "<br>";
echo "Ticket Price: " . number_format($ticketPrice, 2) . "<br>";
echo "Number of Tickets: " . $numberOfTickets . "<br>";

echo "<h3>Data Type Inspection (var_dump)</h3>";

echo "Is Cinema Member: ";
var_dump($isCinemaMember);
echo "<br>";

echo "Discount Code: ";
var_dump($discountCode);
echo "<br>";

echo "Interested Films:";
var_dump($interestedFilms);
echo "<br>";

// part 2 Calculate the booking cost
$subtotal = $ticketPrice * $numberOfTickets;
$bookingFeePerTicket = 2.00;
$totalBookingFee = $bookingFeePerTicket * $numberOfTickets;
$bookingTotal = $subtotal + $totalBookingFee;

$points = 10;
$points += 5;

$isWithinBudget = ($bookingTotal <= 160); 

//part 3 Make decisions with if/ elseif/ else statements
if ($customerAge < 12) {
    $ticketCategory = "child";
} elseif ($customerAge <= 17) {
    $ticketCategory = "teen";
} elseif ($customerAge <= 64) {
    $ticketCategory = "adult";
} else {
    $ticketCategory = "senior";
}

echo "<h3>Booking Cost Breakdown</h3>";
echo "Subtotal: " . number_format($subtotal, 2) . "<br>";
echo "Total Booking Fee: " . number_format($totalBookingFee, 2) . "<br>";
echo "Booking Total: " . number_format($bookingTotal, 2) . "<br>";
echo "Ticket Category: " . $ticketCategory . "<br>";
echo "Loyalty Points: " . $points . "<br>";

echo "Is Within Budget: ";
var_dump($isWithinBudget);
echo "<br>";

//part 4A  while loop - print the tickets
$ticketNumber = 1;
while ($ticketNumber <= $numberOfTickets) {
    echo "Printing ticket $ticketNumber <br>";
    $ticketNumber++;
}

//part 4B do-while - perform booking checks
echo "<h3>Booking Checks</h3>";
$checksRemaining = 3;
do {
    echo "Booking check in progress...<br>";
    $checksRemaining--;
} while ($checksRemaining > 0);

//part 5A for loop - generate seat labels
echo "<h3>Seat Labels</h3>";
for ($seat = 1; $seat <= 5; $seat++) {
    echo "Seat: A$seat <br>";
}

//part 5B foreach - display film choices
echo "<h3>Interested Films</h3>";
foreach ($interestedFilms as $film) {
    echo "Film: $film <br>";
}

// part 6A Search for one film and stop
$targetFilm = "Ramayana";
$found = false;

foreach ($interestedFilms as $film) {
    echo "Checking: $film <br>";
    if ($film === $targetFilm) {
        echo "Target film found: $film <br>";
        $found = true;
        break;
    }
}

if (!$found) {
    echo "Target film '$targetFilm' is not available.<br>";
}
//part 6b switch to produce a customer message
switch ($ticketCategory) {
    case "child":
        echo "Child ticket selected.<br>";
        break;
    case "teen":
        echo "Teen ticket selected.<br>";
        break;
    case "adult":
        echo "Adult ticket selected.<br>";
        break;
    case "senior":
        echo "Senior ticket selected.<br>";
        break;
    default:
        echo "Invalid ticket category.<br>";
        break;
}
include "footer.php";
?>