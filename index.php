<?php

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'event_portal';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// CREATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $name = trim($_POST["name"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $type = trim($_POST["type"] ?? "");
    if ($name && $date && $type) {
        $stmt = $conn->prepare("INSERT INTO events (name, date, type) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $date, $type);
        $stmt->execute();
        $stmt->close();
        $message = "Event added!";
    } else {
        $message = "Please fill all fields.";
    }
}

// UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $id = intval($_POST["id"]);
    $name = trim($_POST["name"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $type = trim($_POST["type"] ?? "");
    if ($id && $name && $date && $type) {
        $stmt = $conn->prepare("UPDATE events SET name=?, date=?, type=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $date, $type, $id);
        $stmt->execute();
        $stmt->close();
        $message = "Event updated!";
    } else {
        $message = "Please fill all fields.";
    }
}

// DELETE
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $message = "Event deleted!";
    }
}

// READ
$events = [];
$result = $conn->query("SELECT * FROM events ORDER BY date ASC");
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

// EDIT FORM
$edit_event = null;
if (isset($_GET["edit"])) {
    $id = intval($_GET["edit"]);
    $stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $edit_event = $res->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event CRUD Portal</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7fafd; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; padding: 32px; border-radius: 14px; box-shadow: 0 4px 16px #ccc; }
        h2 { text-align: center; color: #2980b9; }
        label { display: block; margin-top: 16px; font-weight: bold; }
        input[type="text"], input[type="date"] { width: 100%; padding: 8px; margin-top: 6px; border: 1px solid #bfc9d2; border-radius: 6px; }
        button { margin-top: 20px; width: 100%; padding: 10px; background: #2980b9; color: #fff; border: none; border-radius: 6px; font-size: 1em; cursor: pointer; }
        .message { margin-top: 18px; text-align: center; color: #27ae60; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 28px; }
        th, td { padding: 10px; border: 1px solid #bfc9d2; }
        th { background: #eaf6fb; color: #2980b9; }
        tr:nth-child(even) td { background: #f2f6fa; }
        .actions a, .actions button { margin-right: 8px; text-decoration: none; color: #fff; background: #27ae60; border: none; border-radius: 4px; padding: 6px 12px; font-size: 0.95em; }
        .actions a.delete { background: #e74c3c; }
        .actions a.edit { background: #f39c12; }
        .actions a.delete:hover { background: #c0392b; }
        .actions a.edit:hover { background: #d35400; }
        .actions a:hover, .actions button:hover { opacity: 0.85; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Event Management Portal</h2>
        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($edit_event): ?>
            <form method="post" autocomplete="off">
                <input type="hidden" name="id" value="<?php echo $edit_event['id']; ?>">
                <label for="name">Event Name:</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($edit_event['name']); ?>">
                <label for="date">Date:</label>
                <input type="date" name="date" id="date" required value="<?php echo htmlspecialchars($edit_event['date']); ?>">
                <label for="type">Type:</label>
                <input type="text" name="type" id="type" required value="<?php echo htmlspecialchars($edit_event['type']); ?>">
                <button type="submit" name="update">Update Event</button>
            </form>
            <hr>
        <?php else: ?>
            <form method="post" autocomplete="off">
                <label for="name">Event Name:</label>
                <input type="text" name="name" id="name" required>
                <label for="date">Date:</label>
                <input type="date" name="date" id="date" required>
                <label for="type">Type:</label>
                <input type="text" name="type" id="type" required>
                <button type="submit" name="add">Add Event</button>
            </form>
            <hr>
        <?php endif; ?>

        <table>
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($events as $event): ?>
                <tr>
                    <td><?php echo htmlspecialchars($event['name']); ?></td>
                    <td><?php echo htmlspecialchars($event['date']); ?></td>
                    <td><?php echo htmlspecialchars($event['type']); ?></td>
                    <td class="actions">
                        <a href="?edit=<?php echo $event['id']; ?>" class="edit">Edit</a>
                        <a href="?delete=<?php echo $event['id']; ?>" class="delete" onclick="return confirm('Delete this event?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
