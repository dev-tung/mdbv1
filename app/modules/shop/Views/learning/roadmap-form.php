<?php $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
<main class="container-fluid py-4 mt-5">
    <div class="col-lg-6">
        <a href="/admin/learning" class="text-secondary text-decoration-none">← Quay lại quản lý học trực tuyến</a>
        <h1 class="h3 my-3"><?= $id === null ? 'Thêm lộ trình' : 'Sửa lộ trình' ?></h1>
        <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= $escape($error) ?></div><?php endif; ?>
        <form method="post" action="/admin/learning/roadmaps<?= $id === null ? '' : '/' . rawurlencode($id) ?>">
            <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="roadmap-title">Tên lộ trình</label>
                    <input class="form-control" id="roadmap-title" name="title" maxlength="255" required value="<?= $escape($values['title']) ?>">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="roadmap-order">Thứ tự</label>
                    <input class="form-control" id="roadmap-order" name="sort_order" type="number" min="-2147483648" max="2147483647" required value="<?= $escape($values['sort_order']) ?>">
                    <div class="form-text">Số nhỏ hơn hiển thị trước.</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-outline-secondary">Lưu lộ trình</button>
                <a class="btn btn-outline-secondary" href="/admin/learning">Hủy</a>
            </div>
        </form>
    </div>
</main>
