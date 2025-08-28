<?php
require_once 'db.php';

// Fetch all tasks
$sql = "SELECT * FROM tasks ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Application</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="container">
    
    <!-- Form at the top -->
    <div class="form-container">
        <h2>My Tasks</h2>
        <form action="add_task.php" method="POST">
            <input type="text" name="task" placeholder="What do you want to do today?" required>
            <button type="submit">Add Task</button>
        </form>
    </div>

    <!-- Task list -->
    <div class="task-list">
        <ul>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <li>
                        <?= htmlspecialchars($row['task']) ?>
                        <form action="delete_task.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li>No tasks found.</li>
            <?php endif; ?>
        </ul>
    </div>

</div>

</body>
</html>
<?php $conn->close(); ?>
