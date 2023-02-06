<?php

namespace App\Http\Controllers;

use App\Http\Controllers\HelperController as Help;
use App\Mail\Contact;
use App\Models\Achievement;
use App\Models\Department;
use App\Models\Developer;
use App\Models\Exco;
use App\Models\Faq;
use App\Models\News;
use App\Models\Requirement;
use App\Models\Staff;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MainController extends Controller
{
    public function index()
    {
        $faqs = Faq::limit(5)->get();
        $staffs = Staff::all();
        $staffs_lg = Help::spiltArrayIntoSubArrays($staffs, 4);
        $testimonials = Testimonial::all();
        $developers = Developer::all();
        $dept_data = [
            'computer' => 'software',
            'electrical' => 'telecommunication',
            'mechanical' => 'mechatronics',
        ];

        $cont_data = ['hnd', 'twcet', 'cisco'];
        return view('pages.index', compact(
            'faqs', 'testimonials', 'staffs', 'dept_data',
            'cont_data', 'staffs_lg', 'developers',
        ));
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
    public function departmentalPrograms($type, $dept, $option)
    {
        $option = str_replace('-', ' ', $option);
        $type = strtolower($type);
        $dept = strtolower($dept);
        $opt = strtolower($option);
        $depts = ['computer', 'electrical', 'mechanical'];
        $types = ['undergraduate', 'postgraduate'];

        abort_if(!in_array($dept, $depts), 404);
        abort_if(!in_array($type, $types), 404);

        // All info
        $department = Department::where('name', $dept)->where('type', $type)->first();
        abort_if(!$department, 404);
        $options = $department->options()->pluck('name')->toArray();
        abort_if(!in_array($option, $options), 404);
        $option = $department->options()->where('name', $opt)->first();
        // Select courses offered here.
        $courses = $option->courses()->get();

        // JSON decode some attributes of the department and option
        $department->entry_requirements = json_decode($department->entry_requirements);
        $department->graduation_requirements = json_decode($department->graduation_requirements);

        $option->objectives = json_decode($option->objectives);
        $option->skills = json_decode($option->skills);
        $option->opportunities = json_decode($option->opportunities);

        $communique = Requirement::where('communique', '!=', null)->first();
        if ($communique) {
            $communique = $communique->communique;
        }

        return view('pages.department', compact(
            'department', 'options', 'option', 'courses', 'type', 'communique',
        ));
    }
    public function continuousTraining($option)
    {
        $option = strtolower($option);
        $options = ['hnd', 'twcet', 'cisco'];
        abort_if(!in_array($option, $options), 404);
        return view('pages.continuous', compact('option'));
    }
    public function excos($academic_year, $type)
    {
        $types = ['cotechsa', 'computer', 'electrical', 'mechanical'];
        $type = strtolower($type);
        $academic_years = Help::academicYears();
        abort_if(!in_array($type, $types) || !in_array($academic_year, $academic_years), 404);
        $excos = Exco::where('type', $type)
            ->where('academic_year', $academic_year)
            ->orderBy('pos', 'ASC')->paginate(8);
        return view('pages.excos', compact('excos', 'types', 'type', 'academic_years', 'academic_year'));
    }
    public function news(Request $request)
    {
        $latest_news = News::latest()->limit(10)->get();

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
        $title = str_replace('-', ' ', $title);
        $query = News::where('title', $title);
        abort_if(!$query->exists(), 404);
        $news = $query->first();
        $latest_news = News::latest()->limit(10)->get();
        $liked = Help::isLiked($news); // Checking if post has been liked by the auth user.
        $comments = $news->comments()->latest()->paginate(10);
        return view('pages.single-news', compact('latest_news', 'news', 'liked', 'comments'));
    }
    public function requirements($department)
    {
        $department = strtolower($department);
        $departments = ['computer', 'electrical', 'mechanical'];
        abort_if(!in_array($department, $departments), 404);
        $calendar = Requirement::where('ub_calendar', '!=', null)
            ->latest()->first();
        if ($calendar) {
            $calendar = $calendar->ub_calendar;
        }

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
        $staffs = Staff::paginate(8, [
            'name', 'post', 'photo', 'twitter',
            'instagram', 'linkedin', 'facebook',
        ]);

        return view('pages.staffs', compact('staffs'));
    }
    public function staff($name)
    {
        $name = str_replace('-', ' ', $name);
        $query = Staff::where('name', $name);
        abort_if(!$query->exists(), 404);

        $staff = $query->first();

        // Decoding required fields.
        $staff->skills = json_decode($staff->skills, true);
        $staff->degrees = json_decode($staff->degrees);
        $staff->courses = json_decode($staff->courses) ?? [];
        $staff->books_publications = json_decode($staff->books_publications, true) ?? [];
        $staff->conferences_submits = json_decode($staff->conferences_submits) ?? [];
        $staff->certifications_trainings = json_decode($staff->certifications_trainings) ?? [];
        $staff->distinctions = json_decode($staff->distinctions) ?? [];

        // Used to determine column width of the quick contact and degrees acquired sections.
        $col_size = count($staff->courses) > 0 ? 4 : 6;

        return view('pages.staff', compact('staff', 'col_size'));
    }
}
