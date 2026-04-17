export const TOTAL_TRACKING_STEPS = 8;

export function progressPercent(step) {
    const s = Math.min(step ?? 0, TOTAL_TRACKING_STEPS);
    return `${Math.round((s / TOTAL_TRACKING_STEPS) * 100)}%`;
}

export function stepClass(stepNum, currentStep) {
    if (stepNum < currentStep) return 'bg-gradient-to-br from-emerald-500 to-emerald-400 text-white shadow-md shadow-emerald-500/30';
    if (stepNum === currentStep) return 'bg-gradient-to-br from-indigo-600 to-cyan-500 text-white ring-4 ring-blue-500/15 shadow-lg shadow-blue-600/30';
    return 'bg-slate-100 text-slate-400';
}

export function stepCircleClass(stepNum, currentStep) {
    if (stepNum < currentStep) return 'bg-amber-500 border-amber-500 text-white shadow-lg shadow-amber-500/30';
    if (stepNum === currentStep) return 'bg-amber-500 border-amber-500 text-white shadow-lg shadow-amber-500/30 ring-4 ring-amber-100';
    return 'bg-white border-slate-300 text-slate-400';
}

export function logIconClass(action) {
    if (action === 'avanzó') return 'bg-emerald-100 text-emerald-600';
    if (action === 'retrocedió') return 'bg-amber-100 text-amber-600';
    return 'bg-slate-100 text-slate-500';
}

export function actionBorderClass(type) {
    if (type === 'payment') return 'border-amber-200 bg-amber-50/50';
    if (type === 'create') return 'border-blue-200 bg-blue-50/50';
    return 'border-slate-200';
}

export function actionIconBg(type) {
    if (type === 'payment') return 'bg-amber-100 text-amber-600';
    if (type === 'create') return 'bg-blue-100 text-blue-600';
    if (type === 'review') return 'bg-indigo-100 text-indigo-600';
    if (type === 'schedule') return 'bg-cyan-100 text-cyan-600';
    return 'bg-slate-100 text-slate-600';
}
