<?php
$conn = new mysqli("localhost", "root", "Lavanya@7396", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// گرفتن filter & sort values
$department = $_GET['department'] ?? '';
$sort = $_GET['sort'] ?? '';

// Base query
$sql = "SELECT * FROM students WHERE 1";

// Filtering
if (!empty($department)) {
    $sql .= " AND department='$department'";
}

// Sorting
if ($sort == "name") {
    $sql .= " ORDER BY name ASC";
} elseif ($sort == "dob") {
    $sql .= " ORDER BY dob ASC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        select, button {
            padding: 8px;
            margin: 10px 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #28a745;
            color: white;
        }
        .card {
            background: white;
            padding: 10px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Dashboard</h2>

    <!-- Filter & Sort Form -->
    <form method="GET">
        <select name="department">
            <option value="">All Departments</option>
            <option value="CSE">CSE</option>
            <option value="IT">IT</option>
            <option value="ECE">ECE</option>
        </select>

        <select name="sort">
            <option value="">Sort By</option>
            <option value="name">Name</option>
            <option value="dob">Date of Birth</option>
        </select>

        <button type="submit">Apply</button>
    </form>

    <!-- Student Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>DOB</th>
            <th>Department</th>
            <th>Phone</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['dob']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['phone']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }
        ?>
    </table>

    <!-- Count per Department -->
    <h3>Department Counts</h3>

    <?php
    $count_sql = "SELECT department, COUNT(*) as total FROM students GROUP BY department";
    $count_result = $conn->query($count_sql);

    while ($row = $count_result->fetch_assoc()) {
        echo "<div class='card'>
                {$row['department']} : {$row['total']} students
              </div>";
    }

    $conn->close();
    ?>

</div>

</body>
</html>