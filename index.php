<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>クリスマスイベントの満足度アンケート</title>

  <style>
    body {
      font-family: sans-serif;
      background-color: #ffffff; /
      color: #fff;
      margin: 0;
      padding: 24px;
    }

    .survey-wrap {
      width: 100%;
      max-width: 768px;
      margin: 0 auto;
      padding: 24px;
      background-color: #1e5631;
      border-radius: 12px;
      box-sizing: border-box;
}

    h1 {
      font-size: 1.4rem;
      margin-top: 0;
      margin-bottom: 20px;
      color: #fff;
    }

    .question-box {
      margin-bottom: 20px;
    }

    .question-title {
      display: block;
      font-weight: bold;
      margin-bottom: 8px;
      color: #fff;
    }

    .option-item {
      display: block;
      margin: 8px 0;
      cursor: pointer;
      color: #fff;
    }

    input[type="text"],
    select,
    textarea {
      width: 100%;
      box-sizing: border-box;
      padding: 10px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 1rem;
      background: #fff;
      color: #222;
    }

    .submit-btn {
      background-color: #fff;
      color: #1e5631;
      border: none;
      padding: 12px 24px;
      font-size: 1rem;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }

    .submit-btn:hover {
      background-color: #e5e7eb;
    }

    @media (max-width: 768px) {
      body {
        padding: 16px;
      }
    }
  </style>
</head>
<body>
  <div class="survey-wrap">
    <h1>🧑‍🎄クリスマスイベントの満足度アンケート🧑‍🎄</h1>

    <form action="write.php" method="post">
      <div class="question-box">
        <label class="question-title" for="q1_name">Q1 回答者氏名（ニックネーム可）</label>
        <input type="text" id="q1_name" name="q1_name">
      </div>

      <div class="question-box">
        <span class="question-title">Q2 今回のイベントの満足度を教えてください（5段階）</span>
        <label class="option-item"><input type="radio" name="q2_satisfaction" value="大変満足" required> 大変満足</label>
        <label class="option-item"><input type="radio" name="q2_satisfaction" value="満足"> 満足</label>
        <label class="option-item"><input type="radio" name="q2_satisfaction" value="普通"> 普通</label>
        <label class="option-item"><input type="radio" name="q2_satisfaction" value="やや不満"> やや不満</label>
        <label class="option-item"><input type="radio" name="q2_satisfaction" value="不満"> 不満</label>
      </div>

      <div class="question-box">
        <label class="question-title" for="q3_favorite">Q3 イベントでよかったものを一つ選んでください</label>
        <select id="q3_favorite" name="q3_favorite" required>
          <option value="">選択してください</option>
          <option value="讃美歌斉唱">１．讃美歌斉唱</option>
          <option value="プレゼント交換">２．プレゼント交換</option>
          <option value="BINGOゲーム">３．BINGOゲーム</option>
          <option value="食事">４．食事</option>
        </select>
      </div>

      <div class="question-box">
        <label class="question-title" for="q4_comment">Q4 一言感想をお寄せください（自由記述）</label>
        <textarea id="q4_comment" name="q4_comment" rows="4" cols="40"></textarea>
      </div>

      <button type="submit" class="submit-btn">送信する</button>
    </form>
  </div>
</body>
</html>