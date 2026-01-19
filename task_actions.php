<?php
session_start();
include 'db.php';
$user_id = $_SESSION['user_id'];

if(isset($_POST['add_task'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $due = $_POST['due_date'];
    $priority = $_POST['priority'];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, due_date, priority) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $title, $desc, $due, $priority);
    $stmt->execute();
    header("Location: dashboard.php");
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id AND user_id=$user_id");
    header("Location: dashboard.php");
}

if(isset($_GET['complete'])){
    $id = $_GET['complete'];
    $task = $conn->query("SELECT status FROM tasks WHERE id=$id")->fetch_assoc();
    $new_status = $task['status'] == 'Pending' ? 'Completed' : 'Pending';
    $conn->query("UPDATE tasks SET status='$new_status' WHERE id=$id");
    header("Location: dashboard.php");
}
?>
