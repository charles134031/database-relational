<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branches;
use App\Models\Trainers;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TrainerController;


class BranchController extends Controller
{
    public function destroy($id)
    {
        //delete the row data depending on the id
        $branch = Branches::findOrFail($id);
        $branch->delete();
        //redirect back to the branches page with a success message with ph time today
        return redirect()->route('branches.table')->with('success', 'Branch deleted successfully on ' . now()->format('Y-m-d H:i:s'));
    }

    public function store(Request $request)
    {
 
        //validate the request data
        $request->validate([
            'City' => 'required|string|max:255',
            'Address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

    
        //create a new branch using the request data
        Branches::create([
            'City' => $request->City,
            'Address' => $request->Address,
            'phone_number' => $request->phone_number,
        ]);

        //redirect back to the branches page with a success message with ph time today
        return redirect()->route('branches.table')->with('success', 'Branch created successfully on ' . now()->format('Y-m-d H:i:s'));
    }

    public function search(Request $request)
    {
       
        $query = $request->search;

        // Search for branches based on the query (you can adjust the search logic as needed)
        $data = Branches::where('City', 'like', '%' . $query . '%')
            ->orWhere('Address', 'like', '%' . $query . '%')
            ->orWhere('phone_number', 'like', '%' . $query . '%')
            ->paginate(10); // Adjust pagination as needed

        return view('branches', compact('data'));
    }

    public function update(Request $request, $id)
    {
      
        //validate the request data
        $request->validate([
            'City' => 'required|string|max:255',
            'Address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        //find the branch by id and update it with the request data
        $branch = Branches::findOrFail($id);
        $branch->update([
            'City' => $request->City,
            'Address' => $request->Address,
            'phone_number' => $request->phone_number,
        ]);

        //redirect back to the branches page with a success message with ph time today
        return redirect()->route('branches.table')->with('success', 'Branch updated successfully on ' . now()->format('Y-m-d H:i:s'));
    }
}
