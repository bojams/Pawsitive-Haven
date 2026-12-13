<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /**
     * Ekspor seluruh data hewan shelter ke berkas CSV.
     */
    public function animals(): StreamedResponse
    {
        $filename = 'pawsitive-haven-animals-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Registry Code',
                'Name',
                'Species',
                'Breed',
                'Gender',
                'Age (Months)',
                'Size',
                'Weight (kg)',
                'Status',
                'Vaccinated',
                'Sterilized',
                'Microchipped',
                'Health Status',
                'Shelter Location',
                'Views',
                'Likes',
                'Created At',
            ]);

            Animal::query()
                ->orderByDesc('created_at')
                ->chunk(200, function ($animals) use ($handle): void {
                    foreach ($animals as $animal) {
                        fputcsv($handle, [
                            $this->safeCell($animal->registry_code ?? $animal->id),
                            $this->safeCell($animal->name),
                            $this->safeCell($animal->species),
                            $this->safeCell($animal->breed ?? ''),
                            $animal->gender->label(),
                            $animal->age_months ?? '',
                            $animal->size?->label() ?? '',
                            $animal->weight_kg ?? '',
                            $animal->status->label(),
                            $animal->vaccinated ? 'Yes' : 'No',
                            $animal->sterilized ? 'Yes' : 'No',
                            $animal->microchipped ? 'Yes' : 'No',
                            $this->safeCell($animal->health_status ?? ''),
                            $this->safeCell($animal->shelter_location ?? ''),
                            $animal->views,
                            $animal->likes,
                            $animal->created_at?->toDateTimeString() ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Ekspor riwayat pengajuan adopsi ke berkas CSV.
     */
    public function adoptions(): StreamedResponse
    {
        $filename = 'pawsitive-haven-adoptions-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Application ID',
                'Animal Name',
                'Species',
                'Applicant Name',
                'Applicant Email',
                'Contact Phone',
                'Status',
                'Reviewer',
                'Review Notes',
                'Submitted At',
                'Updated At',
            ]);

            AdoptionApplication::query()
                ->with(['animal:id,name,species', 'applicant:id,name,email', 'reviewer:id,name'])
                ->orderByDesc('created_at')
                ->chunk(200, function ($applications) use ($handle): void {
                    foreach ($applications as $application) {
                        $reviewerName = $application->reviewer !== null ? $application->reviewer->name : '';

                        fputcsv($handle, [
                            $application->id,
                            $this->safeCell($application->animal->name),
                            $this->safeCell($application->animal->species),
                            $this->safeCell($application->applicant->name),
                            $this->safeCell($application->applicant->email),
                            $this->safeCell($application->contact_phone ?? ''),
                            $application->status->label(),
                            $this->safeCell($reviewerName),
                            $this->safeCell($application->review_notes ?? ''),
                            $application->created_at?->toDateTimeString() ?? '',
                            $application->updated_at?->toDateTimeString() ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Cegah CSV formula injection saat berkas dibuka di spreadsheet.
     */
    private function safeCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
