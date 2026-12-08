<?php
    // Patrick Gonzalez - SDC310 Week 5 Performance Assessment
    // Data entry page: stores the name in a cookie and the date of birth in the session
    session_start();

    $cookie_name = "name";
    $name = isset($_COOKIE[$cookie_name]) ? $_COOKIE[$cookie_name] : "";

    if (isset($_POST['submit'])) {
        //Store the name in a cookie that lasts one hour
        $name = trim($_POST['name']);
        setcookie($cookie_name, $name, time() + 3600, "/");

        //Store the date of birth in the session
        $_SESSION['dob'] = trim($_POST['dob']);
    }

    //Date of birth comes from the session (blank if not stored yet)
    $dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "";
?>
<html>
    <head>
        <title>Patrick Gonzalez Wk 5 Performance Assessment</title>
    </head>

    <body>
        <h2>Store your name in a cookie and birthdate in the Session</h2>
        <form method="POST">
            <h3>Name: <input type="text" name="name"
                value="<?php echo htmlspecialchars($name); ?>"/></h3>
            <h3>Date of Birth: <input type="text" name="dob"
                value="<?php echo htmlspecialchars($dob); ?>"/></h3>
            <input type="submit" name="submit" value="Submit"/>
        </form>
        <br>
        <a href="data_display.php">Show Data Display Page</a>
    </body>
</html>
