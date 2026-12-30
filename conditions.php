<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    Exercise 1 — Pass or fail
Create a variable:
$marks = 45;
Write a program that:
- Checks whether marks are greater than or equal to 50.
- Displays "Passed" if true.
- Displays "Failed" otherwise.
Exercise 2 — Grading system
Create a grading system using if, elseif and else.
- 80–100: Excellent
- 70–79: Very Good
- 60–69: Good
- 50–59: Pass
- Below 50: Fail
Test it with $marks = 85.
Exercise 3 — ATM validation
Given:
$accountActive = true;
$pinCorrect = true;
$balance = 30000;
$withdrawAmount = 10000;


Write a program that:
1. Checks whether the account is active.
2. Checks whether the PIN is correct.
3. Checks whether the balance is sufficient.
4. Displays the appropriate message.
Use nested if statements.
Exercise 4 — Restaurant menu
Use switch to create this menu:
Choice	Food
1	Pizza
2	Burger
3	Chicken
4	Rice
5	Invalid choice
Test it with $choice = 3.
Exercise 5 — Advanced school admission
A student can be admitted only if:
- Their marks are at least 60.
- They have submitted their documents.
- They have paid the registration fee.
Use logical operators and conditions to implement this.
</body>
</html>

<?php
$marks = 45;
if($marks >=50 ){
echo"u pased"
}else{
echo'u failed'
}
echo "<br>"
$marks =65;
if($marks>=80){
echo'execelnt'
}elseif($marks>=70){
echo'very good'
}elseif($marks>=60){
echo'good'
}elseif($marks>=50){
echo'pass'

}else($mark =<50 ){
echo'fail'
}

$accountActive = true;
$pinCorrect = true;
$balance = 30000;
$withdrawAmount = 10000;

if ($accountActive == true){
    if ($pinCorrect ==true ){
       if($balance >= $withdrawAmount){
        echo" transition succesfully";
        } else{
               echo" add pin";
        }else{
               echo'unsufficient balance '

        }


    }else{
          echo "Account is inactive";
    }
}


$choice = 3;
   switch($choice){
case 1:
    echo"pizza"
    break;
    case 2:
    echo"burger"
  break;
    case 3:
    echo"chicken"
  break;
    case 4:
    echo"rice"
        case 5:
    echo"invalid"
   }



$grade=60;
$document_submitted=true;
$registration_fee=true;
if($grade>=60 &&  $document_submitted == true && $registration_fee=true ){
    echo"u can in"
}else{
    echo"submit doucments firs"
}








?>