<?php

namespace App\Http\Controllers;

use App\Livewire\Admin\Enquiries;
use Illuminate\Http\Request;

class EnquiryExportController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = Enquiries::filtered((string) $request->query('search'), (string) $request->query('status'), (string) $request->query('source'));

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Received', 'Name', 'Email', 'Phone', 'Company', 'Space', 'Team size', 'Source', 'Status', 'Message', 'Notes']);
            $safe = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v; // stop spreadsheet formula injection
            $query->chunk(500, function ($rows) use ($out, $safe) {
                foreach ($rows as $e) {
                    fputcsv($out, array_map($safe, [$e->created_at->format('Y-m-d H:i'), $e->name, $e->email, $e->phone, $e->company, $e->space_type, $e->team_size, $e->source, $e->status, $e->message, $e->notes]));
                }
            });
            fclose($out);
        }, 'ragbizhq-enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
