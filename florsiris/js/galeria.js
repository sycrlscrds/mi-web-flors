document.addEventListener("DOMContentLoaded", function() {
    var selectedClass = "";

    // Obtener todos los botones de categoría
    var filterButtons = document.querySelectorAll(".fil-cat");

    // Iterar sobre cada botón de categoría y agregar un evento de clic
    filterButtons.forEach(function(button) {
        button.addEventListener("click", function() {
            // Quitar la clase active de todos los botones
            filterButtons.forEach(function(btn) {
                btn.classList.remove("active");
            });

            // Añadir la clase active al botón clicado
            this.classList.add("active");

            selectedClass = this.getAttribute("data-rel");

            // Ocultar todas las imágenes
            var galeriaItems = document.querySelectorAll("#galeria .tile");
            galeriaItems.forEach(function(item) {
                item.style.display = "none";
            });

            // Mostrar solo las imágenes que pertenecen a la categoría seleccionada
            var selectedItems = document.querySelectorAll("#galeria ." + selectedClass);
            selectedItems.forEach(function(item) {
                item.style.display = "block";
            });
        });
    });
});

