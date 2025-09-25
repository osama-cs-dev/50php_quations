<?php

// 1. Print "Hello, World!" using PHP. 
echo "Hello World";

//================================================
// 2. Declare variables for name, age, and city, then print them.
$name = "Osama";
$age = 23;
$city = "Amman";
echo "Name:$name, Age:$age, City:$city";

//================================================
// 3. Swap two numbers without using a third variable.
$a = 5;
$b = 10;
$a = $a + $b;
$b = $a - $b;
$a = $a - $b;
echo "a=$a, b=$b";

//================================================
// 4. Find the sum of two numbers.
$num1 = 7;
$num2 = 8;
$sum = $num1 + $num2;
echo " $sum";

//================================================
// 5. Find the product of two numbers.
$num1 = 6;
$num2 = 4;
$product = $num1 * $num2;
echo "Product = $product";

//================================================
// 6. Find the remainder when dividing two numbers.
$num1 = 17;
$num2 = 5;
$remainder = $num1 % $num2;
echo "Remainder = $remainder";

//================================================
// 7. Calculate the average of three numbers.
$n1 = 10;
$n2 = 20;
$n3 = 30;
$average = ($n1 + $n2 + $n3)/3;
echo "average = $average";

//================================================
// 8. Convert Celsius to Fahrenheit.
$cel= 25;
$fah = ($cel * 9/5) + 32;
echo "$cel °C = $fah °F";

//================================================
// 9. Convert hours into min and sec.
$hr = 2;
$min = $hr * 60;
$sec = $hr * 3600;
echo "$hr hours = $min min = $sec sec";

//================================================
// 10. Find the square and cube of a number.
$num = 4;
$square = $num * $num;
$cube = $num * $num * $num;
echo "Square = $square, Cube = $cube";

//================================================
// 11. Check if a number is even or odd.
$num = 7;
if($num % 2 == 0){
    echo "Even";
} else {
    echo "Odd";
}

//================================================
// 12. Check if a number is positive, negative, or zero.
$num = -3;
if($num > 0){
    echo "Positive";
} elseif($num < 0){
    echo "Negative";
} else {
    echo "Zero";
}

//================================================
// 13. Find the largest of three numbers.
$a = 15;
$b = 25;
$c = 20;
if($a >= $b && $a >= $c){
    echo "Largest = $a";
} elseif($b >= $a && $b >= $c){
    echo "Largest = $b";
} else {
    echo "Largest = $c";
}

//================================================
// 14. Check if a year is a leap year.
$year = 2024;
if(($year % 400 == 0) || ($year % 4 == 0 && $year % 100 != 0)){
    echo "$year is a Leap Year";
} else {
    echo "$year is not a Leap Year";
}

//================================================
// 15. Check if a person is eligible to vote (age ≥ 18).
$age = 16;
if($age >= 18){
    echo "Eligible to vote";
} else {
    echo "Not eligible to vote";
}

//================================================
// 16. Print grade based on marks (A, B, C, F).
$marks = 72;
if($marks >= 85){
    echo "Grade A";
} elseif($marks >= 70){
    echo "Grade B";
} elseif($marks >= 50){
    echo "Grade C";
} else {
    echo "Grade F";
}

//================================================
// 17. Check if a character is a vowel or consonant.
$ch = 'e';
if(in_array(strtolower($ch), ['a','e','i','o','u'])){
    echo "$ch is Vowel";
} else {
    echo "$ch is Consonant";
}

//================================================
// 18. Use a switch statement to print the day of the week.
$day = 3;
switch($day){
    case 1: echo "Monday"; break;
    case 2: echo "Tuesday"; break;
    case 3: echo "Wednesday"; break;
    case 4: echo "Thursday"; break;
    case 5: echo "Friday"; break;
    case 6: echo "Saturday"; break;
    case 7: echo "Sunday"; break;
    default: echo "Invalid day";
}

//================================================
// 19. Check if a number is divisible by 5 and 11.
$num = 55;
if($num % 5 == 0 && $num % 11 == 0){
    echo "$num is divisible by 5 and 11";
} else {
    echo "$num is not divisible by 5 and 11";
}

//================================================
// 20. Find the absolute value of a number.
$num = -42;
$abs = ($num < 0) ? -$num : $num;
echo "Absolute value = $abs";

//================================================
// 21. Print numbers from 1 to 10.
for($i = 1; $i <= 10; $i++){
    echo "$i ";
}

//================================================
// 22. Print even numbers between 1 and 50.
for($i = 2; $i <= 50; $i += 2){
    echo "$i ";
}

//================================================
// 23. Print odd numbers between 1 and 50.
for($i = 1; $i <= 50; $i += 2){
    echo "$i ";
}

//================================================
// 24. Print the multiplication table of a given number.
$num = 5;
for($i = 1; $i <= 10; $i++){
    $res = $num * $i;
    echo "$num x $i = $res ";
}

//================================================
// 25. Find the sum of first 100 natural numbers.
$sum = 0;
for($i = 1; $i <= 100; $i++){
    $sum += $i;
}
echo "Sum = $sum";

//================================================
// 26. Find the factorial of a number.
$num = 5;
$fact = 1;
for($i = 1; $i <= $num; $i++){
    $fact *= $i;
}
echo "Factorial = $fact";

//================================================
// 27. Print the Fibonacci series up to n terms.
$n = 10;
$a = 0;
$b = 1;
echo "$a $b ";
for($i = 3; $i <= $n; $i++){
    $c = $a + $b;
    echo "$c ";
    $a = $b;
    $b = $c;
}

//================================================
// 28. Reverse a given number.
$num = 1234;
$rev = 0;
$temp = $num;
while($temp > 0){
    $digit = $temp % 10;
    $rev = $rev * 10 + $digit;
    $temp = (int)($temp / 10);
}
echo "Reverse = $rev";

//================================================
// 29. Count the number of digits in a number.
$num = 98765;
$count = 0;
$temp = $num;
while($temp > 0){
    $count++;
    $temp = (int)($temp / 10);
}
echo "Digits = $count";

//================================================
// 30. Find the sum of digits of a number.
$num = 1234;
$sum = 0;
$temp = $num;
while($temp > 0){
    $digit = $temp % 10;
    $sum += $digit;
    $temp = (int)($temp / 10);
}
echo "Sum of digits = $sum";



//================================================
// 31. Create an array of numbers and print them.
$arr = [1, 2, 3, 4, 5];
foreach($arr as $val){
    echo "$val ";
}

//================================================
// 32. Find the maximum number in an array.
$arr = [10, 25, 8, 56, 32];
$max = max($arr);
echo "Max = $max";

//================================================
// 33. Find the minimum number in an array.
$arr = [10, 25, 8, 56, 32];
$min = min($arr);
echo "Min = $min";

//================================================
// 34. Find the sum of elements in an array.
$arr = [5, 10, 15, 20];
$sum = array_sum($arr);
echo "Sum = $sum";

//================================================
// 35. Find the average of array elements.
$arr = [5, 10, 15, 20];
$avg = array_sum($arr) / count($arr);
echo "Average = $avg";

//================================================
// 36. Count the number of even and odd elements in an array.
$arr = [1, 2, 3, 4, 5, 6];
$even = 0;
$odd = 0;
foreach($arr as $val){
    if($val % 2 == 0) $even++;
    else $odd++;
}
echo "Even = $even, Odd = $odd";

//================================================
// 37. Sort an array in ascending order.
$arr = [9, 2, 7, 1, 5];
sort($arr);
echo "Ascending: ";
foreach($arr as $val) echo "$val ";

//================================================
// 38. Sort an array in descending order.
$arr = [9, 2, 7, 1, 5];
rsort($arr);
echo "Descending: ";
foreach($arr as $val) echo "$val ";

//================================================
// 39. Search for an element in an array.
$arr = [10, 20, 30, 40, 50];
$search = 30;
if(in_array($search, $arr)){
    echo "$search found";
} else {
    echo "$search not found";
}

//================================================
// 40. Remove duplicate elements from an array.
$arr = [1, 2, 2, 3, 4, 4, 5];
$unique = array_unique($arr);
echo "Unique: ";
foreach($unique as $val) echo "$val ";

//================================================
// 41. Find the length of a string.
$str = "Hello World";
$len = strlen($str);
echo "Length = $len";

//================================================
// 42. Count the number of vowels in a string.
$str = "Programming";
$count = 0;
for($i = 0; $i < strlen($str); $i++){
    if(in_array(strtolower($str[$i]), ['a','e','i','o','u'])){
        $count++;
    }
}
echo "Vowels = $count";

//================================================
// 43. Reverse a string without using built-in functions.
$str = "Osama";
$rev = "";
for($i = strlen($str)-1; $i >= 0; $i--){
    $rev .= $str[$i];
}
echo "Reverse = $rev";

//================================================
// 44. Check if a string is a palindrome.
$str = "madam";
$rev = "";
for($i = strlen($str)-1; $i >= 0; $i--){
    $rev .= $str[$i];
}
if($str == $rev){
    echo "$str is Palindrome";
} else {
    echo "$str is not Palindrome";
}

//================================================
// 45. Convert a string to uppercase and lowercase.
$str = "Hello PHP";
echo "Upper = " . strtoupper($str);
echo " Lower = " . strtolower($str);

//================================================
// 46. Replace all spaces in a string with underscores.
$str = "I love programming";
$newStr = str_replace(" ", "_", $str);
echo "Modified = $newStr";

//================================================
// 47. Count the number of words in a string.
$str = "PHP is very powerful";
$words = str_word_count($str);
echo "Words = $words";

//================================================
// 48. Find the first occurrence of a word in a string.
$str = "I love programming with PHP and PHP is fun";
$pos = strpos($str, "PHP");
if($pos !== false){
    echo "First occurrence of PHP at position $pos";
} else {
    echo "Word not found";
}

//================================================
// 49. Concatenate two strings.
$str1 = "Hello";
$str2 = "World";
$result = $str1 . " " . $str2;
echo "Concatenated = $result";

//================================================
// 50. Check if a string contains a specific substring.
$str = "Learning PHP is interesting";
$sub = "PHP";
if(strpos($str, $sub) !== false){
    echo "String contains $sub";
} else {
    echo "String does not contain $sub";
}

?>
