<?php

namespace App\Exports;

use App\Models\Activity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ActivitiesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Activity::select('title', 'location', 'date_start', 'date_end', 'time_start', 'time_end', 'description', 'actived')->get();
    }

    public function headings(): array
    {
        return ['Judul', 'Lokasi', 'Tanggal Mulai', 'Tanggal Berakhir', 'Jam Mulai', 'Jam Berakhir', 'Deskripsi', 'Status'];
    }
}
