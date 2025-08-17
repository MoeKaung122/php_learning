<?php
error_reporting(1);

$username = $_GET['username'];
$submit = $_GET['submit'];

if (isset($submit)) {
   if (!empty($username)) {


      if (strlen($username) < 5) {

         echo "<p style='color:red' ; >mest be at least 5 characters </p>";
      } else {
         if ($username == 'superadmin') {
            echo "<p style='color:green' ; >hello $username </p>";
         } else {
            echo "<p style='color:red '; > worng usermane  </p>";
         }
      };
   } else {
      echo "<p style='color:red '; > plese fill usernae  </p>";
   }
}

?>

<form method="GET">
   <input type="text" name="username" placeholder='enter your name'>
   <button type="submit" name="submit">Show my name</button>

</form>