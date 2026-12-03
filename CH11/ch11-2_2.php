
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-2.php</title>
</head>
<body>

<?php

require("about_me.php");

echo "W13_EX03<br/><hr>";

// 建立 MySQL 的資料庫連接
$link = mysqli_connect("localhost", "root", "", "myschool_c13181114")
    or die("無法開啟 MySQL 資料庫連接!<br/>");

// 指定 SQL 查詢字串
$sql = "SELECT * FROM students";

// 送出查詢的 SQL 指令
if ($result = mysqli_query($link, $sql)) {

    echo "資料表: students<br/>";

    // 取得欄位數
    $total_fields = mysqli_num_fields($result);
    echo "欄位數: $total_fields 個<br/>";

    // 取得記錄數
    $total_records = mysqli_num_rows($result);
    echo "記錄數: $total_records 筆<br/>";

    echo "<table border='1'>";

    echo "<tr>
            <td>欄位名稱</td>
            <td>資料表</td>
            <td>最大長度</td>
            <td>資料類型</td>
          </tr>";

    // 顯示欄位資訊
    while ($meta = mysqli_fetch_field($result)) {

        echo "<tr>";
        echo "<td>" . $meta->name . "</td>";
        echo "<td>" . $meta->table . "</td>";
        echo "<td>" . $meta->max_length . "</td>";
        echo "<td>" . $meta->type . "</td>";
        echo "</tr>";

    }

    echo "</table>";

    mysqli_free_result($result);

} else {
    echo "SQL 查詢失敗：" . mysqli_error($link);
}

// 關閉資料庫連接
mysqli_close($link);

?>

</body>
</html>
