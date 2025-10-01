<?php
$sum = '';
$err_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $num3 = $_POST['num3'];

    if (is_numeric($num1) && is_numeric($num2) && is_numeric($num3)) {
        $sum = $num1 + $num2 + $num3;
    } else {
        $err_msg = '全てに数字を入力してください';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>複数のフォーム</title>
</head>

<body>
    <h1>数字を入力してください</h1>
    <?php if ($err_msg): ?>
        <ul>
            <li><?= $err_msg ?></li>
        </ul>
    <?php endif; ?>
    <form action="" method="post">
        <label for="">1つめの数字</label>
        <br>
        <input type="number" name="num1" id="">
        <br>
        <label for="">2つめの数字</label>
        <br>
        <input type="number" name="num2" id="">
        <br>
        <label for="">3つめの数字</label>
        <br>
        <input type="number" name="num3" id="">
        <br>
        <button type="submit">送信</button>
    </form>
    <?php if ($sum): ?>
        <p><?= '合計値は ' . htmlspecialchars($sum, ENT_QUOTES, 'UTF-8') . 'です' ?></p>
    <?php endif; ?>
</body>

</html>
