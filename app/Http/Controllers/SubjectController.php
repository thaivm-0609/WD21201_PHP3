<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubjectRequest;
use App\Models\Major;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::with('major')->get();

        return view('subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //lấy danh sách majors để lựa chọn trong form
        $majors = Major::all();   

        return view('subjects.create', compact('majors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubjectRequest $request)
    {
        //Bước 1: lấy dữ liệu người dùng nhập vào form và lưu vào biến $data
        $data = [
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'major_id' => $request->major_id,
        ];
        //Bước 2: lưu vào db
        Subject::create($data);

        //điều hướng người dùng về route danh sách môn học
        return redirect(route('subjects.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource. 
     */
    public function edit(Subject $subject) //sử dụng model binding
    {
        $majors = Major::all();

        return view('subjects.edit', compact('subject', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $subject->fill([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'major_id' => $request->major_id,
        ])->save();

        return redirect(route('subjects.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
