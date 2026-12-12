document.addEventListener('DOMContentLoaded', function () {
	var bouton = document.querySelector('.acces-ouvrir');
	var panneau = document.getElementById('panneau-acces');
	if (!bouton || !panneau) return;

	function basculer(ouvrir) {
		panneau.hidden = !ouvrir;
		bouton.setAttribute('aria-expanded', ouvrir);
	}

	bouton.addEventListener('click', function () {
		basculer(panneau.hidden);
	});

	// La touche Échap ferme le panneau
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !panneau.hidden) {
			basculer(false);
			bouton.focus();
		}
	});
});
