<?php

namespace App\Http\Controllers;

use App\Http\Controllers\HelperController as Help;
use App\Mail\Contact;
use App\Models\Achievement;
use App\Models\Exco;
use App\Models\Faq;
use App\Models\News;
use App\Models\Requirement;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MainController extends Controller
{
    public function index()
    {
        $faqs = Faq::limit(5)->get();
        $testimonials = Testimonial::all();
        return view('pages.index', compact('faqs', 'testimonials'));
    }
    public function about()
    {
        return view('pages.about');
    }
    public function contact(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('pages.contact');
        }

        $request->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email',
            'phone' => 'required|string|min:5',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        Mail::to(env('EMAIL'))->send(new Contact($request));
        return back()->with('success', 'Your message has been sent successfully.');
    }
    public function apply()
    {
        return view('pages.apply');
    }
    public function undergraduate($dept, $option)
    {
        return view('pages.department');
    }
    public function postgraduate()
    {
        return view('pages.department');
    }
    public function continuousTraining()
    {
        return view('pages.department');
    }
    public function excos($academic_year, $type)
    {
        $types = ['cotechsa', 'computer', 'electrical', 'mechanical'];
        $type = strtolower($type);
        $academic_years = Help::academicYears();
        abort_if(!in_array($type, $types) || !in_array($academic_year, $academic_years), 404);
        $excos = Exco::where('type', $type)->where('academic_year', $academic_year)->get();
        return view('pages.excos', compact('excos', 'types', 'type', 'academic_years', 'academic_year'));
    }
    public function news(Request $request)
    {
        $latest_news = News::latest()->limit(10)->pluck('title');

        if (!$request->query->has('search')) {
            $news = News::latest()->paginate(5);
        } else {
            $search = $request->query('search');
            if (!$search) {
                return redirect()->route('news');
            }
            $news = News::where('title', 'like', "%$search%")->paginate(5);
        }

        // Checking if the posts have been liked or not by the auth user.
        foreach ($news as $n) {
            $n->liked = Help::isLiked($n);
        }

        return view('pages.news', compact('news', 'latest_news'));
    }
    public function singleNews($title)
    {
        $query = News::where('title', $title);
        abort_if(!$query->exists(), 404);
        $news = $query->first();
        $latest_news = News::latest()->limit(10)->pluck('title');
        $liked = Help::isLiked($news); // Checking if post has been liked by the auth user.
        $comments = $news->comments()->latest()->paginate(10);
        return view('pages.single-news', compact('latest_news', 'news', 'liked', 'comments'));
    }
    public function requirements($department)
    {
        $departments = ['computer', 'electrical', 'mechanical'];
        abort_if(!in_array($department, $departments), 404);
        $calendar = Requirement::where('ub_calendar', '!=', null)
            ->latest()->first()->ub_calendar;
        $requirements = Requirement::where('department', $department)->get();
        return view('pages.requirements', compact('calendar', 'requirements', 'departments', 'department'));
    }
    public function achievements()
    {
        $achievements = Achievement::latest()->paginate(5);
        return view('pages.achievements', compact('achievements'));
    }
    public function staffs()
    {
        return view('pages.staffs');
    }
    public function staff($name)
    {
        return view('pages.staff');
    }
}