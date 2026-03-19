<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/plain');

// Sample test cases
$numbers = [
    'decimal_positive' => [10.5, 2.5],             // Positive decimals
    'decimal_negative' => [-10.5, 2.5],            // Negative and positive decimals
    'formatted_comma'  => ["1,000.50", "500.25"],  // Numbers with commas (thousands separator)
    'formatted_dot'    => ["1.234.567,89", "234.56"], // European format: dot as thousands separator, comma as decimal
    'large_numbers'    => [1234567890.12345, 9876543.21], // Large numbers
    'divide_by_zero'   => [10.5, 0],                // Division by zero
    'edge_case_small'  => [0.0000000000001, 10000000000], // Small number divided by a large number
];

// Function to sanitize and convert formatted numbers
function sanitize_and_convert($number) {
    $number = preg_replace('/[^0-9.,-]/', '', $number);

    if (strpos($number, ',') !== false && strpos($number, '.') !== false) {
        $number = str_replace('.', '', $number); // Remove thousands separator
        $number = str_replace(',', '.', $number); // Replace comma with dot for decimal
    }

    return floatval($number);
}

// Perform all mathematical operations and output results
foreach ($numbers as $label => $pair) {
    $num1 = $pair[0];
    $num2 = $pair[1];

    // Convert formatted numbers
    if (is_string($num1)) $num1 = sanitize_and_convert($num1);
    if (is_string($num2)) $num2 = sanitize_and_convert($num2);

    echo "\n$label:\n";

    // Addition
    $sum = $num1 + $num2;
    echo "Addition: $num1 + $num2 = $sum\n";

    // Subtraction
    $difference = $num1 - $num2;
    echo "Subtraction: $num1 - $num2 = $difference\n";

    // Multiplication
    $product = $num1 * $num2;
    echo "Multiplication: $num1 * $num2 = $product\n";

    // Division
    if ($num2 != 0) {
        $division = $num1 / $num2;
        echo "Division: $num1 ÷ $num2 = $division\n";
    } else {
        echo "Division: Cannot divide by zero\n";
    }

    // Exponentiation (raise num1 to the power of num2)
    $exponentiation = pow($num1, $num2);
    echo "Exponentiation: $num1 ^ $num2 = $exponentiation\n";

    // Modulus (remainder of division)
    $modulus = $num1 % $num2;
    echo "Modulus: $num1 % $num2 = $modulus\n";

    // Square Root
    if ($num1 >= 0) {
        $sqrt_num1 = sqrt($num1);
        echo "Square Root of $num1 = $sqrt_num1\n";
    } else {
        echo "Square Root: Cannot take the square root of a negative number\n";
    }

    // Logarithm (base 10)
    if ($num1 > 0) {
        $logarithm = log10($num1);
        echo "Logarithm (base 10) of $num1 = $logarithm\n";
    } else {
        echo "Logarithm: Cannot take the logarithm of a non-positive number\n";
    }

    // Natural Logarithm (base e)
    if ($num1 > 0) {
        $ln = log($num1);
        echo "Natural Logarithm (base e) of $num1 = $ln\n";
    } else {
        echo "Natural Logarithm: Cannot take the logarithm of a non-positive number\n";
    }

    // Absolute Value
    $abs_num1 = abs($num1);
    echo "Absolute Value of $num1 = $abs_num1\n";

    // Round
    $rounded_num1 = round($num1, 2);
    echo "Rounded Value of $num1 (2 decimal places) = $rounded_num1\n";

    // Ceiling
    $ceil_num1 = ceil($num1);
    echo "Ceiling Value of $num1 = $ceil_num1\n";

    // Floor
    $floor_num1 = floor($num1);
    echo "Floor Value of $num1 = $floor_num1\n";

    // Power of 2
    $power_of_2 = pow($num1, 2);
    echo "Power of $num1 to the power of 2 = $power_of_2\n";

    // Check if num1 is greater than num2
    $comparison = ($num1 > $num2) ? "$num1 is greater than $num2" : "$num1 is not greater than $num2";
    echo "Comparison: $comparison\n";
}
?>

