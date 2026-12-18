// Sélecteur d'images pour les champs "image" de la page d'accueil (administration).
(function () {
	if (window.solierSelecteurImage) return;   // déjà chargé : on ne le charge pas deux fois
	window.solierSelecteurImage = true;

	document.addEventListener('click', function (e) {
		const choisir = e.target.closest('.solier-image-choisir');
		const retirer = e.target.closest('.solier-image-retirer');
		if (!choisir && !retirer) return;

		const bloc = e.target.closest('.solier-image');
		const champ = bloc.querySelector('input[type="hidden"]');   // contient l'ID de l'image
		const apercu = bloc.querySelector('.solier-image-apercu');

		if (retirer) {
			champ.value = '';
			apercu.innerHTML = '';
			return;
		}

		// Ouvre la médiathèque de WordPress
		const cadre = wp.media({
			title: 'Choisir une image',
			button: { text: 'Utiliser cette image' },
			library: { type: 'image' },
			multiple: false
		});

		cadre.on('select', function () {
			const image = cadre.state().get('selection').first().toJSON();
			champ.value = image.id;

			const url = (image.sizes && image.sizes.thumbnail) ? image.sizes.thumbnail.url : image.url;
			const img = document.createElement('img');
			img.src = url;
			img.alt = '';
			apercu.innerHTML = '';
			apercu.appendChild(img);
		});

		cadre.open();
	});
})();
