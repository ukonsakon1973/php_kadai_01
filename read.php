<?php
// HTMLエスケープ用の短い関数
function h(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// 1. CSVファイルを読み込む
$file_path = __DIR__ . '/data/answers.csv';
$rows = [];

if (file_exists($file_path)) {
    $fp = fopen($file_path, 'r');
    if ($fp !== false) {
        while (($data = fgetcsv($fp)) !== false) {
            // 空行をスキップ
            if ($data === [null] || $data === false) {
                continue;
            }
            $rows[] = $data;
        }
        fclose($fp);
    }
}

// 2. 集計用の配列を 0 で初期化（仕様の選択肢と表記をそろえる）
$q2_counts = [
    '大変満足' => 0,
    '満足'     => 0,
    '普通'     => 0,
    'やや不満' => 0,
    '不満'     => 0,
];

$q3_counts = [
    '讃美歌斉唱'     => 0,
    'プレゼント交換' => 0,
    'BINGOゲーム'    => 0,
    '食事'           => 0,
];

// 3. 回答データを1件ずつ見て集計する
foreach ($rows as $row) {
    $q2 = $row[2] ?? '';
    $q3 = $row[3] ?? '';

    if (array_key_exists($q2, $q2_counts)) {
        $q2_counts[$q2]++;
    }

    if (array_key_exists($q3, $q3_counts)) {
        $q3_counts[$q3]++;
    }
}

$total_count = count($rows);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>アンケート結果 - クリスマスイベントの満足度アンケート</title>

  <style>
    .bar-bg {
      width: 140px;
      height: 12px;
      background: #e5e7eb;
      border-radius: 6px;
      overflow: hidden;
    }

    .bar {
      height: 100%;
      background: #1e7e34;
    }
  </style>
</head>
<body>
  <h1>クリスマスイベントの満足度アンケート（集計・回答一覧）</h1>
  <p><a href="index.php">← 入力フォームに戻る</a></p>
  <p>総回答数：<strong><?php echo $total_count; ?></strong> 件</p>

  <hr>

  <h2>Q2 満足度の集計表</h2>
  <table border="1" cellpadding="6" cellspacing="0">
    <thead>
      <tr>
        <th>満足度</th>
        <th>回答数</th>
        <th>グラフ</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($q2_counts as $label => $count): ?>
        <?php $pct = $total_count > 0 ? round(($count / $total_count) * 100) : 0; ?>
        <tr>
          <td><?php echo h($label); ?></td>
          <td><?php echo $count; ?> 件</td>
          <td>
            <div class="bar-bg">
              <div class="bar" style="width: <?php echo $pct; ?>%;"></div>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2>Q3 よかったものの集計表</h2>
  <table border="1" cellpadding="6" cellspacing="0">
    <thead>
      <tr>
        <th>項目</th>
        <th>回答数</th>
        <th>グラフ</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($q3_counts as $label => $count): ?>
        <?php $pct = $total_count > 0 ? round(($count / $total_count) * 100) : 0; ?>
        <tr>
          <td><?php echo h($label); ?></td>
          <td><?php echo $count; ?> 件</td>
          <td>
            <div class="bar-bg">
              <div class="bar" style="width: <?php echo $pct; ?>%; background: #c0392b;"></div>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <hr>

  <h2>全員の回答一覧（ローデータ）</h2>
  <?php if ($total_count === 0): ?>
    <p>まだ回答データがありません。</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <thead>
        <tr>
          <th>回答日時</th>
          <th>Q1 氏名</th>
          <th>Q2 満足度</th>
          <th>Q3 よかったもの</th>
          <th>Q4 一言感想</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?php echo h($row[0] ?? ''); ?></td>
            <td><?php echo h($row[1] ?? ''); ?></td>
            <td><?php echo h($row[2] ?? ''); ?></td>
            <td><?php echo h($row[3] ?? ''); ?></td>
            <td><?php echo h($row[4] ?? ''); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>