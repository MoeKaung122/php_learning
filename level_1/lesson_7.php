<!-- ---------------looping----------- -->

<!-- 1.for loop -->

<?php

for ($i = 1; $i <= 10; $i++) {
  echo $i . ' ';
}

?>
<hr>
<!-- 2.while loop -->
<?php
$i = 1;

while ($i <= 10) {
  echo $i . ' ';
  $i++;
}
?>
<!-- 3.do while do loop -->
<hr>
<?php
$i = 1;

do {
  echo $i . ' ';
  $i++;
} while ($i <= 10);


?>

<!-- 4.foreach loop -->
<hr>
<?php
$fruit = ['apple', 'orange', 'grape', 'guave'];
foreach ($fruit as $a) {
  echo $a . ' ';
}

?>