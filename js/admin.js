const $ = (id) => document.getElementById(id);
const editor = $('editor');
let datos = { residencias: [], reservaciones: [] };
let vista = 'residencias', filtro = 'todas', casaActual;

async function pedir(cuerpo) {
    const res = await fetch('admin_api.php', cuerpo && {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Token': document.body.dataset.token },
        body: JSON.stringify(cuerpo)
    });
    if (res.status === 403) location.href = 'index.php';
    return res.json();
}

async function cargar() { datos = await pedir(); pintar(); }
async function guardar(cuerpo) { await pedir(cuerpo); await cargar(); }

function el(tag, texto = '', clase = '') {
    const e = document.createElement(tag);
    e.textContent = texto;
    e.className = clase;
    return e;
}

function filaResidencia(r) {
    const ok = Number(r.autorizada) === 1;
    const fila = el('div', '', ok ? 'fila' : 'fila bloqueada');
    const estado = el('span', '', 'estado');
    const interruptor = el('button');
    interruptor.setAttribute('role', 'switch');
    interruptor.setAttribute('aria-checked', ok);
    interruptor.setAttribute('aria-label', `Autorizar casa ${r.casa}`);
    interruptor.onclick = () => guardar({ accion: 'estado', casa: r.casa, autorizada: !ok });
    estado.append(interruptor, ok ? 'Autorizada' : 'Bloqueada');
    const editar = el('button', 'Editar');
    editar.onclick = () => {
        casaActual = r.casa;
        $('casaEditada').textContent = `Casa ${r.casa}`;
        editor.querySelector('[name=propietario]').value = r.propietario;
        editor.querySelector('[name=telefono]').value = r.telefono;
        editor.returnValue = '';
        editor.showModal();
    };
    fila.append(el('b', r.casa), el('span', r.propietario || 'Sin asignar'), el('span', r.telefono), estado, editar);
    return fila;
}

function filaReservacion(r) {
    const fila = el('div', '', 'fila');
    const cancelar = el('button', 'Cancelar');
    cancelar.onclick = () => confirm('¿Cancelar esta reservación?') && guardar({ accion: 'cancelar', id: r.id });
    fila.append(el('b', r.casa), el('span', r.nombre), el('span', r.fecha), el('span', r.tipo === 'comun' ? 'Uso común' : 'Reservado'), cancelar);
    return fila;
}

function pintar() {
    const todas = datos.residencias;
    const bloqueadas = todas.filter((r) => Number(r.autorizada) !== 1);
    const cuentas = [todas.length, todas.length - bloqueadas.length, bloqueadas.length];
    document.querySelectorAll('[data-filtro] span').forEach((s, i) => s.textContent = cuentas[i]);
    $('total').textContent = datos.reservaciones.length;
    $('filtros').hidden = vista !== 'residencias';

    const texto = $('buscar').value.trim().toLowerCase();
    const filas = vista === 'reservaciones'
        ? datos.reservaciones.map(filaReservacion)
        : todas
            .filter((r) => filtro === 'todas' || (filtro === 'si') === (Number(r.autorizada) === 1))
            .filter((r) => `${r.casa} ${r.propietario}`.toLowerCase().includes(texto))
            .map(filaResidencia);
    $('filas').replaceChildren(...filas);
    if (!filas.length) $('filas').append(el('div', 'No hay resultados.', 'fila'));
}

function activar(atributo, alElegir) {
    const botones = document.querySelectorAll(`[data-${atributo}]`);
    botones.forEach((b) => b.onclick = () => {
        botones.forEach((o) => o.classList.toggle('activa', o === b));
        alElegir(b.dataset[atributo]);
        pintar();
    });
}
activar('vista', (v) => vista = v);
activar('filtro', (f) => filtro = f);
$('buscar').oninput = pintar;
$('actualizar').onclick = cargar;
editor.onclose = () => {
    if (editor.returnValue !== 'guardar') return;
    const campos = Object.fromEntries(new FormData(editor.querySelector('form')));
    guardar({ accion: 'editar', casa: casaActual, ...campos });
};
cargar();

const alta = $('alta'), formAlta = $('formAlta');
$('nuevo').onclick = () => {
    formAlta.reset();
    $('errorAlta').textContent = '';
    $('aviso').textContent = '';
    alta.showModal();
};
$('cerrarAlta').onclick = () => alta.close();
formAlta.onsubmit = async (e) => {
    e.preventDefault();
    const campos = Object.fromEntries(new FormData(formAlta));
    const r = await pedir({ accion: 'alta', ...campos });
    if (r.error) return $('errorAlta').textContent = r.error;
    alta.close();
    $('aviso').textContent = `Casa ${campos.casa} dada de alta.`;
    await cargar();
};
