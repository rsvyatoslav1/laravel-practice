<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $reports = Report::all();
        $statuses = Status::all();
        $users = User::all();
        return view('admin.index', compact('users', 'reports', 'statuses'));
    }
}
