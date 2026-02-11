<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateUser;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    
    protected $repository;

    public function __construct(User $users)
    {
        $this->repository = $users;

    }

    public function index()
    {
        $users = $this->repository->paginate();

        return view('admin.pages.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.pages.users.create');
    }

    public function store(StoreUpdateUser $request)
    {
    	$data = $request->all();
        $data['password'] = bcrypt($data['password']);
       $this->repository->create($data);
       $users = $this->repository->paginate();
       return view('admin.pages.users.index', compact('users'));
    }
}
