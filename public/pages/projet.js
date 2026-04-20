jQuery(document).ready(function () {

    // Lancer le modal pour ajouter un projet
    $("#lancerProjet").click(function (event) {
        event.preventDefault();
        lancerProjet();
    });

    // Validation formulaire projet
    $('#form-projet').validate({
        rules: {
            libelle: {
                required: true,
                maxlength: 255
            }
        },
        messages: {
            libelle: {
                required: "Le libellé du projet est requis.",
                maxlength: "Le libellé ne doit pas dépasser 255 caractères."
            }
        },
        invalidHandler: function (event, validator) {
            let erreurs = validator.errorList.map(e => e.message);
            verifierFormulaire(erreurs);
        },
        errorPlacement: function () { return false; }
    });

    // Ajout projet
    $('#btn-ajouter').click(function (event) {
        event.preventDefault();
        if ($('#form-projet').valid()) {
            enregistrerProjet();
        }
    });

    // Modifier projet
    $('#btn-modifier').click(function (event) {
        event.preventDefault();
        if ($('#form-projet').valid()) {
            modifierProjet();
        }
    });

    // Remplir form pour modification
    $(document).on('click', '.modifierProjet', function (event) {
        event.preventDefault();
        const id = $(this).data('id');

        if (!id || isNaN(id) || parseInt(id) <= 0) {
            toastr.error("ID du projet invalide !");
            return;
        }

        $.ajax({
            type: 'GET',
            url: "/projets/modifier/" + parseInt(id),
            success: function (projet) {
                if (!projet || !projet.id) {
                    toastr.error("Projet introuvable !");
                    return;
                }

                $('#projet_id').val(projet.id);
                $('#libelle').val(projet.libelle);
                $('#description').val(projet.description);

                $('#modalProjetLabel').text("Modifier le projet");
                $('#btn-ajouter').addClass('d-none');
                $('#btn-modifier').removeClass('d-none');

                $('#addProjet').modal('show');
            },
            error: function (xhr) {
                let message = xhr.responseJSON?.message || "Erreur lors de la récupération du projet.";
                toastr.error(message);
            }
        });
    });

    // Supprimer projet
    $(document).on('click', '.supprimerProjet', function (event) {
        event.preventDefault();
        const id = $(this).data('id');

        Swal.fire({
            title: "Supprimer ce projet ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: "Oui, supprimer",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: "/projets/delete/" + id,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (res) {
                        notifierSuccesEtRecharger(res.message);
                    },
                    error: function (xhr) {
                        let message = xhr.responseJSON?.message || "Erreur lors de la suppression du projet.";
                        toastr.error(message);
                    }
                });
            }
        });
    });

});

// ==========================
// FONCTIONS GLOBALES
// ==========================

function lancerProjet() {
    clearProjetForm();
    $('#modalProjetLabel').text('Ajouter un projet');
    $('#btn-ajouter').removeClass('d-none');
    $('#btn-modifier').addClass('d-none');
    $('#addProjet').modal('show');
}

function clearProjetForm() {
    $('#form-projet')[0].reset();
    $('#projet_id').val('');
    $('.error-text').text('');
}

function enregistrerProjet() {
    let form = document.getElementById('form-projet');
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/projets/save",
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {
            notifierSuccesEtRecharger(res.message);
        },
        error: function (xhr) {
            handleAjaxError(xhr);
        }
    });
}

function modifierProjet() {
    let form = document.getElementById('form-projet');
    let id = $('#projet_id').val();
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/projets/update/" + id,
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {
            notifierSuccesEtRecharger(res.message);
        },
        error: function (xhr) {
            handleAjaxError(xhr);
        }
    });
}

function handleAjaxError(xhr) {
    if (xhr.status === 422) {
        let errors = xhr.responseJSON.errors;
        let messages = [];
        for (let field in errors) {
            messages = messages.concat(errors[field]);
        }
        verifierFormulaire(messages);
    } else {
        let msg = xhr.responseJSON?.message || "Erreur serveur inconnue.";
        toastr.error(msg);
    }
}

function verifierFormulaire(erreurs) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "3000"
    };

    erreurs.forEach(function(message) {
        toastr.error(message);
    });
}

function notifierSuccesEtRecharger(message = "Traitement effectué avec succès !") {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "2000",
        onHidden: function() {
            location.reload();
        }
    };
    toastr.success(message);
}
