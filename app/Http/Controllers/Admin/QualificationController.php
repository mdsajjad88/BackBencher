<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Qualification;
use App\Http\Requests\Admin\QualificationRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class QualificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showEducation(Request $request)
    {
        if ($request->ajax()) {
            $educations = Qualification::where('type', 'Education')->orderBy('id');

            return DataTables::of($educations)
                ->addIndexColumn()
                ->editColumn('description', function ($row) {
                    return substr($row->description, 0, 20) . '...';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.qualification.edit', $row->id) . '" class="btn btn-success btn-xs">Edit</a>';
                    $btn .= '<form method="POST" action="' . route('admin.qualification.destroy', $row->id) . '" style="display:inline;" onsubmit="return confirm(\'Are you sure?\')">';
                    $btn .= csrf_field() . method_field("DELETE");
                    $btn .= '<button type="submit" class="btn btn-danger btn-xs" style="margin-left:5px;">Delete</button>';
                    $btn .= '</form>';
                    return $btn;
                })
                ->rawColumns(['action']) // allow HTML
                ->make(true);
        }

        return view('admin.qualification.edu');
    }

    public function showExperience()
    {
        $experiences = Qualification::where('type', ['Work'])->orderBy('id')->get();
        return view('admin.qualification.exp', compact('experiences'));
    }

    public function index()
    {
        $qualifications = Qualification::all();
        return view('admin.qualification.index', compact('qualifications'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.qualification.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\QualificationRequest  $request
     * @return \Illuminate\Http\Response
     *
     */
    public function store(QualificationRequest $request)
    {
        Qualification::create($request->validated());
        return to_route('admin.qualification.edu')->with('message', 'New Qualification Added');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Qualification $qualification)
    {
        return view('admin.qualification.edit', compact('qualification'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\QualificationRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(QualificationRequest $request, Qualification $qualification)
    {
        $qualification->update($request->validated());

        if ($request['type'] == 'Education') {
            return to_route('admin.qualification.edu')->with('message', 'Education Updated');
        } else {
            return to_route('admin.qualification.exp')->with('message', 'Experience Updated');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Qualification $qualification)
    {
        $qualification->delete();

        return back()->with('message', 'Qualification Deleted');
    }
}
