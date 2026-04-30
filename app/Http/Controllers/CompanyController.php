<?php

namespace App\Http\Controllers;

use App\Models\CompanyDetail;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Store a new company.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        CompanyDetail::create($validated);

        return redirect()->route('bank.index')->with('success', 'Company added successfully!');
    }

    /**
     * Update a company.
     */
    public function update(Request $request, CompanyDetail $company)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        $company->update($validated);

        return redirect()->route('bank.index')->with('success', 'Company updated successfully!');
    }

    /**
     * Delete a company.
     */
    public function destroy(CompanyDetail $company)
    {
        $company->delete();

        return redirect()->route('bank.index')->with('success', 'Company deleted successfully!');
    }
}
