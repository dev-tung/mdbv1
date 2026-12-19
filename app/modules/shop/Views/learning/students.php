<?php $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Quản lý học trực tuyến</h1>
        <p class="admin-page-subtitle">Quản lý học viên và tiến độ học tập.</p>
    </div>
</div>

<nav class="admin-tabs" aria-label="Học trực tuyến">
    <a class="<?= ($_GET['tab'] ?? 'lessons') === 'lessons' ? 'active' : '' ?>" href="/admin/learning">Bài học</a>
    <a class="<?= ($_GET['tab'] ?? 'lessons') === 'students' ? 'active' : '' ?>" href="/admin/learning?tab=students">Học viên</a>
</nav>

<?php if ($message): ?>
    <div class="alert alert-<?= $escape($message['type']) ?>" role="alert"><?= $escape($message['text']) ?></div>
<?php endif; ?>

<div class="admin-card">
<?php if (!$students): ?>
    <div class="admin-empty">Chưa có học viên.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle table-stack">
            <thead>
                <tr>
                    <th>Học viên</th>
                    <th>Số điện thoại</th>
                    <th>Ngày đăng ký</th>
                    <th>Tiến độ</th>
                    <th class="text-end">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td class="text-break cell-title"><?= $escape($student['name']) ?></td>
                    <td><?= $escape($student['phone']) ?></td>
                    <td class="text-muted"><?= $escape(substr($student['created_at'], 0, 10)) ?></td>
                    <td>
                        <span class="admin-badge <?= (int) $student['completed_lessons'] > 0 && (int) $student['completed_lessons'] === (int) $student['total_lessons'] ? 'admin-badge--success' : 'admin-badge--muted' ?>"><?= $escape($student['completed_lessons']) ?>/<?= $escape($student['total_lessons']) ?></span>
                    </td>
                    <td class="cell-actions text-end">
                        <?php if (isset($studentProgress[$student['id']]) && !empty($studentProgress[$student['id']])): ?>
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#progress-<?= $escape($student['id']) ?>" aria-expanded="false" aria-controls="progress-<?= $escape($student['id']) ?>">
                                Xem
                            </button>
                        <?php else: ?>
                            <span class="text-muted small">Chưa hoàn thành</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (isset($studentProgress[$student['id']]) && !empty($studentProgress[$student['id']])): ?>
                    <tr class="collapse" id="progress-<?= $escape($student['id']) ?>">
                        <td colspan="5" class="text-start">
                            <div class="p-3 rounded w-100" style="background: var(--admin-surface-muted)">
                                <h3 class="h6 mb-2">Bài học hoàn thành</h3>
                                <ul class="mb-0">
                                <?php foreach ($studentProgress[$student['id']] as $progress): ?>
                                    <li>
                                        <strong><?= $escape($progress['roadmap_title'] ?? 'N/A') ?></strong>:
                                        <?= $escape($progress['title'] ?? 'N/A') ?>
                                        <span class="text-muted small">(<?= $escape(substr($progress['completed_at'], 0, 10)) ?>)</span>
                                    </li>
                                <?php endforeach; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
</div>
