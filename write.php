<?php
// 1. POSTデータを受け取る
$q1_name         = $_POST['q1_name'] ?? '';
$q2_satisfaction = $_POST['q2_satisfaction'] ?? '';
$q3_favorite     = $_POST['q3_favorite'] ?? '';
$q4_comment      = $_POST['q4_comment'] ?? '';

// 氏名未入力なら「匿名」にする
if ($q1_name === '') {
    $q1_name = '匿名';
}

// Q4の改行（\r\n や \n）を半角スペースに置き換えて、1行データとして崩れないようにする
$q4_comment_clean = str_replace(["\r\n", "\r", "\n"], ' ', $q4_comment);

// 2. 保存する1行分の配列を作る（先頭に回答日時を追加）
$created_at = date('Y-m-d H:i:s');
$row = [
    $created_at,
    $q1_name,
    $q2_satisfaction,
    $q3_favorite,
    $q4_comment_clean,
];

// 保存先フォルダ（なければ作成）とファイルパスを指定
$dir = __DIR__ . '/data';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}
$file_path = $dir . '/answers.csv';

// 3. CSV形式の1行文字列にして、末尾に追記保存する
$line = '';
$fp = fopen($file_path, 'a');
if ($fp !== false) {
    // 同時書き込みによる崩れを防ぐためロックをかけて追記
    if (flock($fp, LOCK_EX)) {
        fputcsv($fp, $row);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

// 4. 保存が終わったら結果表示画面（read.php）へ移動する
header('Location: read.php');
exit;