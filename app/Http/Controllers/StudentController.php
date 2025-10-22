<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function createStudent(Request $paramas_data)
    {
        Student::create([
            'name' => $paramas_data->name,
            'roll_number' => $paramas_data->roll_number,
            'email' => $paramas_data->email,
            'class' => $paramas_data->class,
            'age' => $paramas_data->age,
        ]);
        return response()->json(['message' => 'Student created successfully'], 201);
    }
    public function getStudents()
    {
        return Student::all();
    }

    public function deleteStudent(Request $paramas_data)
    {
        Student::where('id', $paramas_data->id)->delete();
        return response()->json(['message' => 'Student deleted successfully'], 201);
    }

    public function updateStudent(Request $paramas_data)
    {
        Student::where('id', $paramas_data->id)->update([
            'name' => $paramas_data->name,
        ]);
        return response()->json(['message' => 'Student updated successfully'], 201);
    }
}
