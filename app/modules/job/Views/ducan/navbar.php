<div class="admin-page-header">

    <div>
        <h1 class="admin-page-title">Đức An Sports</h1>
        <p class="admin-page-subtitle">Dữ liệu sản phẩm crawl từ Đức An và đối chiếu với sản phẩm trong cửa hàng.</p>
    </div>

    <div class="admin-page-actions">

        <a
            href="<?= route('/job/ducan/update') ?>"
            class="btn btn-outline-secondary"
            onclick="return confirm('Bạn có muốn cập nhật giá từ Đức An?')"
        >
            Cập nhật giá
        </a>

        <a
            href="<?= route('/job/ducan/crawl') ?>"
            class="btn btn-outline-danger"
            onclick="return confirm('Bạn có muốn crawl dữ liệu mới từ Đức An?')"
        >
            Crawl dữ liệu
        </a>

    </div>

</div>


<nav class="admin-tabs" aria-label="Đức An Sports">

    <a
        href="<?= route('/job/ducan/list') ?>"
        class="<?= active_menu('/job/ducan/list') ?>"
    >
        Tất cả
    </a>

    <a
        href="<?= route('/job/ducan/matched') ?>"
        class="<?= active_menu('/job/ducan/matched') ?>"
    >
        Đã khớp
    </a>

    <a
        href="<?= route('/job/ducan/unmatched') ?>"
        class="<?= active_menu('/job/ducan/unmatched') ?>"
    >
        Chưa khớp
    </a>

</nav>
