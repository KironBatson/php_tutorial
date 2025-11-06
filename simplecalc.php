<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic PHP Calculator</title>
</head>
<body>

<?php
// Step 1: Declare two numbers
$num1 = 10;      // You can change this
$num2 = 5;       // You can change this

// Step 2: Perform arithmetic operations
$sum = $num1 + $num2;          // Addition
$difference = $num1 - $num2;   // Subtraction
$product = $num1 * $num2;      // Multiplication
$quotient = $num1 / $num2;     // Division

// Step 3: Display results
echo "<h2>PHP Calculator</h2>";
echo "Numbers: $num1 and $num2 <br>";
echo "Addition: $sum <br>";
echo "Subtraction: $difference <br>";
echo "Multiplication: $product <br>";
echo "Division: $quotient <br>";
?>

</body>
</html>
