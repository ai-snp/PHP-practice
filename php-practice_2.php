<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo "tic-tac\n";
    } elseif ($i % 4 === 0) {
        echo "tic\n";
    } elseif ($i % 5 === 0) {
        echo "tac\n";
    } else {
        echo $i . "\n";
    }
}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

var_dump($personalInfos);

//2-1
echo 'Bさんの電話番号は'.$personalInfos [1]['tel'].'です。';


//2-2
$counter = 1;

foreach ($personalInfos as $info) {
    echo $counter . '番目の' . $info['name'] . 'のメールアドレスは' . $info['mail'] . 'で、電話番号は' . $info['tel'] . "です。\n";
    $counter++;
}

//2-3
$ages = [25, 30, 18];

foreach ($personalInfos as $personIndex => $personData) {
    $personalInfos[$personIndex]['age'] = $ages[$personIndex];
}
var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}


$student = new Student(120, '山田');


echo '学籍番号' . $student->studentId . '番の生徒は' . $student->studentName . 'です。';


// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName . 'は' . $subject . 'の授業に参加しました。学籍番号：' . $this->studentId;
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');


// Q5 定義済みクラス
//5-1
$oneMonthAgo = new DateTime('-1 month');
echo $oneMonthAgo->format('Y-m-d') . "\n";

//5-2
$today = new DateTime();
$pastDate = new DateTime('1992-04-25');
$diff = $today->diff($pastDate);

echo 'あの日から' . $diff->days . '日経過しました。' . "\n";


?>