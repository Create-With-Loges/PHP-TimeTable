<?php
// Database connection
include("db.php");

session_start();

// Retrieve timetable data from the database
$retrievedTimetable = [];
$result = $conn->query("SELECT * FROM day_hour_table");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $retrievedTimetable[$row['day']] = [
            1 => $row['period1'],
            2 => $row['period2'],
            3 => $row['period3'],
            4 => $row['period4'],
            5 => $row['period5'],
        ];
    }
}

// Close the database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Timetable</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f8ff; margin-top: 200px; padding: 0; }
        .container { margin: 20px auto; padding: 20px; max-width: 800px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h1, h2, h3 { text-align: center; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #007bff; color: bisque;}
        button { padding: 10px 20px; margin: 10px; background:rgb(4, 219, 187); color: white; border: none; border-radius: 5px; cursor: pointer;}
        button:hover { background:rgb(8, 219, 247); }
        .message { text-align: center; color: green; }
        .svt{
            background-color: #007bff;
             color: bisque;
        }
        .svtp{
            background-color: bisque; 
            color: blue;  
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Weekly Timetable</h1>

        
        <table>
            <thead>
                <tr >
                    <th>Day</th>
                    <th>Period 1</th>
                    <th>Period 2</th>
                    <th>Period 3</th>
                    <th>Period 4</th>
                    <th>Period 5</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($retrievedTimetable as $day => $periods): ?>
                    <tr>
                        <td class="svt"><?= htmlspecialchars($day) ?></td>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <td class="svtp"><?= htmlspecialchars($periods[$i] ?? 'No Subject') ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button ><a href="Staff_login.html" style="text-decoration: none;">GO BACK</a></button> 

    </div>
</body>
</html>
