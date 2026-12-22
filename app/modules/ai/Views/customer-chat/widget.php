<section id="customer-chat" class="customer-chat" role="dialog" aria-labelledby="customer-chat-title" hidden>
    <header class="customer-chat__header">
        <div>
            <h2 id="customer-chat-title" class="customer-chat__title">Tư vấn cầu lông</h2>
            <p class="customer-chat__note">Trợ lý AI</p>
        </div>
        <button type="button" id="customer-chat-close" class="btn-close btn-close-white" aria-label="Đóng ô chat"></button>
    </header>

    <div id="customer-chat-messages" class="customer-chat__messages" role="log" tabindex="0" aria-label="Nội dung tư vấn"></div>

    <p id="customer-chat-error" class="customer-chat__error" role="alert" hidden></p>

    <form id="customer-chat-form" class="customer-chat__form">
        <textarea
            id="customer-chat-input"
            class="form-control"
            rows="1"
            maxlength="<?= \App\AI\Config\AIConfig::CUSTOMER_MAX_MESSAGE_LENGTH ?>"
            placeholder="Nhập câu hỏi..."
            aria-label="Câu hỏi của bạn"
        ></textarea>
        <button type="submit" id="customer-chat-submit" class="btn btn-success">Gửi</button>
    </form>
</section>

<script type="module" src="<?= asset('js/modules/ai/customer-chat/event.js') ?>"></script>
