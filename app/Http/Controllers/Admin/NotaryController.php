<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotaryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $query = Notary::query()->orderBy('name');

        if ($request->filled('type')) {
            $query->where('type', $request->query('type'));
        }

        $contacts = $query->get()->map(fn (Notary $notary) => [
            'id' => $notary->id,
            'name' => $notary->name,
            'email' => $notary->email,
            'type' => $notary->type,
            'active' => $notary->active,
            'created_at' => $notary->created_at->format('d/m/Y'),
        ]);

        return response()->json(['notaries' => $contacts]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403, 'Solo el administrador puede registrar contactos.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'type' => ['sometimes', 'in:notary,internal'],
        ]);

        $notary = Notary::create($validated);

        $label = $notary->type === 'internal' ? 'Contacto interno' : 'Notaría';

        return response()->json([
            'success' => true,
            'message' => "{$label} registrado correctamente.",
            'notary' => [
                'id' => $notary->id,
                'name' => $notary->name,
                'email' => $notary->email,
                'type' => $notary->type,
                'active' => $notary->active,
                'created_at' => $notary->created_at->format('d/m/Y'),
            ],
        ], 201);
    }

    public function update(Request $request, Notary $notary): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403, 'Solo el administrador puede editar contactos.');
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255'],
            'active' => ['sometimes', 'boolean'],
        ]);

        $notary->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Contacto actualizado correctamente.',
            'notary' => [
                'id' => $notary->id,
                'name' => $notary->name,
                'email' => $notary->email,
                'type' => $notary->type,
                'active' => $notary->active,
                'created_at' => $notary->created_at->format('d/m/Y'),
            ],
        ]);
    }

    public function destroy(Request $request, Notary $notary): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole('admin')) {
            abort(403, 'Solo el administrador puede eliminar contactos.');
        }

        $notary->delete();

        $label = $notary->type === 'internal' ? 'Contacto interno' : 'Notaría';

        return response()->json([
            'success' => true,
            'message' => "{$label} eliminado correctamente.",
        ]);
    }
}
