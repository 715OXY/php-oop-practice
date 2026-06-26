<?php
// Userクラスの定義
class User {
    public $name;
    public $age;

    // コンストラクタ
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
    // 自己紹介メソッド
    public function introduce() {
        return "こんにちは、私は{$this->name}です。年齢は{$this->age}歳です。<br>";
    }
    // 成人判定メソッド
    public function isAdult() {
        return $this->age >= 18;
    }
}

// Userクラスのインスタンスを作成
$user1 = new User("田中太郎", 25);
$user2 = new User("佐藤花子", 17);
$user3 = new User("鈴木一郎", 30);

// 自己紹介の表示
echo $user1->introduce();
echo $user2->introduce();
echo $user3->introduce();
echo "<br>";

// 成人判定の表示
if ($user1->isAdult()) {
    echo "{$user1->name}は成人です。<br>";
} else {
    echo "{$user1->name}は未成年です。<br>";
}

if ($user2->isAdult()) {
    echo "{$user2->name}は成人です。<br>";
} else {
    echo "{$user2->name}は未成年です。<br>";
}

if ($user3->isAdult()) {
    echo "{$user3->name}は成人です。<br>";
} else {
    echo "{$user3->name}は未成年です。<br>";
}
?>