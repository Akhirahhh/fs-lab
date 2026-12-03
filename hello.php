<?php
/* DFP40443: Full Stack Web Development
Activity: My First PHP Script
Name: akhir
*/
// This line prints a message to the browser
echo "Hello World!";
# You can also include HTML tags inside echo
echo "<h1>Welcome to PHP Programming</h1>";
echo "<hr>";
echo "<br>";
echo "<h2>Good morning Sucrose</h2>";

echo "<hr>";

//info block
$nama = "Ahmad"; 
 $umur = 11; 
 $berat = 30.5;
 $isStudent = true; 
// Display output
 echo $nama;
 echo "<br>";
 echo $umur;
 echo "<br>";
 echo $berat;
echo "<br>";

 // Defining constant
define("SITE_URL","https://pkt.mypolycc.edu.my");
// Using constant
echo 'Thank you for visiting - ' . SITE_URL;

echo "<hr>";

echo "<h3>Variable vs Content</h3>";
// 1. Defining a Constant (Fixed value)
define("TAX_RATE", 0.06); // 6% Sales Tax
// 2. Declaring Variables (Can change)
$itemName = "Laptop";
$price = 2500;
// 3. Calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;
// 4. Output
echo "Item: " . $itemName . "<br>";
echo "Base Price: RM " . $price . "<br>";
echo "Total with Tax: RM " . $totalPrice;

?>