<head>
    <title>Task Manager</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: index.php");
include 'db.php';

$user_id = $_SESSION['user_id'];
$tasks = $conn->query("SELECT * FROM tasks WHERE user_id=$user_id ORDER BY due_date ASC");
?>

<h1>Your Tasks</h1>
<a href="logout.php">Logout</a>

<form class="task-form" method="POST" action="task_actions.php">
    <input type="text" name="title" placeholder="Task Title" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="date" name="due_date" required>
    <select name="priority">
        <option>Low</option>
        <option>Medium</option>
        <option>High</option>
    </select>
    <button type="submit" name="add_task">Add Task</button>
</form>

<h2>Tasks List</h2>
<form class="search-form" method="GET">
    <input type="text" id="search" name="search" placeholder="Search task">
    <button type="button" id="searchBtn">Search</button>
</form>

<table class="task-table" border="1">
<tr>
<th>Title</th>
<th>Due Date</th>
<th>Priority</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php
foreach($tasks as $task){
    echo "<tr>
    <td>{$task['title']}</td>
    <td>{$task['due_date']}</td>
    <td>{$task['priority']}</td>
    <td>{$task['status']}</td>
    <td>
        <a href='task_actions.php?complete={$task['id']}'>Toggle Status</a>
        <a href='task_actions.php?delete={$task['id']}'>Delete</a>
    </td>
    </tr>";
}
?>
</table>

<script src="js/script.js"></script>

