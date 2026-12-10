<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\UserRepositoryInterface;
class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $users = $this->userRepository->getAllActiveUsers();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'status'    => 'required|in:Active,Inactive',
        ]);

        $this->userRepository->createUser($validated);

        return redirect()->route('users.index')
            ->with('success', 'User added to directory successfully!');
    }

    public function edit($id)
    {
        $user = $this->userRepository->findUserById($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $id,
            'status'    => 'required|in:Active,Inactive',
        ]);

        $this->userRepository->updateUser($id, $validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    // Soft Delete method (Uses PATCH, refuses DELETE)
    public function archive($id)
    {
        $this->userRepository->softDeleteUser($id);

        return redirect()->route('users.index')
            ->with('success', 'User archived (soft deleted) successfully!');
    }
}