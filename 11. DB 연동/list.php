<?php
$mysqli = mysqli_connect('localhost', 'root', '1234', 'opentutorials');
if (!$mysqli) {
    die('DB 연결 실패: ' . mysqli_connect_error());
}

$topics = mysqli_query($mysqli, 'SELECT * FROM topic ORDER BY id DESC');
$topicRows = [];
while ($row = mysqli_fetch_assoc($topics)) {
    $topicRows[] = $row;
}

$selected = null;
if (!empty($_GET['id'])) {
    $id = mysqli_real_escape_string($mysqli, $_GET['id']);
    $result = mysqli_query($mysqli, "SELECT * FROM topic WHERE id = {$id}");
    $selected = mysqli_fetch_assoc($result);
}
?>
<!doctype html>
<html lang="ko">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>토픽 목록</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="app">
      <header class="topbar">
        <div class="brand">
          <span class="eyebrow">OpenTutorials</span>
          <h1><a href="list.php">토픽 노트</a></h1>
        </div>
        <a class="btn btn-primary" href="input.html">새 글 작성</a>
      </header>

      <div class="layout">
        <aside class="card list-card">
          <h2>목록</h2>
          <?php if ($topicRows): ?>
            <ul class="topic-list">
              <?php foreach ($topicRows as $row): ?>
                <li>
                  <a
                    class="<?= ($selected && (int) $selected['id'] === (int) $row['id']) ? 'is-active' : '' ?>"
                    href="list.php?id=<?= (int) $row['id'] ?>"
                  >
                    <?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="empty">아직 글이 없습니다. 새 글을 작성해 보세요.</p>
          <?php endif; ?>
        </aside>

        <section class="card detail-card">
          <?php if ($selected): ?>
            <h2 class="article-title"><?= htmlspecialchars($selected['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="meta">작성일 <?= htmlspecialchars($selected['created'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p class="body-text"><?= nl2br(htmlspecialchars($selected['description'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>

            <div class="edit-box">
              <h3>수정</h3>
              <form action="process.php?mode=modify" method="post">
                <input type="hidden" name="id" value="<?= (int) $selected['id'] ?>" />
                <div class="field">
                  <label for="title">제목</label>
                  <input
                    id="title"
                    type="text"
                    name="title"
                    value="<?= htmlspecialchars($selected['title'], ENT_QUOTES, 'UTF-8') ?>"
                  />
                </div>
                <div class="field">
                  <label for="description">본문</label>
                  <textarea id="description" name="description"><?= htmlspecialchars($selected['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="actions">
                  <button class="btn btn-primary" type="submit">수정하기</button>
                </div>
              </form>

              <form action="process.php?mode=delete" method="post" onsubmit="return confirm('삭제할까요?');">
                <input type="hidden" name="id" value="<?= (int) $selected['id'] ?>" />
                <div class="actions" style="margin-top: 10px">
                  <button class="btn btn-danger" type="submit">삭제</button>
                </div>
              </form>
            </div>
          <?php elseif (!empty($_GET['id'])): ?>
            <p class="empty">해당 글을 찾을 수 없습니다.</p>
          <?php else: ?>
            <p class="empty">왼쪽 목록에서 글을 선택하거나, 새 글을 작성하세요.</p>
          <?php endif; ?>
        </section>
      </div>
    </div>
  </body>
</html>
