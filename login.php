<?php
   session_start();
   $inactivity = 600;
   $_SESSION['timeout'] = time();

   require 'include/database.php';

   if (isset($_SESSION['timeout'])) {
      $sessionTTL = time() - $_SESSION['timeout'];
      if ($sessionTTL > $inactivity) {
         session_destroy();
         header('Location: index.php');
      }
   }
//   if (isset($_SESSION['user_id'])) {
//      header('Location: menu.php');
//   }

   $sirh = new ConnDB();

   $message = '';

   if (!empty($_POST['email']) && !empty($_POST['password'])) {
      $scr_email = $_POST['email'];
      $scr_password = $_POST['password'];

      $result = $sirh->get_ws_user($scr_email);
      echo '<br>';
      echo '(' . $scr_email . ')';
      echo '<br>';
      if ($result->num_rows == 1) {
         echo '(ok)<br>';
         $row = $result->fetch_assoc();
         $sql_email = $row['tf_email'];
         $sql_password = $row['tf_password'];
         echo 'usr (' . $sql_email . ')<br>';
         echo 'psw (' . $sql_password . ')<br>';
         if (password_verify($scr_password, $sql_password)) {
            $_SESSION['Authenticated'] = "yes";
            $_SESSION['user_id'] = $row['id'];
            if ($sql_email == 'admin@admin') {
               $_SESSION['user_id'] = 'admin@admin';
               header('Location: signup.php');
            }
            else {
               header('Location: menu.php');
            }
         }
         else {
            $message = 'Invalid password';
            $message = $scr_password;
         }
      }
      else {
         $message = 'Invalid user';
         $message = $scr_email;
      }
   }
   else {
      $message = 'Empty<br>';
   }

?>


<!DOCTYPE html>

<html lang="en">
<head>

	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=">
	<title>
		Login
<!-- login.php -->
	</title>

<!--   <link href="https://fonts.googleapis.com/css/family=Roboto"rel="stylesheet"> -->
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

   <?php //require 'partials/header.php' ?>

   <h1>Login</h1>

<!--   <span>or <a href="signup.php">Signup</a></span> -->

   <?php if (!empty($message)) : ?>
      <p><?= $message ?></p>
   <?php endif; ?>

   <form action="login.php" method="POST">
      <input type="email" name="email" size=70 placeholder="Enter your email">
      <input type="password" name="password" placeholder="Enter your password">
      <input type="submit" value="Send">
   </form>

</body>
</html>
