<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Loops</title>
</head>
<body>
   <p>Creates PHP counts from 1 to 10, from 10 to 1, and displays even numbers:</p> 

   <?php
   // 1. Count from 1 to 10
   echo "<strong>1 to 10:</strong><br>";
   for ($i = 1; $i <= 10; $i++) {
       echo $i . "<br>";
   }

   echo "<br>";

   // 2. Count from 10 to 1
   echo "<strong>10 to 1:</strong><br>";
   for ($i = 10; $i >= 1; $i--) {
       echo $i . "<br>";
   }

   echo "<br>";

   // 3. Display even numbers from 1 to 20
   echo "<strong>Even numbers (1 to 20):</strong><br>";
   for ($i = 1; $i <= 20; $i++) {
       if ($i % 2 == 0) {
           echo $i . "<br>";
       }
   }
    echo "<br>";
    echo "<br>";
    echo "<br>";
    echo "<br>";

    Exercise 3 – Multiplication
Write a program that displays the multiplication table of 5, from 1 to 10.

 for($i=5 ;$i<=5;$i++){
       for($j=1;$j<=10;$j++){
     $answer= $i*$j;
        echo $i . "*". $j ."=" .$answer ."<br>";
       }

 }
  echo "<br>";
    echo "<br>";
    echo "<br>";  echo "<br>";
    echo "<br>";
    echo "<br>";  echo "<br>";
    echo "<br>";
    echo "<br>";
 Use a for loop to calculate the sum of numbers from 1 to 10.
$total=0;
 for ($i = 1; $i <= 10; $i++) {
    $total= $total + $i ;
    echo' total='.$total;
 }

?>

 
</body>
</html>

