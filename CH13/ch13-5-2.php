
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-5-2.php</title>
</head>

<body>

<?php

// 是否是表單送回
if (isset($_POST["Insert"])) {

   // 開啟MySQL的資料庫連接
   mysqli_report(MYSQLI_REPORT_OFF);

   $link = @mysqli_connect("localhost", "root", "")
         or die("無法開啟MySQL資料庫連接!<br/>");

   // 選擇資料庫
   mysqli_select_db($link, "myschool_c113181114");

   // 送出UTF8編碼的MySQL指令
   mysqli_query($link, 'SET NAMES utf8');

   // 建立新增記錄的SQL指令字串
   $sql = "INSERT INTO students (sno, name, address, ";
   $sql .= "birthday) VALUES (?,?,?,?)";

   if ($stmt = mysqli_prepare($link, $sql)) {

      // 取得表單欄位資料
      $sno = $_POST["Sno"];
      $name = $_POST["Name"];
      $address = $_POST["Address"];
      $birthday = $_POST["Birthday"];

      // 連繫參數的變數
      $stmt->bind_param("ssss", $sno, $name, $address,
                        $birthday);

      // 執行SQL指令
      if ($stmt->execute()) {

         echo "資料庫新增記錄成功, 影響記錄數: ".
              $stmt->affected_rows . "<br/>";

      }
      else {
         echo "資料庫新增記錄失敗: " .
              htmlspecialchars($stmt->error) . "<br/>";
      }

      // 關閉Prepared Statement
      $stmt->close();

   }
   else {
      exit("資料庫新增記錄失敗<br/>");
   }

   // 關閉資料庫連接
   mysqli_close($link);
}

?>

<form action="ch13-5-2.php" method="post">

<table border="1">

<tr>
<td>學號:</td>
<td><input type="text" name="Sno" size="6"/></td>
</tr>

<tr>
<td>姓名:</td>
<td><input type="text" name="Name" size="12"/></td>
</tr>

<tr>
<td>住址:</td>
<td><input type="text" name="Address" size="25"/></td>
</tr>

<tr>
<td>生日:</td>
<td><input type="text" name="Birthday" size="10"/></td>
</tr>

</table>

<hr/>

<input type="submit" name="Insert" value="新增"/>

</form>

</body>
</html>
