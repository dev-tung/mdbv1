<?php $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
<main class="container-fluid py-4 mt-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Quản lý học trực tuyến</h1>
            <p class="text-muted mb-0">Quản lý học viên và tiến độ học tập.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm <?= ($_GET['tab'] ?? 'lessons') === 'lessons' ? 'btn-secondary' : 'btn-outline-secondary' ?>" href="/admin/learning">Bài học</a>
            <a class="btn btn-sm <?= ($_GET['tab'] ?? 'lessons') === 'students' ? 'btn-secondary' : 'btn-outline-secondary' ?>" href="/admin/learning?tab=students">Học viên</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $escape($message['type']) ?>" role="alert"><?= $escape($message['text']) ?></div>
    <?php endif; ?>

    <?php if (!$students): ?>
        <div class="alert alert-light border">Chưa có học viên.</div>
    <?php else: ?>
        <p class="small text-muted mb-1 d-md-none">Vuốt ngang để xem bảng</p>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Học viên</th>
                        <th>Số điện thoại</th>
                        <th>Ngày đăng ký</th>
                        <th>Tiến độ</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td class="text-break"><?= $escape($student['name']) ?></td>
                        <td><?= $escape($student['phone']) ?></td>
                        <td><?= $escape(substr($student['created_at'], 0, 10)) ?></td>
                        <td>
                            <span class="badge border border-secondary text-secondary"><?= $escape($student['completed_lessons']) ?>/<?= $escape($student['total_lessons']) ?></span>
                        </td>
                        <td>
                            <?php if (isset($studentProgress[$student['id']]) && !empty($studentProgress[$student['id']])): ?>
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#progress-<?= $escape($student['id']) ?>" aria-expanded="false">
                                    Xem
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">Chưa hoàn thành</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if (isset($studentProgress[$student['id']]) && !empty($studentProgress[$student['id']])): ?>
                        <tr class="collapse" id="progress-<?= $escape($student['id']) ?>">
                            <td colspan="5">
                                <div class="p-3 bg-body-tertiary rounded">
                                    <h6 class="mb-2">Bài học hoàn thành</h6>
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
</main>
