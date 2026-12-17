
<?php
require("about_me.php");

echo "SID: C12345671<br/>";
echo "Name: Smithe<br/>";
echo "W15 EX01<br/>";
echo "<hr/>";

// 預設 SQL 指令
$sql = "SELECT * FROM students";

if (isset($_POST["Query"])) {

    // 取得 SQL 指令
    $sql = stripslashes($_POST["Sql"]);

    echo "SQL指令： " . htmlspecialchars($sql) . "<br/><br/>";

    // 連接資料庫
    $link = new mysqli(
        "localhost",
        "root",
        "",
        "myschool_c113181114"
    );

    // 檢查連線
    if ($link->connect_error) {
        die("資料庫連線失敗：" . $link->connect_error);
    }

    // 設定中文編碼
    $link->set_charset("utf8mb4");

    // 執行 SQL
    $result = mysqli_query($link, $sql);

    if ($result === false) {

        echo "錯誤代碼：" . mysqli_errno($link) . "<br/>";
        echo "錯誤訊息：" . mysqli_error($link) . "<br/>";

    } elseif ($result instanceof mysqli_result) {

        // 顯示欄位名稱
        echo "<table border='1'>";

        echo "<tr>";

        while ($meta = mysqli_fetch_field($result)) {
            echo "<td>" . htmlspecialchars($meta->name) . "</td>";
        }

        echo "</tr>";

        // 取得欄位數量
        $total_fields = mysqli_num_fields($result);

        // 顯示資料
        while ($rows = mysqli_fetch_array($result, MYSQLI_NUM)) {

            echo "<tr>";

            for ($i = 0; $i < $total_fields; $i++) {
                echo "<td>" .
                    htmlspecialchars((string)$rows[$i]) .
                    "</td>";
            }

            echo "</tr>";
        }

        echo "</table>";

        // 顯示記錄總數
        $total_records = mysqli_num_rows($result);

        echo "記錄總數：" . $total_records . "筆<br/><br/>";

        mysqli_free_result($result);

    } else {

        echo "SQL 指令執行成功！";

    }

    mysqli_close($link);
}
?>

<!-- SQL 查詢表單 -->
<form method="post" action="1217.php">

<textarea name="Sql" cols="60" rows="5"><?php
echo htmlspecialchars($sql);
?></textarea>

<br/>

<input type="submit" name="Query" value="OK">

</form>
