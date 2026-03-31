import { ref } from 'vue';
import { getCsrfToken } from './useAuth';

export function useIntakeGenerators(form) {
    const selectedSector = ref('');
    const customSector = ref('');
    const isGenerating = ref(false);
    const generationError = ref('');
    const generationSuccess = ref('');
    const isGeneratingSocialPurpose = ref(false);
    const socialPurposeError = ref('');
    const socialPurposeSuccess = ref('');

    async function generateCompanyNames() {
        generationError.value = '';
        generationSuccess.value = '';

        const giro = selectedSector.value === 'Otro' ? customSector.value.trim() : selectedSector.value;
        if (!giro) {
            generationError.value = 'Selecciona un giro antes de generar nombres.';
            return;
        }

        const token = getCsrfToken();
        if (!token) {
            generationError.value = 'No se encontró token de seguridad para generar nombres.';
            return;
        }

        isGenerating.value = true;

        try {
            const response = await fetch('/api/company-name-suggestions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ giro }),
            });

            const data = await response.json();
            if (!response.ok) {
                generationError.value = data.message || 'No fue posible generar sugerencias.';
                return;
            }

            const suggestions = Array.isArray(data.suggestions) ? data.suggestions : [];
            if (suggestions.length < 3) {
                generationError.value = 'No se obtuvieron suficientes sugerencias. Intenta nuevamente.';
                return;
            }

            form.nombre1 = suggestions[0] || form.nombre1;
            form.nombre2 = suggestions[1] || form.nombre2;
            form.nombre3 = suggestions[2] || form.nombre3;
            generationSuccess.value = 'Se generaron 3 opciones de nombre correctamente.';
        } catch {
            generationError.value = 'Error de conexión al generar nombres.';
        } finally {
            isGenerating.value = false;
        }
    }

    async function generateSocialPurpose() {
        socialPurposeError.value = '';
        socialPurposeSuccess.value = '';

        const actividad = String(form.actividadPrincipal || '').trim();
        if (!actividad) {
            socialPurposeError.value = 'Escribe primero la actividad principal para generar el objeto social.';
            return;
        }

        const token = getCsrfToken();
        if (!token) {
            socialPurposeError.value = 'No se encontró token de seguridad para generar el objeto social.';
            return;
        }

        isGeneratingSocialPurpose.value = true;

        try {
            const response = await fetch('/api/company-social-purpose', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ actividad }),
            });

            const data = await response.json();
            if (!response.ok) {
                socialPurposeError.value = data.message || 'No fue posible generar el objeto social.';
                return;
            }

            const generatedText = String(data.socialPurpose || '').trim();
            if (!generatedText) {
                socialPurposeError.value = 'No se obtuvo una sugerencia válida. Intenta nuevamente.';
                return;
            }

            form.objetoSocial = generatedText;
            socialPurposeSuccess.value = 'Objeto social generado correctamente. Puedes editarlo si lo necesitas.';
        } catch {
            socialPurposeError.value = 'Error de conexión al generar el objeto social.';
        } finally {
            isGeneratingSocialPurpose.value = false;
        }
    }

    return {
        selectedSector,
        customSector,
        isGenerating,
        generationError,
        generationSuccess,
        isGeneratingSocialPurpose,
        socialPurposeError,
        socialPurposeSuccess,
        generateCompanyNames,
        generateSocialPurpose,
    };
}
