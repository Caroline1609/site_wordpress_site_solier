// Sélecteur d'images pour les champs "image" de la page d'accueil (administration).
(function () {
	if (window.solierSelecteurImage) return;   // déjà chargé : on ne le charge pas deux fois
	window.solierSelecteurImage = true;

	document.addEventListener('click', function (e) {
		var choisir = e.target.closest('.solier-image-choisir');
		var retirer = e.target.closest('.solier-image-retirer');
		if (!choisir && !retirer) return;

		var bloc = e.target.closest('.solier-image');
		var champ = bloc.querySelector('input[type="hidden"]');   // contient l'ID de l'image
		var apercu = bloc.querySelector('.solier-image-apercu');

		if (retirer) {
			champ.value = '';
			apercu.innerHTML = '';
			return;
		}

		// Ouvre la médiathèque de WordPress
		var cadre = wp.media({
			title: 'Choisir une image',
			button: { text: 'Utiliser cette image' },
			library: { type: 'image' },
			multiple: false
		});

		cadre.on('select', function () {
			var image = cadre.state().get('selection').first().toJSON();
			champ.value = image.id;

			var url = (image.sizes && image.sizes.thumbnail) ? image.sizes.thumbnail.url : image.url;
			var img = document.createElement('img');
			img.src = url;
			img.alt = '';
			apercu.innerHTML = '';
			apercu.appendChild(img);
		});

		cadre.open();
	});
})();
