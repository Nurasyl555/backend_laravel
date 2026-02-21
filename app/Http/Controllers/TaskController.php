<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() {
        $data = [
          'title' => 'My first page in LAraver',
          'items' => ['learn php', 'learn Laravel', 'learn doccker']
        ];

        return view('task', $data);
    }
}
