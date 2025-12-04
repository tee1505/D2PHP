<html>
<body>

<form method="get" action=" <?php echo $_SERVER['PHP_SELF' ]; ?>">
Name: <input type="text" name="fname">
Last Name: <input type="text" name="lname"><br>
<input type="submit">
</form>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        if (isset($_GET['fname']) && isset($_GET['lname'])) {
    $name = $_GET['fname' ];
    $lname = $_GET['lname' ];
if (empty($name)) {
echo "Name is empty";
} else 
echo $name; " " . $lname;

}

}

?>
</body>
</html>