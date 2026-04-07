<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $authUser = $request->user();

        if (!$authUser || !$authUser->hasAnyRole(['admin', 'reviewer'])) {
            abort(403);
        }

        $role = $request->query('role', 'all');

        $query = User::query()->with('roles')->withCount('intakeSubmissions');

        if ($role === 'reviewer') {
            $query->role('reviewer');
        } elseif ($role === 'user') {
            $query->role('user');
        } elseif ($role === 'admin') {
            $query->role('admin');
        }

        $users = $query->latest()
            ->paginate(20)
            ->through(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->pluck('name')->first() ?? 'user',
                'submissions_count' => $user->intake_submissions_count,
                'created_at' => $user->created_at->format('d/m/Y'),
            ]);

        return response()->json($users);
    }

    public function store(Request $request): JsonResponse
    {
        $authUser = $request->user();

        if (!$authUser || !$authUser->hasRole('admin')) {
            abort(403, 'Solo el administrador puede crear revisores.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $user->assignRole('reviewer');

        return response()->json([
            'success' => true,
            'message' => 'Revisor creado correctamente.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'reviewer',
                'submissions_count' => 0,
                'created_at' => $user->created_at->format('d/m/Y'),
            ],
        ], 201);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $authUser = $request->user();

        if (!$authUser || !$authUser->hasRole('admin')) {
            abort(403, 'Solo el administrador puede eliminar usuarios.');
        }

        if ($user->id === $authUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar tu propia cuenta.',
            ], 422);
        }

        if ($user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar la cuenta de administrador.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado correctamente.',
        ]);
    }
}
