export const businessSectors = [
    'Tecnología',
    'Comercio electrónico',
    'Servicios legales',
    'Construcción',
    'Alimentos y bebidas',
    'Salud',
    'Educación',
    'Logística y transporte',
    'Bienes raíces',
    'Marketing y publicidad',
];

export const societyOptions = [
    {
        value: 'sa',
        label: 'Sociedad Anónima (S.A.)',
        help: 'Estructura tradicional por acciones y formalidades corporativas.',
        description: 'Sociedad mercantil integrada por accionistas cuya responsabilidad se limita al pago de sus acciones. El capital social se representa mediante acciones que pueden transmitirse, lo que facilita la incorporación de inversionistas. Su funcionamiento requiere cumplir con formalidades corporativas como asambleas y órganos de administración.',
    },
    {
        value: 'sacv',
        label: 'Sociedad Anónima de Capital Variable (S.A. de C.V.)',
        help: 'Mayor flexibilidad financiera en aumentos o disminuciones de capital.',
        description: 'Es una sociedad anónima que adopta la modalidad de capital variable, lo que permite aumentar o disminuir el capital social con mayor facilidad, sin reformar constantemente el acta constitutiva. Mantiene la misma estructura corporativa de la S.A., pero con mayor flexibilidad financiera.',
    },
    {
        value: 'sapi',
        label: 'Sociedad Anónima Promotora de Inversión (S.A.P.I.)',
        help: 'Facilita inversión y acuerdos corporativos flexibles.',
        description: 'Tipo de sociedad que permite mayor flexibilidad en la organización corporativa y en los acuerdos entre accionistas, facilitando la entrada de inversionistas. Es utilizada comúnmente por empresas en crecimiento o proyectos que buscan financiamiento.',
    },
    {
        value: 'sapicv',
        label: 'Sociedad Anónima Promotora de Inversión de Capital Variable (S.A.P.I. de C.V.)',
        help: 'Atrae inversión con mayor flexibilidad en capital.',
        description: 'Es una S.A.P.I. que adopta la modalidad de capital variable, lo que permite modificar el capital social con mayor facilidad. Combina mecanismos para atraer inversión con flexibilidad financiera.',
    },
    {
        value: 'srl',
        label: 'Sociedad de Responsabilidad Limitada (S. de R.L.)',
        help: 'Responsabilidad limitada al monto de las aportaciones.',
        description: 'Sociedad mercantil integrada por socios cuya responsabilidad se limita al monto de sus aportaciones. El capital se divide en partes sociales y la entrada de nuevos socios o la transmisión de participaciones suele requerir la aprobación de los demás socios. Es común en empresas con pocos participantes.',
    },
    {
        value: 'srlcv',
        label: 'Sociedad de Responsabilidad Limitada de Capital Variable (S. de R.L. de C.V.)',
        help: 'Combina control entre socios con capital variable.',
        description: 'Es una sociedad de responsabilidad limitada que permite modificar el capital social de forma más flexible al adoptar la modalidad de capital variable. Conserva la estructura de control entre socios y las restricciones en la transmisión de partes sociales.',
    },
    {
        value: 'sc',
        label: 'Sociedad Civil (S.C.)',
        help: 'Figura jurídica común para servicios profesionales.',
        description: 'Figura jurídica utilizada principalmente para la prestación de servicios profesionales. Los socios aportan trabajo o recursos para realizar una actividad común y comparten los beneficios conforme a lo establecido en el contrato social.',
    },
    {
        value: 'ac',
        label: 'Asociación Civil (A.C.)',
        help: 'Orientada a fines sociales, culturales o educativos sin lucro.',
        description: 'Persona moral constituida por asociados que se reúnen para realizar actividades de carácter social, cultural, educativo o similar sin fines de lucro, por lo que las utilidades no se distribuyen entre sus miembros.',
    },
];

export const powers = [
    'Pleitos y cobranzas',
    'Pleitos y cobranzas en materia laboral',
    'Actos de administración',
    'Actos de administración en materia laboral',
    'Actos de dominio',
    'Suscribir y otorgar títulos y operaciones de crédito',
    'Para garantizar en nombre de la sociedad',
    'Para otorgar y revocar poderes generales y especiales',
];

export const socioTextFieldConfig = [
    { key: 'estadoCivil', placeholder: 'Estado civil', types: ['pf_mex', 'pf_ext', 'pm_mex', 'pm_ext'] },
    { key: 'ocupacion', placeholder: 'Ocupación', types: ['pf_mex', 'pf_ext', 'pm_mex', 'pm_ext'] },
    { key: 'lugarNacimiento', placeholder: 'Lugar de nacimiento', types: ['pf_mex', 'pf_ext', 'pm_mex', 'pm_ext'] },
    { key: 'direccion', placeholder: 'Dirección', types: ['pf_mex', 'pf_ext', 'pm_mex'] },
    { key: 'email', placeholder: 'Correo electrónico', inputType: 'email', types: ['pf_mex', 'pf_ext', 'pm_mex', 'pm_ext'] },
    { key: 'telefono', placeholder: 'Teléfono', inputType: 'tel', types: ['pf_mex', 'pf_ext', 'pm_mex', 'pm_ext'] },
    { key: 'rfc', placeholder: 'RFC', types: ['pf_mex', 'pf_ext'] },
    { key: 'curp', placeholder: 'CURP', types: ['pf_mex', 'pf_ext'] },
];

export const socioDocUploads = {
    pf_mex: [
        { key: 'identificacion', label: 'Identificación oficial', tooltip: 'INE o pasaporte' },
        { key: 'comprobanteDomicilio', label: 'Comprobante de domicilio', tooltip: 'Vigencia no mayor a tres meses y debe estar a nombre del socio' },
        { key: 'constanciaFiscal', label: 'Constancia de Situación Fiscal', tooltip: 'Vigencia no mayor a tres meses' },
        { key: 'curpDoc', label: 'CURP', tooltip: '' },
    ],
    pf_ext: [
        { key: 'identificacion', label: 'Identificación oficial', tooltip: 'Tarjeta de residente permanente o temporal y/o pasaporte' },
        { key: 'comprobanteDomicilio', label: 'Comprobante de domicilio', tooltip: 'Vigencia no mayor a tres meses, a nombre del socio; recibo de gas o luz' },
        { key: 'rfcDoc', label: 'RFC', tooltip: 'Documento equivalente emitido por gobierno de su residencia fiscal en el que conste su número de identificación fiscal' },
        { key: 'curpDoc', label: 'CURP', tooltip: 'Documento equivalente emitido por el seguro social de su país, en donde conste su número de seguridad social' },
    ],
    pm_mex: [
        { key: 'actaConstitutiva', label: 'Acta constitutiva con boleta de inscripción', tooltip: '' },
        { key: 'protocolizaciones', label: 'Protocolizaciones donde consten modificaciones a la estructura inicial de la sociedad', tooltip: '' },
        { key: 'constanciaFiscalMoral', label: 'Constancia de Situación Fiscal de la persona moral', tooltip: '' },
        { key: 'constanciaFiscalRepLegal', label: 'Constancia de Situación Fiscal de su Representante Legal', tooltip: '' },
        { key: 'comprobanteDomicilioMoral', label: 'Comprobante de domicilio de la persona moral o de su Representante Legal', tooltip: '' },
        { key: 'identificacionRepLegal', label: 'Identificación oficial del Representante Legal', tooltip: 'INE o pasaporte' },
        { key: 'instrumentoNotarial', label: 'Instrumento notarial en el que conste la personalidad del Representante Legal', tooltip: '' },
        { key: 'curpRepLegal', label: 'CURP del Representante Legal', tooltip: '' },
        { key: 'comprobanteDomicilioSocio', label: 'Comprobante de domicilio del socio', tooltip: 'Vigencia no mayor a tres meses, a nombre del socio; recibo de gas o luz' },
    ],
    pm_ext: [
        { key: 'actaConstitutiva', label: 'Acta constitutiva o estatutos sociales', tooltip: 'Apostillada o legalizada y traducida por perito autorizado' },
        { key: 'protocolizaciones', label: 'Protocolizaciones donde consten modificaciones a la estructura inicial de la sociedad', tooltip: 'Apostillada o legalizada y traducida por perito autorizado' },
        { key: 'rfcMoral', label: 'RFC de la persona moral', tooltip: 'Documento equivalente emitido por gobierno de su residencia fiscal en el que conste su número de identificación fiscal' },
        { key: 'rfcRepLegal', label: 'RFC del Representante Legal de la sociedad', tooltip: 'Documento equivalente emitido por gobierno de su residencia fiscal en el que conste su número de identificación fiscal' },
        { key: 'comprobanteDomicilioSociedad', label: 'Comprobante de domicilio a nombre de la sociedad', tooltip: 'Vigencia no mayor a tres meses; recibo de gas o luz' },
        { key: 'comprobanteDomicilioRepLegal', label: 'Comprobante de domicilio a nombre del Representante Legal', tooltip: 'Vigencia no mayor a tres meses; recibo de gas o luz' },
        { key: 'identificacionRepLegal', label: 'Identificación oficial del Representante Legal', tooltip: 'Tarjeta de residente permanente o temporal y/o pasaporte' },
        { key: 'personalidadRepLegal', label: 'Documento que acredite la personalidad del Representante Legal', tooltip: 'Apostillada o legalizada y traducida por perito autorizado' },
        { key: 'curpRepLegal', label: 'CURP del Representante Legal', tooltip: 'Documento equivalente emitido por el seguro social de su país, en donde conste su número de seguridad social' },
    ],
};
