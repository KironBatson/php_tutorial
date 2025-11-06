<!DOCTYPE html>
<html lang="eng">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Basic Calculator</title>
	</head>
	<body>
	
<h2>Simple PHP Calculator</h2>

<!-- Form for user input -->
<form method="post" action="">
    Number 1: <input type="number" name="num1" step="any" required><br><br>
    Number 2: <input type="number" name="num2" step="any" required><br><br>
    Operation: 
    <select name="operation">
        <option value="add">+</option>
        <option value="subtract">-</option>
        <option value="multiply">*</option>
        <option value="divide">/</option>
    </select><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
// Check if form is submitted
if(isset($_POST['submit'])){
    // Get input values from form
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];

    // Initialize result
    $result = 0;

    // Perform calculation based on selected operation
    if($operation == "add"){
        $result = $num1 + $num2;
    } elseif($operation == "subtract"){
        $result = $num1 - $num2;
    } elseif($operation == "multiply"){
        $result = $num1 * $num2;
    } elseif($operation == "divide"){
        if($num2 != 0){
            $result = $num1 / $num2;
        } else {
            $result = "Error: Division by zero!";
        }
    }

    // Display the result
    echo "<h3>Result: $result</h3>";
}
?>

</body>
</html>