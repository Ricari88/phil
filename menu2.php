<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Dynamic PHP Menu</title>
         <style> /* Basic styling for the menu */
            nav { background-color: #333; padding: 10px; }
               nav ul { list-style: none; margin: 0; padding: 0; display: flex; }
                  nav ul li { margin-right: 20px; }
                     nav ul li a { text-decoration: none; color: white; font-weight: bold; }
                     nav ul li a:hover { color: #00aaff; }
         </style>
   </head>
   <body>
      <?php
         // Define menu items as an associative array
         $menu = [
            "Home" => "index.php",
            "About" => "about.php",
            "Services" => "services.php",
            "Contact" => "contact.php"
         ];
      ?>
      <nav>
         <ul>s
            <?php
               // Loop through the menu array to generate menu items
               foreach ($menu as $name => $url) {
                  echo "<li><a href='$url'>$name</a></li>";
               }
            ?>
         </ul>
      </nav>
   </body>
</html>
