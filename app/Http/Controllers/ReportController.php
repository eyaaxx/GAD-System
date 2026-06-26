<?php

namespace App\Http\Controllers;

use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Complaint;
use Illuminate\Http\Request;
use App\Models\SexDisaggregatedStudent;
use App\Models\SexDisaggregatedPersonnel;
use App\Models\SexDisaggregatedSchoolYear;

class ReportController extends Controller
{
    public function generateReports(Request $request)
    {
        $category = $request->input('category');
        $fromDate = $request->input('from_date');
        $toDate   = $request->input('to_date');

        $mpdf = new Mpdf([
            'margin_top' => 45,
            'margin_bottom' => 15,
            'orientation' => 'L',
        ]);

        $logoLeft  = storage_path('app/public/logo-primary.png');
        $logoRight = storage_path('app/public/logo-secondary.png');

        $header = "
            <table width='100%' style='margin-bottom:5px;border:none;'>
                <tr>
                    <td width='80' align='left' style='border:none;'>
                        <img src='{$logoLeft}' width='60' height='60'>
                    </td>
                    <td align='center' style='border:none;'>
                        <h2>Bicol University Polangui</h2>
                        <p>Gender and Development</p>
                    </td>
                    <td width='80' align='right' style='border:none;'>
                        <img src='{$logoRight}' width='60' height='60'>
                    </td>
                </tr>
            </table>
        ";

        $mpdf->SetHTMLHeader($header);

        if ($category === 'Sex Dissagregated') {

            $schoolYearId = $request->school_year;
            $semester     = $request->semester;

            $schoolYear = SexDisaggregatedSchoolYear::findOrFail($schoolYearId);
            $semestersToRender = $semester === 'All' ? ['1st Semester', '2nd Semester'] : [$semester];

            foreach ($semestersToRender as $sem) {
                $students = SexDisaggregatedStudent::where('ssy_id', $schoolYearId)
                    ->when($semester !== 'All', fn($q) => $q->where('semester', $semester))
                    ->where('semester', $sem)->get();

                $mpdf->AddPage();
                $mpdf->WriteHTML("<h2 style='text-align:center;'>Sex Disaggregated Data</h2>
                                  <h4 style='text-align:center;'>SY: {$schoolYear->name} - {$sem}</h4>
                                  <h3 style='text-align:center;'>Students</h3>");

                $mpdf->WriteHTML($this->generateStudentTable($students));

                $personnel = SexDisaggregatedPersonnel::where('ssy_id', $schoolYearId)
                    ->when($semester !== 'All', fn($q) => $q->where('semester', $semester))
                    ->where('semester', $sem)->get();

                $mpdf->AddPage();
                $mpdf->WriteHTML("<h2 style='text-align:center;'>Sex Disaggregated Data</h2>
                                  <h4 style='text-align:center;'>SY: {$schoolYear->name} - {$sem}</h4>
                                  <h3 style='text-align:center;'>Personnel</h3>");

                $mpdf->WriteHTML($this->generatePersonnelTable($personnel));
            }

            return response($mpdf->Output('', 'S'), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . time() . '.pdf"');
        }

        $from = $fromDate ? Carbon::parse($fromDate)->format('F d, Y') : '';
        $to   = $toDate ? Carbon::parse($toDate)->format('F d, Y') : '';

        $complaintTitle = "
            <div style='text-align:center; margin-top:5px;'>
                <h2 style='margin:0;'>Complaint Reports</h2>
                <p style='margin:0; font-size:12px;'>From {$from} to {$to}</p>
            </div>
        ";

        $mpdf->SetHTMLHeader($header . $complaintTitle);

        $query = Complaint::with('user')->orderBy('created_at');
        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [Carbon::parse($fromDate)->startOfDay(), Carbon::parse($toDate)->endOfDay()]);
        }

        $data = $query->get();
        $columns = ['No.', 'Date', 'Reported By', 'Status', 'Regarding', 'Reason', 'Remarks'];
        $rows = $data->map(function ($row, $i) {
            return [
                'No.' => $i + 1,
                'Date' => $row->created_at->format('F d, Y'),
                'Reported By' => $row->user?->firstname . ' ' . $row->user?->lastname,
                'Status' => ucfirst($row->status),
                'Regarding' => is_array($row->regarding) ? implode('<br>', array_map('trim', $row->regarding)) : str_replace(',', '<br>', $row->regarding),
                'Reason' => $row->reason,
                'Remarks' => $row->remarks ?? '—'
            ];
        })->toArray();

        $mpdf->WriteHTML($this->generateTable($columns, $rows));

        return response($mpdf->Output('', 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . time() . '.pdf"');
    }

    private function generateStudentTable($students)
    {
        $html = "<style>
            table { border-collapse: collapse; width:100%; font-size:10px; }
            th, td { border: 0.2px solid #000; padding: 4px; text-align:center; }
            th { background-color:#f2f2f2; }
            .total-row { font-weight:bold; background-color:#eaeaea; }
        </style>";

        $html .= "<table>";
        $html .= "<thead>
            <tr>
                <th rowspan='2'>No.</th>
                <th rowspan='2'>Course / Program</th>
                <th colspan='3'>First Year</th>
                <th colspan='3'>Second Year</th>
                <th colspan='3'>Third Year</th>
                <th colspan='3'>Fourth Year</th>
                <th colspan='2'>Total</th>
                <th rowspan='2'>Grand Total</th>
            </tr>
            <tr>
                <th>Male</th><th>Female</th><th>Total</th>
                <th>Male</th><th>Female</th><th>Total</th>
                <th>Male</th><th>Female</th><th>Total</th>
                <th>Male</th><th>Female</th><th>Total</th>
                <th>Male</th><th>Female</th>
            </tr>
        </thead>
        <tbody>";

        if ($students->isEmpty()) {
            $html .= "<tr><td colspan='18'>No data available</td></tr>";
        } else {
            foreach ($students as $i => $s) {
                $html .= "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>{$s->program}</td>
                    <td>{$s->first_yr_male}</td>
                    <td>{$s->first_yr_female}</td>
                    <td>" . ($s->first_yr_male + $s->first_yr_female) . "</td>
                    <td>{$s->second_yr_male}</td>
                    <td>{$s->second_yr_female}</td>
                    <td>" . ($s->second_yr_male + $s->second_yr_female) . "</td>
                    <td>{$s->third_yr_male}</td>
                    <td>{$s->third_yr_female}</td>
                    <td>" . ($s->third_yr_male + $s->third_yr_female) . "</td>
                    <td>{$s->fourth_yr_male}</td>
                    <td>{$s->fourth_yr_female}</td>
                    <td>" . ($s->fourth_yr_male + $s->fourth_yr_female) . "</td>
                    <td>{$s->grand_total_male}</td>
                    <td>{$s->grand_total_female}</td>
                    <td>" . ($s->grand_total_male + $s->grand_total_female) . "</td>
                </tr>";
            }

            $html .= "<tr class='total-row'>
                <td colspan='2'>Overall Total</td>
                <td>" . array_sum($students->pluck('first_yr_male')->toArray()) . "</td>
                <td>" . array_sum($students->pluck('first_yr_female')->toArray()) . "</td>
                <td>" . (array_sum($students->pluck('first_yr_male')->toArray()) + array_sum($students->pluck('first_yr_female')->toArray())) . "</td>
                <td>" . array_sum($students->pluck('second_yr_male')->toArray()) . "</td>
                <td>" . array_sum($students->pluck('second_yr_female')->toArray()) . "</td>
                <td>" . (array_sum($students->pluck('second_yr_male')->toArray()) + array_sum($students->pluck('second_yr_female')->toArray())) . "</td>
                <td>" . array_sum($students->pluck('third_yr_male')->toArray()) . "</td>
                <td>" . array_sum($students->pluck('third_yr_female')->toArray()) . "</td>
                <td>" . (array_sum($students->pluck('third_yr_male')->toArray()) + array_sum($students->pluck('third_yr_female')->toArray())) . "</td>
                <td>" . array_sum($students->pluck('fourth_yr_male')->toArray()) . "</td>
                <td>" . array_sum($students->pluck('fourth_yr_female')->toArray()) . "</td>
                <td>" . (array_sum($students->pluck('fourth_yr_male')->toArray()) + array_sum($students->pluck('fourth_yr_female')->toArray())) . "</td>
                <td>" . array_sum($students->pluck('grand_total_male')->toArray()) . "</td>
                <td>" . array_sum($students->pluck('grand_total_female')->toArray()) . "</td>
                <td>" . (array_sum($students->pluck('grand_total_male')->toArray()) + array_sum($students->pluck('grand_total_female')->toArray())) . "</td>
            </tr>";
        }

        $html .= "</tbody></table>";
        return $html;
    }

    private function generatePersonnelTable($personnel)
    {
        $html = "<style>
            table { border-collapse: collapse; width:100%; font-size:12px; }
            th, td { border:0.2px solid #000; padding:5px; text-align:center; }
            th { background-color:#f2f2f2; }
            .total-row { font-weight:bold; background-color:#eaeaea; }
        </style>";

        $html .= "<table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Group</th>
                    <th>Male</th>
                    <th>Female</th>
                    <th>Grand Total</th>
                </tr>
            </thead>
            <tbody>";

        if ($personnel->isEmpty()) {
            $html .= "<tr><td colspan='5'>No data available</td></tr>";
        } else {
            foreach ($personnel as $i => $p) {
                $html .= "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>{$p->type}</td>
                    <td>{$p->male_count}</td>
                    <td>{$p->female_count}</td>
                    <td>" . ($p->male_count + $p->female_count) . "</td>
                </tr>";
            }

            $html .= "<tr class='total-row'>
                <td colspan='2'>Overall Total</td>
                <td>" . array_sum($personnel->pluck('male_count')->toArray()) . "</td>
                <td>" . array_sum($personnel->pluck('female_count')->toArray()) . "</td>
                <td>" . (array_sum($personnel->pluck('male_count')->toArray()) + array_sum($personnel->pluck('female_count')->toArray())) . "</td>
            </tr>";
        }

        $html .= "</tbody></table>";
        return $html;
    }

    private function generateTable(array $columns, array $rows): string
    {
        $html = "<style>
            table { border-collapse: collapse; width: 100%; font-size: 11px; }
            th, td { border: 0.2px solid #000; padding: 5px; text-align: center; }
            th { background-color: #f2f2f2; }
            .total-row { font-weight:bold; background-color:#eaeaea; }
        </style>";

        $html .= "<table><thead><tr>";
        foreach ($columns as $col) {
            $html .= "<th>{$col}</th>";
        }
        $html .= "</tr></thead><tbody>";

        if (empty($rows)) {
            $html .= "<tr class='empty-row'><td colspan='" . count($columns) . "'>No data available</td></tr>";
        } else {
            foreach ($rows as $row) {
                $html .= "<tr>";
                foreach ($columns as $col) {
                    $html .= "<td>" . ($row[$col] ?? '—') . "</td>";
                }
                $html .= "</tr>";
            }
        }

        $html .= "</tbody></table>";
        return $html;
    }
}
