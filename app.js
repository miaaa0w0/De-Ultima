app.jsdocument.addEventListener('DOMContentLoaded', function() {
    var inputBuscador = document.getElementById('inputBuscador');
    var contenedorRes = document.getElementById('resultadosBusqueda');

    if (inputBuscador && contenedorRes) {
        inputBuscador.addEventListener('keyup', function() {
            var termino = this.value.trim();
            if (termino.length < 2) {
                contenedorRes.innerHTML = '';
                return;
            }
            fetch('buscar.php?q=' + encodeURIComponent(termino))
                .then(function(res) { return res.text(); })
                .then(function(html) { contenedorRes.innerHTML = html; })
                .catch(function(err) { console.error(err); });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('#inputBuscador') && !e.target.closest('#resultadosBusqueda')) {
                contenedorRes.innerHTML = '';
            }
        });
    }
});