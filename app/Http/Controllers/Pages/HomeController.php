<?php

namespace App\Http\Controllers\Pages;

use App\Models\User;
use App\Models\Thread;
use App\Policies\UserPolicy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $threads = Thread::with(['author', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('home.index', compact('threads'));
    }
}
