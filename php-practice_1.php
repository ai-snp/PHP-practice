<?php
// Q1 変数と文字列
$name = '廣川';
echo '私の名前は「'.$name.'」です。' . "\n";

// Q2 四則演算
$num = 5*4;
echo $num . "\n";
echo ($num / 2) . "\n";

// Q3 日付操作
echo '現在時刻は' . date('y年m月d日 h時i分s秒') . 'です。' . "\n";

// Q4 条件分岐-1 if文
$device = 'windows';
if ($device == 'windows') {
    echo '使用OSは、windowsです。' . "\n";
} else {
    if ($device == 'mac') {
        echo '使用OSは、macです。' . "\n";
    } else {
        echo 'どちらでもありません。' . "\n";
    }
}

// Q5 条件分岐-2 三項演算子
$age = 20;
$message = ($age >= 20) ? '成人です' : '未成年です';
echo $message . "\n";

// Q6 配列
$Japan = ['茨城県','東京都','埼玉県','栃木県','千葉県'];
echo $Japan[2] . 'と'.$Japan[3].'は関東地方の都道府県です。' . "\n";

// Q7 連想配列-1
$capital = [
    '東京'=>'新宿区',
    '神奈川'=>'横浜市',
    '千葉'=>'千葉市',
    '埼玉'=>'さいたま市',
    '栃木'=>'宇都宮市',
    '群馬'=>'前橋市',
    '茨城'=>'水戸市',
];
foreach($capital as $prefecture => $city) {
    echo $city . "\n";
}

// Q8 連想配列-2
$prefecture = '埼玉';
if (isset($capital[$prefecture])) {
    echo $prefecture . '県の県庁所在地は、' . $capital[$prefecture] . 'です。' . "\n";
} else {
    echo '指定された県ではありません。' . "\n";
}

// Q9 連想配列-3
$capital['愛知'] = '名古屋市';
$capital['大阪'] = '大阪市';
$kanto = ['東京', '神奈川', '千葉', '埼玉', '栃木', '群馬', '茨城'];

foreach ($capital as $prefecture => $city) {
    if (in_array($prefecture, $kanto, true)) {
        echo $prefecture . '県の県庁所在地は、' . $city . 'です。' . "\n";
    } else {
        echo $prefecture . '県は関東地方ではありません。' . "\n";
    }
}

// Q10 関数-1
function hello($name) {
    return $name . 'さん、こんにちは。';
}
echo hello('金谷') . "\n";
echo hello('安藤') . "\n";

// Q11 関数-2
function calcTaxInPrice($price) {
    return $price * 1.1;
}
$price = 1000;
$taxPrice = calcTaxInPrice($price);
echo $price . '円の商品の税込価格は' . $taxPrice . '円です。' . "\n";

// Q12 関数とif文
function distinguishNum($num) {
    if ($num % 2 === 0) {
        return $num . 'は偶数です。';
    } else {
        return $num . 'は奇数です。';
    }
}
echo distinguishNum(11) . "\n";
echo distinguishNum(24) . "\n";

// Q13 関数とswitch文
function evaluateGrade($grade) {
    switch ($grade) {
        case 'A':
        case 'B':
            return '合格です。';
        break;
        case 'C':
            return '合格ですが追加課題があります。';
        break;
        case 'D':
            return '不合格です。';
        default:
            return '判定不明です。講師に問い合わせてください。';
        break;
    }
}
echo evaluateGrade('C') . "\n";
echo evaluateGrade('Z') . "\n";
?>