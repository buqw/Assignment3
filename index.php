<?php
    $name = "Hassan Almisbah";
    $skills = ["HTML","CSS","JavaScript","React"];

    echo "Hello, I am ". $name ."<br>";
    echo "<br>My Skills: ";

    echo "<ul>";
        foreach($skills as $skill){
            echo "<li> $skill </li>";
        }
    echo "</ul>";
?>
