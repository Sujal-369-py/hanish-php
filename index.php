<?php
# Initialize the session
session_start();

# If user is not logged in then redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== TRUE) {
  echo "<script>window.location.href='./login.php';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard | User System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="./img/favicon-16x16.png" type="image/x-icon">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: #333;
    }

    .alert-success {
      background-color: #ffffff;
      border-left: 5px solid #6a11cb;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .php-info-card, .dashboard-card {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      padding: 20px;
      margin-bottom: 25px;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .php-info-card:hover, .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    .php-info-card h5, .dashboard-card h5 {
      color: #6a11cb;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .php-info-card h6, .dashboard-card h6 {
      color: #2575fc;
      margin-top: 15px;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .php-info-card p, .dashboard-card p {
      line-height: 1.6;
      font-size: 0.95rem;
    }

    .dashboard-row {
      margin-top: 20px;
    }

    .img-fluid {
      border: 3px solid #6a11cb;
      padding: 5px;
      background-color: #fff;
      margin-bottom: 15px;
    }

    .assignment-info {
      font-size: 1rem;
      color: black;
      text-align: center;
      margin-bottom: 20px;
      font-weight: 500;
      
    }

    .btn-logout {
      display: inline-block;
      background: #6a11cb;
      color: #fff;
      border: none;
      padding: 8px 20px;
      border-radius: 10px;
      transition: 0.3s;
      font-weight: 600;
      text-decoration: none;
    }

    .btn-logout:hover {
      background: #2575fc;
      color: #fff;
      text-decoration: none;
    }

    ul {
      padding-left: 20px;
    }

    ul li {
      margin-bottom: 6px;
    }

    pre.syntax {
      background-color: #f1f1f1;
      padding: 10px;
      border-radius: 5px;
      overflow-x: auto;
    }
  </style>
</head>

<body>
  <div class="container py-4">

    <div class="alert alert-success text-center">
      Welcome, <?= htmlspecialchars($_SESSION["username"]); ?>! You are now signed in.
    </div>

    <!-- Assignment Info -->
    <div class="assignment-info">
      Name: Hanish Parmar | Roll No: 4081/23 | Class: BCA-III | Submitted to: Gaurav Sir
    </div>

    <!-- User Profile Section -->
    <div class="row justify-content-center dashboard-row">
      <div class="col-lg-4 text-center">
        <img src="./img/blank-avatar.jpg" class="img-fluid rounded-circle" alt="User avatar" width="180">
        <h4 class="my-3">Hello, <?= htmlspecialchars($_SESSION["username"]); ?>!</h4>
        <a href="./logout.php" class="btn-logout mb-4">Log Out</a>
      </div>

      <!-- PHP Info Section -->
      <div class="col-lg-8">
        <div class="php-info-card">
          <h5>About PHP</h5>
          <p>PHP (Hypertext Preprocessor) is a widely-used open-source server-side scripting language designed for web development. It can be embedded in HTML to create dynamic web pages, manage databases, handle sessions, and more.</p>

          <h6>Uses of PHP:</h6>
          <ul>
            <li>Building dynamic websites and web applications.</li>
            <li>Interacting with databases like MySQL, PostgreSQL, and SQLite.</li>
            <li>Handling user authentication and sessions.</li>
            <li>Processing forms and managing user input securely.</li>
            <li>Generating dynamic content like PDFs, images, and reports.</li>
            <li>Developing CMS like WordPress, Drupal, Joomla.</li>
            <li>Creating RESTful APIs for applications.</li>
          </ul>

          <h6>Basic PHP Syntax:</h6>
          <p>PHP code starts with <code>&lt;?php</code> and ends with <code>?&gt;</code>. Example:</p>
          <pre class="syntax">
&lt;?php
// Simple PHP example
echo "Hello, World!";
?&gt;
          </pre>
          <h6>Variables</h6>
<p>Variables in PHP start with <code>$</code> and can store values of different types.</p>
<pre class="syntax">
&lt;?php
$age = 25;
$name = "Hanish";
$isLoggedIn = true;
echo "Hello, $name! You are $age years old.";
?&gt;
</pre>

<h6>Arrays</h6>
<p>Arrays store multiple values in a single variable.</p>
<pre class="syntax">
&lt;?php
$colors = array("Red", "Green", "Blue");
$numbers = [1, 2, 3, 4];
echo $colors[0]; // Red
?&gt;
</pre>

<h6>Loops</h6>
<p>PHP supports <code>for</code>, <code>while</code>, <code>foreach</code> loops.</p>
<pre class="syntax">
&lt;?php
// For loop
for ($i = 1; $i &lt;= 5; $i++) {
    echo $i;
}

// While loop
$i = 1;
while ($i &lt;= 5) {
    echo $i;
    $i++;
}

// Foreach loop
$colors = ["Red","Green","Blue"];
foreach ($colors as $color) {
    echo $color;
}
?&gt;
</pre>

<h6>Strings</h6>
<p>PHP has many string functions for manipulation.</p>
<pre class="syntax">
&lt;?php
$str = "Hello World!";
echo strlen($str);      // Length of string
echo strtoupper($str);  // Uppercase
echo strtolower($str);  // Lowercase
echo str_replace("World","PHP",$str); // Replace text
?&gt;
</pre>

<h6>Functions</h6>
<p>Functions allow you to reuse code.</p>
<pre class="syntax">
&lt;?php
function greet($name) {
    return "Hello, $name!";
}
echo greet("Hanish");
?&gt;
</pre>

<h6>Conditionals</h6>
<p>PHP supports <code>if</code>, <code>else if</code>, <code>else</code>, <code>switch</code>.</p>
<pre class="syntax">
&lt;?php
$age = 20;
if ($age &gt;= 18) {
    echo "Adult";
} else {
    echo "Minor";
}

$fruit = "Apple";
switch($fruit){
    case "Apple":
        echo "This is an apple.";
        break;
    case "Orange":
        echo "This is an orange.";
        break;
    default:
        echo "Unknown fruit.";
}
?&gt;
</pre>

<h6>File Handling</h6>
<p>PHP can read and write files.</p>
<pre class="syntax">
&lt;?php
// Write to a file
$file = fopen("example.txt", "w");
fwrite($file, "Hello PHP!");
fclose($file);

// Read from a file
$content = file_get_contents("example.txt");
echo $content;
?&gt;
</pre>

<h6>Superglobals</h6>
<p>Predefined variables available in all scopes.</p>
<pre class="syntax">
&lt;?php
echo $_SERVER['HTTP_USER_AGENT']; // Browser info
echo $_GET['id']; // Access GET request
echo $_POST['username']; // Access POST request
echo $_SESSION['username']; // Access session variable
?&gt;
</pre>

<h6>Comments</h6>
<p>Use comments to explain code.</p>
<pre class="syntax">
&lt;?php
// Single-line comment
# Another single-line comment
/*
   Multi-line comment
   Explaining the code
*/
?&gt;
</pre>


          <h6>Tips for Beginners:</h6>
          <ul>
            <li>Use proper indentation and comments in your code.</li>
            <li>Validate all user input to secure your applications.</li>
            <li>Use prepared statements for database queries.</li>
            <li>Keep learning about PHP frameworks like Laravel or CodeIgniter.</li>
            <li>Practice building small projects and gradually increase complexity.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Additional Dashboard Cards -->
    <div class="row dashboard-row">
      <div class="col-md-4">
        <div class="dashboard-card">
          <h5>Account Info</h5>
          <p><strong>Username:</strong> <?= htmlspecialchars($_SESSION["username"]); ?></p>
          <p><strong>Email:</strong> example@email.com</p>
          <p><strong>Member Since:</strong> <?= date("d-m-Y"); ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-card">
          <h5>Resources</h5>
          <ul>
            <li><a href="https://www.php.net/manual/en/" target="_blank">PHP Manual</a></li>
            <li><a href="https://www.w3schools.com/php/" target="_blank">W3Schools PHP</a></li>
            <li><a href="https://www.phptherightway.com/" target="_blank">PHP The Right Way</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-card">
          <h5>Next Steps</h5>
          <ul>
            <li>Build a small project using PHP & MySQL.</li>
            <li>Learn a PHP framework (Laravel recommended).</li>
            <li>Explore APIs and integrate into your projects.</li>
            <li>Practice secure coding techniques.</li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</body>
</html>
