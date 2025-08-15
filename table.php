<?php
// Database connection
include("db.php");

session_start();

// Initialize default subjects if not set
if (!isset($_SESSION['subjects'])) {
    $_SESSION['subjects'] = ['Subject 1', 'Subject 2', 'Subject 3', 'Subject 4', 'Subject 5', 'Subject 6'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update subjects
    $subjects = [];
    for ($i = 1; $i <= 6; $i++) {
        $subject = $_POST["sub_$i"] ?? '';
        if (!empty($subject)) {
            $subjects[] = $subject;
        }
    }
    $_SESSION['subjects'] = $subjects;

    // Update fixed subject and positions
    $_SESSION['fixedSubject'] = $_POST['fixed_subject'] ?? '';
    $_SESSION['fixedPositions'] = [];
    foreach (['1st-day', '2nd-day', '3rd-day', '4th-day', '5th-day', '6th-day'] as $day) {
        $_SESSION['fixedPositions'][$day] = $_POST["fixed_position_$day"] ?? null;
    }
}

// Generate timetable
function generateTimetable($subjects, $fixedSubject, $fixedPositions) {
    $timetable = [];
    foreach (['1st-day', '2nd-day', '3rd-day', '4th-day', '5th-day', '6th-day'] as $day) {
        // Exclude the fixed subject and shuffle the remaining subjects
        $remainingSubjects = array_values(array_diff($subjects, [$fixedSubject]));
        shuffle($remainingSubjects);

        $dayTimetable = array_fill(0, 5, 'No Subject'); // Fix array indexing

        // Place fixed subject
        if (isset($fixedPositions[$day]) && $fixedPositions[$day] >= 1 && $fixedPositions[$day] <= 5) {
            $dayTimetable[$fixedPositions[$day] - 1] = $fixedSubject; // Adjust index
        }

        // Fill remaining periods
        for ($i = 0; $i < 5; $i++) {
            if ($dayTimetable[$i] === 'No Subject' && !empty($remainingSubjects)) {
                $dayTimetable[$i] = array_shift($remainingSubjects);
            }
        }

        $timetable[$day] = $dayTimetable;
    }
    return $timetable;
}

// Generate timetable
$timetable = generateTimetable($_SESSION['subjects'], $_SESSION['fixedSubject'] ?? '', $_SESSION['fixedPositions'] ?? []);

// Save timetable to the database
if (isset($_POST['save']) && isset($conn)) {
    $stmt = $conn->prepare("REPLACE INTO day_hour_table (day, period1, period2, period3, period4, period5) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($timetable as $day => $periods) {
        $stmt->bind_param("ssssss", $day, $periods[0], $periods[1], $periods[2], $periods[3], $periods[4]); // Adjusted indexes
        $stmt->execute();
    }
    $successMessage = "Timetable saved successfully!";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Timetable</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f8ff; margin: 0; padding: 0; }
        .container { margin: 20px auto; padding: 20px; max-width: 800px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h1 { text-align: center; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; color: blue; background-color:bisque ;}
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color:#007bff;color: bisque; }
        button { padding: 10px 20px; margin: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .message { text-align: center; color: green; }
        h3 { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Weekly Timetable</h1>
        <?php if (isset($successMessage)) echo "<p class='message'>$successMessage</p>"; ?>

        <form method="post">
            <h2>Subjects</h2>
            <?php foreach ($_SESSION['subjects'] as $index => $subject): ?>
                <label>Subject <?= $index + 1 ?>: <input type="text" name="sub_<?= $index + 1 ?>" value="<?= htmlspecialchars($subject) ?>" readonly></label><br><br>
            <?php endforeach; ?>

            <h2>Fixed Subject</h2>
            <select name="fixed_subject">
                <?php foreach ($_SESSION['subjects'] as $subject): ?>
                    <option value="<?= htmlspecialchars($subject) ?>" <?= $subject === ($_SESSION['fixedSubject'] ?? '') ? 'selected' : '' ?>>
                        <?= htmlspecialchars($subject) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <h2>Fixed Positions</h2>
            <?php foreach (['1st-day', '2nd-day', '3rd-day', '4th-day', '5th-day', '6th-day'] as $day): ?>
                <label><?= $day ?> Position: <input type="number" name="fixed_position_<?= $day ?>" value="<?= htmlspecialchars($_SESSION['fixedPositions'][$day] ?? '') ?>" min="1" max="5"></label><br><br>
            <?php endforeach; ?>

            <button type="submit">Generate Timetable</button>
            <button type="submit" name="save">Save Timetable</button>
        </form>

        <h2>Generated Timetable</h2>
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Period 1</th>
                    <th>Period 2</th>
                    <th>Period 3</th>
                    <th>Period 4</th>
                    <th>Period 5</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($timetable as $day => $periods): ?>
                    <tr>
                        <td><?= $day ?></td>
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <td><?= htmlspecialchars($periods[$i] ?? 'No Subject') ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
