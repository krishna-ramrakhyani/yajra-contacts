<?php

namespace App\Http\Controllers;

use App\DataTables\StudentsDataTable;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function index(StudentsDataTable $dataTable)
    {
        return $dataTable->render('students.index');
    }
}
