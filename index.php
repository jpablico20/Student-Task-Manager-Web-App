<!DOCTYPE html>
<html>
<head>
    <title>Log-in-TaskManager</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <form class="login-form" method="POST">
        <?php
session_start();
include 'db.php'; // make sure this file sets $conn correctly

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Now $conn exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<p class='error'>Wrong password</p>";
        }
    } else {
        echo "<p class='error'>User not found</p>";
    }
}
?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
	<p>New here? <a href="register.php">Create an account</a></p>
    </form>
</body>
</html>
