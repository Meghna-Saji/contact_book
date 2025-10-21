<?php
include 'db.php';

$search = $_GET['search'] ?? '';
$contacts = [];

if ($search) {
    $sql = "SELECT * FROM contacts WHERE name LIKE '%$search%'";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $contacts[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Contact</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0; padding: 0;
        }
        .container {
            width: 90%;
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2, h3 {
            text-align: center;
        }
        input[type=text] {
            padding: 8px;
            width: 250px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            background-color: #17a2b8;
            color: #fff;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #007bff;
            color: #fff;
        }
        .btn-edit { background-color: #ffc107; color: #fff; padding: 5px 10px; border-radius: 5px; }
        .btn-delete { background-color: #dc3545; color: #fff; padding: 5px 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search Contact by Name</h2>
        <div style="text-align:center; margin-bottom: 20px;">
            <form method="get" action="">
                <input type="text" name="search" placeholder="Enter name" value="<?= htmlspecialchars($search) ?>" required>
                <button type="submit">Search</button>
                <a href="index.php"><button type="button">Back</button></a>
            </form>
        </div>

        <?php if ($search): ?>
            <h3>Search Results for "<?= htmlspecialchars($search) ?>"</h3>
            <?php if ($contacts): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($contacts as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $c['id'] ?>"><button class="btn-edit">Edit</button></a>
                            <a href="delete.php?id=<?= $c['id'] ?>"><button class="btn-delete">Delete</button></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p style="text-align:center; color:red;">No contacts found with that name.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
