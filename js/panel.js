const $ = (id) => document.getElementById(id);
const form = $('formulario');
let comunes = {}, reservas = [], hoy, vista, elegido = null;

const clave = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
const fecha = (s) => new Date(s + 'T00:00:00');
const largo = (s) => fecha(s).toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
const ocupado = (s) => {
    const evento = comunes[s.slice(5)];
    return evento ? { tipo: 'comun', nombre: evento } : reservas.find((r) => r.fecha === s);
};

async function pedir(cuerpo) {
    const res = await fetch('api.php', cuerpo && {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Token': document.body.dataset.token },
        body: JSON.stringify(cuerpo)
    });
    if (res.status === 401) location.href = 'index.php';
    const datos = await res.json();
    if (!res.ok) throw new Error(datos.error);
    return datos;
}

async function cargar() {
    const datos = await pedir();
    hoy = datos.hoy;
    comunes = datos.comunes;
    reservas = datos.reservaciones;
    if (datos.micasa) {
        form.elements.casa.defaultValue = datos.micasa;
        form.elements.casa.readOnly = true;
    }
    vista ??= new Date(fecha(hoy).getFullYear(), fecha(hoy).getMonth(), 1);
    pintar();
}

function pintar() {
    const año = vista.getFullYear(), mes = vista.getMonth();
    const nombreMes = vista.toLocaleDateString('es-MX', { month: 'long' });
    $('titulo').textContent = `${nombreMes[0].toUpperCase()}${nombreMes.slice(1)} ${año}`;
    $('dias').replaceChildren();
    for (let i = (vista.getDay() + 6) % 7; i > 0; i--) $('dias').append(document.createElement('span'));

    for (let n = 1; n <= new Date(año, mes + 1, 0).getDate(); n++) {
        const s = clave(new Date(año, mes, n)), r = ocupado(s);
        const estado = s < hoy ? 'no' : r ? r.tipo : 'libre';
        const b = document.createElement('button');
        b.className = `dia ${estado}${s === elegido ? ' elegido' : ''}`;
        b.disabled = estado !== 'libre' && estado !== 'comun';
        const etiqueta = document.createElement('small');
        etiqueta.textContent = { libre: 'Libre', reserva: 'Reservado', comun: 'Uso común', no: '' }[estado];
        b.append(String(n), etiqueta);
        b.onclick = () => {
            elegir(s);
            if (estado === 'comun') document.querySelector('aside').scrollIntoView({ block: 'nearest' });
        };
        $('dias').append(b);
    }

    // contadores
    const futuras = reservas.filter((r) => r.fecha >= hoy);
    const h = fecha(hoy);
    const finMes = new Date(h.getFullYear(), h.getMonth() + 1, 0);
    $('activas').textContent = futuras.filter((r) => r.tipo === 'reserva').length;
    let libres = 0;
    for (let n = h.getDate(); n <= finMes.getDate(); n++) {
        if (!ocupado(clave(new Date(h.getFullYear(), h.getMonth(), n)))) libres++;
    }
    $('libres').textContent = libres;

    $('lista').replaceChildren(...futuras.filter((r) => r.tipo !== 'comun').map((r) => {
        const li = document.createElement('li');
        li.textContent = `${largo(r.fecha)}: casa ${r.casa}`;
        if (r.mia) {
            const b = document.createElement('button');
            b.textContent = 'Cancelar';
            b.onclick = async () => {
                if (!confirm('¿Cancelar tu reservación?')) return;
                await pedir({ accion: 'cancelar', id: r.id });
                cargar();
            };
            li.append(b);
        }
        return li;
    }));
}

function elegir(s) {
    const r = ocupado(s);
    elegido = s;
    $('seleccion').textContent = largo(s);
    const comun = r?.tipo === 'comun';
    $('ayuda').textContent = comun
        ? `No se puede apartar este día por ser día de uso común (${r.nombre}).`
        : 'Aparta el día completo.';
    $('mensaje').textContent = '';
    form.hidden = comun;
    pintar();
}

form.onsubmit = async (e) => {
    e.preventDefault();
    try {
        await pedir({ fecha: elegido, ...Object.fromEntries(new FormData(form)) });
        $('mensaje').textContent = `Listo, apartaste el ${largo(elegido)}.`;
        form.reset();
        form.hidden = true;
        elegido = null;
    } catch (err) {
        $('mensaje').textContent = err.message;
    }
    cargar();
};

$('antes').onclick = () => { vista.setMonth(vista.getMonth() - 1); pintar(); };
$('despues').onclick = () => { vista.setMonth(vista.getMonth() + 1); pintar(); };

document.querySelectorAll('.primero').forEach((b) => b.addEventListener('click', () => {
    const d = fecha(hoy);
    while (ocupado(clave(d))) d.setDate(d.getDate() + 1);
    vista = new Date(d.getFullYear(), d.getMonth(), 1);
    elegir(clave(d));
    $('calendario').scrollIntoView();
}));

cargar();
