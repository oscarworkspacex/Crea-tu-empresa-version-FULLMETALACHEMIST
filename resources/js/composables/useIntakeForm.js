import { computed, reactive, ref } from 'vue';
import { docsByType, powers, societyOptions } from '../constants/intakeOptions';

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
        documentos: {
            nombre: null,
            direccion: null,
            rfc: null,
            curp: null,
        },
    };
}

export function useIntakeForm() {
    const form = reactive({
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
        consejoPresidente: '',
        consejoSecretario: '',
        tieneApoderados: false,
        comisarioNombre: '',
        actividadPrincipal: '',
        objetoSocial: '',
    });

    const capitalRows = ref([{ nombre: 'Socio 1', partes: 0, valor: 0 }]);
    const socios = ref([createSocio()]);
    const representantes = ref([{ nombre: '', poderes: [] }]);

    const partnerLabel = computed(() => {
        if (['sa', 'sacv', 'sapi', 'sapicv'].includes(form.tipoSociedad)) return 'Accionista';
        if (form.tipoSociedad === 'ac') return 'Asociado';
        return 'Socio';
    });

    const needsComisario = computed(() => ['sa', 'sacv', 'sapi', 'sapicv'].includes(form.tipoSociedad));

    function rowPercent(valor) {
        const total = Number(form.capitalTotal) || 0;
        if (!total || !valor) return 0;
        return ((Number(valor) / total) * 100).toFixed(2);
    }

    function addCapitalRow() {
        capitalRows.value.push({
            nombre: `${partnerLabel.value} ${capitalRows.value.length + 1}`,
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

    function getRfcPlaceholder(tipo) {
        if (tipo === 'pf_ext') {
            return 'RFC (documento equivalente emitido por el gobierno de su residencia fiscal en el que conste su número de identificación fiscal)';
        }
        if (tipo === 'pm_ext') {
            return 'RFC empresa/representante (documento equivalente de residencia fiscal)';
        }
        return 'RFC (CSF vigente)';
    }

    function getCurpPlaceholder(tipo) {
        if (tipo === 'pf_ext' || tipo === 'pm_ext') {
            return 'CURP (documento equivalente de seguridad social de su país)';
        }
        return 'CURP';
    }

    return {
        form,
        capitalRows,
        socios,
        representantes,
        docsByType,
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
        getRfcPlaceholder,
        getCurpPlaceholder,
    };
}
