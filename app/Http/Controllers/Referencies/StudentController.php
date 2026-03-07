<?php

namespace App\Http\Controllers\Referencies;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\StudentRepository;
use PHPUnit\Framework\Constraint\IsTrue;
use App\DataTables\Referencies\StudentDataTable;
use App\Exceptions\StudentAlreadyExistsException;
use App\Http\Requests\Referencies\StudentRequest;
use App\Http\Requests\Referencies\StudentSyncRequest;

class StudentController extends Controller
{
    public function __construct(private StudentRepository $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(StudentDataTable $dataTable)
    {
        return $dataTable->render('pages.referencies.student.index');
    }


    public function sync()
    {
        // $studentList = User::whereHas('roles', function ($q) {
        //     $q->where('name', 'student');
        // })->get()->map(function ($item) {
        //     return $item->username . ';' . $item->name;
        // })->toArray();

        // $dataStudents = $this->studentRepository->getStudents();

        // $students = [];
        // foreach ($dataStudents as $value) {
        //     if (!in_array($value->Nim . ';' . $value->Nama_Lengkap, $studentList)) {
        //         $students[] = $value;
        //     }
        // }

        return view('pages.referencies.student.student-form-sync', [
            'action' => route('referencies.students.sync'),
            'data' => new User(),
            // 'result' => $studentList,
            // 'students' => $students
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.referencies.student.student-form', [
            'data' => new User(),
            'action' => route('referencies.students.store'),
            'title' => 'Add Student',
        ]);
    }

    public function storeSync(StudentSyncRequest $request)
    {
        try {
            foreach ($request->students as $item) {
                $studentData = explode(';', $item);

                if (count($studentData) !== 2) {
                    throw new \Exception('Format data Student tidak valid.');
                }

                $npm = trim($studentData[0]);
                $name = trim($studentData[1]);

                if (User::where('username', $npm)->exists()) {
                    throw new StudentAlreadyExistsException($npm);
                }

                $student = User::create([
                    'username' => $npm,
                    'name' => $name,
                    'email' => $npm . '@umsu.ac.id',
                    'is_active' => true,
                    'password' => bcrypt('#UnggulCerdas'),
                ]);

                $student->markEmailAsVerified();
                $student->assignRole('student');
            }
            return responseSuccess();
        } catch (\Throwable $th) {
            return responseError($th);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request, User $student)
    {
        $student->fill($request->only(['name', 'username', 'email']));
        $student->password = bcrypt($request->password);

        $student->markEmailAsVerified();
        $student->email_verified_at = now();
        $student->save();
        $student->assignRole('student');

        return responseSuccess();
    }

    /**
     * Display the specified resource.
     */
    public function show(User $student)
    {
        return view('pages.referencies.student.student-form', [
            'data' => $student,
            'title' => 'Edit Student',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $student)
    {
        return view('pages.referencies.student.student-form', [
            'data' => $student,
            'action' => route('referencies.students.update', $student->id),
            'title' => 'Edit Student',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, User $student)
    {
        $student->fill($request->only(['name', 'username', 'email']));
        if ($request->filled('password')) {
            $student->password = bcrypt($request->password);
        }
        $student->save();

        return responseSuccess(true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $student)
    {
        $student->delete();
        return responseSuccessDelete();
    }

    public function getStudentsByYear($year)
    {
        $students = $this->studentRepository->getStudents($year);

        return response()->json($students);
    }
}
