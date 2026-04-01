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
        description: 'Es una empresa pensada para crecer y atraer inversionistas. Permite dividir la propiedad en acciones que se pueden vender fácilmente. Es formal y genera confianza, aunque requiere mayor organización.',
    },
    {
        value: 'sacv',
        label: 'Sociedad Anónima de Capital Variable (S.A. de C.V.)',
        help: 'Mayor flexibilidad financiera en aumentos o disminuciones de capital.',
        description: 'Es la forma más común de empresa. Mantiene la formalidad de una S.A., pero te permite aumentar o reducir el capital con mayor facilidad, lo que la hace más práctica para crecer.',
    },
    {
        value: 'sapi',
        label: 'Sociedad Anónima Promotora de Inversión (S.A.P.I.)',
        help: 'Facilita inversión y acuerdos corporativos flexibles.',
        description: 'Es ideal si planeas levantar inversión. Permite acuerdos más flexibles entre socios e inversionistas, facilitando la entrada de capital y el crecimiento del negocio.',
    },
    {
        value: 'sapicv',
        label: 'Sociedad Anónima Promotora de Inversión de Capital Variable (S.A.P.I. de C.V.)',
        help: 'Atrae inversión con mayor flexibilidad en capital.',
        description: 'Es la opción más completa para crecer rápido. Combina flexibilidad para inversionistas con facilidad para ajustar el capital. Requiere mayor control, pero te da más herramientas.',
    },
    {
        value: 'srl',
        label: 'Sociedad de Responsabilidad Limitada (S. de R.L.)',
        help: 'Responsabilidad limitada al monto de las aportaciones.',
        description: 'Es ideal para negocios entre pocos socios que quieren mantener el control. Limita la entrada de terceros y es más sencilla de administrar, aunque menos atractiva para inversionistas.',
    },
    {
        value: 'srlcv',
        label: 'Sociedad de Responsabilidad Limitada de Capital Variable (S. de R.L. de C.V.)',
        help: 'Combina control entre socios con capital variable.',
        description: 'Funciona como la S. de R.L., pero con mayor flexibilidad para modificar el capital. Es una buena opción si quieres crecer poco a poco sin perder el control.',
    },
    {
        value: 'sc',
        label: 'Sociedad Civil (S.C.)',
        help: 'Figura jurídica común para servicios profesionales.',
        description: 'Está pensada para profesionales que trabajan juntos (como despachos). Es simple y flexible, pero no es adecuada para actividades comerciales ni para atraer inversión.',
    },
    {
        value: 'ac',
        label: 'Asociación Civil (A.C.)',
        help: 'Orientada a fines sociales, culturales o educativos sin lucro.',
        description: 'Es para proyectos sin fines de lucro. No se reparten ganancias entre los miembros, pero permite operar de forma organizada y acceder a apoyos o beneficios fiscales.',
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
        { key: 'comprobanteDomicilio', label: 'Comprobante de domicilio', tooltip: 'Debe tener una vigencia no mayor a 3 meses y estar a nombre de la persona. Puede ser un estado de cuenta de internet o un recibo de luz.' },
        { key: 'constanciaFiscal', label: 'Constancia de Situación Fiscal', tooltip: 'Vigencia no mayor a tres meses' },
        { key: 'curpDoc', label: 'CURP', tooltip: '' },
    ],
    pf_ext: [
        { key: 'identificacion', label: 'Identificación oficial', tooltip: 'Tarjeta de residente permanente o temporal y/o pasaporte' },
        { key: 'comprobanteDomicilio', label: 'Comprobante de domicilio', tooltip: 'Debe tener una vigencia no mayor a 3 meses y estar a nombre de la persona. Puede ser un recibo de luz o gas.' },
        { key: 'rfcDoc', label: 'RFC', tooltip: 'Documento oficial emitido por la autoridad fiscal de tu país de residencia, donde conste tu número de identificación fiscal.' },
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
