<?php
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$lessonsByRoadmap = [];
foreach ($lessons as $lesson) {
    $lessonsByRoadmap[$lesson['roadmap_id']][] = $lesson;
}
?>
<main class="container-fluid py-4 mt-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Quản lý học trực tuyến</h1>
            <p class="text-muted mb-0">Quản lý lộ trình và các bài học hiển thị trên website.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm <?= ($_GET['tab'] ?? 'lessons') === 'lessons' ? 'btn-secondary' : 'btn-outline-secondary' ?>" href="/admin/learning">Bài học</a>
            <a class="btn btn-sm <?= ($_GET['tab'] ?? 'lessons') === 'students' ? 'btn-secondary' : 'btn-outline-secondary' ?>" href="/admin/learning?tab=students">Học viên</a>
            <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/roadmaps/create">Thêm lộ trình</a>
            <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/lessons/create">Thêm bài học</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $escape($message['type']) ?>" role="alert"><?= $escape($message['text']) ?></div>
    <?php endif; ?>

    <?php if (!$roadmaps): ?>
        <div class="alert alert-light border">Chưa có lộ trình. Hãy thêm lộ trình trước khi thêm bài học.</div>
    <?php endif; ?>

    <?php foreach ($roadmaps as $roadmap): ?>
        <?php $items = $lessonsByRoadmap[$roadmap['id']] ?? []; ?>
        <section class="mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div>
                    <h2 class="h5 mb-1 text-break"><?= $escape($roadmap['title']) ?></h2>
                    <div class="small text-muted">Thứ tự: <?= $escape($roadmap['sort_order']) ?> · <?= count($items) ?> bài học</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/lessons/create?roadmap=<?= $escape($roadmap['id']) ?>">Thêm bài học</a>
                    <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/roadmaps/<?= $escape($roadmap['id']) ?>/edit">Sửa lộ trình</a>
                    <form method="post" action="/admin/learning/roadmaps/<?= $escape($roadmap['id']) ?>/delete" onsubmit="return confirm('Xóa lộ trình này?');">
                        <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit" <?= $items ? 'disabled' : '' ?>>Xóa lộ trình</button>
                    </form>
                </div>
            </div>
            <?php if (!$items): ?>
                <p class="text-muted mb-0">Chưa có bài học trong lộ trình này.</p>
            <?php else: ?>
                <p class="small text-muted mb-1 d-md-none">Vuốt ngang để xem bảng</p>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Bài học</th>
                                <th>Video</th>
                                <th>Thứ tự</th>
                                <th>Học viên hoàn thành</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $lesson): ?>
                            <tr>
                                <td class="text-break"><?= $escape($lesson['title']) ?></td>
                                <td><?= $escape(ucfirst($lesson['video_provider'])) ?> · <?= $escape($lesson['video_id']) ?></td>
                                <td><?= $escape($lesson['sort_order']) ?></td>
                                <td><?= $escape($lesson['completed_count']) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/lessons/<?= rawurlencode($lesson['id']) ?>/edit">Sửa</a>
                                        <form method="post" action="/admin/learning/lessons/<?= rawurlencode($lesson['id']) ?>/delete" onsubmit="return confirm('Xóa bài học này?');">
                                            <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit" <?= (int) $lesson['completed_count'] > 0 ? 'disabled' : '' ?>>Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
    <p class="small text-muted">Chỉ xóa được lộ trình trống và bài học chưa có học viên hoàn thành.</p>
</main>
