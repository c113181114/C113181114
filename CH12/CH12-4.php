
<?php
// 資料庫連線
$link = mysqli_connect("localhost", "root", "", "myschool_c13181114");

// 檢查資料庫連線
if (!$link) {
    die("資料庫連線失敗：" . mysqli_connect_error());
}

// 設定中文編碼
mysqli_set_charset($link, "utf8mb4");

// 預設 SQL 指令
$sql = "SELECT * FROM students WHERE address LIKE '%新%'";

// 是否為表單送回
if (isset($_POST["Query"])) {
    $sql = stripslashes($_POST["Sql"]);
}

// 執行 SQL 指令
$result = false;
$error = "";

if (preg_match('/^\s*SELECT\b/i', $sql)) {
    $result = mysqli_query($link, $sql);

    if (!$result) {
        $error = mysqli_error($link);
    }
} else {
    $error = "只允許執行 SELECT 查詢！";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CH12-4.php</title>
</head>

<body>

<hr>

SID: C113181114<br>
Name: 郭韋廷<br>
W14 EX01

<hr>

<?php

// 顯示 SQL 指令
echo "SQL指令: <b>" .
     htmlspecialchars($sql) .
     "</b><br><br>";

// 顯示查詢結果
if ($result) {

    echo "<table border='1' cellpadding='3' cellspacing='1'>";

    // 顯示欄位名稱
    echo "<tr>";

    $fields = mysqli_fetch_fields($result);

    foreach ($fields as $field) {
        echo "<td>" . htmlspecialchars($field->name) . "</td>";
    }

    echo "</tr>";

    // 顯示資料內容
    $count = 0;

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>";

        foreach ($row as $value) {
            echo "<td>" .
                 htmlspecialchars((string)$value) .
                 "</td>";
        }

        echo "</tr>";

        $count++;
    }

    echo "</table>";

    // 顯示記錄總數
    echo "記錄總數: " . $count . " 筆";

} else {
    echo "<p style='color:red'>";
    echo "查詢錯誤：" . htmlspecialchars($error);
    echo "</p>";
}

?>

<br>

<!-- SQL 查詢表單 -->
<form method="post" action="">

    <textarea name="Sql" rows="2" cols="55"><?php
        echo htmlspecialchars($sql);
    ?></textarea>

    <input type="submit" name="Query" value="OK">

</form>

<?php
// 關閉資料庫連線
mysqli_close($link);
?>

</body>
</html>
