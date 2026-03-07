<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class StudentRepository
{
    public function getStudents($year)
    {
        $responseLocalStudents = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('custom.token_transaction'),
        ])->get(config('custom.url_transaction') . "/Simakad/mahasiswaByAngkatan?angkatan={$year}");

        $responseForeignStudents = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('custom.token_transaction'),
        ])->get(config('custom.url_transaction') . "/Simakad/mahasiswaAsingByAngkatan?angkatan={$year}");

        $localStudents = json_decode($responseLocalStudents)->data;
        $foreignStudents = json_decode($responseForeignStudents)->data;
        $students = array_merge($localStudents, $foreignStudents);

        return $students;
    }

    public function getStudentForParticipant()
    {
        $students = User::whereHas('roles', function ($q) {
            $q->where('name', 'student');
        })
            ->orderby('created_at', 'desc')
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->name . ' - ' . $item->username => $item->username,
                ];
            });
        return $students;
    }
}
