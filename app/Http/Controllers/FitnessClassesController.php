<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fitness_classes;
use App\Models\Branches;
use App\Models\Trainers;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TrainerController;


class FitnessClassesController extends Controller
{
    public function destroy($id)
    {
        
         //delete the row data depending on the id
        $branch = Fitness_classes::findOrFail($id);
        $branch->delete();
        //redirect back to the branches page with a success message with ph time today
        return redirect()->route('fitness_classes.table')->with('success', 'Branch deleted successfully on ' . now()->format('Y-m-d H:i:s'));
      
    }

    public function store(Request $request)
    {
     $validatedData = $request->validate([
            'Trainer_id'   => 'required|exists:Trainers,id', // Validates that the instructor exists
            'Class_name'   => 'required|string|max:255',
            'Schedule'     => 'required|date',
            'max_capacity' => 'required|integer|min:1',
        ]);

        // 2. Insert the record into your fitness_classes database table
        Fitness_classes::create([
            'Trainer_id'   => $validatedData['Trainer_id'],
            'Class_name'   => $validatedData['Class_name'],
            'Schedule'     => $validatedData['Schedule'],
            'max_capacity' => $validatedData['max_capacity'],
        ]);

        // 3. Redirect back to the table view layout with a clean flash alert message
        return redirect()->route('fitness_classes.table')
                         ->with('success', 'The fitness class has been successfully scheduled!');
    
     
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        // 1. Build a query joining the Trainers table so we can search by trainer name
        $query = Fitness_classes::select('Fitness_classes.*', 'Trainers.Name as trainer_name')
            ->join('Trainers', 'Fitness_classes.Trainer_id', '=', 'Trainers.id');

        // 2. If a search term is provided, filter the results
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('Fitness_classes.Class_name', 'LIKE', "%{$search}%")
                  ->orWhere('Trainers.Name', 'LIKE', "%{$search}%");
            });
        }

        // 3. Order alphabetically by class name and paginate the results
        $data = $query->orderBy('Fitness_classes.Class_name', 'asc')->paginate(15);

        // 4. Fetch all trainers for the "Add New Class" and "Edit Class" dropdown modals
        $trainers = \App\Models\Trainers::orderBy('Name', 'asc')->get();

        // 5. Return the same view, passing the filtered $data and the $trainers collection
        return view('fitness_classes', compact('data', 'trainers'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validate the incoming updated data payload
        $validatedData = $request->validate([
            'Trainer_id'   => 'required|exists:Trainers,id', // Confirms chosen instructor exists in DB
            'Class_name'   => 'required|string|max:255',
            'Schedule'     => 'required|date',
            'max_capacity' => 'required|integer|min:1',
        ]);

        // 2. Find the target fitness class by its primary ID row identifier
        $fitnessClass = Fitness_classes::findOrFail($id);

        // 3. Persist the updated array parameters into your record row
        $fitnessClass->update([
            'Trainer_id'   => $validatedData['Trainer_id'],
            'Class_name'   => $validatedData['Class_name'],
            'Schedule'     => $validatedData['Schedule'],
            'max_capacity' => $validatedData['max_capacity'],
        ]);

        // 4. Send the user back to the dashboard table grid layout index with a success toast notification
        return redirect()->route('fitness_classes.table')
                         ->with('success', 'The fitness class details have been updated successfully.');
    }
}
