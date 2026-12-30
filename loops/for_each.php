<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=Section 4: FOREACH loop
Definition: A foreach loop is used to go through each element of an array one at a time.

An array is a variable that stores multiple values.
Exercise 15 – Display names

$students = ["Ineza", "Alice", "Peter", "John"];

foreach ($students as $student) {
    echo $student . "<br>";
}



Study this code and explain what $students and $student represent.
Exercise 16 – Display subjects
Create an array containing five school subjects and use foreach to display them.
Exercise 17 – Associative array
An associative array stores values using named keys.

$student = [
    "name" => "Alice",
    "age" => 17,
    "course" => "Software Development"
];


Use foreach to display both the keys and their values.

Hint: You can use:, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<?php
$students = ["sos", "GHA", "MM", "HORIZON"];
foreach ($students as  $value) {
    # code...
}

$student = [
    "name" => "Alice",
    "age" => 17,
    "course" => "Software Development"
];
foreach ($student as $key => $value) {
    # code...
}
?>