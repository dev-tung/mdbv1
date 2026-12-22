<div class="admin-page-header">

  <div>
    <h1 class="admin-page-title">Trợ lý AI</h1>
    <p class="admin-page-subtitle">AI có thể trả lời sai, hãy kiểm tra lại thông tin quan trọng</p>
  </div>

  <div class="admin-page-actions">
    <button type="button" id="new-conversation" class="btn btn-primary">
      Trò chuyện mới
    </button>
  </div>

</div>


<div class="ai-chat">

  <!-- CONVERSATIONS -->

  <aside class="admin-card ai-chat-sidebar" aria-label="Lịch sử trò chuyện">
    <ul id="conversation-list" class="ai-chat-conversations"></ul>
    <p id="conversation-empty" class="admin-empty mb-0" hidden>Chưa có cuộc trò chuyện</p>
  </aside>


  <!-- MESSAGES -->

  <section class="admin-card ai-chat-main">

    <div id="message-list" class="ai-chat-messages" aria-live="polite"></div>

    <form id="chat-form" class="ai-chat-form">
      <textarea
        id="chat-input"
        class="form-control"
        rows="2"
        maxlength="<?= $maxLength ?>"
        placeholder="Nhập tin nhắn, Enter để gửi, Shift + Enter để xuống dòng"
        aria-label="Tin nhắn"
        required></textarea>
      <button type="submit" id="chat-submit" class="btn btn-primary">Gửi</button>
    </form>

  </section>

</div>


<!-- CONVERSATION TEMPLATE -->

<template id="conversation-template">

  <li class="ai-chat-conversation">
    <button type="button" class="ai-chat-conversation-title open-item"></button>
    <button type="button" class="btn-close delete-item" aria-label="Xóa cuộc trò chuyện"></button>
  </li>

</template>
