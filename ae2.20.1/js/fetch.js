document.addEventListener("DOMContentLoaded", () => { // Asegura que el DOM esté listo
    const btn = document.getElementById("btn-temporales");

    if (btn) {
        btn.addEventListener("click", () => {
            const secciones = ["entrantes", "raciones", "principales", "postres"];

            secciones.forEach(seccion => {
                fetch(`temporales.php?seccion=${seccion}`)
                    .then(response => response.json())
                    .then(data => {
                        const container = document.getElementById(`${seccion}-container`);
                        if (!container) return;

                        container.innerHTML = ''; // Limpiar platos anteriores

                        data.forEach(plato => {
                            const div = document.createElement("div");
                            div.classList.add("plato");
                            div.innerHTML = `
                                <img src="${plato.imagen}" alt="${plato.nombre}">
                                <p>${plato.nombre}</p>
                                <span>${plato.precio}</span>
                            `;
                            container.appendChild(div);
                        });
                    })
                    .catch(err => console.error("Error al cargar platos temporales:", err));
            });
        });
    }
});
