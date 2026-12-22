import Dom from '../../../helpers/dom.js';

import State from './state.js';

import Renderer from './renderer.js';

import Service from './service.js';

const Event = {
	init() {
		this.bindEvents();
	},

	/* =================================================
	   PANEL
	================================================= */

	async open() {
		Renderer.toggle(true);

		Renderer.render();

		Dom.find('#customer-chat-input').focus();

		if (State.loaded) {
			return;
		}

		try {
			State.messages = await Service.getMessages();
		} catch (error) {
			// Không tải được lịch sử thì khách vẫn chat tiếp được
			Renderer.error(error.message);
		}

		State.loaded = true;

		Renderer.render();
	},

	close() {
		Renderer.toggle(false);

		Dom.find('#customer-chat-open').focus();
	},

	/* =================================================
	   SEND
	================================================= */

	async send() {
		const input = Dom.find('#customer-chat-input');

		const message = input.value.trim();

		if (!message || State.sending || !State.loaded) {
			return;
		}

		const messages = State.messages;

		State.messages = [...messages, { role: 'user', content: message }];

		State.sending = true;

		input.value = '';

		Renderer.error();

		Renderer.render();

		try {
			const reply = await Service.send(message);

			State.messages.push({ role: 'assistant', content: reply });
		} catch (error) {
			// Server không lưu tin nhắn lỗi: trả lại nội dung để khách gửi lại
			State.messages = messages;

			input.value = input.value ? `${message}\n${input.value}` : message;

			Renderer.error(error.message);
		} finally {
			State.sending = false;

			Renderer.render();
		}
	},

	/* =================================================
	   EVENTS
	================================================= */

	bindEvents() {
		Dom.find('#customer-chat-open').addEventListener('click', () => this.open());

		Dom.find('#customer-chat-close').addEventListener('click', () => this.close());

		Dom.find('#customer-chat').addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && !e.isComposing) {
				this.close();
			}
		});

		Dom.find('#customer-chat-form').addEventListener('submit', (e) => {
			e.preventDefault();

			this.send();
		});

		Dom.find('#customer-chat-input').addEventListener('keydown', (e) => {
			// isComposing: Enter đang dùng để chốt chữ của bộ gõ tiếng Việt
			if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
				e.preventDefault();

				this.send();
			}
		});
	},
};

export default Event;

// Script dạng module chạy sau khi HTML đã sẵn sàng
Event.init();
