<?php $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><?= $id === null ? 'Thêm lộ trình' : 'Sửa lộ trình' ?></h1>
        <p class="admin-page-subtitle">Lộ trình nhóm các bài học theo thứ tự.</p>
    </div>
    <div class="admin-page-actions">
        <a href="/admin/learning" class="btn btn-outline-secondary">Quay lại</a>
    </div>
</div>

<div class="col-xl-8 px-0">
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= $escape($error) ?></div><?php endif; ?>
    <form method="post" action="/admin/learning/roadmaps<?= $id === null ? '' : '/' . rawurlencode($id) ?>">
        <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
        <div class="admin-card mb-0">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Thông tin lộ trình</h2>
            </div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label" for="roadmap-title">Tên lộ trình</label>
                        <input class="form-control" id="roadmap-title" name="title" maxlength="255" required value="<?= $escape($values['title']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="roadmap-order">Thứ tự</label>
                        <input class="form-control" id="roadmap-order" name="sort_order" type="number" min="-2147483648" max="2147483647" required value="<?= $escape($values['sort_order']) ?>">
                        <div class="form-text">Số nhỏ hơn hiển thị trước.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="admin-form-actions">
            <a class="btn btn-outline-secondary" href="/admin/learning">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu lộ trình</button>
        </div>
    </form>
</div>
