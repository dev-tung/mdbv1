import Http from '/assets/js/helpers/http.js';

const Api = {
	async getMessages() {
		return await Http.get('/api/ai/customer-chat');
	},

	async sendMessage(message) {
		return await Http.post('/api/ai/customer-chat', { message });
	},
};

export default Api;
