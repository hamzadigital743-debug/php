<?php

// $price = "99.99";
// $floatPrice = (float)$price;
// $total = $floatPrice * 3;
// echo $total; 



// function formatData($data) {
//  return [
//  'id' => (int)$data['id'],
//  'price' => (float)$data['price'],
//  'active' => (bool)$data['status']
//  ];
// }
// $result = formatData(['id' => '5', 'price' => '20.50', 'status' => '1']);
// print_r($result);


// $x = "5" + 5;
// echo $x;



// $a = "10 apples";
// $b = 5;
// echo $a + $b;


// $marks = 75;
// if ($marks >= 80) {
//  echo "Grade A";
// }
// if ($marks >= 60 && $marks < 80) {
//  echo "Grade B";
// }


// function checkAccess($role, $isLoggedIn) {
//  if ($isLoggedIn) {
//  if ($role === "admin") {
//  echo "Full access diya gaya";
//  }
//  }
// }
// checkAccess("admin", true);



// $num = 10;
// if ($num % 2 == 0) {
//  echo "Even";
// } else {
//  echo "Odd";
// }

// $time = 14;
// if ($time < 12) {
//  echo "Good Morning";
// } else {
//  echo "Good Afternoon";
// }


// function loginCheck($username, $password) {
//  $validUser = "admin";
//  $validPass = "1234";
//  if ($username === $validUser && $password === $validPass) {
//  return "Login Successful";
//  } else {
//  return "Invalid Credentials";
//  }
// }
// echo loginCheck("admin", "12346");

// $marks = 75;
// if ($marks >= 90) {
//  echo "A+";
// } elseif ($marks >= 70) {
//  echo "A";
// } else {
//  echo "B";
// }

// $day = 3;
// if ($day == 1) {
//  echo "Monday";
// } elseif ($day == 2) {
//  echo "Tuesday";
// } elseif ($day == 3) {
//  echo "Wednesday";
// } else {
//  echo "Other Day";
// }
// function getShippingCost($weight) {
//  if ($weight <= 1) {
//  return 100;
//  } elseif ($weight <= 5) {
//  return 250;
//  } elseif ($weight <= 10) {
//  return 400;
//  } else {
//  return 600;
//  }
// }
// echo getShippingCost(3);
// $user = ['name' => 'Ali', 'role' => 'admin'];
// $message = ($user['role'] === 'admin')
//  ? "Welcome Admin " . $user['name']
//  : (($user['role'] === 'editor') ? "Welcome Editor" : "Welcome Guest");
// echo $message;


// for ($i = 1; $i <= 5; $i++) {
//  echo $i . " ";
// }


// $sum = 0;
// for ($i = 1; $i <= 100; $i++) {
//  $sum += $i;
// }
// echo "Sum: " . $sum;

// $matrix = [];
// for ($i = 0; $i < 3; $i++) {
//  for ($j = 0; $j < 3; $j++) {
//  $matrix[$i][$j] = $i * $j;
//  }
// }
// print_r($matrix);


// $balance = 1000;
// while ($balance > 0) {
//  $balance -= 200;
//  echo "Remaining: " . $balance . "\n";
// }

// $stack = [10, 20, 30, 40, 50];
// while (!empty($stack)) {
//  $item = array_pop($stack);
//  echo "Processing: " . $item . "\n";
// }

// $attempts = 0;
// $maxAttempts = 3;
// $password = "";
// do {
//  $attempts++;
//  $password = "wrong"; // simulate input
//  echo "Attempt $attempts: Password galat\n";
// } while ($password !== "1234" && $attempts < $maxAttempts);
// echo "Total attempts: " . $attempts;

// function greet() {
//  echo "Hello World";
// }

// greet();

// function calculateArea($length, $width) {
//  return $length * $width;
// }
// echo calculateArea(5, 3);

// echo calculateArea(10, 3);



// function processUsers(array $users) {
//  $result = [];
//  foreach ($users as $user) {
//  $result[] = strtoupper($user['name']) . " - " . $user['email'];
//  }
//  return $result;
// }
// $data = [['name' => 'ali', 'email' => 'ali@test.com']];
// print_r(processUsers($data));


// function incrementByRef(&$num) {
//  $num++;
// }
// $x = 5;
// incrementByRef($x);
// echo $x; 

// function greet($y = "Guest") {
//  echo "Hello ", $y;
// }
// greet("ali"); 

// function createUser($name, $role = "user", $active = true, $permissions = []) {
//  return [
//  'name' => $name,
//  'role' => $role,
//  'active' => $active,
//  'permissions' => empty($permissions) ? ['read'] : $permissions
//  ];
// }
// print_r(createUser("Ali"));
// print_r(createUser("Sara", "admin", true, ['read', 'write', 'delete']));


// function formatPrice(float $price): string {
//  return "$" . number_format($price, 2);
// }
// echo formatPrice(12);

// $colors = ["Red", "Green", "Blue","pink"];
// foreach ($colors as $color) {
//  echo $color . " ";
// }

// $orders = [
//  ["id" => 1, "items" => ["Pen", "Book"]],
//  ["id" => 2, "items" => ["Laptop"]]
// ];
// foreach ($orders as $order) {
//  echo "Order #" . $order["id"] . ": ";
//  foreach ($order["items"] as $item) {
//  echo $item . ", ";
//  }
//  echo "\n";
// }
// $matrix = [[1, 2], [3, 4]];
// echo $matrix[0][1];
// $fruits = ["Banana", "Mango"];
// array_unshift($fruits, "Apple","kiwi");
// print_r($fruits);


// function addPriorityTask(array &$tasks, string $task, bool $urgent = false) {
//  if ($urgent) {
//  array_unshift($tasks, $task);
//  } else {
//  $tasks[] = $task;
//  }
// }
// $tasks = ["Clean desk", "Reply emails"];
// addPriorityTask($tasks, "Fix server", true);
// print_r($tasks);
// $fruits = ["Apple", "Banana"];
// array_push($fruits, "Mango");
// print_r($fruits);


// function addToCart(array &$cart, string ...$items) {
//  array_push($cart, ...$items);
//  return count($cart);
// }
// $cart = ["Laptop"];
// $itemCount = addToCart($cart, "Mouse", "Keyboard", "Monitor");
// echo "Total items: $itemCount\n";
// print_r($cart);

// $queue = ["Ali", "Sara", "Umar"];
// $first = array_shift($queue);
// echo $first; 
// print_r($queue);
// $person = ["name" => "Ali", "age" => 25];
// $keys = array_keys($person);
// print_r($keys);
// $fruits = ["Apple", "Banana", "Mango"];
// echo in_array("Banana", $fruits)
// $numbers = [1, 2, 3, 4, 5];
// $reversed = array_reverse($numbers);
// print_r($reversed);

// $arr1 = ["Apple", "Banana"];
// $arr2 = ["Mango", "Orange"];
// $merged = array_merge($arr1, $arr2);
// print_r($merged);


// $arr1 = [1, 2, 3];
// $arr2 = [4, 5, 6];
// $combined = [...$arr1, ...$arr2];
// print_r($combined);

// $coordinates = [10, 20];
// list($x, $y) = $coordinates;
// echo "$x, $y"
// $point = [5, 10];
// [$x, $y] = $point;
// echo "$x, $y"

$records = [
 [1, "Ali", "admin"],
 [2, "Sara", "editor"]
];
foreach ($records as [$id, $name, $role]) {
 echo "ID: $id, Name: $name, Role: $role\n";
}
// Skipping elements
$data = ["red", "green", "blue"];
[, $second, ] = $data;
echo $second;
?>