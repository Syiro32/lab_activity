<?php

    //Task 1: Variable Declaration & String Interpolation
    $name = "Ahmad bin Ali";
    $age = 21;
    $gpa = 3.78;
    $is_student = true;

    //Double quotes allow variable interpolation
    echo "My name is $name";
    echo "<br>";
    echo "I am $age";
    echo "<br>";
    echo "My current GPA is $gpa";

    //Single quotes do not allow variable interpolation
    echo "<hr>";
    echo 'My name is $name';
    echo "<br>";
    echo 'I am $age';
    echo "<br>";
    echo 'My current GPA is $gpa';    

?>