import Api from './api.js';

const unwrap = (response) => {
	if (!response.success) {
		throw new Error(response.message);
	}

	return response.data;
};

const Service = {
	async send(message, conversationId) {
		return unwrap(
			await Api.sendMessage({
				message,

				conversation_id: conversationId,
			}),
		);
	},

	async getConversations() {
		return unwrap(await Api.getConversations());
	},

	async getMessages(id) {
		return unwrap(await Api.getConversation(id)).messages;
	},

	async deleteConversation(id) {
		return unwrap(await Api.deleteConversation(id));
	},
};

export default Service;
