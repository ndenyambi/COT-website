<?php

namespace App\Http\Controllers;

use App\Models\Exco;
use App\Models\News;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function createTestimonial(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|unique:testimonials',
            'description' => 'required|string|unique:testimonials',
            'photo' => 'required|image',
        ]);

        $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        Testimonial::create($data);

        return response("Testimonial created!", 201);
    }

    public function createExco(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
            'post' => 'required|string',
            'type' => 'required|string',
            'photo' => 'required|image',
            'academic_year' => 'required|string',
        ]);

        $data['photo'] = $request->file('photo')->store(
            "excos/{$request->academic_year}",
            'public',
        );

        Exco::create($data);

        return response("Exco member created!", 201);
    }

    public function createNews(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'sub_text' => 'required|string',
            'body' => 'required|string',
            'photo' => 'required|image',
        ]);

        if (count(explode(' ', $request->sub_text)) > 23) {
            return back()
                ->withInput(['title', 'sub_text', 'body'])
                ->withErrors([
                    'sub_text' => 'The sub text should not be greater than 23 words',
                ]);
        }

        $data['photo'] = $request->file('photo')->store('news', 'public');

        News::create($data);

        return response("News created!", 201);
    }
}