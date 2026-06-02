<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Attendance::with('student')
            ->whereDate('attendance_date', $this->date)
            ->orderBy('student_id')
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Student ID',
            'Student Name',
            'Date',
            'Status',
            'Note',
        ];
    }

    /**
     * @param mixed $attendance
     * @return array
     */
    public function map($attendance): array
    {
        return [
            $attendance->student->student_id,
            $attendance->student->name,
            $attendance->attendance_date->format('Y-m-d'),
            $attendance->status,
            $attendance->note ?? '-',
        ];
    }
}
