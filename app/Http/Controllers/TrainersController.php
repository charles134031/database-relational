<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainers;
use App\Models\Branches;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class TrainersController extends Controller
{
   public function destroy($id)
    {
      
        $trainer = Trainers::findOrFail($id);
        $trainer->delete();

        return redirect()->route('trainers.table')->with('success', 'Trainer deleted successfully.');
    }

    public function store(Request $request)
    {
     
        $request->validate([
            'Branch_id' => 'required|exists:Branches,id',
            'Name' => 'required|string|max:255',
            'Specialization' => 'required|string|max:255',
            'Hire_date' => 'required|date',
        ]);
        

        Trainers::create([
            'Branch_id' => $request->Branch_id,
            'Name' => $request->Name,
            'Specialization' => $request->Specialization,
            'Hire_date' => $request->Hire_date,
        ]);

        return redirect()->route('trainers.table')->with('success', 'Trainer created successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->search;

        $data = Trainers::select('Trainers.*', DB::raw("CONCAT(Branches.City, ' - ', Branches.Address) AS branch_info"))
            ->join('Branches', 'Trainers.Branch_id', '=', 'Branches.id')
            ->where('Trainers.Name', 'like', '%' . $query . '%')
            ->orWhere('Trainers.Specialization', 'like', '%' . $query . '%')
            ->orWhere('Branches.City', 'like', '%' . $query . '%')
            ->orWhere('Branches.Address', 'like', '%' . $query . '%')
            ->paginate(10);

        $branches = Branches::orderBy('City', 'asc')->get();
        return view('trainers', compact('data', 'branches'));
    }

    public function update(Request $request, $id)
    {
        $trainer = Trainers::findOrFail($id);

        $request->validate([
            'Branch_id' => 'required|exists:Branches,id',
            'Name' => 'required|string|max:255',
            'Specialization' => 'required|string|max:255',
            'Hire_date' => 'required|date',
        ]);

        $trainer->update([
            'Branch_id' => $request->Branch_id,
            'Name' => $request->Name,
            'Specialization' => $request->Specialization,
            'Hire_date' => $request->Hire_date,
        ]);

        return redirect()->route('trainers.table')->with('success', 'Trainer updated successfully.');
    }

    

   
}
