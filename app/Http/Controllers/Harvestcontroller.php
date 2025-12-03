<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\Harvest;
use Barryvdh\DomPDF\Facade\Pdf; // <- added missing semicolon

class HarvestController extends Controller
{
    // Dashboard
    public function index()
    {
        $harvests = Harvest::latest()->get();
        return view('Dashboard', compact('harvests'));
    }

    // Show harvest form
    public function create()
    {
        return view('harvestform');
    }

    // Store harvest record
    public function store(Request $request)
    {
        // Remove commas from currency inputs
        $clean = $request->all();

        foreach ($clean as $key => $value) {
            if (is_string($value)) {
                $clean[$key] = str_replace(',', '', $value);
            }
        }

        Harvest::create($clean);

        return redirect()->route('inventory.index')
            ->with('success', 'Harvest data saved successfully!');
    }

    // Inventory page
    public function inventory()
    {
        $harvests = Harvest::orderBy('id', 'desc')->get();
        return view('inventory.index', compact('harvests'));
    }

    public function showInventory($id)
    {
        $inventory = Inventory::findOrFail($id);
        return view('inventory.show', compact('inventory'));
    }

    public function show($id)
    {
        $harvest = Harvest::findOrFail($id);
        return view('harvest.show', compact('harvest'));
    }

    public function destroy($id)
    {
        $harvest = Harvest::findOrFail($id);
        $harvest->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Harvest record deleted successfully.');
    }

    // Download harvest as PDF
    public function downloadPDF($id)
    {
        $harvest = Harvest::findOrFail($id);

        $pdf = Pdf::loadView('harvest.pdf', compact('harvest'));
        return $pdf->download('harvest_'.$harvest->id.'.pdf');
    }
}
