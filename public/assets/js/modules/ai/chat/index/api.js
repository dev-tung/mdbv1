import Http from '/assets/js/helpers/http.js';

const Api = {
	/* =================================================
	   CHAT
	================================================= */

	async sendMessage(data) {
		return await Http.post('/api/ai/chat', data);
	},

	/* =================================================
	   CONVERSATION
	================================================= */

	async getConversations() {
		return await Http.get('/api/ai/conversations');
	},

	async getConversation(id) {
		return await Http.get(`/api/ai/conversations/show/${id}`);
	},

	async deleteConversation(id) {
		return await Http.post(`/api/ai/conversations/delete/${id}`);
	},
};

export default Api;
