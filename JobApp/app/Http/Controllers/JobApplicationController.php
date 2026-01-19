<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use PHPUnit\Util\PHP\Job;

class JobApplicationController extends Controller
{
    public function index()
    {
        $jobApplications = JobApplication::where('userId', auth()->id())->latest()->paginate(10);
        return view('jobApplications.index', compact('jobApplications'));
    }
}
