/* Menu burger (téléphone et tablette)
   - Le bouton ouvre / ferme les menus
   - La touche Échap ferme le menu
   - Le menu se referme tout seul si on repasse en grand écran */
document.addEventListener('DOMContentLoaded', function () {
	var entete = document.querySelector('.entete-site');
	var bouton = document.querySelector('.burger');
	if (!entete || !bouton) return;

	// Cette classe active le mode burger dans le CSS
	// (sans JavaScript, les menus restent visibles : rien n'est perdu)
	entete.classList.add('burger-actif');

	function basculer(ouvrir) {
		entete.classList.toggle('menu-ouvert', ouvrir);
		bouton.setAttribute('aria-expanded', ouvrir);
		bouton.setAttribute('aria-label', ouvrir ? 'Fermer le menu' : 'Ouvrir le menu');
	}

	bouton.addEventListener('click', function () {
		basculer(!entete.classList.contains('menu-ouvert'));
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && entete.classList.contains('menu-ouvert')) {
			basculer(false);
			bouton.focus();
		}
	});

	window.matchMedia('(min-width: 901px)').addEventListener('change', function (e) {
		if (e.matches) basculer(false);
	});
});
