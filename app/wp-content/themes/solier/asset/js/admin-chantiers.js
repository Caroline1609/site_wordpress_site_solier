// Liste extensible de chantiers (page « Chantiers réalisés », administration).
// Boutons : Ajouter, Monter, Descendre, Supprimer.
(function () {
	const zone = document.querySelector('.solier-chantiers');
	if (!zone) return;

	const liste = zone.querySelector('.solier-chantiers-liste');
	const modele = zone.querySelector('.solier-chantier-modele');
	let compteur = Date.now();   // chaque nouveau chantier reçoit un numéro unique

	// Met à jour les titres des blocs : « Chantier 1 : Rénovation d'un séjour »
	function numeroter() {
		liste.querySelectorAll('.solier-chantier').forEach(function (bloc, i) {
			const titre = bloc.querySelector('[data-champ="titre"]').value.trim();
			bloc.querySelector('.solier-chantier-nom').textContent =
				'Chantier ' + (i + 1) + (titre ? ' : ' + titre : '');
		});
	}

	zone.addEventListener('click', function (e) {
		// --- Ajouter un chantier ---
		if (e.target.closest('.solier-chantier-ajouter')) {
			compteur++;
			liste.insertAdjacentHTML('beforeend', modele.innerHTML.replace(/__INDEX__/g, compteur));
			numeroter();
			const nouveau = liste.lastElementChild;
			nouveau.scrollIntoView({ behavior: 'smooth', block: 'start' });
			nouveau.querySelector('[data-champ="titre"]').focus();
			return;
		}

		const bloc = e.target.closest('.solier-chantier');
		if (!bloc) return;

		// --- Supprimer ---
		if (e.target.closest('.solier-chantier-supprimer')) {
			if (window.confirm('Supprimer ce chantier ? (Il disparaîtra définitivement à la prochaine mise à jour de la page.)')) {
				bloc.remove();
				numeroter();
			}
			return;
		}

		// --- Monter / Descendre ---
		if (e.target.closest('.solier-chantier-monter') && bloc.previousElementSibling) {
			liste.insertBefore(bloc, bloc.previousElementSibling);
			numeroter();
		}
		if (e.target.closest('.solier-chantier-descendre') && bloc.nextElementSibling) {
			liste.insertBefore(bloc.nextElementSibling, bloc);
			numeroter();
		}
	});

	// Le titre du bloc suit ce qu'on tape dans « Titre du chantier »
	zone.addEventListener('input', function (e) {
		if (e.target.matches('[data-champ="titre"]')) numeroter();
	});

	numeroter();
})();
