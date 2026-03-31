const WHATSAPP_PHONE_NUMBER = '525657146492';

function openWhatsAppWithMessage(messageText) {
    const message = encodeURIComponent(messageText);
    const url = `https://wa.me/${WHATSAPP_PHONE_NUMBER}?text=${message}`;
    const isMobile = /Android|iPhone|iPad|iPod|Windows Phone|Opera Mini|IEMobile/i.test(navigator.userAgent);

    if (isMobile) {
        window.location.href = url;
        return;
    }

    window.open(url, '_blank', 'noopener,noreferrer');
}

export function contactSupportViaWhatsApp() {
    openWhatsAppWithMessage('Hola, necesito ayuda con soporte de Legal Flow.');
}

export function requestFreeConsultationViaWhatsApp() {
    openWhatsAppWithMessage('Hola, quiero solicitar una consulta gratis para crear mi empresa.');
}
