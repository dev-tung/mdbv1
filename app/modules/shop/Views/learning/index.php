<?php
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$lessonsByRoadmap = [];
foreach ($lessons as $lesson) {
    $lessonsByRoadmap[$lesson['roadmap_id']][] = $lesson;
}
?>
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Quản lý học trực tuyến</h1>
        <p class="admin-page-subtitle">Quản lý lộ trình và các bài học hiển thị trên website.</p>
    </div>
    <div class="admin-page-actions">
        <a class="btn btn-outline-secondary" href="/admin/learning/roadmaps/create">Thêm lộ trình</a>
        <a class="btn btn-primary" href="/admin/learning/lessons/create">Thêm bài học</a>
    </div>
</div>

<nav class="admin-tabs" aria-label="Học trực tuyến">
    <a class="<?= ($_GET['tab'] ?? 'lessons') === 'lessons' ? 'active' : '' ?>" href="/admin/learning">Bài học</a>
    <a class="<?= ($_GET['tab'] ?? 'lessons') === 'students' ? 'active' : '' ?>" href="/admin/learning?tab=students">Học viên</a>
</nav>

<?php if ($message): ?>
    <div class="alert alert-<?= $escape($message['type']) ?>" role="alert"><?= $escape($message['text']) ?></div>
<?php endif; ?>

<?php if (!$roadmaps): ?>
    <div class="admin-card">
        <div class="admin-empty">Chưa có lộ trình. Hãy thêm lộ trình trước khi thêm bài học.</div>
    </div>
<?php endif; ?>

<?php foreach ($roadmaps as $roadmap): ?>
    <?php $items = $lessonsByRoadmap[$roadmap['id']] ?? []; ?>
    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title text-break"><?= $escape($roadmap['title']) ?></h2>
                <div class="small text-muted">Thứ tự: <?= $escape($roadmap['sort_order']) ?> · <?= count($items) ?> bài học</div>
            </div>
            <div class="admin-table-actions">
                <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/lessons/create?roadmap=<?= $escape($roadmap['id']) ?>">Thêm bài học</a>
                <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/roadmaps/<?= $escape($roadmap['id']) ?>/edit">Sửa lộ trình</a>
                <form method="post" action="/admin/learning/roadmaps/<?= $escape($roadmap['id']) ?>/delete" onsubmit="return confirm('Xóa lộ trình này?');">
                    <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit" <?= $items ? 'disabled' : '' ?>>Xóa lộ trình</button>
                </form>
            </div>
        </div>
        <?php if (!$items): ?>
            <div class="admin-empty">Chưa có bài học trong lộ trình này.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-stack">
                    <thead>
                        <tr>
                            <th>Bài học</th>
                            <th>Video</th>
                            <th>Thứ tự</th>
                            <th>Học viên hoàn thành</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $lesson): ?>
                        <tr>
                            <td class="text-break cell-title"><?= $escape($lesson['title']) ?></td>
                            <td><?= $escape(ucfirst($lesson['video_provider'])) ?> · <?= $escape($lesson['video_id']) ?></td>
                            <td><?= $escape($lesson['sort_order']) ?></td>
                            <td><?= $escape($lesson['completed_count']) ?></td>
                            <td class="cell-actions">
                                <div class="admin-table-actions">
                                    <a class="btn btn-sm btn-outline-secondary" href="/admin/learning/lessons/<?= rawurlencode($lesson['id']) ?>/edit">Sửa</a>
                                    <form class="d-flex" method="post" action="/admin/learning/lessons/<?= rawurlencode($lesson['id']) ?>/delete" onsubmit="return confirm('Xóa bài học này?');">
                                        <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
                                        <button class="btn btn-sm btn-outline-danger flex-fill" type="submit" <?= (int) $lesson['completed_count'] > 0 ? 'disabled' : '' ?>>Xóa</button>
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
