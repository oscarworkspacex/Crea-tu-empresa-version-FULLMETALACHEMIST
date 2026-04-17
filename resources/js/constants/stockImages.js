/**
 * Imágenes stock premium utilizadas en la landing y en secciones marketing.
 * Usamos Unsplash hotlinking (licencia libre, permitido para sitios web).
 * Los parámetros w/q/auto son de su API de optimización.
 *
 * Si en el futuro se quieren auto-hostear, basta descargar cada URL y
 * reemplazar aquí por el import local (`new URL('../../images/...', import.meta.url)`).
 */

const u = (id, w = 1600) => `https://images.unsplash.com/${id}?auto=format&fit=crop&w=${w}&q=80`;

export const heroMockupSlides = [
    {
        key: 'founders',
        title: 'Tres emprendedores, una empresa lista',
        image: u('photo-1556761175-5973dc0f32e7', 900),
        caption: 'Enfoque total en crecer, nada de filas.',
    },
    {
        key: 'dashboard',
        title: 'Sigue tu proceso en vivo',
        image: u('photo-1551288049-bebda4e38f71', 900),
        caption: 'Cada paso visible, sin llamadas.',
    },
    {
        key: 'office',
        title: 'Operando en días, no en meses',
        image: u('photo-1600880292203-757bb62b4baf', 900),
        caption: 'Tu marca, facturando más rápido.',
    },
];

export const imageCarousel = [
    {
        key: 'team-collab',
        src: u('photo-1522071820081-009f0129c71c', 1600),
        alt: 'Equipo colaborando en una oficina moderna',
        label: 'Fundadores reales',
    },
    {
        key: 'desk-planning',
        src: u('photo-1600880292089-90a7e086ee0c', 1600),
        alt: 'Planificación de un negocio en escritorio minimalista',
        label: 'Planeación con claridad',
    },
    {
        key: 'glass-office',
        src: u('photo-1497366754035-f200968a6e72', 1600),
        alt: 'Oficina corporativa premium con luz natural',
        label: 'Sedes profesionales',
    },
    {
        key: 'signing',
        src: u('photo-1450101499163-c8848c66ca85', 1600),
        alt: 'Firma de documentos corporativos',
        label: 'Trámites sin fricción',
    },
    {
        key: 'handshake',
        src: u('photo-1556761175-b413da4baf72', 1600),
        alt: 'Socios cerrando un acuerdo',
        label: 'Tu empresa con socios',
    },
    {
        key: 'laptop-data',
        src: u('photo-1460925895917-afdab827c52f', 1600),
        alt: 'Dashboard en laptop con métricas',
        label: 'Visibilidad completa',
    },
];

export const testimonialAvatars = {
    ana:    u('photo-1544005313-94ddf0286df2', 200),
    luis:   u('photo-1507003211169-0a1dd7228f2d', 200),
    carla:  u('photo-1487412720507-e7ab37603c6f', 200),
    miguel: u('photo-1568602471122-7832951cc4c5', 200),
};

export const sectionBackgrounds = {
    abstract: u('photo-1618005182384-a83a8bd57fbe', 1920),
    marble:   u('photo-1615800098779-1be32e60cca3', 1920),
};
