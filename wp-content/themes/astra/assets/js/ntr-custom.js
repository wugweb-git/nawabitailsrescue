/**
 * Nawabi Tails Rescue - Custom Frontend Scripts
 * Handles clipboard copy interactions for donation details.
 */
document.addEventListener('DOMContentLoaded', function () {
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.ntr-copy-btn');
		if (!btn) return;

		var textToCopy = btn.getAttribute('data-copy') || btn.textContent.trim();
		if (!textToCopy) return;

		var originalText = btn.innerHTML;

		function showCopied() {
			btn.innerHTML = '✓ Copied!';
			btn.classList.add('copied');
			setTimeout(function () {
				btn.innerHTML = originalText;
				btn.classList.remove('copied');
			}, 2000);
		}

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(textToCopy).then(showCopied).catch(function () {
				fallbackCopy(textToCopy, showCopied);
			});
		} else {
			fallbackCopy(textToCopy, showCopied);
		}
	});

	function fallbackCopy(text, callback) {
		var textArea = document.createElement('textarea');
		textArea.value = text;
		textArea.style.position = 'fixed';
		textArea.style.opacity = '0';
		document.body.appendChild(textArea);
		textArea.focus();
		textArea.select();
		try {
			document.execCommand('copy');
			if (callback) callback();
		} catch (err) {
			console.error('NTR: Copy to clipboard failed', err);
		}
		document.body.removeChild(textArea);
	}
});
