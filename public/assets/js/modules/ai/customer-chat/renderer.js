import State from './state.js';

import Dom from '../../../helpers/dom.js';

const GREETING = 'Chào anh/chị! Em là trợ lý AI của Mạnh Dũng Sports. Anh/chị cần tư vấn vợt, giày, cước hay dịch vụ căng vợt ạ?';

// Chỉ các đường dẫn này trong câu trả lời được đổi thành liên kết
const PAGES = {
	'/contact': 'Trang liên hệ',
	'/string': 'Bảng giá căng cước',
	'/warranty-policy': 'Chính sách bảo hành',
	'/shipping-policy': 'Chính sách vận chuyển',
	'/return-policy': 'Chính sách đổi trả',
};

const LINK_PATTERN = /(?<![\w/.-])(\/product\/\d+|\/(?:contact|string|warranty-policy|shipping-policy|return-policy))(?![\w/-])/g;

const createLink = (path) => {
	const link = document.createElement('a');

	link.href = path;

	link.textContent = PAGES[path] ?? 'Xem sản phẩm';

	return link;
};

const createMessage = (role, content) => {
	const element = document.createElement('div');

	element.className = `customer-chat__message customer-chat__message--${role}`;

	if (role !== 'assistant') {
		element.textContent = content;

		return element;
	}

	// split với nhóm bắt: phần tử lẻ là đường dẫn. Phần còn lại chèn dạng chữ, không dùng HTML
	element.append(...content.split(LINK_PATTERN).map((part, index) => (index % 2 ? createLink(part) : part)));

	return element;
};

const Renderer = {
	/* =================================================
	   PANEL
	================================================= */

	toggle(open) {
		Dom.find('#customer-chat').hidden = !open;

		Dom.find('#customer-chat-open').setAttribute('aria-expanded', String(open));
	},

	/* =================================================
	   MESSAGES
	================================================= */

	render() {
		const list = Dom.find('#customer-chat-messages');

		const items = [
			createMessage('assistant', GREETING),

			...State.messages.map(({ role, content }) => createMessage(role, content)),
		];

		if (State.sending) {
			items.push(createMessage('pending', 'Đang trả lời...'));
		}

		list.replaceChildren(...items);

		// Câu trả lời dài: cho thấy từ đầu câu thay vì cuối câu
		const last = items.at(-1);

		list.scrollTop = last.classList.contains('customer-chat__message--assistant')
			? last.offsetTop - list.offsetTop - 12
			: list.scrollHeight;

		Dom.find('#customer-chat-submit').disabled = State.sending || !State.loaded;
	},

	/* =================================================
	   ERROR
	================================================= */

	error(message = '') {
		const element = Dom.find('#customer-chat-error');

		element.textContent = message;

		element.hidden = !message;
	},
};

export default Renderer;
