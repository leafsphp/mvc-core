<?php

namespace App\Controllers\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Sample data so the page has something to show.
        // Replace both lists with queries against your own models.
        $projects = [
            ['name' => 'Storefront', 'region' => 'eu-west-1', 'status' => 'active'],
            ['name' => 'Mobile API', 'region' => 'eu-west-2', 'status' => 'active'],
            ['name' => 'Help centre', 'region' => 'us-east-1', 'status' => 'paused'],
            ['name' => 'Back office', 'region' => 'eu-west-1', 'status' => 'paused'],
        ];

        $usage = [
            ['label' => 'Requests', 'used' => 12400, 'limit' => 50000, 'unit' => ''],
            ['label' => 'Database size', 'used' => 27, 'limit' => 500, 'unit' => 'MB'],
            ['label' => 'File storage', 'used' => 0.2, 'limit' => 1, 'unit' => 'GB'],
            ['label' => 'Team members', 'used' => 4, 'limit' => 10, 'unit' => ''],
            ['label' => 'Emails sent', 'used' => 180, 'limit' => 3000, 'unit' => ''],
        ];

        return response()->view('pages.dashboard', [
            'projects' => $projects,
            'usage' => $usage,
        ]);
    }
}
