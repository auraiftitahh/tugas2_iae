<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Resources\studentResource;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return response()->json(
            new studentResource($students, 'Success', 'List of students'),
            200
        );
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required',
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(
                new studentResource(null, 'Failed', $validator->errors()),
                400
            );
        }

        $student = Student::create($request->all());

        return response()->json(
            new studentResource($student, 'Success', 'Student created successfully'),
            201
        );
    }

    public function show($id)
    {
        $student = Student::find($id);

        if ($student) {
            return response()->json(
                new studentResource($student, 'Success', 'Student found'),
                200
            );
        } else {
            return response()->json(
                new studentResource(null, 'Failed', 'Student not found'),
                404
            );
        }
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(
                new studentResource(null, 'Failed', 'Student not found'),
                404
            );
        }

        $validator = Validator::make($request->all(), [
            'nim' => 'required',
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(
                new studentResource(null, 'Failed', $validator->errors()),
                400
            );
        }

        $student->update($request->all());

        return response()->json(
            new studentResource($student, 'Success', 'Student updated successfully'),
            200
        );
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if ($student) {
            $student->delete();

            return response()->json(
                new studentResource($student, 'Success', 'Student deleted successfully'),
                200
            );
        } else {
            return response()->json(
                new studentResource(null, 'Failed', 'Student not found'),
                404
            );
        }
    }
}
