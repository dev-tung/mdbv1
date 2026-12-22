    <footer class="brand-footer border-top mt-5">

        <div class="container py-5">

            <div class="row g-4 g-lg-5">

                <!-- BRAND INTRO -->
                <div class="col-12 col-md-6 col-lg-5" itemscope itemtype="https://schema.org/Organization">
                    <h5 class="fw-bold mb-3 fs-5" itemprop="name">Manh Dung Sports</h5>
                    <p class="text-muted small mb-3 lh-sm">
                        Chuyên cung cấp <strong>vợt cầu lông, giày cầu lông và phụ kiện chính hãng</strong> từ các thương hiệu hàng đầu thế giới. Cam kết chất lượng tốt nhất và giá cạnh tranh.
                    </p>
                </div>

                <!-- PRODUCTS COLUMN -->
                <div class="col-6 col-md-6 col-lg-auto">
                    <h6 class="fw-bold mb-3 text-primary">Sản phẩm</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('product') ?>?category=1">Vợt cầu lông</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('product') ?>?category=2">Cước cầu lông</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('product') ?>?category=5">Quần áo cầu lông</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('product') ?>?category=6">Giày cầu lông</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('product') ?>?category=4">Quả cầu lông</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('product') ?>?category=8">Phụ kiện</a></li>
                    </ul>
                </div>

                <!-- SUPPORT COLUMN -->
                <div class="col-6 col-md-6 col-lg-auto">
                    <h6 class="fw-bold mb-3 text-primary">Hỗ trợ</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('contact') ?>">Liên hệ</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('warranty-policy') ?>">Bảo hành</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('shipping-policy') ?>">Vận chuyển</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('return-policy') ?>">Đổi trả</a></li>
                        <li class="mb-2"><a class="text-decoration-none text-muted" href="<?= route('affiliate') ?>">Trở thành CTV</a></li>
                    </ul>
                </div>

                <!-- CONTACT COLUMN -->
                <div class="col-12 col-md-6 col-lg-auto" itemscope itemtype="https://schema.org/Organization">
                    <h6 class="fw-bold mb-3 text-primary">Liên hệ</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="mt-1 flex-shrink-0">
                                <path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3 1.3.4 2.7.7 4 .7.7 0 1.4.6 1.4 1.4V21c0 .8-.6 1.4-1.4 1.4C11.6 22.4 1.6 12.4 1.6 2.4 1.6 1.6 2.2 1 3 1h3.6C7.4 1 8 1.6 8 2.4c0 1.3.2 2.7.7 4 .1.4 0 .9-.3 1.2L6.6 10.8z"/>
                            </svg>
                            <div>
                                <a href="tel:0973359165" class="text-decoration-none text-muted" itemprop="telephone">0973 359 165</a>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="mt-1 flex-shrink-0">
                                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                            <div>
                                <a href="mailto:manhdungsports@gmail.com" class="text-decoration-none text-muted" itemprop="email">manhdungsports@gmail.com</a>
                            </div>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="mt-1 flex-shrink-0">
                                <path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.7 7-13c0-3.9-3.1-7-7-7zm0 9.5c-1.4 0-2.5-1.1-2.5-2.5S10.6 6.5 12 6.5s2.5 1.1 2.5 2.5S13.4 11.5 12 11.5z"/>
                            </svg>
                            <div>
                                <span itemprop="addressLocality">Hà Nội, Việt Nam</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- SOCIAL COLUMN -->
                <div class="col-12 col-md-6 col-lg-auto">
                    <h6 class="fw-bold mb-3 text-primary">Kết nối</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="https://www.facebook.com/tungcaulong/" target="_blank" rel="noopener" class="text-decoration-none text-muted small d-flex align-items-center gap-2">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="https://www.tiktok.com/@manhdungsports" target="_blank" rel="noopener" class="text-decoration-none text-muted small d-flex align-items-center gap-2">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.68v13.67a2.4 2.4 0 1 1-4.33-2.4 2.403 2.403 0 0 1 2.49 2.26v3.73A6.049 6.049 0 0 1 9.75 20c-3.52 0-6.5-2.94-6.5-6.5S6.23 7 9.75 7c.54 0 1.07.05 1.59.15v3.73c-.5-.1-1.03-.15-1.59-.15-2.55 0-4.6 2.05-4.6 4.6s2.05 4.6 4.6 4.6c2.213 0 4.118-1.544 4.56-3.6V6.69Z"/></svg>
                            TikTok
                        </a>
                        <a href="https://zalo.me/+84973359165" target="_blank" rel="noopener" class="text-decoration-none text-muted small d-flex align-items-center gap-2">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8h-6.6c-.88 0-1.6.72-1.6 1.6v6.4c0 .88.72 1.6 1.6 1.6h3.6v-4h1.6v-3.2h-1.6v-1.2c0-.44.36-.8.8-.8h1.2v-1.6z"/></svg>
                            Zalo
                        </a>
                    </div>
                </div>

            </div>

        </div>

        <div class="border-top bg-white py-3">
            <div class="container text-center text-muted small">
                © <?= date('Y') ?> <strong>Công ty TNHH Mạnh Dũng Sports.</strong> Tất cả quyền được bảo lưu.
            </div>
        </div>

    </footer>

    <?php $hasCustomerChat = \App\AI\Config\AIConfig::apiKey() !== ''; ?>

    <nav class="website-contact-fab" aria-label="Liên hệ nhanh">
        <?php if ($hasCustomerChat): ?>
            <button type="button" id="customer-chat-open"
                class="website-contact-fab__link website-contact-fab__link--chat"
                aria-expanded="false" aria-controls="customer-chat">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm3 6v2h10V9H7Z"/>
                </svg>
                <span>Tư vấn</span>
            </button>
        <?php endif; ?>
        <a class="website-contact-fab__link website-contact-fab__link--call"
            href="tel:0973359165" aria-label="Gọi điện 0973 359 165">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3 1.3.4 2.7.7 4 .7.7 0 1.4.6 1.4 1.4V21c0 .8-.6 1.4-1.4 1.4C11.6 22.4 1.6 12.4 1.6 2.4 1.6 1.6 2.2 1 3 1h3.6C7.4 1 8 1.6 8 2.4c0 1.3.2 2.7.7 4 .1.4 0 .9-.3 1.2L6.6 10.8z"/>
            </svg>
            <span>Gọi ngay</span>
        </a>
        <a class="website-contact-fab__link website-contact-fab__link--zalo"
            href="https://zalo.me/+84973359165" target="_blank" rel="noopener noreferrer"
            aria-label="Nhắn tin qua Zalo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M20.5 11.5a8.5 8.5 0 0 1-12.8 7.3L3 20l1.2-4.4A8.5 8.5 0 1 1 20.5 11.5Z"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <text x="12" y="15" fill="currentColor" font-size="8" font-weight="700" text-anchor="middle">Z</text>
            </svg>
            <span>Zalo</span>
        </a>
    </nav>

    <?php if ($hasCustomerChat): ?>
        <?php require PATH_ROOT . '/app/modules/ai/Views/customer-chat/widget.php'; ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php if (View::js()): ?>
        <script type="module" src="<?= View::js() ?>"></script>
    <?php endif; ?>
</body>
</html>