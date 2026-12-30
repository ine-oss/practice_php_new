<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    Exercise 1 — Basic arithmetic
Create a PHP program that:
1. Creates $a = 25 and $b = 5.
2. Calculates their sum.
3. Calculates their difference.
4. Calculates their product.
5. Calculates their division.
6. Displays all four results.
Exercise 2 — Shopping calculation
A student buys:
- 3 books, each costing 2,000 RWF.
- 2 pens, each costing 500 RWF.
Write a PHP program that calculates:
1. Total cost of books.
2. Total cost of pens.
3. Total amount paid.
4. Change received if the student gives 10,000 RWF.
Exercise 3 — Student marks
A student gets these marks:
$math = 78;
$english = 65;
$computer = 90;
$database = 85;


Write a program to:
1. Calculate the total marks.
2. Calculate the average.
3. Display the average.
4. Check whether the average is greater than or equal to 50.
Exercise 4 — Even or odd
Create a program that stores a number in $number.

Use the modulus operator % to check whether the number is even or odd.

Expected output for number 14:
14 is an even number


Exercise 5 — Assignment operators
Study this code:
<?php
$balance = 5000;

$balance += 2000;
$balance -= 1000;
$balance *= 2;
$balance /= 3;

echo $balance;
?>
Your task: Calculate the final output manually. Explain each step.
Exercise 6 — Comparison operators
Given:
$age = 17;
$minimumAge = 18;


Write PHP expressions that check:
1. Is age greater than minimum age?
2. Is age less than minimum age?
3. Are the two values equal?
4. Is age not equal to minimum age?
Use var_dump() to display the results.
Exercise 7 — Logical operators
An ATM allows a transaction only when:
$accountActive = true;
$correctPin = true;
$balance = 30000;
$withdrawAmount = 10000;


Write a program that checks whether:
- The account is active.
- The PIN is correct.
- The balance is enough for the withdrawal.
Use && to combine the conditions.

Display "Transaction successful" if all conditions are satisfied. Otherwise display "Transaction denied".
Exercise 8 — Challenge: Restaurant bill
A restaurant has the following menu:
Food	Price
Pizza	5,000 RWF
Burger	3,000 RWF
Juice	1,500 RWF
A customer orders:
- 2 pizzas
- 1 burger
- 3 juices
Write a PHP program that calculates the total bill.
</body>
</html>
<?php
$a= 25 ;
$b= 5;
$sum=  $a+$b;
$difference=  $a-$b;
$product=  $a*$b;
$division=  $a/$b;
$modules=  $a%$b;
$power=  $a**$b;
echo' sum is ' $sum <'br'>;
echo' difference is ' $difference <'br'>;
echo' product is ' $product  <'br'>;
echo' modules is ' $modules <'br'>;
echo' poweris ' $power <'br'>;

echo<'br'>
$books=3;
$books_cost=2000;
$pens=2;
$pen_cost=500;
$all_books= $books_cost* $books;
$all_pens= $pen_cost * $pens;
$total_cost= $all_books + $all_pens  ;
$payment=10 000;
$change= $payment - $total_cost;

 echo<'br'>
 $math = 78;
$english = 65;
$computer = 90;
$database = 85;

$total=   $math +  $english+ $computer + $database ;
$average= $total/4;


 echo<'br'>
 $num=15;
 if($number == 0% 2){
echo ' its even';
 else{
 echo 'its odd'
 }

 }
 Exercise 7 — Logical operators
An ATM allows a transaction only when:



Write a program that checks whether:
- The account is active.
- The PIN is correct.
- The balance is enough for the withdrawal.
 echo<'br'>

$accountActive = true;
$correctPin = true;
$balance = 30000;
$withdrawAmount = 10000;
 if( $accountActive == true &&  $correctPin == true && $balance >=$withdrawAmount )  {
echo ' transision succesfully';

 }else{
    echo ' transition denied';
 }




?>