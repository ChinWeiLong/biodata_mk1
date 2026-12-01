<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Biodata Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Student Biodata</h2>
        
        <div class="info-row">
            <span class="info-label">Full Name:</span>
            <span class="info-value"><?php echo htmlspecialchars($_SESSION['name'] ?? 'No Data'); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Age:</span>
            <span class="info-value"><?php echo htmlspecialchars($_SESSION['age'] ?? 'No Data'); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Gender:</span>
            <span class="info-value"><?php echo htmlspecialchars($_SESSION['gender'] ?? 'No Data'); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Student ID:</span>
            <span class="info-value"><?php echo htmlspecialchars($_SESSION['id'] ?? 'No Data'); ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Class:</span>
            <span class="info-value"><?php echo htmlspecialchars($_SESSION['class'] ?? 'No Data'); ?></span>
        </div>

        <a href="index.php" class="btn-back">Back to Form</a>
    </div>
</body>
</html>
