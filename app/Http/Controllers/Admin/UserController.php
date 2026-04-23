<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Liste des utilisateurs
     */
    public function index()
    {
        $users = $this->userService->getAll();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Formulaire création utilisateur
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Enregistrement utilisateur
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,juge,greffier,user',
        ]);

        $data['password'] = Hash::make($data['password']);

        $this->userService->createUser($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur créé avec succès');
    }

    /**
     * Détails utilisateur
     */
    public function show($id)
    {
        $user = $this->userService->findUser($id);

        abort_if(!$user, 404);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Formulaire édition
     */
    public function edit($id)
    {
        $user = $this->userService->findUser($id);

        abort_if(!$user, 404);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mise à jour utilisateur
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'sometimes|in:admin,juge,greffier,user',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $this->userService->updateUser($id, $data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur mis à jour avec succès');
    }

    /**
     * Suppression utilisateur
     */
    public function destroy($id)
    {
        $this->userService->deleteUser($id);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès');
    }
}