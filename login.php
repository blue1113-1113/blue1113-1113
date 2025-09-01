<?php
$file="userdata.json";
    $json = file_get_contents($file);//文字列
    $user_info = json_decode($json,true);//配列

$name=$_POST["name"]??"";//データの取得
$password=$_POST["password"]??"";//同上
$new_user_info = [];//送られたデータのみの集合
$new_user_info =[//重複確認用配列
    "name" =>$name,
    "password" => $password,
];  
$same=false;

foreach($user_info as $user ){//重複確認
    if($user["name"]===$new_user_info["name"] && $user["password"]===$new_user_info["password"]){
        $same=true;
        break;
}
}
if($same){
    header("Location:board.php");
    exit;


}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>掲示板改訂</title>
</head>
<body>
    <h1>ログインしてください</h1>
<?php  if(empty($name) || empty($password)): ?>
    <p>ユーザー名とパスワード</p>
<?php elseif( $user["name"]!==$new_user_info["name"] || $user["password"]!==$new_user_info["password"]): ?>
    <p>ユーザー名、もしくはパスワードが異なります</p>
<?php  endif; ?>

    <form method="post">
        ユーザー名:<input type="text" name="name"><br>
        パスワード: <input type="text" name="password"><br>
        <input type="submit" value="送信"><br>
    </form>
    <p><a href="new_register.php">新規登録</a></p>
</body>
</html>