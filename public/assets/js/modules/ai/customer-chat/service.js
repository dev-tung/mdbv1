import Api from './api.js';

const CONNECTION_ERROR = 'Không kết nối được. Anh/chị vui lòng thử lại hoặc gọi, nhắn Zalo 0973 359 165.';

const request = async (call) => {
	let response;

	try {
		response = await call();
	} catch {
		throw new Error(CONNECTION_ERROR);
	}

	if (!response.success) {
		throw new Error(response.message);
	}

	return response.data;
};

const Service = {
	async getMessages() {
		return await request(() => Api.getMessages());
	},

	async send(message) {
		return (await request(() => Api.sendMessage(message))).reply;
	},
};

export default Service;
