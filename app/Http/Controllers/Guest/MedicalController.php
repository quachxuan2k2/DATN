<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\DoctorRankDegree;
use App\Models\Documentary;
use App\Models\MedicalSpecialty;

class MedicalController extends Controller
{
    public function showDoctor(Request $request)
    {
        $doctorQuery = Doctor::query();
        $specialty = $request->specialty;
        $gender = $request->gender;
        $degree = $request->degree;
        $searchName = $request->search;
        $doctors = $doctorQuery
            ->with('rankDegree')
            ->when($specialty, function ($query, $specialty) {
                return $query->where(
                    'medical_specialty_id',
                    'like',
                    $specialty
                );
            })
            ->when($gender, function ($query, $gender) {
                return $query->where('gender', 'like', $gender);
            })
            ->when($degree, function ($query, $degree) {
                return $query->where(
                    'rank_degree_id',
                    '=',
                    $degree
                );
            })
            ->when($searchName, function ($query, $searchName) {
                return $query->whereRaw(
                    "name LIKE ?",
                    ['%' . $searchName . '%']
                );
            })
            ->paginate(9);
        $medicalspecialties = MedicalSpecialty::all();

        $rankDegrees = DoctorRankDegree::all();
        return view('pages.doctor.list', [
            'doctors' => $doctors,
            'medicalspecialties' => $medicalspecialties,
            'rankDegrees' => $rankDegrees
        ]);
    }

    public function showDetailDoctor($slug)
    {

        $doctor = Doctor::where('slug', $slug)->first();
        if ($doctor) {
            $specialty =  $doctor->medicalSpecialty->name;

            return view('pages.doctor.detail', ['doctor' => $doctor, 'specialty' =>  $specialty]);
        }

        abort(404);
    }

    public function showMedicalSpecialty()
    {
        $doctors = Doctor::query()->latest()->paginate(3);
        return view('pages.doctor.index', ['doctors' => $doctors]);
    }

    public function view(string $slug)
    {
        $post = Documentary::query()->where('slug', $slug)->first();
        if (empty($post)) {
            abort(404);
        }

        $relatedPosts = Documentary::query()->latest()->limit(5)->get();

        return view('pages.documentary.view', [
            'post' => $post,
            'relatedPosts' => $relatedPosts
        ]);
    }
}
