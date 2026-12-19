<div class="admin-page-header">

    <div>
        <h1 class="admin-page-title">Thuế GTGT</h1>
        <p class="admin-page-subtitle">Tờ khai thuế giá trị gia tăng và các phụ lục kèm theo.</p>
    </div>

    <div class="admin-page-actions">

        <a
            href="<?= route('/job/ducan/update') ?>"
            class="btn btn-outline-danger"
            onclick="return confirm('Bạn có muốn cập nhật giá từ Đức An?')"
        >
            Xuất XML
        </a>

    </div>

</div>


<nav class="admin-tabs" aria-label="Tờ khai thuế GTGT">

    <a
        href="<?= route('/admin/vat') ?>"
        class="<?= active_menu('/admin/vat') ?>"
    >
        Tờ khai chính
    </a>

    <a
        href="<?= route('/admin/vat/pl011') ?>"
        class="<?= active_menu('/admin/vat/pl011') ?>"
    >
        PL01-1/GTGT
    </a>

    <a
        href="<?= route('/admin/vat/pl012') ?>"
        class="<?= active_menu('/admin/vat/pl012') ?>"
    >
        PL01-2/GTGT
    </a>

    <a
        href="<?= route('/admin/vat/pl204') ?>"
        class="<?= active_menu('/admin/vat/pl204') ?>"
    >
        PL 204/2025/QH15
    </a>

</nav>
