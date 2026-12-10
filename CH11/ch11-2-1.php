
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-1.php</title>
</head>
<body>

<?php
// 建立 MySQL 的資料庫連接
$link = mysqli_connect("localhost", "root", "", "myschool_c113181114")
    or die("無法開啟 MySQL 資料庫連接！<br/>");

// 設定中文編碼
mysqli_set_charset($link, "utf8mb4");

echo "資料庫 myschool_c113181114 開啟成功！<br/>";

$sql = "SELECT * FROM students"; // 指定 SQL 查詢字串

echo "SQL 查詢字串：$sql<br/>";

// 送出查詢的 SQL 指令
if ($result = mysqli_query($link, $sql)) {

    echo "<b>學生資料：</b><br/>";

    // 顯示查詢結果
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"] . "-" . $row["name"] . "<br/>";
    }

    // 釋放查詢結果
    mysqli_free_result($result);

} else {
    echo "查詢失敗：" . mysqli_error($link);
}

// 關閉資料庫連接
mysqli_close($link);
?>

</body>
</html>
