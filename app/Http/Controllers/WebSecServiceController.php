<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebSecServiceController extends Controller
{
    // Collect endpoint for XSS attacks
    public function collect(Request $request)
    {
        // Log all collected data
        $data = [
            'timestamp' => now(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'name' => $request->input('name'),
            'credit' => $request->input('credit'),
            'search' => $request->input('search'),
            'all_params' => $request->all(),
        ];
        
        Log::channel('single')->info('XSS Data Collected', $data);
        
        // Store in a file for easy viewing
        $logFile = storage_path('logs/xss_collected.log');
        $logEntry = date('Y-m-d H:i:s') . " | IP: {$data['ip']} | Name: {$data['name']} | Credit: {$data['credit']} | Search: {$data['search']}\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        
        // Return a 1x1 transparent pixel to avoid errors
        return response('', 200)->header('Content-Type', 'image/gif');
    }
}
