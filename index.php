<?php
$error = $name = $type = "";
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $prev  = $_POST["prev"] ?? null;
    $curr  = $_POST["curr"] ?? null;
    $type  = $_POST["type"] ?? "Residential";

    if ($name === "" || $prev === null || $curr === null) {
        $error = "Please fill in all fields.";
    } elseif ((float)$curr < (float)$prev) {
        $error = "Current reading cannot be lower than previous.";
    } else {
        $usage     = (float)$curr - (float)$prev;
        $rate      = $usage > 200 ? 15.00 : 10.00;
        $surcharge = $type === "Commercial" ? 500.00 : 0.00;
        $result    = [
            'usage' => $usage,
            'rate' => $rate,
            'surcharge' => $surcharge,
            'total' => ($usage * $rate) + $surcharge
        ];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Eco-Friendly Electric Bill App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #5f78a1;
            font-family: Arial, sans-serif;
        }

        .app-box {
            max-width: 600px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn-calc:hover {
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="app-box">
    <h2 class="text-center mb-4">Eco-Friendly Electric Bill App</h2>

    <?php if ($result): ?>
        <div class="alert alert-success mt-3">
            <p><strong>Consumer Name:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Customer Type:</strong> <?php echo htmlspecialchars($type); ?></p>
            <p><strong>Usage:</strong> <?php echo number_format($result['usage'], 2); ?> kWh</p>
            <p><strong>Rate per kWh:</strong> ₱<?php echo number_format($result['rate'], 2); ?></p>

            <?php if ($result['surcharge'] > 0): ?>
                <p><strong>Service Charge (Commercial):</strong> ₱<?php echo number_format($result['surcharge'], 2); ?></p>
            <?php endif; ?>

            <p><strong>Total Bill:</strong> ₱<?php echo number_format($result['total'], 2); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label class="form-label">Consumer Name:</label>
        <input name="name" type="text" class="form-control mb-2" placeholder="Type your name..."
               value="<?php echo htmlspecialchars($name); ?>" required>

        <label class="form-label">Previous Reading (kWh):</label>
        <input name="prev" type="number" class="form-control mb-2" placeholder="Previous reading..."
               value="<?php echo htmlspecialchars($_POST['prev'] ?? ''); ?>" min="0" step="any" required>

        <label class="form-label">Current Reading (kWh):</label>
        <input name="curr" type="number" class="form-control mb-2" placeholder="Current reading..."
               value="<?php echo htmlspecialchars($_POST['curr'] ?? ''); ?>" min="0" step="any" required>

        <label class="form-label">Customer Type:</label>
        <select name="type" class="form-select mb-2">
            <option value="Residential" <?php echo ($type !== "Commercial") ? "selected" : ""; ?>>Residential</option>
            <option value="Commercial"  <?php echo ($type === "Commercial") ? "selected" : ""; ?>>Commercial</option>
        </select>

        <button class="btn btn-success w-100 mt-2 btn-calc">Calculate Bill</button>
    </form>

    <p class="text-center text-muted mt-3" style="font-size:11px;">
        Rate: ₱10.00/kWh (≤200 kWh) | ₱15.00/kWh (>200 kWh) | Commercial surcharge: ₱500.00
    </p>
</div>

</body>
</html>