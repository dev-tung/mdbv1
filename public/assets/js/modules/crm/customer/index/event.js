import Dom from '../../../../helpers/dom.js';

import Api from './api.js';

import Table from '../../../../components/table.js';

import State from './state.js';

import Renderer from './renderer.js';

import Service from './service.js';

const Event = {
	init() {
		Table.init({
			body: '#customer-table-body',

			pagination: true,

			colspan: 8,

			filters: {
				'#filter-keyword': {
					event: 'input',

					handler(value) {
						State.filters.keyword = value.trim();
					},
				},

				'#filter-group': {
					handler(value) {
						State.filters.group_id = value;
					},
				},

				'#filter-date-from': {
					handler(value) {
						State.filters.date_from = value;
					},
				},

				'#filter-date-to': {
					handler(value) {
						State.filters.date_to = value;
					},
				},
			},

			async source({ page, per_page }) {
				const data = await Service.getList({
					...State.filters,

					page,

					per_page,
				});

				State.setDefault(data);

				Renderer.renderSummary();

				return data;
			},

			render: Renderer.renderTable,
		});

		this.bindEvents();

		this.loadCustomerGroups();
	},

	/* =================================================
	   CUSTOMER GROUP
	================================================= */

	async loadCustomerGroups() {
		try {
			State.customerGroups = await Service.getCustomerGroups();

			Renderer.renderCustomerGroups();
		} catch (error) {
			console.error(error);
		}
	},

	/* =================================================
	   EVENTS
	================================================= */

	bindEvents() {
		const customerList = Dom.find('#customer-list-container');

		// =========================
		// DELETE
		// =========================

		customerList.addEventListener('click', async (e) => {
			const button = e.target.closest('.delete-item');

			if (!button) {
				return;
			}

			if (!confirm('Bạn có chắc chắn muốn xóa khách hàng này?')) {
				return;
			}

			try {
				const response = await Api.deleteCustomer(button.dataset.id);

				alert(response.message);

				const data = await Service.getList({
					...State.filters,

					page: Table.config.page,

					per_page: Table.config.per_page,
				});

				State.setDefault(data);

				Renderer.render();
			} catch (error) {
				alert(error.message);
			}
		});
	},
};

export default Event;

document.addEventListener('DOMContentLoaded', () => {
	Event.init();
});
