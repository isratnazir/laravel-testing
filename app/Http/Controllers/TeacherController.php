<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    //
      public function createTeacher(Request $paramas_data)
    {
        Teacher::create([
            'name' => $paramas_data->name,
            'email' => $paramas_data->email,
            'subject' => $paramas_data->subject,
            
        ]);
        return response()->json(['message' => 'Teacher created successfully'], 201);
    }
    public function updateTeacher(Request $paramas_data)
    {
        Teacher::where('id', $paramas_data->id)->update([
            'name' => $paramas_data->name,
        ]);
        return response()->json(['message' => 'Teacher updated successfully'], 201);
    }
     public function deleteTeacher(Request $paramas_data)
    {
        Teacher::where('id', $paramas_data->id)->delete();
        return response()->json(['message' => 'Student deleted successfully'], 201);
    }
    }
    


