<!DOCTYPE html>
<html>
<head>
    <title>Football Team Points Calculator</title>
</head>
<body>
    <h2>Calculate Total Points of a Football Team</h2>
    <form method="post">
        Number of Wins: <input type="number" name="wins" min="0" required><br><br>
        Number of Draws: <input type="number" name="draws" min="0" required><br><br>
        Number of Losses: <input type="number" name="losses" min="0" required><br><br>
        <input type="submit" value="Calculate Total Points">
    </form>

    <?php
    // Function to calculate total points
    function calculatePoints($wins, $draws, $losses) {
        $pointsFromWins  = $wins * 3;
        $pointsFromDraws = $draws * 1;
        $pointsFromLoss  = $losses * 0;

        return $pointsFromWins + $pointsFromDraws + $pointsFromLoss;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $wins   = $_POST["wins"];
        $draws  = $_POST["draws"];
        $losses = $_POST["losses"];

        // Validate input
        if (is_numeric($wins) && $wins >= 0 &&
            is_numeric($draws) && $draws >= 0 &&
            is_numeric($losses) && $losses >= 0) {

            $totalPoints = calculatePoints($wins, $draws, $losses);

            echo "<h3>Result:</h3>";
            echo "Wins: " . $wins . "<br>";
            echo "Draws: " . $draws . "<br>";
            echo "Losses: " . $losses . "<br>";
            echo "<strong>Total Points: " . $totalPoints . "</strong>";
        } else {
            echo "<br>Please enter valid non-negative numbers for all inputs.";
        }
    }
    ?>
</body>
</html>