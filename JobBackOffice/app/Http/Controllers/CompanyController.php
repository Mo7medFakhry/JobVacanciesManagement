<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyCreateRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class CompanyController extends Controller
{
    public $industries = ['Technology', 'Finance', 'Healthcare', 'Education', 'Retail', 'Other'];
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Company::latest();
        if (request('archived') == 'true') {
            $data = $data->onlyTrashed();
        }
        $companies = $data->paginate(10)->onEachSide(1);
        return view('company.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $industries = $this->industries;
        return view('company.create', compact('industries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyCreateRequest $request)
    {
        $validated = $request->validated();
        //create company Owner
        $owner = User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']), // Default password, should be changed later
            'role' => 'companyOwner',
        ]);
        //Return error if owner creation fails
        if (!$owner) {
            return redirect()->back()->withInput()->withErrors(['owner_creation' => 'Failed to create company owner. Please try again.']);
        }
        //create company
        Company::create([
            'name' => $validated['name'],
            'industry' => $validated['industry'],
            'address' => $validated['address'],
            'website' => $validated['website'],
            'ownerId' => $owner->id,
        ]);
        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id = null)
    {
        $company = $this->getCompany($id);

        return view('company.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id = null)
    {
        $company = $this->getCompany($id);

        $industries = $this->industries;
        return view('company.edit', compact('company', 'industries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyUpdateRequest $request, string $id = null)
    {
        $validated = $request->validated();
        $company = $this->getCompany($id);

        //update Company
        $company->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
        ]);

        //update Owner
        $ownerData = [];
        $ownerData['name'] = $validated['owner_name'];

        if ($validated['owner_password']) {
            $ownerData['owner_password'] = Hash::make($validated['owner_password']);
        }

        $company->owner->update($ownerData);

        if (auth()->user()->role == 'companyOwner') {
            return redirect()->route('myCompany.show')->with('success', 'Company updated successfully.');
        }

        if ($request->query('redirectToList') == 'true') {
            return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
        }

        return redirect()->route('companies.show', $id)->with('success', 'Company updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(string $id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();
        return redirect()->route('companies.index')->with('success', 'Company restored successfully.');
    }

    private function getCompany(string $id = null)
    {
        if ($id) {
            return Company::findOrFail($id);
        } else {
            return Company::where('ownerId', auth()->user()->id)->first();
        }

    }
}
