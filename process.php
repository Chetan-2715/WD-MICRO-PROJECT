<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $dob_input = $_POST['dob'];

    if (!empty($name) && !empty($dob_input)) {
        try {
            $dob = new DateTime($dob_input);
            $now = new DateTime();
            
            if ($dob > $now) {
                $error = "Date of birth cannot be in the future!";
            } else {
                $interval = $now->diff($dob);
                $years = $interval->y;
                $months = $interval->m;
                $days = $interval->d;
            }
        } catch (Exception $e) {
            $error = "Invalid date format.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
} else {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Age Result</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; padding-top: 50px; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        h2 { color: #333; }
        .result { font-size: 18px; line-height: 1.6; color: #555; }
        .error { color: red; }
        .back-link { display: inline-block; margin-top: 20px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($error)): ?>
            <h2 class="error">Error</h2>
            <p><?php echo $error; ?></p>
        <?php else: ?>
            <h2>Result</h2>
            <p class="result">
                Hello <strong><?php echo $name; ?></strong>,<br>
                You are <strong><?php echo $years; ?></strong> years, 
                <strong><?php echo $months; ?></strong> months, and 
                <strong><?php echo $days; ?></strong> days old.
            </p>
        <?php endif; ?>
        <a href="index.html" class="back-link">Back to Calculator</a>
    </div>
</body>
</html>
