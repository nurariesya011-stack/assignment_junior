<?php
function calculateElectricity($voltage, $current, $rate, $hours) {
    // Power dalam Watt
    $power = $voltage * $current;

    // Energy dalam kWh
    $energy = ($power * $hours) / 1000;

    // Total Charge
    $total = $energy * ($rate / 100);

    return [
        "power" => $power,
        "energy" => $energy,
        "total" => $total
    ];
}

$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voltage = $_POST['voltage'];
    $current = $_POST['current'];
    $rate    = $_POST['rate'];

    // kira untuk sejam
    $hourly = calculateElectricity($voltage, $current, $rate, 1);
    // kira untuk sehari (24 jam)
    $daily  = calculateElectricity($voltage, $current, $rate, 24);

    $result = [
        "hourly" => $hourly,
        "daily"  => $daily
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electricity Calculator</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">⚡ Electricity Consumption Calculator</h2>
    <form method="POST" class="card p-4 shadow">
        <div class="form-group">
            <label>Voltage (V)</label>
            <input type="number" name="voltage" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Current (A)</label>
            <input type="number" step="0.01" name="current" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Rate (sen/kWh)</label>
            <input type="number" name="rate" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Calculate</button>
    </form>

    <?php if ($result): ?>
    <div class="mt-4 card p-4 shadow">
        <h4>Result:</h4>
        <p><b>Per Hour:</b> Power = <?= $result['hourly']['power'] ?> W, 
        Energy = <?= number_format($result['hourly']['energy'], 3) ?> kWh, 
        Charge = RM <?= number_format($result['hourly']['total'], 2) ?></p>

        <p><b>Per Day (24h):</b> Power = <?= $result['daily']['power'] ?> W, 
        Energy = <?= number_format($result['daily']['energy'], 3) ?> kWh, 
        Charge = RM <?= number_format($result['daily']['total'], 2) ?></p>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
 