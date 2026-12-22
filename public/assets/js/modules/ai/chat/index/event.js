import Dom from '../../../../helpers/dom.js';

import Notify from '../../../../helpers/notify.js';

import State from './state.js';

import Renderer from './renderer.js';

import Service from './service.js';

const Event = {
	init() {
		Renderer.renderMessages();

		this.bindEvents();

		this.loadConversations();
	},

	/* =================================================
	   CONVERSATION
	================================================= */

	async loadConversations() {
		try {
			State.conversations = await Service.getConversations();

			Renderer.renderConversations();
		} catch (error) {
			Notify.error(error.message);
		}
	},

	async openConversation(id) {
		State.conversationId = id;

		State.messages = [];

		Renderer.render();

		try {
			const messages = await Service.getMessages(id);

			// Người dùng đã chuyển sang cuộc trò chuyện khác hoặc đã gửi tin mới trong lúc tải
			if (State.conversationId !== id || State.sending) {
				return;
			}

			State.messages = messages;

			Renderer.renderMessages();
		} catch (error) {
			Notify.error(error.message);
		}
	},

	newConversation() {
		State.conversationId = null;

		State.messages = [];

		Renderer.render();

		Dom.find('#chat-input').focus();
	},

	async deleteConversation(id) {
		if (!confirm('Bạn có chắc chắn muốn xóa cuộc trò chuyện này?')) {
			return;
		}

		try {
			await Service.deleteConversation(id);

			if (State.conversationId === id) {
				this.newConversation();
			}

			await this.loadConversations();
		} catch (error) {
			Notify.error(error.message);
		}
	},

	/* =================================================
	   SEND
	================================================= */

	async send() {
		const input = Dom.find('#chat-input');

		const message = input.value.trim();

		if (!message || State.sending) {
			return;
		}

		const messages = State.messages;

		State.messages = [...messages, { role: 'user', content: message }];

		State.sending = true;

		input.value = '';

		Renderer.render();

		try {
			const data = await Service.send(message, State.conversationId);

			State.conversationId = data.conversation_id;

			State.messages.push({ role: 'assistant', content: data.reply });
		} catch (error) {
			// Server không lưu tin nhắn lỗi: trả lại nội dung để người dùng gửi lại
			State.messages = messages;

			input.value = input.value ? `${message}\n${input.value}` : message;

			Notify.error(error.message);
		} finally {
			State.sending = false;

			Renderer.render();

			input.focus();
		}

		await this.loadConversations();
	},

	/* =================================================
	   EVENTS
	================================================= */

	bindEvents() {
		Dom.find('#new-conversation').addEventListener('click', () => this.newConversation());

		Dom.find('#conversation-list').addEventListener('click', (e) => {
			const item = e.target.closest('.ai-chat-conversation');

			if (!item) {
				return;
			}

			const id = Number(item.dataset.id);

			if (e.target.closest('.delete-item')) {
				this.deleteConversation(id);
			} else if (e.target.closest('.open-item')) {
				this.openConversation(id);
			}
		});

		Dom.find('#chat-form').addEventListener('submit', (e) => {
			e.preventDefault();

			this.send();
		});

		Dom.find('#chat-input').addEventListener('keydown', (e) => {
			// isComposing: Enter đang dùng để chốt chữ của bộ gõ tiếng Việt
			if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
				e.preventDefault();

				this.send();
			}
		});
	},
};

export default Event;

document.addEventListener('DOMContentLoaded', () => {
	Event.init();
});
