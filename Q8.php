<!DOCTYPE html>
<html>
<head>
    <title>Farm Animal Legs Calculator</title>
</head>
<body>
    <h2>Calculate Total Number of Legs</h2>
    <form method="post">
        Number of Chickens: <input type="number" name="chickens" min="0" required><br><br>
        Number of Cows: <input type="number" name="cows" min="0" required><br><br>
        Number of Pigs: <input type="number" name="pigs" min="0" required><br><br>
        <input type="submit" value="Calculate Total Legs">
    </form>

    <?php
    // Function to calculate total legs
    function calculateLegs($chickens, $cows, $pigs) {
        return ($chickens * 2) + ($cows * 4) + ($pigs * 4);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $chickens = $_POST["chickens"];
        $cows     = $_POST["cows"];
        $pigs     = $_POST["pigs"];

        // Validate input
        if (is_numeric($chickens) && $chickens >= 0 &&
            is_numeric($cows) && $cows >= 0 &&
            is_numeric($pigs) && $pigs >= 0) {

            $totalLegs = calculateLegs($chickens, $cows, $pigs);

            echo "<h3>Result:</h3>";
            echo "Chickens: " . $chickens . "<br>";
            echo "Cows: " . $cows . "<br>";
            echo "Pigs: " . $pigs . "<br>";
            echo "<strong>Total Number of Legs: " . $totalLegs . "</strong>";
        } else {
            echo "<br>Please enter valid non-negative numbers for all animals.";
        }
    }
    ?>
</body>
</html>