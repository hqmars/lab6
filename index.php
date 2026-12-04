<?php
function callAPI($url) {
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);

    curl_close($ch);

    return json_decode($response, true);
}

$students = callAPI(
    "http://localhost/student-api/students.php"
);

$weather = callAPI(
    "https://api.open-meteo.com/v1/forecast"
    . "?latitude=1.86&longitude=103.09"
    . "&current=temperature_2m"
);

$temperature = $weather["current"]["temperature_2m"] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List PHP</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: lightgrey;
        }
    </style>
</head>

<body>

    <h1>Student List (PHP cURL)</h1>

    <h2>Current Temperature at UTHM</h2>

    <p>
        <?php
        echo $temperature !== null
            ? $temperature . " °C"
            : "Weather unavailable";
        ?>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Programme</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>

        <?php foreach ($students ?? [] as $student) { ?>

        <tr>
            <td><?= htmlspecialchars((string) $student["id"]) ?></td>
            <td><?= htmlspecialchars($student["name"]) ?></td>
            <td><?= htmlspecialchars($student["programme"]) ?></td>
            <td><?= htmlspecialchars($student["email"] ?? "-") ?></td>
            <td><?= htmlspecialchars($student["phone"] ?? "-") ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>
