<?php
namespace App\Services;

use App\Models\MedicalSpecialty;
use Exception;

class MedicalSpecialtyService
{

    public function getMedicalSpecialty(MedicalSpecialty $ignoredRecord = null)
    {
        $medicalSpecialty = MedicalSpecialty::tree()
            ->depthFirst()
            ->get()->map(function ($medicalSpecialty) {
                $medicalSpecialty->name = str_repeat(MedicalSpecialty::$separator, $medicalSpecialty->depth) . ($medicalSpecialty->depth > 0 ? ' ' : '') . $medicalSpecialty->name;
                return $medicalSpecialty;
            });
        // dd($medicalSpecialty);
        if ($ignoredRecord) {
            $medicalSpecialty = $medicalSpecialty->filter(fn($medicalSpecialty) => $medicalSpecialty->id != $ignoredRecord->id);
        }
        return $medicalSpecialty->pluck('name', 'id');
    }

}