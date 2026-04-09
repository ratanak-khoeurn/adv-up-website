<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // Optional: you can add helper methods for all controllers
    protected function successMessage($message)
    {
        return redirect()->back()->with('status', $message);
    }

    protected function errorMessage($message)
    {
        return redirect()->back()->with('error', $message);
    }
    
}
