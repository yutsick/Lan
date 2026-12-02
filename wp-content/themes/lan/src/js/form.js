/**
 * Contact form: posts JSON to the public REST endpoint (no nonce — cache-safe).
 */
export const initForms = () => {
	document.querySelectorAll('[data-lan-form]').forEach((form) => {
		const status = form.querySelector('[data-lan-form-status]');
		const button = form.querySelector('button[type="submit"]');

		form.addEventListener('submit', async (e) => {
			e.preventDefault();
			if (!form.reportValidity()) return;

			const data = Object.fromEntries(new FormData(form).entries());
			data.consent = form.elements.consent.checked;
			if (button) button.disabled = true;
			if (status) status.textContent = '';

			try {
				const res = await fetch(form.dataset.endpoint, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(data),
				});
				const json = await res.json();
				if (res.ok && json.ok) {
					form.reset();
					if (status) status.textContent = form.dataset.success || '';
				} else if (status) {
					status.textContent = json.message || form.dataset.error || '';
				}
			} catch (err) {
				if (status) status.textContent = form.dataset.error || '';
			} finally {
				if (button) button.disabled = false;
			}
		});
	});
};
