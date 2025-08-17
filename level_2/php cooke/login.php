<?php
error_reporting(1);
$name = $_POST['name'];
$password = $_POST['password'];
$submit = $_POST['submit'];
$remember = $_POST['remember'];

if (isset($submit)) {
    if ($name == 'admin' || $password == 1234) {

        if ($remember == true) {
            setcookie('username', $name, time() + 60);
            setcookie('password', $password, time() + 60);
        }
        header('location:welcome.php');
    } else {
        echo "<p style='red;'> login failed </p>";
    }
}
?>



<form method="POST">

    <input type="text" name="name" value="<?php echo $_COOKIE['username'] ?>" placeholder="enter you name"> <br><br>
    <input type="password" name="password" value="<?php echo $_COOKIE['password'] ?>" placeholder="enter you name"> <br><br>
    <input type="checkbox" name="remember" id=""> remember me
    <button type="submit" name='submit'>login</button>
</form>