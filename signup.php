<?php
   session_start();

   if ($_SESSION['user_id'] <> 'admin@admin') {
      unset($_SESSION['user_id']);
      header('Location: login.php');
   }

   require 'include/database.php';
   $sirh = new ConnDB();
   $message = '';

   if (!empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['confirm_password'])) {
      $scr_email = $_POST['email'];
      $scr_password = $_POST['password'];
      $scr_confirm_password = $_POST['confirm_password'];
      if ($scr_password <> $scr_confirm_password) {
         $message = 'Password and confirm password do not match';
      }
      else {
         $result = $sirh->get_my_user($scr_email);
         if ($result->num_rows == 1) {
            $message = 'User already exist';
         }
         else {
            $ws_password = password_hash($scr_password, PASSWORD_BCRYPT);
            if ($result = $sirh->insert_my_User($scr_email, $ws_password)) {
               $message = 'Successfully created new user';
            }
            else {
               $message = 'Sorry, there an issue creating the account';
            }
         }
      }
   }
   else {
      $message = 'Empty fields';
   }
?>

<!DOCTYPE html>

<html lang="en">
<head>

	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=">
	<title>
		Singun
	</title>
   <link href="https://fonts.googleapis.com/css/family=Roboto"rel="stylesheet">
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php
      require 'partials/header.php'
   ?>

   <?php if(!empty($message)): ?>
   <p><?= $message ?></p>
   <?php endif; ?>

   <h1>SignUp</h1>
   <span>or <a href="cleannlogin.php">Login</a></span>

   <form action="signup.php"method="POST">
      <input type="text" name="email" placeholder="Enter your email">
      <input type="password" name="password" placeholder="Enter your password">
      <input type="password" name="confirm_password" placeholder="Confirm your password">
      <input type="submit" value="Send">
   </form>


</body>
</html>
