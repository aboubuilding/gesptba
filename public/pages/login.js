jQuery(document).ready(function() {

    // Réinitialise le formulaire au chargement
    clearData();

    // Validation du formulaire de connexion
    $('#form-login').validate({
        rules: {
            login_utilisateur: {
                required: true,
                maxlength: 255
            },
            mot_passe: {
                required: true,
                maxlength: 100
            }
        },
        messages: {
            login_utilisateur: {
                required: "Le login est requis.",
                maxlength: "Le login est trop long."
            },
            mot_passe: {
                required: "Le mot de passe est requis.",
                maxlength: "Le mot de passe est trop long."
            }
        },
        invalidHandler: function(event, validator) {
            let erreurs = validator.errorList.map(e => e.message);
            afficherErreurs(erreurs);
        },
        errorPlacement: function() {
            return false; // Désactive l'affichage inline
        }
    });

    // Bouton Connexion
    $("#authentifier").click(function(event) {
        event.preventDefault();
        if ($('#form-login').valid()) {
            authentifier();
        }
    });
});

// Réinitialisation du formulaire
function clearData() {
    $('#form-login')[0].reset();
    $('.error-text').text('');
}

// Fonction d'authentification
function authentifier() {
    let form = document.getElementById('form-login');
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/login",
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function(data) {
            if (data.success) {
                afficherSucces(data.message);

                setTimeout(() => {
                    window.location.href = '/projets/index'; // correction de la syntaxe
                }, 1500);
            } else {
                // gestion des erreurs renvoyées par le backend
                toastr.error(data.message || "Identifiants incorrects.");
            }
        },
        error: function(xhr) {
            handleAjaxError(xhr);
        }
    });
}

// Gestion des erreurs AJAX
function handleAjaxError(xhr) {
    if (xhr.status === 422) {
        let errors = xhr.responseJSON.errors;
        let messages = [];
        for (let field in errors) {
            messages = messages.concat(errors[field]);
        }
        afficherErreurs(messages);
    } else {
        toastr.error("Erreur serveur. Réessayez plus tard.");
    }
}

// Affiche erreurs Toastr
function afficherErreurs(erreurs) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "3000"
    };
    erreurs.forEach(msg => toastr.error(msg));
}

// Message succès
function afficherSucces(message = "Connexion réussie !") {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "1500"
    };
    toastr.success(message);
}
