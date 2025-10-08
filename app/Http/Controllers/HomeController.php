<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'hero' => [
                'title' => 'Transform Your Future with Vibe Academy',
                'subtitle' => 'Master in-demand skills with expert-led courses designed for the modern learner',
                'cta' => 'Start Learning Today'
            ],
            'stats' => [
                ['number' => '10,000+', 'label' => 'Active Students'],
                ['number' => '500+', 'label' => 'Expert Courses'],
                ['number' => '50+', 'label' => 'Industry Experts'],
                ['number' => '95%', 'label' => 'Success Rate']
            ],
            'featured_courses' => [
                [
                    'title' => 'Full Stack Web Development',
                    'instructor' => 'Sarah Johnson',
                    'duration' => '12 weeks',
                    'level' => 'Beginner to Advanced',
                    'price' => '$299',
                    'rating' => 4.9,
                    'students' => 2847,
                    'image' => 'web-dev.jpg'
                ],
                [
                    'title' => 'Digital Marketing Mastery',
                    'instructor' => 'Mike Chen',
                    'duration' => '8 weeks',
                    'level' => 'Intermediate',
                    'price' => '$199',
                    'rating' => 4.8,
                    'students' => 1923,
                    'image' => 'marketing.jpg'
                ],
                [
                    'title' => 'Data Science & Analytics',
                    'instructor' => 'Dr. Emily Rodriguez',
                    'duration' => '16 weeks',
                    'level' => 'Advanced',
                    'price' => '$399',
                    'rating' => 4.9,
                    'students' => 1456,
                    'image' => 'data-science.jpg'
                ]
            ],
            'testimonials' => [
                [
                    'name' => 'Alex Thompson',
                    'role' => 'Software Developer at Google',
                    'content' => 'Vibe Academy transformed my career. The courses are practical, engaging, and taught by industry experts.',
                    'avatar' => 'alex.jpg'
                ],
                [
                    'name' => 'Maria Garcia',
                    'role' => 'Digital Marketing Manager',
                    'content' => 'The quality of education here is exceptional. I landed my dream job within 3 months of completing the program.',
                    'avatar' => 'maria.jpg'
                ]
            ]
        ];

        return view('welcome', compact('data'));
    }

    public function courses()
    {
        return view('courses');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}