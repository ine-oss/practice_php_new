<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        Exercise 18 – Number combinations
Write nested for loops that produce:
1 1
1 2
2 1
2 2
3 1
3 2


Exercise 19 – Multiplication table
Use nested loops to display multiplication tables from 1 to 5, with each table going from 1 to 5.
Exercise 20 – Number pattern
Use nested loops to display:
1
12
123
1234
12345
</P>
</body>
</html>


<?php
for($i=1; $i <=3 ; $i++){
    for ($j=1; $j <=2 ; $j++) { 
              echo $i . " " . $j . "<br>";
    }

}

<?php
for($i=1; $i <=5 ; $i++){
    for ($j=1; $j <=5 ; $j++) { 
        
            $answer = $i * $j;
             echo $i . " x " . $j . " = " . $answer . "<br>";

    }
  echo "<br>"
}

?>