import State from './state.js';

import Dom from '../../../../helpers/dom.js';

const createMessage = (role, content) => {
	const element = document.createElement('div');

	element.className = `ai-chat-message ai-chat-message--${role}`;

	// textContent: nội dung từ AI không được chèn dạng HTML
	element.textContent = content;

	return element;
};

const Renderer = {
	/* =================================================
	   CONVERSATIONS
	================================================= */

	renderConversations() {
		const items = State.conversations.map((conversation) => {
			const fragment = Dom.template('#conversation-template');

			const item = fragment.querySelector('.ai-chat-conversation');

			const title = item.querySelector('.open-item');

			const active = conversation.id === State.conversationId;

			item.dataset.id = conversation.id;

			item.classList.toggle('active', active);

			title.textContent = conversation.title;

			title.title = conversation.title;

			if (active) {
				title.setAttribute('aria-current', 'true');
			}

			return fragment;
		});

		Dom.find('#conversation-list').replaceChildren(...items);

		Dom.find('#conversation-empty').hidden = items.length > 0;

		this.renderSending();
	},

	/* =================================================
	   MESSAGES
	================================================= */

	renderMessages() {
		const list = Dom.find('#message-list');

		const items = State.messages.map(({ role, content }) => createMessage(role, content));

		if (State.sending) {
			items.push(createMessage('pending', 'Đang trả lời...'));
		}

		if (!items.length) {
			const empty = document.createElement('p');

			empty.className = 'admin-empty m-auto';

			empty.textContent = 'Hãy đặt câu hỏi để bắt đầu';

			items.push(empty);
		}

		list.replaceChildren(...items);

		list.scrollTop = list.scrollHeight;
	},

	/* =================================================
	   SENDING
	================================================= */

	renderSending() {
		Dom.findAll('#new-conversation, #chat-submit, #conversation-list button').forEach((button) => {
			button.disabled = State.sending;
		});
	},

	render() {
		this.renderConversations();

		this.renderMessages();
	},
};

export default Renderer;
