<?php

use Illuminate\Support\Facades\Route;
use App\Models\Branches;
use App\Models\Trainers;

use App\Models\Fitness_classes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\TrainersController;
use App\Http\Controllers\FitnessClassesController;






///////////////////////Branch/////////////
//get request for sidebar
Route::get('/branches', function () {
    // Fetch all branches from the database with pagination
    $data = Branches::paginate(10); // Adjust the number of items per page as needed
    return view('branches', compact('data'));
})->name('branches.table');

//delete request for branches
Route::delete('/branches/{id}', [BranchController::class, 'destroy'])->name('branches.destroy');
//branches store
Route::post('/branches/store', [BranchController::class, 'store'])->name('branches.store');
//search routes for branches to controller
Route::get('/branches/search', [BranchController::class, 'search'])->name('branches.search');
//update routes for branches to controller
Route::put('/branches/{id}', [BranchController::class, 'update'])->name('branches.update');







////////////////////////////////Trainers/////////////
Route::get('/Trainers', function () {
    // Fetch the data of trainers including the branches City + Address and put it in the string and return it
    $data = Trainers::select('Trainers.*', DB::raw("CONCAT(Branches.City, ' - ', Branches.Address) AS branch_info"))
        ->join('Branches', 'Trainers.Branch_id', '=', 'Branches.id')
        ->paginate(10); // Adjust the number of items per page as needed

        $branches = Branches::orderBy('City', 'asc')->get();
        return view('trainers', compact('data', 'branches'));
})->name('trainers.table');

//delete request for branches
Route::delete('/Trainers/{id}', [TrainersController::class, 'destroy'])->name('trainers.destroy');
//branches store
Route::post('/Trainers/store', [TrainersController::class, 'store'])->name('trainers.store');
//search routes for branches to controller
Route::get('/Trainers/search', [TrainersController::class, 'search'])->name('trainers.search');
//update routes for branches to controller
Route::put('/Trainers/{id}', [TrainersController::class, 'update'])->name('trainers.update');


////////////////////////Fitness classes/////////////
Route::get('/Fitness_classes', function () {
    //fetch Fitness_classes with only the trainer name
    $data = Fitness_classes::select('Fitness_classes.*', DB::raw("CONCAT(Trainers.Name) AS trainer_name"))
        ->join('Trainers', 'Fitness_classes.Trainer_id', '=', 'Trainers.id')
        ->paginate(10); // Adjust the number of items per page as needed

        
        $trainers = Trainers::orderBy('Name', 'asc')->get();
       
        return view('fitness_classes', compact('data', 'trainers'));
})->name('fitness_classes.table');

//delete request for branches
Route::delete('/Fitness_classes/{id}', [FitnessClassesController::class, 'destroy'])->name('fitness_classes.destroy');
//branches store
Route::post('/Fitness_classes/store', [FitnessClassesController::class, 'store'])->name('fitness_classes.store');
//search routes for branches to controller
Route::get('/Fitness_classes/search', [FitnessClassesController::class, 'search'])->name('fitness_classes.search');
//update routes for branches to controller
Route::put('/Fitness_classes/{id}', [FitnessClassesController::class, 'update'])->name('fitness_classes.update');