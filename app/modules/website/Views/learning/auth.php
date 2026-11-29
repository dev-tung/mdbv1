<?php
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$register = $type === 'register';
?>
<main class="container py-4 py-md-5">
  <div class="mx-auto" style="max-width: 440px;">
    <a class="small text-decoration-none" href="/hoc-truc-tuyen">← Quay lại học trực tuyến</a>
    <div class="card border-0 shadow-sm rounded-4 mt-3">
      <div class="card-body p-4 p-md-5">
        <h1 class="h3 fw-bold mb-2"><?= $register ? 'Tạo tài khoản học' : 'Đăng nhập học trực tuyến' ?></h1>
        <p class="text-muted">Lưu tiến độ học và tiếp tục trên các thiết bị khác.</p>
        <?php if ($error !== ''): ?>
          <div class="alert alert-danger" role="alert"><?= $escape($error) ?></div>
        <?php endif; ?>
        <form method="post" action="/hoc-truc-tuyen/<?= $register ? 'dang-ky' : 'dang-nhap' ?>">
          <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
          <?php if ($register): ?>
            <div class="mb-3">
              <label class="form-label" for="learning-name">Họ tên</label>
              <input class="form-control" id="learning-name" name="name" autocomplete="name" maxlength="255" required value="<?= $escape($name) ?>">
            </div>
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="learning-phone">Số điện thoại</label>
            <input class="form-control" id="learning-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required value="<?= $escape($phone) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label" for="learning-password">Mật khẩu</label>
            <input class="form-control" id="learning-password" name="password" type="password" autocomplete="<?= $register ? 'new-password' : 'current-password' ?>" <?= $register ? 'minlength="8" maxlength="72"' : '' ?> required>
            <?php if ($register): ?><div class="form-text">Tối thiểu 8 ký tự, tối đa 72 byte. Hiện chưa hỗ trợ khôi phục mật khẩu.</div><?php endif; ?>
          </div>
          <?php if ($register): ?>
            <div class="mb-3">
              <label class="form-label" for="learning-confirm">Nhập lại mật khẩu</label>
              <input class="form-control" id="learning-confirm" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
          <?php endif; ?>
          <button class="btn btn-success w-100 py-2" type="submit"><?= $register ? 'Đăng ký' : 'Đăng nhập' ?></button>
        </form>
        <p class="text-center small mt-3 mb-0">
          <?php if ($register): ?>Đã có tài khoản? <a href="/hoc-truc-tuyen/dang-nhap">Đăng nhập</a>
          <?php else: ?>Chưa có tài khoản? <a href="/hoc-truc-tuyen/dang-ky">Đăng ký</a><?php endif; ?>
        </p>
      </div>
    </div>
  </div>
</main>
