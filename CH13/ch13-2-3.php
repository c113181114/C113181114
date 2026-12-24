
<?php

// 個人資料
function about_me() {
    echo "SID: C113181114<br/>";
    echo "Name: 郭韋廷<br/>";
    echo "<hr/>";
    echo "W16 Ex02<br/>";
}

// 宣告 BookView 類別
class BookView {

    var $title;
    var $price;
    var $page;

    // 建構子
    function __construct() {
        echo "建構子:建立物件時自動執行<br/>";
    }

    // 解構子
    function __destruct() {
        echo "解構子:物件被銷毀時自動執行<br/>";
    }

    // 顯示圖書資料
    function content() {
        echo "書名:" . $this->title . "<br/>";
        echo "書價:" . $this->price . "<br/>";
    }

}

// 顯示個人資料
about_me();

// 建立物件
$book = new BookView();

// 指定圖書資料
$book->title = "ASP.NET網頁設計範例教本";
$book->price = 650;

// 顯示圖書資料
$book->content();

// 銷毀物件
unset($book);

?>
