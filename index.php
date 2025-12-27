<?php
include "db.php";

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        /* Visual-only changes (functionality untouched) */
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #f4f7fb, #e9eef5);
            padding: 40px;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        th {
            background: #2f80ed;
            color: #ffffff;
            padding: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
        }

        td {
            padding: 12px;
            text-align: center;
            font-size: 15px;
            color: #333;
            border-bottom: 1px solid #eef1f6;
        }

        tr:nth-child(even) td {
            background: #f9fbff;
        }

        tr:hover td {
            background: #eef4ff;
            transition: background 0.2s ease-in-out;
        }

        a {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            color: #ffffff;
            background: #6c757d;
            transition: transform 0.15s ease, background 0.15s ease;
        }

        a[href*="edit"] {
            background: #27ae60;
        }

        a[href*="delete"] {
            background: #e74c3c;
        }

        a:hover {
            transform: translateY(-1px);
            opacity: 0.9;
        }
    </style>
</head>
<body>

<h2 style="text-align:center; margin-bottom:20px;">Student Records</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
    </tr>

<?php
$stmt = $conn->query("SELECT * FROM students");
while ($row = $stmt->fetch()) {
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['course']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
        <a href="index.php?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>