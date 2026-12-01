<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Biodata Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Student Biodata Form</h2>
        <form action="proses.php" method="post">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" placeholder="Enter your age" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="form-group">
                <label for="id">Student ID:</label>
                <input type="text" id="id" name="id" placeholder="e.g. 18DIT25FXXXX" required>
            </div>

            <div class="form-group">
                <label for="class">Class:</label>
                <input type="text" id="class" name="class" placeholder="e.g. DITXX" required>
            </div>

            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>
