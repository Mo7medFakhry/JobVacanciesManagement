<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobVacancyCreateRequest;
use App\Http\Requests\JobVacancyUpdateRequest;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use PHPUnit\Util\PHP\Job;

class JobVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = JobVacancy::latest();

        if (auth()->user()->role == 'companyOwner') {
            $data = $data->where('companyId', auth()->user()->company->id);
        }

        if (request('archived') == 'true') {
            $data = $data->onlyTrashed();
        }
        $jobVacancies = $data->paginate(10)->onEachSide(1);
        return view('jobVacancy.index', compact('jobVacancies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::all();
        $categories = JobCategory::all();
        return view('jobVacancy.create', compact('companies', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobVacancyCreateRequest $request)
    {
        $validated = $request->validated();
        JobVacancy::create($validated);
        return redirect()->route('jobVacancies.index')->with('success', 'Job Vacancy Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vacancy = JobVacancy::findOrFail($id);
        return view('jobVacancy.show', compact('vacancy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        $companies = Company::all();
        $categories = JobCategory::all();
        return view('jobVacancy.edit', compact('jobVacancy', 'companies', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobVacancyUpdateRequest $request, string $id)
    {
        $validated = $request->validated();
        $jobVacancy = JobVacancy::findOrFail($id);
        $jobVacancy->update($validated);

        if ($request->query('redirectToList') == 'true') {
            return redirect()->route('jobVacancies.index')->with('success', 'Job Vacancy updated successfully.');
        }


        return redirect()->route('jobVacancies.index')->with('success', 'Job Vacancy Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        $jobVacancy->delete();
        return redirect()->route('jobVacancies.index')->with('success', 'Job Vacancy deleted successfully.');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(string $id)
    {
        $jobVacancy = JobVacancy::withTrashed()->findOrFail($id);
        $jobVacancy->restore();
        return redirect()->route('jobVacancies.index')->with('success', 'Job Vacancy restored successfully.');
    }
}
