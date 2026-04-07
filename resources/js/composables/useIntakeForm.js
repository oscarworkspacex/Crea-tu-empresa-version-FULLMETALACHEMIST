import { computed, reactive, ref, watch } from 'vue';
import { powers, societyOptions, socioDocUploads, socioTextFieldConfig } from '../constants/intakeOptions';

function createSocio() {
    return {
        tipo: 'pf_mex',
        nombre: '',
        estadoCivil: '',
        ocupacion: '',
        lugarNacimiento: '',
        direccion: '',
        email: '',
        telefono: '',
        rfc: '',
        curp: '',
        documentos: {},
    };
}

export function useIntakeForm() {
    const form = reactive({
        proyectoNombre: '',
        nombre1: '',
        nombre2: '',
        nombre3: '',
        tipoSociedad: 'sacv',
        domicilio: '',
        duracion: 'indefinida',
        aniosDuracion: null,
        capitalTotal: null,
        adminTipo: 'unico',
        adminUnicoNombre: '',
        adminPoderes: [],
        tieneApoderados: false,
        limitacionPoderes: 'sin_limitaciones',
        comisarioNombre: '',
        actividadPrincipal: '',
        objetoSocial: '',
    });

    const capitalRows = ref([{ nombre: '', partes: 0, valor: 0 }]);
    const socios = ref([createSocio()]);
    const representantes = ref([{ nombre: '', poderes: [] }]);

    const consejoIntegrantes = ref([
        { cargo: 'Presidente', nombre: '' },
        { cargo: 'Secretario', nombre: '' },
    ]);

    const comisarios = ref([{ cargo: 'Comisario', nombre: '' }]);

    const partnerLabel = computed(() => {
        if (['sa', 'sacv', 'sapi', 'sapicv'].includes(form.tipoSociedad)) return 'Accionista';
        if (form.tipoSociedad === 'ac') return 'Asociado';
        return 'Socio';
    });

    const needsComisario = computed(() => ['sa', 'sacv', 'sapi', 'sapicv'].includes(form.tipoSociedad));

    watch(comisarios, (items) => {
        form.comisarioNombre = items[0]?.nombre || '';
    }, { deep: true, immediate: true });

    function rowPercent(valor) {
        const total = Number(form.capitalTotal) || 0;
        if (!total || !valor) return 0;
        return ((Number(valor) / total) * 100).toFixed(2);
    }

    function addCapitalRow() {
        capitalRows.value.push({
            nombre: '',
            partes: 0,
            valor: 0,
        });
    }

    function removeCapitalRow(idx) {
        if (capitalRows.value.length === 1) return;
        capitalRows.value.splice(idx, 1);
    }

    function addSocio() {
        socios.value.push(createSocio());
    }

    function removeSocio(idx) {
        if (socios.value.length === 1) return;
        socios.value.splice(idx, 1);
    }

    function addRepresentante() {
        representantes.value.push({ nombre: '', poderes: [] });
    }

    function removeRepresentante(idx) {
        if (representantes.value.length === 1) return;
        representantes.value.splice(idx, 1);
    }

    function addConsejoIntegrante() {
        consejoIntegrantes.value.push({ cargo: '', nombre: '' });
    }

    function removeConsejoIntegrante(idx) {
        if (consejoIntegrantes.value.length <= 1) return;
        consejoIntegrantes.value.splice(idx, 1);
    }

    function addComisario() {
        comisarios.value.push({ cargo: 'Comisario', nombre: '' });
    }

    function removeComisario(idx) {
        if (comisarios.value.length <= 1) return;
        comisarios.value.splice(idx, 1);
    }

    function hydrateFromData(data) {
        if (!data) return;
        const formKeys = Object.keys(form);
        formKeys.forEach((key) => {
            if (data[key] !== undefined) {
                form[key] = data[key];
            }
        });
        if (Array.isArray(data.capitalRows)) capitalRows.value = data.capitalRows;
        if (Array.isArray(data.socios)) socios.value = data.socios;
        if (Array.isArray(data.representantes)) representantes.value = data.representantes;
        if (Array.isArray(data.consejoIntegrantes)) consejoIntegrantes.value = data.consejoIntegrantes;
        if (Array.isArray(data.comisarios)) comisarios.value = data.comisarios;
    }

    return {
        form,
        capitalRows,
        socios,
        representantes,
        consejoIntegrantes,
        comisarios,
        socioDocUploads,
        socioTextFieldConfig,
        powers,
        societyOptions,
        partnerLabel,
        needsComisario,
        rowPercent,
        addCapitalRow,
        removeCapitalRow,
        addSocio,
        removeSocio,
        addRepresentante,
        removeRepresentante,
        addConsejoIntegrante,
        removeConsejoIntegrante,
        addComisario,
        removeComisario,
        hydrateFromData,
    };
}
