<?php
/**
 * Project Name: Super Global Variables Explorer
 * Project Description: This activity demonstrates the use of various super global variables in PHP.
 */

// a. $_SERVER 
$global_var = "Britian"; 
function access_global_variable() {
// Accessing the global variable using $GLOBALS
  echo "The value of global_var inside the function is: " . $GLOBALS['global_var'] . "<br>";
}
function modify_global_variable() {
  // Modifying the global variable using $GLOBALS
  $GLOBALS['global_var'] = "United Kingdom";
}
access_global_variable(); // Call the function to access the global variable
modify_global_variable(); // Modify the global variable
access_global_variable(); // CaLL the function again after modifying the global variable
// Display the value of the global variable outside of any function 
echo "The value of global_var outside the functions is: " . $global_var . "<br>";

// b. $_REQUEST 

// c. $_POST 

// d. $_GET 

// e. $_SESSION 

// f. $_COOKIE
?>