<?php

    //Task 2: Defining Constants
    define("PORTAL_NAME", "Politeknik Seberang Perai Student Portal");
    define("SYSTEM_STATUS", "ACTIVE (Current Academic Session)");

    $student_id = "12DIT24F1012";
    $course_code = "DFP40443";
    $class_name = "DDT4A";

    echo "Portal System: " . PORTAL_NAME . "<br>";
    echo "System Status: " . SYSTEM_STATUS . "<br>";

    echo "<hr>Student Registration ID: " . $student_id . "<br>";
    echo "Course Code: " . $course_code . "<br>";
    echo "Class: " . $class_name . "<br>";

?>