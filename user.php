<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー管理プログラム</title>
</head>
<body>
    <?php
    // ユーザークラスの定義
    class User
{
    // プロパティの定義
    public string $name;
    public int $age;

    // コンストラクタの定義
    public function __construct(string $name, int $age)
    {
        
        $this->name = $name;
        $this->age = $age;
    }

    // メソッドの定義
    public function introduce(): string
    {
        return "こんにちは、私は{$this->name}です。{$this->age}歳です。";
    }
    // 年齢が18歳以上かどうかを判定するメソッド
    public function isAdult()
    {
        return $this->age >= 18;
    }
}
    // Userクラスのインスタンスを生成
    $user1 = new User("田中太郎", 25);
    $user2 = new User("佐藤花子", 17);
    $user3 = new User("鈴木一郎", 30);

    echo "<h1>ユーザー管理プログラム</h1>";
    echo "<h2>【自己紹介】</h2>";

   
    echo $user1->introduce() . "<br>";
    echo $user2->introduce() . "<br>";
    echo $user3->introduce() . "<br>";

    echo "<h2>【成人判定】</h2>";
    if ($user1->isAdult()) {
        echo $user1->name . "は成人です。" . "<br>";
    } else {
        echo $user1->name . "は成人ではありません。" . "<br>";
    }
    if ($user2->isAdult()) {
        echo $user2->name . "は成人です。" . "<br>";
    } else {
        echo $user2->name . "は成人ではありません。" . "<br>";
    }
    if ($user3->isAdult()) {
        echo $user3->name . "は成人です。" . "<br>";
    } else {
        echo $user3->name . "は成人ではありません。" . "<br>";
    }
    

    ?>

    
</body>
</html>

