
<?php
function about_me()
{
    echo "SID: C113181114<br/>";
    echo "Name: 郭韋廷<br/>";
    echo "<hr/>";
    echo "W16 Ex01<br/>";
}

class BookView
{
    var $title;
    var $price;
    var $page;

    // 建構子
    function __construct()
    {
        echo "建構子:建立物件時自動執行<br/>";
    }

    // 解構子
    function __destruct()
    {
        
    }

    // 顯示書籍資料
    function content()
    {
        echo "書名:" . $this->title . "<br/>";
        echo "書價:" . $this->price . "<br/>";
    }
}

about_me();

$book = new BookView();

$book->title = "ASP.NET網頁設計範例教本";
$book->price = 650;

$book->content();

// 銷毀物件，執行解構子
unset($book);
?>
