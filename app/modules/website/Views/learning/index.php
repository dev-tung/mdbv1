<?php
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<main class="container py-4 py-md-5">
  <?php if (!$selected): ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <div class="text-success fw-semibold small mb-1">MẠNH DŨNG SPORTS</div>
        <h1 class="h2 fw-bold mb-1">Học trực tuyến</h1>
        <p class="text-muted mb-0">Học từng bước và theo dõi hành trình của bạn.</p>
      </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-4 p-md-5 text-center">
        <h2 class="h5 fw-bold">Lộ trình đang được chuẩn bị</h2>
        <p class="text-muted mb-0">Các bài học sẽ sớm được cập nhật. Hãy quay lại sau nhé!</p>
      </div>
    </div>
  <?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <h1 class="h2 fw-bold mb-0"><?= $escape($selected['title']) ?></h1>
      <div>
        <?php if ($account): ?>
          <form method="post" action="/hoc-truc-tuyen/tien-do" class="m-0">
            <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
            <input type="hidden" name="lesson_id" value="<?= $escape($selected['id']) ?>">
            <input type="hidden" name="complete" value="<?= isset($completed[$selected['id']]) ? '0' : '1' ?>">
            <button class="btn <?= isset($completed[$selected['id']]) ? 'btn-outline-secondary' : 'btn-success' ?>" type="submit"><?= isset($completed[$selected['id']]) ? 'Bỏ đánh dấu hoàn thành' : 'Đánh dấu hoàn thành' ?></button>
          </form>
        <?php else: ?>
          <a class="btn btn-success" href="/hoc-truc-tuyen/dang-nhap">Ghi danh để lưu tiến độ</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="row g-4">
      <section class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="ratio <?= $selected['video_provider'] === 'tiktok' ? '' : 'ratio-16x9' ?>" <?= $selected['video_provider'] === 'tiktok' ? 'style="max-width: 420px; --bs-aspect-ratio: 177.78%; margin-inline: auto;"' : '' ?>>
            <?php if ($selected['video_provider'] === 'tiktok'): ?>
              <iframe src="https://www.tiktok.com/player/v1/<?= $escape($selected['video_id']) ?>" title="<?= $escape($selected['title']) ?>" allow="encrypted-media; fullscreen" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            <?php else: ?>
              <iframe src="https://www.youtube-nocookie.com/embed/<?= $escape($selected['video_id']) ?>" title="<?= $escape($selected['title']) ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            <?php endif; ?>
          </div>
          <div class="card-body p-4">
            <?php if (!empty($selected['description'])): ?><p class="text-muted"><?= nl2br($escape($selected['description'])) ?></p><?php endif; ?>
          </div>
        </div>
      </section>
      <section class="col-12 col-lg-4" aria-label="Lộ trình học">
        <?php foreach ($roadmaps as $roadmap): ?>
          <?php $count = count($roadmap['lessons']); $done = count(array_filter($roadmap['lessons'], static fn ($lesson) => isset($completed[$lesson['id']]))); ?>
          <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3 p-md-4">
              <h2 class="h5 fw-bold"><?= $escape($roadmap['title']) ?></h2>
              <div class="small text-muted mb-2"><?= $done ?> / <?= $count ?> bài hoàn thành</div>
              <div class="progress mb-3" role="progressbar" aria-label="Tiến độ <?= $escape($roadmap['title']) ?>" aria-valuenow="<?= $done ?>" aria-valuemin="0" aria-valuemax="<?= $count ?>">
                <div class="progress-bar bg-success" style="width: <?= $count ? (int) round($done * 100 / $count) : 0 ?>%"></div>
              </div>
              <div class="d-grid gap-2">
                <?php foreach ($roadmap['lessons'] as $index => $lesson): ?>
                  <a class="text-decoration-none rounded-3 p-2 d-flex gap-2 align-items-start <?= $selected['id'] === $lesson['id'] ? 'bg-success-subtle' : 'bg-body-tertiary' ?>" href="/hoc-truc-tuyen?bai=<?= rawurlencode($lesson['id']) ?>">
                    <span class="text-success fw-bold"><?= isset($completed[$lesson['id']]) ? '✓' : $index + 1 ?></span>
                    <span class="text-body"><?= $escape($lesson['title']) ?></span>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </section>
    </div>
  <?php endif; ?>
</main>
