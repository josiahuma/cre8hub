<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        // You can later pull these from config or DB if you want.
        $services = [
            [
                'title' => 'Web Design',
                'text'  => 'Modern, mobile-first websites designed to convert and reflect your brand.',
            ],
            [
                'title' => 'Web Development',
                'text'  => 'Custom builds, portals, dashboards, integrations — clean and scalable.',
            ],
            [
                'title' => 'Consulting',
                'text'  => 'Audits, architecture, performance improvements, SEO foundations.',
            ],
        ];

        $process = [
            ['title' => 'Strategy', 'text' => 'We define goals, scope and success metrics.'],
            ['title' => 'Design', 'text' => 'We design structure first, visuals second.'],
            ['title' => 'Build', 'text' => 'Fast, clean code with best practices.'],
            ['title' => 'Launch', 'text' => 'Deploy, index, and optimise for conversions.'],
        ];

        return view('home', compact('services', 'process'));
    }
}