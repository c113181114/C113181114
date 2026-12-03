
<?php
require("about_me.php");
echo "W13_EX02<br/><hr>";

$link = mysqli_connect("localhost", "root", "", "myschool_c13181114")
    or die("Failed to connect to MySQL database!<br/>");

echo "Connected database successfully!<br/>";

$sql = "SELECT * FROM students";

echo "SQL query string $sql <br/>";

if ($result = mysqli_query($link, $sql)) {

    echo "Student data from myschool_c13181114:<br/>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"] . "-" . $row["name"] . "<br/>";
    }

    mysqli_free_result($result);

} else {
    echo "Query failed: " . mysqli_error($link);
}

mysqli_close($link);

?>
