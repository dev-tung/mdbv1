<?php $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><?= $id === null ? 'Thêm bài học' : 'Sửa bài học' ?></h1>
        <p class="admin-page-subtitle">Bài học hiển thị trong lộ trình học trên website.</p>
    </div>
    <div class="admin-page-actions">
        <a href="/admin/learning" class="btn btn-outline-secondary">Quay lại</a>
    </div>
</div>

<div class="col-xl-8 px-0">
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= $escape($error) ?></div><?php endif; ?>
    <?php if (!$roadmaps): ?>
        <div class="alert alert-warning">Chưa có lộ trình. <a href="/admin/learning/roadmaps/create">Thêm lộ trình</a> trước khi thêm bài học.</div>
    <?php else: ?>
        <form method="post" action="/admin/learning/lessons<?= $id === null ? '' : '/' . rawurlencode($id) ?>">
            <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
            <div class="admin-card mb-0">
                <div class="admin-card-header">
                    <h2 class="admin-card-title">Thông tin bài học</h2>
                </div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="lesson-roadmap">Lộ trình</label>
                            <select class="form-select" id="lesson-roadmap" name="roadmap_id" required>
                                <option value="">Chọn lộ trình</option>
                                <?php foreach ($roadmaps as $roadmap): ?>
                                    <option value="<?= $escape($roadmap['id']) ?>" <?= (string) $roadmap['id'] === (string) $values['roadmap_id'] ? 'selected' : '' ?>><?= $escape($roadmap['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="lesson-order">Thứ tự</label>
                            <input class="form-control" id="lesson-order" name="sort_order" type="number" min="-2147483648" max="2147483647" required value="<?= $escape($values['sort_order']) ?>">
                            <div class="form-text">Số nhỏ hơn hiển thị trước trong lộ trình.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="lesson-title">Tên bài học</label>
                            <input class="form-control" id="lesson-title" name="title" maxlength="255" required value="<?= $escape($values['title']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="lesson-video">Link video YouTube hoặc TikTok</label>
                            <input class="form-control" id="lesson-video" name="video" inputmode="url" required value="<?= $escape($values['video']) ?>" placeholder="https://www.tiktok.com/@.../video/...">
                            <div class="form-text">YouTube: video, Shorts, youtu.be hoặc ID 11 ký tự. TikTok: link video hoặc link player.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="lesson-description">Mô tả</label>
                            <textarea class="form-control" id="lesson-description" name="description" rows="4"><?= $escape($values['description']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="admin-form-actions">
                <a class="btn btn-outline-secondary" href="/admin/learning">Hủy</a>
                <button type="submit" class="btn btn-primary">Lưu bài học</button>
            </div>
        </form>
    <?php endif; ?>
</div>
