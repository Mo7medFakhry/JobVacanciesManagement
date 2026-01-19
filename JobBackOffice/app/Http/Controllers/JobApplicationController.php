<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobApplicationUpdateRequest;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = JobApplication::latest();

        //Active filter
        if (auth()->user()->role == 'companyOwner') {
            $data->whereHas('jobVacancy', function ($query) {
                $query->where('companyId', auth()->user()->company->id);
            });
        }

        //Archived filter
        if (request('archived') == 'true') {
            $data = $data->onlyTrashed();
        }
        $jobApplications = $data->paginate(10)->onEachSide(1);
        return view('jobApplication.index', compact('jobApplications'));
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $application = JobApplication::findOrFail($id);
        return view('jobApplication.show', compact('application'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jobApplication = JobApplication::findOrFail($id);
        return view('jobApplication.edit', compact('jobApplication'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobApplicationUpdateRequest $request, string $id)
    {
        $jobApplication = JobApplication::findOrFail($id);
        $jobApplication->update([
            'status' => $request->input('status'),
        ]);
        return redirect()->route('jobApplications.index')->with('success', 'Job Application updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jobApplication = JobApplication::findOrFail($id);
        $jobApplication->delete();
        return redirect()->route('jobApplications.index')->with('success', 'Job Application archived successfully');
    }

    public function restore(string $id)
    {
        $jobApplication = JobApplication::withTrashed()->findOrFail($id);
        $jobApplication->restore();
        return redirect()->route('jobApplications.index')->with('success', 'Job Application restored successfully');
    }
}


