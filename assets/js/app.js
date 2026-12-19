document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('input[type="password"]').forEach(function (champ) {
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.textContent = 'Afficher';
        bouton.className = 'btn-link';

        bouton.addEventListener('click', function () {
            const estCache = champ.type === 'password';
            champ.type = estCache ? 'text' : 'password';
            bouton.textContent = estCache ? 'Masquer' : 'Afficher';
        });

        champ.insertAdjacentElement('afterend', bouton);
    });

    document.querySelectorAll('form[action^="register"] input[name="mot_de_passe"]').forEach(function (champ) {
        champ.setAttribute('minlength', '8');
    });

    document.querySelectorAll('.alert').forEach(function (alerte) {
        const texte = alerte.textContent.toLowerCase();
        const estSucces = /succès|envoyée|envoyé|publiée/.test(texte);

        alerte.classList.add(estSucces ? 'alert-success' : 'alert-error');

        if (estSucces) {
            setTimeout(function () {
                alerte.style.display = 'none';
            }, 4000);
        }
    });

    document.querySelectorAll('form[action="update_status.php"] button').forEach(function (bouton) {
        bouton.addEventListener('click', function (evenement) {
            const action = bouton.value === 'accepte' ? 'accepter' : 'refuser';
            if (!confirm('Voulez-vous vraiment ' + action + ' cette candidature ?')) {
                evenement.preventDefault();
            }
        });
    });

    document.querySelectorAll('.navbar a').forEach(function (lien) {
        if (lien.pathname === window.location.pathname) {
            lien.classList.add('active');
        }
    });

});