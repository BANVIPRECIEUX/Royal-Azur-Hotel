(() => {
    const arrivee = document.getElementById('arrivee');
    const depart = document.getElementById('depart');
    const select = document.getElementById('chambre');
    const bloc = document.getElementById('disponibilites-reservation');
    const etat = document.getElementById('etat-disponibilites');
    const liste = document.getElementById('liste-disponibilites');
    const boutons = [...select.options].filter(option => option.value);
    const libelles = new Map(boutons.map(option => [option, option.textContent.trim()]));
    let requete = 0;
    let places = null;

    function afficherEtat() {
        if (!places) return;
        const complet = !Object.values(places).some(nombre => nombre > 0);
        const typeComplet = Boolean(select.value) && !(places[select.value] > 0);
        etat.textContent = complet
            ? 'Hôtel complet pour ces dates. Essayez un autre séjour.'
            : typeComplet
                ? 'Ce type est complet. Choisissez un autre type ou changez vos dates.'
                : 'Chambres libres pour l’ensemble du séjour :';
        bloc.classList.toggle('alerte-reservation', complet || typeComplet);
        bloc.classList.toggle('erreur', complet || typeComplet);
    }

    const formatDate = date => date.split('-').reverse().join('/');
    const ouvrirDates = choix => {
        arrivee.value = choix.arrivee;
        depart.value = choix.depart;
        depart.dispatchEvent(new Event('change', { bubbles: true }));
        arrivee.focus();
    };

    async function charger() {
        const numero = ++requete;
        places = null;
        liste.replaceChildren();
        for (const [option, texte] of libelles) option.textContent = texte;
        bloc.classList.remove('alerte-reservation', 'erreur');
        bloc.hidden = !arrivee.value || !depart.value;
        if (bloc.hidden) return;
        if (arrivee.value < arrivee.min || depart.value <= arrivee.value) {
            etat.textContent = 'Choisissez une arrivée à partir d’aujourd’hui et un départ après l’arrivée.';
            bloc.classList.add('alerte-reservation', 'erreur');
            return;
        }
        etat.textContent = 'Vérification des disponibilités…';
        try {
            const params = new URLSearchParams({ arrivee: arrivee.value, depart: depart.value });
            const response = await fetch('disponibilites.php?' + params);
            if (!response.ok) throw new Error('Disponibilité non chargée');
            const { libres, prochainesDates } = await response.json();
            if (numero !== requete) return;
            places = libres;
            afficherEtat();
            for (const option of boutons) {
                const nombre = libres[option.value] || 0;
                const indication = nombre === 0 ? 'Complet' : nombre === 1 ? '1 disponible' : nombre + ' disponibles';
                option.textContent = libelles.get(option) + ' · ' + indication;
                const ligne = document.createElement('li');
                ligne.textContent = option.dataset.nom + ' : ' + indication;
                const choix = prochainesDates[option.value];
                if (choix) {
                    const bouton = document.createElement('button');
                    bouton.type = 'button';
                    bouton.className = 'lien-autres-dates';
                    bouton.textContent = 'Essayer du ' + formatDate(choix.arrivee) + ' au ' + formatDate(choix.depart);
                    bouton.addEventListener('click', () => {
                        select.value = option.value;
                        ouvrirDates(choix);
                    });
                    ligne.append(' · ', bouton);
                }
                liste.append(ligne);
            }
        } catch (erreur) {
            if (numero === requete) {
                etat.textContent = 'Impossible de vérifier maintenant. Réessayez ou contactez l’hôtel.';
            }
        }
    }

    select.addEventListener('change', afficherEtat);
    arrivee.addEventListener('change', charger);
    depart.addEventListener('change', charger);
    window.addEventListener('pageshow', charger);
})();
