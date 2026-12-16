<?php
// Part 3: Quotes and Comments
// This is a single-line comment
# This is also a single-line comment
/* This is a 
   multi-line comment */

// Set up drink order variables
$drink = "Mocha"; // a comment can follow code
$cups = 3;

// Compare double quotes, single quotes, and escaped characters
echo "I ordered $cups $drink<br>";   // double quotes
echo 'I ordered $cups $drink<br>';   // single quotes
echo "She said \"hello\"<br>";       // escaping a double quote
echo 'It\'s open<br>';               // escaping an apostrophe

// Join a string and a variable without quotes around the variable
echo "Total order: " . $cups . " cups of " . $drink . "<br>";
?>