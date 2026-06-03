const btnToggle = document.getElementById('btn-toggle');
const sidebar = document.getElementById('sidebar');

btnToggle.addEventListener('click', () => {
    sidebar.classList.toggle('close');
});

function mostrarSeccion(idSeccion) {
    
    const secciones = document.querySelectorAll('.seccion-app');
    secciones.forEach(seccion => {
        seccion.style.display = 'none';
    });

    document.getElementById(idSeccion).style.display = 'block';
}

function buscarLibro() {
    
    const input = document.getElementById('buscador').value.toLowerCase();
    
    const tarjetas = document.querySelectorAll('.tarjeta-libro');

    tarjetas.forEach(tarjeta => {
        
        const titulo = tarjeta.querySelector('h3').innerText.toLowerCase();
        
        if (titulo.includes(input)) {
            tarjeta.style.display = 'block';
        } else {
            tarjeta.style.display = 'none';
        }
    });
}