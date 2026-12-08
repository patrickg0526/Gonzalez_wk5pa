<?php
    // Patrick Gonzalez - SDC310 Week 5 Performance Assessment
    // Data display page: shows the name from the cookie and the date of birth from the session
    session_start();

    $name = isset($_COOKIE['name']) ? $_COOKIE['name'] : "No name stored";
    $dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "No date of birth stored";
?>
<html>
    <head>
        <title>Patrick Gonzalez Wk 5 Performance Assessment</title>
    </head>

    <body>
        <h2>The Name in the Cookie is: <?php echo htmlspecialchars($name); ?></h2>
        <h2>The Birthdate in the Session is: <?php echo htmlspecialchars($dob); ?></h2>
        <br>
        <a href="data_entry.php">Back to Data Entry Page</a>
    </body>
</html>
