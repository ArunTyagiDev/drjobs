<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DbJob;
class DbjobsController extends Controller
{
    public function index()
    {   //pagination for 10 jobs per page   
        $job = DbJob::paginate(10);
        //dd($jobs);
        return view('jobs.index', compact('job'));
    }
    public function edit($id)
    {
        $job = DbJob::find($id);
        return view('jobs.edit', compact('job'));
    }
    public function view($id)
    {
        $job = DbJob::find($id);
        return view('jobs.view', compact('job'));
    }
    public function delete($id)
    {
        $job = DbJob::find($id);
        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully');
        return redirect()->route('jobs.index')->with('error', 'Job not found');
    }
}
