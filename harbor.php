<?php
/** Harbor 1.0.0 — appearance only. SPDX-License-Identifier: GPL-3.0-only */
class HarborTheme extends Adminer\Plugin {
    function head($dark = null) {
        ?>
<script<?php echo Adminer\nonce(); ?>>
(function () {
	var KEY = 'harbor-adminer-theme', root = document.documentElement, saved = null;
	try { saved = localStorage.getItem(KEY); } catch (e) {}
	root.setAttribute('data-theme', saved === 'dark' || (saved !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light');
	var moon = '<svg class="ico-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
	var sun = '<svg class="ico-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>';
	function label(b) {
		var d = root.getAttribute('data-theme') === 'dark', t = d ? 'Switch to light mode' : 'Switch to dark mode';
		b.setAttribute('aria-label', t); b.setAttribute('title', t); b.setAttribute('aria-pressed', d ? 'true' : 'false');
	}
	document.addEventListener('DOMContentLoaded', function () {
		var b = document.createElement('button');
		b.type = 'button'; b.className = 'theme-toggle'; b.innerHTML = moon + sun; label(b);
		b.addEventListener('click', function () {
			var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
			root.setAttribute('data-theme', next);
			try { localStorage.setItem(KEY, next); } catch (e) {}
			label(b);
		});
		var logout = document.getElementById('logout'), mobile = window.matchMedia('(max-width: 800px)');
		function place() {
			if (logout && !mobile.matches) { b.classList.remove('theme-toggle-floating'); logout.parentNode.insertBefore(b, logout); }
			else { b.classList.add('theme-toggle-floating'); document.body.appendChild(b); }
		}
		place(); mobile.addEventListener('change', place);
	});
})();
</script>
<?php
        return true;
    }

    function css() {
        return ['adminer.css?v=1.0.0' => 'light'];
    }
}
return new HarborTheme();
