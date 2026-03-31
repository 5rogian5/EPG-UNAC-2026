/**
 * LÓGICA DE INSCRIPCIÓN - UNAC EPG
 * Gestión de multpasos, validación y comunicación con el backend (PHP/Sheets)
 */

// Referencias a los contenedores
const step1 = document.getElementById('step1');
const step2 = document.getElementById('step2');
const scrollTarget = document.getElementById('inscripcionForm');

// Referencias a inputs
const fNombres = document.getElementById('nombres');
const fApellidos = document.getElementById('apellidos');
const fCorreo = document.getElementById('correo');
const fDni = document.getElementById('dni');
const fCelular = document.getElementById('celular');
const fFecha = document.getElementById('fechaNacimiento');
const fAreaInteres = document.getElementById('areaInteres');
const fTipoProg = document.getElementById('tipoPrograma');
const fPrograma = document.getElementById('programa');
const fMedio = document.getElementById('medioConocimiento');

// Referencias a spans de confirmación
const cArea = document.getElementById('confirmArea');
const cNombre = document.getElementById('confirmNombre');
const cDni = document.getElementById('confirmDni');
const cCorreo = document.getElementById('confirmCorreo');
const cCelular = document.getElementById('confirmCelular');
const cFecha = document.getElementById('confirmFecha');
const cPrograma = document.getElementById('confirmPrograma');

const cbTerminos = document.getElementById('aceptoTerminos');

//--- SISTEMA DE CONFIGURACIÓN DINÁMICA (CONSOLIDADO) ---
let appConfig = { unidades: [], tipos: [], programas: [] };
let selectedAreaName = null;
let selectedTipoId = null;

document.addEventListener('DOMContentLoaded', () => {
    loadFormConfig();
    console.log('Inscripción JS cargado correctamente.');
});

/**
 * Carga masiva de Unidades, Tipos y Programas desde el router central
 */
async function loadFormConfig() {
    try {
        const response = await fetch('api/router.php?action=get_config');
        const result = await response.json();
        
        if (result.success) {
            appConfig = result.config;
            renderTipos();
        } else {
            console.error('Error en API:', result.message);
        }
    } catch (error) {
        console.error('Error de red:', error.message);
    }
}

/**
 * Determina el Área (Ciencias/Ingeniería) de una Unidad por su nombre
 */
function getAreaOfUnidad(unidadId) {
    const unidad = appConfig.unidades.find(u => u.id == unidadId);
    if (!unidad) return 'Ciencias'; // Default
    const nombre = unidad.nombre.toLowerCase();
    
    // Lógica de detección académica
    if (nombre.includes('ingeniería') || nombre.includes('sistemas') || nombre.includes('pesquera') || nombre.includes('industrial')) {
        return 'Ingeniería';
    }
    return 'Ciencias';
}

/**
 * Renderiza dinámicamente los Tipos de Programa basados en el Área seleccionada
 */
function renderTipos() {
    const container = document.getElementById('containerTipos');
    if (!container) return;
    container.innerHTML = '';

    if (!selectedAreaName) {
        container.innerHTML = '<p class="text-gray-500 text-[10px] uppercase tracking-widest text-center py-4">Selecciona un Área de Interés primero</p>';
        return;
    }
    
    // Filtro relacional: Tipos que poseen programas en el área elegida
    const tiposDisponibles = appConfig.tipos.filter(t => {
        return appConfig.programas.some(p => p.id_tipo == t.id && getAreaOfUnidad(p.id_unidad) === selectedAreaName);
    });

    if (tiposDisponibles.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-[10px] uppercase tracking-widest text-center py-4">No hay programas disponibles para esta área</p>';
        return;
    }

    tiposDisponibles.forEach(t => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.onclick = () => selectTipo(t.id, t.nombre);
        btn.className = 'tipo-card group p-6 rounded-2xl border border-white/5 bg-[#0A101D]/40 hover:border-accent/30 hover:bg-[#0A101D]/60 transition-all flex flex-col items-center gap-3';
        btn.setAttribute('data-id', t.id);
        if (selectedTipoId == t.id) btn.classList.add('selected');
        
        btn.innerHTML = `
            <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-500 group-hover:text-accent transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"></path></svg>
            </div>
            <span class="text-sm font-semibold tracking-wide text-gray-400 group-hover:text-white transition-colors">${t.nombre}</span>
        `;
        container.appendChild(btn);
    });
}

/**
 * Selecciona el Área y dispara el re-renderizado de tipos y programas
 */
function selectArea(area) {
    selectedAreaName = area;
    if(fAreaInteres) fAreaInteres.value = area;
    selectedTipoId = null; 
    if(fTipoProg) fTipoProg.value = '';
    if(fPrograma) fPrograma.value = '';
    
    document.querySelectorAll('.area-card').forEach(card => {
        card.classList.toggle('selected', card.getAttribute('data-value') === area);
    });
    
    renderTipos();
    filterPrograms();
}

function selectTipo(id, nombre) {
    selectedTipoId = id;
    if(fTipoProg) fTipoProg.value = nombre;
    document.querySelectorAll('.tipo-card').forEach(card => {
        card.classList.toggle('selected', card.getAttribute('data-id') == id);
    });
    filterPrograms();
}

/**
 * Filtro multicapa para el buscador de programas
 */
function filterPrograms() {
    const query = document.getElementById('progSearch').value.toLowerCase();
    
    const filtered = appConfig.programas.filter(p => {
        const matchesTipo = selectedTipoId ? p.id_tipo == selectedTipoId : true;
        const matchesArea = selectedAreaName ? getAreaOfUnidad(p.id_unidad) === selectedAreaName : true;
        const matchesSearch = p.nombre.toLowerCase().includes(query);
        return matchesTipo && matchesArea && matchesSearch;
    });
    
    renderProgramList(filtered);
}

/**
 * Renderiza la lista scrollable de programas con resolución de Facultad
 */
function renderProgramList(list) {
    const container = document.getElementById('progList');
    const counter = document.getElementById('progCounter');
    const inputHidden = document.getElementById('programa');
    
    if (!container) return;
    
    container.innerHTML = '';
    if(counter) counter.textContent = `${list.length} programas`;

    if (list.length === 0) {
        container.innerHTML = `
            <div class="flex flex-col items-center justify-center py-12 opacity-40">
                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-[10px] uppercase tracking-widest text-center">Sin resultados para esta selección</p>
            </div>`;
        return;
    }

    list.forEach(prog => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `w-full text-left px-4 py-3 rounded-xl hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 group flex items-center justify-between ${inputHidden.value === prog.nombre ? 'bg-blue-500/10 border-blue-500/30' : ''}`;
        btn.onclick = () => {
            inputHidden.value = prog.nombre;
            
            const facultad = appConfig.unidades.find(u => u.id == prog.id_unidad);
            if (facultad) {
                const label = document.getElementById('facultyLabel');
                if(label) label.classList.remove('hidden');
                const display = document.getElementById('facultadDisplay');
                if(display) display.textContent = facultad.nombre;
            }
            
            renderProgramList(list);
        };

        const isSelected = inputHidden.value === prog.nombre;
        btn.innerHTML = `
            <span class="text-sm ${isSelected ? 'text-blue-400 font-semibold' : 'text-gray-400 font-light'} group-hover:text-white transition-colors">${prog.nombre}</span>
            ${isSelected ? '<svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' : ''}
        `;
        container.appendChild(btn);
    });
}

function selectMedio(medio) {
    if(fMedio) fMedio.value = medio;
    document.querySelectorAll('.medio-card').forEach(card => {
        card.classList.toggle('selected', card.getAttribute('data-value') === medio);
    });
}

/**
 * SISTEMA DE MODAL DE VALIDACIÓN (Alert Replacement)
 */
let currentValidationTarget = null;

function showValidationModal(message, targetId) {
    currentValidationTarget = targetId;
    const modal = document.getElementById('validationModal');
    const content = document.getElementById('validationModalContent');
    const msgText = document.getElementById('validationMsg');
    
    if(!modal || !msgText) return;

    msgText.textContent = message;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');
        if(content) content.classList.remove('scale-95', 'opacity-0');
        if(content) content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeValidationModal() {
    const modal = document.getElementById('validationModal');
    const content = document.getElementById('validationModalContent');
    
    if(!modal) return;

    modal.classList.remove('opacity-100');
    modal.classList.add('opacity-0');
    if(content) content.classList.remove('scale-100', 'opacity-100');
    if(content) content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        
        if (currentValidationTarget) {
            const target = document.getElementById(currentValidationTarget);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if(currentValidationTarget === 'progSearch') target.focus();
            }
        }
    }, 300);
}

/**
 * VERIFICACIÓN Y TRANSICIÓN DE PASOS
 */
function verifyData() {
    let form = document.getElementById('inscripcionForm');
    
    // Validaciones Manuales de Lógica Académica
    if (!fAreaInteres.value) {
        showValidationModal('Por favor, selecciona un Área de Interés para continuar.', 'selectorArea');
        return;
    }
    if (!fTipoProg.value) {
        showValidationModal('Por favor, selecciona un Tipo de Programa.', 'containerTipos');
        return;
    }
    if (!fPrograma.value) {
        showValidationModal('Por favor, selecciona un Programa de la lista.', 'progSearch');
        return;
    }
    if (!fMedio.value) {
        showValidationModal('Por favor, selecciona cómo te enteraste de nosotros.', 'selectorMedio');
        return;
    }

    // Validación HTML5 (Campos de texto)
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    // Llenado de Resumen de Step 2
    cArea.textContent = fAreaInteres.value;
    cNombre.textContent = fNombres.value + ' ' + fApellidos.value;
    cDni.textContent = fDni.value;
    cCorreo.textContent = fCorreo.value;
    cCelular.textContent = fCelular.value;
    document.getElementById('confirmFacultad').textContent = document.getElementById('facultadDisplay').textContent;
    
    if(fFecha.value) {
        const dateParts = fFecha.value.split('-');
        cFecha.textContent = dateParts.length === 3 ? `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}` : fFecha.value;
    }
    
    cPrograma.textContent = fTipoProg.value + ' en ' + fPrograma.value.replace('Maestría en ', '').replace('Doctorado en ', '').replace('Especialidad en ', '');

    // Animación de Salida Step 1
    step1.classList.remove('opacity-100');
    step1.classList.add('opacity-0');
    
    setTimeout(() => {
        step1.classList.remove('block');
        step1.classList.add('hidden');
        
        step2.classList.remove('hidden');
        step2.classList.add('block');
        
        setTimeout(() => {
            step2.classList.remove('opacity-0');
            step2.classList.add('opacity-100');
            
            const yOffset = -100;
            const y = scrollTarget.getBoundingClientRect().top + window.pageYOffset + yOffset;
            window.scrollTo({top: y, behavior: 'smooth'});
        }, 50);
    }, 500);
}

function goBack() {
    step2.classList.remove('opacity-100');
    step2.classList.add('opacity-0');
    
    setTimeout(() => {
        step2.classList.remove('block');
        step2.classList.add('hidden');
        
        step1.classList.remove('hidden');
        step1.classList.add('block');
        
        setTimeout(() => {
            step1.classList.remove('opacity-0');
            step1.classList.add('opacity-100');
        }, 50);
    }, 500);
}

/**
 * ENVÍO FINAL RELACIONAL (PHP -> GAS)
 */
async function submitForm() {
    if(!cbTerminos.checked) {
        showValidationModal('Por favor, acepte los términos y condiciones, así como la política de privacidad, para continuar.', 'aceptoTerminos');
        return;
    }

    const btnSubmit = document.getElementById('btnSubmit');
    const originalText = btnSubmit.innerHTML;
    
    btnSubmit.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Procesando...`;
    btnSubmit.disabled = true;

    const progObj = appConfig.programas.find(p => p.nombre === fPrograma.value);
    const idPrograma = progObj ? progObj.id : null;

    const formData = {
        action: 'save_inscription',
        nombre: fNombres.value,
        apellidos: fApellidos.value,
        email: fCorreo.value,
        dni: fDni.value,
        celular: fCelular.value,
        fechaNacimiento: fFecha.value,
        areaInteres: fAreaInteres.value,
        tipoPrograma: fTipoProg.value,
        idPrograma: idPrograma,
        programaNombre: fPrograma.value,
        unidad: document.getElementById('facultadDisplay').textContent,
        medioConocimiento: fMedio.value
    };

    try {
        const response = await fetch('api/router.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            const modal = document.getElementById('successModal');
            const modalContent = document.getElementById('successModalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                if(modalContent) modalContent.classList.remove('scale-90', 'opacity-0');
                if(modalContent) modalContent.classList.add('scale-100', 'opacity-100');
            }, 50);
        } else {
            alert('Error al procesar la inscripción: ' + (result.error || result.message));
            btnSubmit.innerHTML = originalText;
            btnSubmit.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error crítico de conexión. Por favor, intente más tarde.');
        btnSubmit.innerHTML = originalText;
        btnSubmit.disabled = false;
    }
}
