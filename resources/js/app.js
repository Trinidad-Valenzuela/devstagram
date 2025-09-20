import Dropzone from "dropzone";

Dropzone.autoDiscover = false;

const dropzone = new Dropzone("#dropzone", {
    paramName: "imagen",
    maxFilesize: 2, // MB
    acceptedFiles: ".jpeg,.jpg,.png,.gif",
    dictDefaultMessage: "Arrastra y suelta tu imagen aquí",
    addRemoveLinks: true,
    dictRemoveFile: "Eliminar Archivo",
    maxFiles: 1,
    uploadMultiple: false,

    init: function () {
        if (document.querySelector('input[name="imagen"]').value.trim()) {
            const imagenPublicada = {};
            imagenPublicada.size = 1234;
            imagenPublicada.name = document.querySelector('input[name="imagen"]').value;

            this.options.addedfile.call(this, imagenPublicada);
            this.options.thumbnail.call(
                this,
                imagenPublicada,
                `/uploads/${imagenPublicada.name}`
            );

            imagenPublicada.previewElement.classList.add(
                "dz-success",
                "dz-complete"
            );

        }
    }
});


dropzone.on("success", function (file, response) {
    document.querySelector('input[name="imagen"]').value = response.imagen;
});

dropzone.on("error", function (file, message) {
    console.log("Error al subir la imagen:", message);
});

dropzone.on("removedfile", function (file, response) {
    document.querySelector('input[name="imagen"]').value = "";
});
