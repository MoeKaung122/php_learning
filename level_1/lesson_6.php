<!-- condition statement and logical operator -->

<!-- condition staemrnt  -->


<!-- 1.if  -->
<!-- <?php
      $number = 10;
      if ($number > 5) {
        echo "hello";
      }

      ?> -->
<!-- 2.if else -->
<!-- <?php
      $number = 10;
      if ($number > 5) {
        echo "hello";
      } else {
        echo " ma hello.";
      }

      ?> -->

<!-- 3. if elif else -->

<!-- logical operator -->

<!-- 1.and(&&) -->
<?php
//   $x = 20;
//   $y = 30;

//   if ($x > 10 && $y < 40 ) {
//     echo 'hello1';
//   }else {
//     echo 'ma hello';
//   }



$age = 100;

if ($age >= 1 && $age <= 10) {
  echo 'baby';
} elseif ($age >= 10 &&  $age <= 20) {
  echo 'teenager';
} elseif ($age >= 21 &&  $age <=  40) {
  echo 'adult';
} elseif ($age >= 41 &&  $age <=  60) {
  echo 'middle age';
} elseif ($age >= 61 &&  $age <=  80) {
  echo 'old';
} elseif ($age >= 81 &&  $age <=  100) {
  echo 'veryold';
} else {
  echo 'invalid number';
}
//   if ($x < 10 || $y < 40 ) {
//     echo 'hello1';
//   }else {
//     echo 'ma hello'
//   }



?>

<!-- 2.or() -->