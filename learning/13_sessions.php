<?php


if (isset($_POST['submit'])) {
    //$name= htmlspecialchars($_POST['name']);
    //$age= htmlspecialchars($_POST['age']);

    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);

    //$name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);

    $password = $_POST['password'];

    if ($username == 'Heba' && $password == 'password') {
        $_SESSION['username'] = $username;
        header('Location: /blog_project/extras/dashboard.php');

    } else {
        echo 'Invalid username or password';
    }
}

?>


<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
    <div>
        <label for="username">Username: </label>
        <input type="text" name="username">
    </div>
    <div>
        <label for="password">Password: </label>
        <input type="password" name="password">
    </div>
    <input type="submit" value="Submit" name="submit">
</form>