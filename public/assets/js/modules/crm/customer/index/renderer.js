import State from './state.js';

import Dom from '../../../../helpers/dom.js';

import Table from '../../../../components/table.js';

const hasDisplayValue = (value) => {
	const text = String(value ?? '').trim();

	return text !== '' && text !== '0';
};

const getEquipment = (summary) => {
	if (!hasDisplayValue(summary)) {
		return [];
	}

	return summary
		.split(' | ')
		.map((item) => item.replace(/^(Vợt|Giày|Căng cước)\s*:\s*/, '$1 ').trim())
		.filter((item) => hasDisplayValue(item.replace(/^(Vợt|Giày|Căng cước)\s*/, '')));
};

const getEquipmentBadges = (summary) => {
	const equipment = getEquipment(summary);
	const rackets = equipment.filter((item) => item.startsWith('Vợt '));
	const shoes = equipment.filter((item) => item.startsWith('Giày '));
	const otherEquipment = equipment.filter(
		(item) => !item.startsWith('Vợt ') && !item.startsWith('Giày '),
	);
	const badges = [];

	if (rackets.length) {
		badges.push({
			label: `Vợt ${rackets.map((item) => item.slice('Vợt '.length)).join(', ')}`,
			className: 'admin-badge--success',
		});
	}

	if (shoes.length) {
		badges.push({
			label: `Giày ${shoes.map((item) => item.slice('Giày '.length)).join(', ')}`,
			className: 'admin-badge--warning',
		});
	}

	otherEquipment.forEach((item) => {
		badges.push({
			label: item,
			className: item.startsWith('Căng cước ') ? 'admin-badge--info' : 'admin-badge--success',
		});
	});

	return badges;
};

const getZaloPhone = (value) => {
	const digits = String(value ?? '').replace(/\D/g, '');

	if (digits.startsWith('0084')) {
		return `0${digits.slice(4)}`;
	}

	return digits.startsWith('84') ? `0${digits.slice(2)}` : digits;
};

const Renderer = {
	/* =================================================
	   PUBLIC
	================================================= */

	render() {
		this.renderTable();

		this.renderSummary();
	},

	/* =================================================
	   TABLE
	================================================= */

	renderTable() {
		Table.renderBody(State.customers, (customer, index) => {
			const fragment = Dom.template('#customer-row-template');

			const row = fragment.querySelector('tr');

			row.dataset.id = customer.id;

			// =========================
			// TEXT
			// =========================

			const texts = {
				'.index': index + 1,

				'.customer-name': customer.name,

				'.customer-group': hasDisplayValue(customer.group_name) ? customer.group_name : '',

				'.email': customer.email || '',

				'.address': customer.address || '',

				'.customer-address': customer.address || '',

				'.created-at': customer.created_at,
			};

			Object.entries(texts).forEach(([selector, value]) => {
				Dom.text(selector, value, row);
			});

			// =========================
			// PHONE (mở Zalo) - cột SĐT trên desktop + cạnh tên trên mobile
			// =========================

			const zaloPhone = hasDisplayValue(customer.phone) ? getZaloPhone(customer.phone) : '';

			if (zaloPhone) {
				['.phone', '.customer-phone-mobile'].forEach((selector) => {
					const phoneLink = document.createElement('a');
					phoneLink.href = `https://zalo.me/${zaloPhone}`;
					phoneLink.target = '_blank';
					phoneLink.rel = 'noopener';
					phoneLink.textContent = customer.phone;
					row.querySelector(selector).appendChild(phoneLink);
				});
			}

			// =========================
			// EQUIPMENT
			// =========================

			const equipment = row.querySelector('.equipment-badges');
			const equipmentBadges = getEquipmentBadges(customer.equipment_summary);

			equipmentBadges.forEach(({ label, className }) => {
				const badge = document.createElement('span');
				badge.className = `admin-badge ${className}`;
				badge.textContent = label;
				equipment.appendChild(badge);
			});

			if (!equipmentBadges.length) {
				row.querySelector('.equipment').replaceChildren();
			}

			// =========================
			// EDIT
			// =========================

			row.querySelector('.edit-item').href = `/admin/customers/edit/${customer.id}`;

			// =========================
			// DELETE
			// =========================

			row.querySelector('.delete-item').dataset.id = customer.id;

			return fragment;
		});
	},

	/* =================================================
	   CUSTOMER GROUP FILTER
	================================================= */

	renderCustomerGroups() {
		const select = Dom.find('#filter-group');

		select.innerHTML = '<option value="">Tất cả nhóm</option>';

		State.customerGroups.forEach((item) => {
			const option = document.createElement('option');

			option.value = item.id;

			option.textContent = item.name;

			select.appendChild(option);
		});

		select.value = State.filters.group_id || '';
	},

	/* =================================================
	   SUMMARY
	================================================= */

	renderSummary() {
		Dom.text('#sum-total-customer', State.summary.total);
	},
};

export default Renderer;
