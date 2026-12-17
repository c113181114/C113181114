<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>CH12-1.php</title>
</head>

<body>

<?php

require ("about_me.php");
echo "W14<br/><HR>";

// 是否是表單送回
if (isset($_POST["Query"])) {

    // 取得SQL指令
    $sql = stripslashes($_POST["Sql"]);

    echo "SQL指令:<b> " . htmlspecialchars($sql) . " </b><br/>";

    // 關閉例外模式
    mysqli_report(MYSQLI_REPORT_OFF);

    // 開啟MySQL資料庫連接
    $link = new mysqli("localhost", "root", "", "myschool_c113181114");

    // 檢查資料庫連線
    if ($link->connect_error) {
        die("無法開啟MySQL資料庫連接!<br/>" . $link->connect_error);
    }

    // 設定資料庫編碼
    $link->set_charset("utf8mb4");

    // 執行SQL查詢
    $result = mysqli_query($link, $sql);

    // 判斷SQL是否發生錯誤
    if ($result === false) {

        echo "錯誤代碼: " . mysqli_errno($link) . "<br/>";
        echo "錯誤訊息: " . mysqli_error($link) . "<br/>";

    } 
    elseif ($result === true) {

        echo "SQL指令執行成功！<br/>";
        echo "影響筆數: " . mysqli_affected_rows($link) . " 筆<br/>";

    } 
    else {

        // 顯示查詢結果表格
        echo "<br/><table border='1' cellpadding='5'>";

        echo "<tr>";

        // 顯示欄位名稱
        while ($meta = mysqli_fetch_field($result)) {
            echo "<td>" . htmlspecialchars($meta->name) . "</td>";
        }

        echo "</tr>";

        // 取得欄位數
        $total_fields = mysqli_num_fields($result);

        // 逐筆顯示資料
        while ($rows = mysqli_fetch_array($result, MYSQLI_NUM)) {

            echo "<tr>";

            for ($i = 0; $i < $total_fields; $i++) {

                echo "<td>" . htmlspecialchars((string)$rows[$i]) . "</td>";

            }

            echo "</tr>";
        }

        echo "</table>";

        // 取得記錄數
        $total_records = mysqli_num_rows($result);

        echo "記錄總數: $total_records 筆<br/><br/>";

        // 釋放結果集
        mysqli_free_result($result);

    }

    // 關閉資料庫連接
    mysqli_close($link);

} 
else {

    // 預設SQL指令
    $sql = "SELECT * FROM students";

}

?>

<!-- SQL查詢表單 -->
<form method="post" action="CH12-1.php">

    <textarea name="Sql" cols="50" rows="5"><?php echo htmlspecialchars($sql); ?></textarea>

    <br/>

    <input type="submit" name="Query" value="查詢">

</form>

</body>
</html>