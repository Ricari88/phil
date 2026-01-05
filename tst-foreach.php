<?php
   $members = array("pet" => "35", "ben" => "37", "joe" => "43");
   $colors = array("red", "green", "blue", "yellow");

   foreach ($colors as $x) {
      echo "$x \n";
   };

   foreach ($members as $x => $y) {
      echo "$x : $y \n";
   };
