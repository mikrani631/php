<!DOCTYPE html>
<html>
<head>
    <title>Interest Calculator</title>
</head>
<body>
    <h2>Interest Calculator</h2>
    <form method="post">
        <label>Principal:</label>
        <input type="number" name="principal" step="0.01" required><br><br>

        <label>Rate (%):</label>
        <input type="number" name="rate" step="0.01" required><br><br>

        <label>Time (years):</label>
        <input type="number" name="time" step="0.1" required><br><br>

        <input type="submit" name="simple" value="Calculate Simple Interest">
        <input type="submit" name="compound" value="Calculate Compound Interest">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $p = $_POST['principal'];
        $r = $_POST['rate'];
        $t = $_POST['time'];

        if (isset($_POST['simple'])) {
            // Simple Interest = (P × R × T) / 100
            $si = ($p * $r * $t) / 100;
            echo "<h3>Simple Interest: Rs. " . number_format($si, 2) . "</h3>";
        }

        if (isset($_POST['compound'])) {
            // Compound Interest = P * (1 + R/100)^T - P
            $amount = $p * pow((1 + $r / 100), $t);
            $ci = $amount - $p;
            echo "<h3>Compound Interest: Rs. " . number_format($ci, 2) . "</h3>";
        }
    }
    ?>
</body>
</html>
