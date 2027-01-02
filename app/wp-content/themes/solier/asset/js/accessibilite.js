/* Barre d'accessibilité : taille du texte, police dyslexique, mode sombre, remise à zéro.
   Les choix sont gardés dans le navigateur du visiteur (localStorage). */
document.addEventListener('DOMContentLoaded', function () {
	var bouton = document.querySelector('.acces-ouvrir');
	var panneau = document.getElementById('panneau-acces');
	if (!bouton || !panneau) return;

	var racine = document.documentElement; // la balise <html>
	var moins = panneau.querySelector('.text-size-decrease');
	var plus = panneau.querySelector('.text-size-increase');
	var dys = panneau.querySelector('.dyslexic-toggle');
	var sombre = panneau.querySelector('.theme-toggle');
	var reset = panneau.querySelector('.reset');

	function reglagesParDefaut() {
		return { taille: 100, dys: false, sombre: false };
	}

	// On relit les choix précédents (le stockage peut être bloqué : d'où le try)
	var reglages = reglagesParDefaut();
	try {
		Object.assign(reglages, JSON.parse(localStorage.getItem('solier-acces')));
	} catch (e) {}

	// Affiche la page selon les réglages
	function appliquer() {
		racine.style.fontSize = reglages.taille === 100 ? '' : reglages.taille + '%';
		racine.classList.toggle('police-dys', reglages.dys);
		racine.classList.toggle('mode-sombre', reglages.sombre);
		dys.setAttribute('aria-pressed', reglages.dys);
		sombre.setAttribute('aria-pressed', reglages.sombre);
		moins.disabled = reglages.taille <= 80;
		plus.disabled = reglages.taille >= 150;
	}

	function enregistrer() {
		appliquer();
		try {
			localStorage.setItem('solier-acces', JSON.stringify(reglages));
		} catch (e) {}
	}

	moins.addEventListener('click', function () { reglages.taille -= 10; enregistrer(); });
	plus.addEventListener('click', function () { reglages.taille += 10; enregistrer(); });
	dys.addEventListener('click', function () { reglages.dys = !reglages.dys; enregistrer(); });
	sombre.addEventListener('click', function () { reglages.sombre = !reglages.sombre; enregistrer(); });
	reset.addEventListener('click', function () { reglages = reglagesParDefaut(); enregistrer(); });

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

	appliquer();
});
