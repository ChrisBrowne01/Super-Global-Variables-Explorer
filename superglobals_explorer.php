<?php
/**
 * Project Name: Super Global Variables Explorer
 * Project Description: This activity demonstrates the use of various super global variables in PHP.
 */

// Start the session at the very beginning of the script.
session_start();

// Set a cookie. This must be called before any output is sent to the browser.
$cookie_name = 'user_id';
if (!isset($_COOKIE[$cookie_name])) {
    setcookie($cookie_name, '12345', time() + 3600, "/"); // Expires in 1 hour
}

# --- 7. Use appropriate error handling and security measures when dealing with user input. ---
// define variables and set to empty values
$nameErr = $emailErr = "";
$name = $email = $message = "";

// Function to validate and sanitize user input
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handling $_POST and $_REQUEST for the POST form
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = validate_input($_POST["name"]);
        // Check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = validate_input($_POST["email"]);
        // Check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }
    
    $message = isset($_POST["message"]) ? validate_input($_POST["message"]) : "";
} 
// Check if the form was submitted via GET
else if ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)) {
    // Handling $_GET for the GET form
    $name = isset($_GET["name"]) ? validate_input($_GET["name"]) : "";
    $message = isset($_GET["message"]) ? validate_input($_GET["message"]) : "";
    
    // Check if name only contains letters and whitespace
    if (!empty($name) && !preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $nameErr = "Only letters and white space allowed";
    }
}

// a. $GLOBALS (Demonstrating $GLOBALS, not part of the superglobals explorer but included in the original code)
$global_var = "England";
function access_global_variable() {
    // Accessing the global variable using $GLOBALS
    echo "The value of global_var inside the function is: " . $GLOBALS['global_var'] . "<br>";
}
function modify_global_variable() {
    // Modifying the global variable using $GLOBALS
    $GLOBALS['global_var'] = "United Kingdom";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Global Variables Explorer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 items-center min-h-screen p-4">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-m m-1">
        <h1 class="text-3xl font-bold mb-6 text-center">Super Global Variables Explorer</h1>

        <h2 class="text-2xl font-semibold mb-4">Super Global - $GLOBALS:</h2>
        <?php
        access_global_variable(); // Call the function to access the global variable
        modify_global_variable(); // Modify the global variable
        access_global_variable(); // Call the function again after modifying the global variable
        // Display the value of the global variable outside of any function 
        echo "The value of global_var outside the functions is: " . $global_var . "<br>";
        ?>
    </div>
    
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-m m-1">
        <h2 class="text-2xl font-semibold my-4">Super Global - $_SERVER:</h2>
        <strong>Server Name:</strong> <?php echo $_SERVER['SERVER_NAME'] ?><br>
        <strong>Server Address:</strong> <?php echo $_SERVER['SERVER_ADDR'] ?><br>
        <strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?><br>
        <strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT'] ?><br>
        <strong>Request Method:</strong> <?php echo $_SERVER['REQUEST_METHOD'] ?><br>
        <strong>Request URI:</strong> <?php echo $_SERVER['REQUEST_URI'] ?><br>
        <strong>Client IP Address:</strong> <?php echo $_SERVER['REMOTE_ADDR'] ?><br>
    </div>

    <div class="flex items-around justify-center m-4">
        <div class="w-full max-w-lg mx-auto m-1 p-8 rounded-lg bg-white shadow-lg flex flex-col min-h-screen">
            <form class="flex flex-col min-h-full" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                <div class="grow">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">POST Method Form</h2>
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-bold mb-2">Name <span class="text-red-600">*</span></label>
                        <input
                            type="text"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            name="name"
                            id="name"
                            placeholder="Enter your name"
                            value="<?php echo htmlspecialchars($name);?>"
                            required
                        />
                        <span><small class="text-red-600"><?php echo $nameErr;?></small><span>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-bold mb-2">Email <span class="text-red-600">*</span></label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                            value="<?php echo htmlspecialchars($email);?>"
                            required
                        />
                        <span><small class="text-red-600"><?php echo $emailErr;?></small><span>
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-bold mb-2">Message</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="4" 
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        ><?php echo htmlspecialchars($message);?></textarea>
                    </div>
                </div>
                <div class="mt-auto">
                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                            Send Message
                        </button>
                    </div>
                    <p class="form-text text-muted">Post your details to receive welcome message.</p>
                    <blockquote class="mt-4 p-4 italic border-l-4 border-yellow-500 bg-yellow-100 text-gray-700 rounded-md">
                        <strong>Note:</strong> After you submit, the form values are not visible in the address bar.
                    </blockquote>
                </div>
            </form>
        </div>

        <div class="w-full max-w-lg mx-auto m-1 p-8 rounded-lg bg-white shadow-lg flex flex-col min-h-screen">
            <form class="flex flex-col min-h-full" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
                <div class="grow">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">GET Method Form</h2>
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-bold mb-2">Name <span class="text-red-600">*</span></label>
                        <input
                            type="text"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            name="name"
                            id="name"
                            placeholder="Enter your name"
                            value="<?php echo htmlspecialchars($name);?>"
                            required
                        />
                        <span><small class="text-red-600"><?php echo $nameErr;?></small><span>
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-bold mb-2">Message</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="4" 
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        ><?php echo htmlspecialchars($message);?></textarea>
                    </div>
                </div>
                <div class="mt-auto">
                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                            Send Message
                        </button>
                    </div>
                    <p class="form-text text-muted">Submit your details to get a welcome message.</p>
                    <blockquote class="mt-4 p-4 italic border-l-4 border-yellow-500 bg-yellow-100 text-gray-700 rounded-md">
                        <strong>Note:</strong> After you submit, the form values are visible in the address bar.
                    </blockquote>
                </div>
            </form>
        </div>
    </div>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST") : ?>
        <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-m m-1">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Form Submission Details (POST)</h2>
            <div class="p-4">
                <p>The form was submitted using the **<?php echo $_SERVER["REQUEST_METHOD"] ?>** Method.</p>
                <p><strong>Name:</strong> <?php echo $name; ?></p>
                <p><strong>Email:</strong> <?php echo $email; ?></p>
                <p><strong>Message:</strong> <?php echo (empty($message) ? "No message was written." : $message); ?></p>
                <p><strong>Raw $_POST Data:</strong></p>
                <pre><?php print_r($_POST); ?></pre>
                <p><strong>Raw $_REQUEST Data:</strong></p>
                <pre><?php print_r($_REQUEST); ?></pre>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['name'])) : ?>
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-m m-1">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Form Submission Details (GET)</h2>
        <div class="p-4">
            <p>The form was submitted using the **<?php echo $_SERVER["REQUEST_METHOD"]; ?>** Method.</p>
            <p><strong>Name:</strong> <?php echo $name; ?></p>
            <p><strong>Message:</strong> <?php echo (empty($message) ? "No message was written." : $message); ?></p>
            <p><strong>Raw $_GET Data:</strong></p>
            <pre><?php print_r($_GET); ?></pre>
            <p><strong>Raw $_REQUEST Data:</strong></p>
            <pre><?php print_r($_REQUEST); ?></pre>
        </div>
    </div>
    <?php endif; ?>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-m m-1">
        <h2 class="text-2xl font-semibold mb-4">Super Global - $_SESSION:</h2>
        <?php
        // Store data in the session
        $_SESSION['user_id'] = 12345;
        $_SESSION['username'] = 'john_doe';
        
        // Access session data
        $user_id = $_SESSION['user_id'];
        $username = $_SESSION['username'];
        echo "<p>User ID: **$user_id**, Username: **$username**</p>";
        echo "<p>The \$_SESSION array contains the following data:</p>";
        echo "<pre>";
        print_r($_SESSION);
        echo "</pre>";
        ?>
    </div>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-m m-1">
        <h2 class="text-2xl font-semibold mb-4">Super Global - $_COOKIE:</h2>
        <?php
        // Access cookie value
        if(!isset($_COOKIE[$cookie_name])) {
            echo "<p>Cookie named '**" . $cookie_name . "**' is not set! Refresh the page to see it.</p>";
        } else {
            echo "<p>Cookie '**" . $cookie_name . "**' is set!</p>";
            echo "<p>Value is: **" . htmlspecialchars($_COOKIE[$cookie_name]) . "**</p>";
            echo "<p>The \$_COOKIE array contains the following data:</p>";
            echo "<pre>";
            print_r($_COOKIE);
            echo "</pre>";
        }
        ?>
    </div>

</body>
</html>