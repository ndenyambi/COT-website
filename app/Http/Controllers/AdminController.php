<?php

namespace App\Http\Controllers;

use App\Http\Controllers\HelperController as Help;
use App\Models\Achievement;
use App\Models\Course;
use App\Models\Department;
use App\Models\Developer;
use App\Models\Exco;
use App\Models\Faq;
use App\Models\News;
use App\Models\Option;
use App\Models\Requirement;
use App\Models\Staff;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function createTestimonial(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.create-testimonial');
        }

        $data = $request->validate([
            'name' => 'required|string|min:3|unique:testimonials',
            'description' => 'required|string|unique:testimonials',
            'photo' => 'required|image',
        ]);

        $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        Testimonial::create($data);

        return back()->with('success', 'Testimonial created!');
    }

    public function createExco(Request $request)
    {
        $posts = Help::excoPosts();

        if ($request->isMethod('GET')) {
            $years = Help::academicYears();
            $types = ['cotechsa', 'computer', 'electrical', 'mechanical'];
            return view('admin.create-exco', compact('posts', 'years', 'types'));
        }

        $data = $request->validate([
            'name' => 'required|string|min:3',
            'post' => 'required|string',
            'type' => 'required|string',
            'photo' => 'required|image',
            'academic_year' => 'required|string',
        ]);

        $data['pos'] = array_search($request->post, $posts) + 1;

        $data['photo'] = $request->file('photo')->store(
            "excos/{$request->academic_year}",
            'public',
        );

        Exco::create($data);

        return back()->with('success', 'Exco member created!');
    }

    public function createNews(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.create-news');
        }

        $data = $request->validate([
            'title' => 'required|string',
            'sub_text' => 'required|string',
            'body' => 'required|string',
            'photo' => 'required|image',
        ]);

        if (count(explode(' ', $request->sub_text)) > 25) {
            return back()
                ->withInput($request->all())
                ->withErrors([
                    'sub_text' => 'The sub text should not be greater than 25 words.',
                ]);
        }

        $data['photo'] = $request->file('photo')->store('news', 'public');

        News::create($data);

        return back()->with('success', 'News created!');
    }

    public function createAchievement(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.create-achievement');
        }

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'photo' => 'required|image',
        ]);

        $data['photo'] = $request->file('photo')->store('achievements', 'public');

        Achievement::create($data);

        return back()->with('success', 'Achievement created!');
    }

    public function uploadUBCalendar(Request $request)
    {
        $data = $request->validate([
            'ub_calendar' => 'required|file|mimetypes:application/pdf',
        ]);

        $data['ub_calendar'] = $request->file('ub_calendar')->store('requirements', 'public');

        Requirement::create($data);

        return response("UB calendar created!", 201);
    }

    public function uploadCalendar(Request $request)
    {
        $request->validate(['ub_calendar' => 'required|file|mimetypes:application/pdf']);

        $data['ub_calendar'] = $request->file('ub_calendar')->store('requirements', 'public');

        $ub_calendar = Requirement::where('ub_calendar', '!=', null)->first();
        if ($ub_calendar) {
            Storage::disk('public')->delete($ub_calendar->ub_calendar);
            $ub_calendar->ub_calendar = $data['ub_calendar'];
            $ub_calendar->update();
        } else {
            Requirement::create($data);
        }

        return back()->with('success', 'Calendar updated!');
    }

    public function uploadRequirement(Request $request)
    {
        if ($request->isMethod('GET')) {
            $classes = ['level 200', 'level 300', 'level 400', 'masters'];
            $depts = Help::departments();
            return view('admin.create-requirement', compact('classes', 'depts'));
        }

        $data = $request->validate([
            'class' => 'required|string',
            'department' => 'required|string',
            'photo' => 'required|image',
        ]);

        $data['photo'] = $request->file('photo')->store("requirements/$request->department", 'public');

        Requirement::create($data);

        return back()->with('success', 'Requirement created!');
    }

    public function createDepartment(Request $request)
    {
        if ($request->isMethod('GET')) {
            $depts = Help::departments();
            $types = ['undergraduate', 'postgraduate'];
            $qualifications = Help::qualifications();
            return view('admin.create-department', compact(
                'depts', 'types', 'qualifications'
            ));
        }

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'photo' => 'required|image',
            'qualification' => 'required|string',
            'entry_requirements' => 'required|string',
            'graduation_requirements' => 'required|string',
            'type' => 'required|string',
        ]);

        $data['entry_requirements'] = json_encode(
            explode('|', $data['entry_requirements'])
        );
        $data['graduation_requirements'] = json_encode(
            explode('|', $data['graduation_requirements'])
        );

        $data['photo'] = $request->file('photo')->store("programmes", 'public');

        Department::create($data);

        return back()->with('success', 'Department created!');
    }

    public function createOption(Request $request)
    {
        if ($request->isMethod('GET')) {
            $depts = Department::all();
            $options = Help::options();
            $degrees = Help::degrees();
            return view('admin.create-option', compact('depts', 'options', 'degrees'));
        }

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'objectives' => 'required|string',
            'skills' => 'required|string',
            'opportunities' => 'required|string',
            'degree' => 'required|string',
            'department_id' => 'required|integer',
        ]);

        $department = Department::findOrFail($request->department_id);

        $data['objectives'] = json_encode(
            explode('|', $data['objectives'])
        );
        $data['skills'] = json_encode(
            explode('|', $data['skills'])
        );
        $data['opportunities'] = json_encode(
            explode('|', $data['opportunities'])
        );

        $department->options()->create($data);

        return back()->with('success', 'Option created!');
    }

    public function index(Request $request)
    {
        if (Gate::allows('admin')) {
            return redirect()->route('admin-staffs');
        }

        if ($request->isMethod('GET')) {
            return view('admin.index');
        }

        $credentials = $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attemptWhen($credentials, function ($user) {
            return $user->is_admin;
        })) {
            // Authentication successful.
            $request->session()->regenerate();
            return redirect()->intended('staffs');
        }
        // Authentication not successful.
        return back()->withErrors([
            'name' => 'Invalid username or password.',
        ])->onlyInput('name');
    }

    public function createStaff(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.create-staff');
        }

        $data = $request->validate([
            'name' => 'required|string',
            'post' => 'required|string',
            'description' => 'required|string',
            'email' => 'required|email',
            'photo' => 'required|image',
            'phone_number' => 'required|string',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'degrees' => 'required|string',
            'courses' => 'nullable|string',
            'biography' => 'required|string',
            'conferences_submits' => 'nullable|string',
            'certifications_trainings' => 'nullable|string',
            'distinctions' => 'nullable|string',
        ]);

        $skills = $request->session()->get('skills');
        $books_publications = $request->session()->get('books_publications');

        // Splittin items
        $data['degrees'] = json_encode(explode('|', $data['degrees']));
        if ($request->courses) {
            $data['courses'] = json_encode(explode('|', $data['courses']));
        }
        if ($request->conferences_submits) {
            $data['conferences_submits'] = json_encode(explode('|', $data['conferences_submits']));
        }
        if ($request->certifications_trainings) {
            $data['certifications_trainings'] = json_encode(explode('|', $data['certifications_trainings']));
        }
        if ($request->distinctions) {
            $data['distinctions'] = json_encode(explode('|', $data['distinctions']));
        }

        if (empty($skills)) {
            return back()
                ->with('error', 'Please add at least a skill.')
                ->withInput($request->all());
        }

        // Converting skills and books_publications into single associative array.

        $data['skills'] = json_encode($this->toAssociativeArray($skills));
        $data['books_publications'] = json_encode($this->toAssociativeArray($books_publications));

        $data['photo'] = $request->file('photo')->store("staffs", 'public');

        Staff::create($data);

        $request->session()->forget(['skills', 'books_publications']);

        return back()->with('success', "Staff's info successfully uploaded.");
    }

    protected function toAssociativeArray($array)
    {
        if (is_array($array)) {
            $output = [];
            foreach ($array as $data) {
                foreach ($data as $key => $value) {
                    $output[$key] = $value;
                }
            }
            return $output;
        }
        return null;
    }

    public function staffs()
    {
        $staffs = Staff::paginate(10);
        return view('admin.staffs', compact('staffs'));
    }

    public function deleteStaff($id)
    {
        $staff = Staff::findOrFail($id);
        Storage::disk('public')->delete($staff->photo);
        $staff->delete();
        return back()->with('success', 'Staff deleted!');
    }

    public function testimonials()
    {
        $testimonials = Testimonial::paginate(10);
        return view('admin.testimonials', compact('testimonials'));
    }

    public function deleteTestimonial($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        Storage::disk('public')->delete($testimonial->photo);
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted!');
    }

    public function excos()
    {
        $excos = Exco::orderBy('academic_year', 'desc')->paginate(10);
        return view('admin.excos', compact('excos'));
    }

    public function deleteExco($id)
    {
        $exco = Exco::findOrFail($id);
        Storage::disk('public')->delete($exco->photo);
        $exco->delete();
        return back()->with('success', 'Exco deleted!');
    }

    public function news()
    {
        $news = News::paginate(10);
        return view('admin.news', compact('news'));
    }

    public function deleteNews($id)
    {
        $news = News::findOrFail($id);
        Storage::disk('public')->delete($news->photo);
        $news->delete();
        return back()->with('success', 'News deleted!');
    }

    public function achievements()
    {
        $achievements = Achievement::paginate(10);
        return view('admin.achievements', compact('achievements'));
    }

    public function deleteAchievement($id)
    {
        $achievement = Achievement::findOrFail($id);
        Storage::disk('public')->delete($achievement->photo);
        $achievement->delete();
        return back()->with('success', 'Achievement deleted!');
    }

    public function requirements()
    {
        $requirements = Requirement::where('ub_calendar', '=', null)
            ->where('communique', '=', null)
            ->paginate(10);
        $calendar = Requirement::where('ub_calendar', '!=', null)->first();
        return view('admin.requirements', compact('requirements', 'calendar'));
    }

    public function deleteRequirement($id)
    {
        $requirement = Requirement::findOrFail($id);
        Storage::disk('public')->delete($requirement->photo);
        $requirement->delete();
        return back()->with('success', 'Requirement deleted!');
    }

    public function deleteCalendar($id)
    {
        $calendar = Requirement::findOrFail($id);
        Storage::disk('public')->delete($calendar->photo);
        $calendar->delete();
        return back()->with('success', 'Calendar deleted!');
    }

    public function courses()
    {
        $courses = Course::paginate(20);
        foreach ($courses as $course) {
            $option = $course->option()->first();
            $course->option = $option->name;
        }

        return view('admin.courses', compact('courses'));
    }

    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return back()->with('success', 'Course deleted!');
    }

    public function createCourse(Request $request)
    {
        if ($request->isMethod('GET')) {
            $nums = Help::creditValues();
            $levels = Help::levels();
            $options = Option::all();
            return view('admin.create-course', compact('nums', 'levels', 'options'));
        }

        $request->validate([
            'code' => 'required|string',
            'title' => 'required|string',
            'credit_value' => 'required|integer',
            'master' => 'required|string',
            'level' => 'required|string',
            'semester' => 'required|string',
            'option_id' => 'required|integer',
        ]);

        $data = $request->except(['option_id']);

        $option = Option::findOrFail($request->option_id);
        $option->courses()->create($data);

        return back()->with('success', 'Course info uploaded successfully.');
    }

    public function faqs()
    {
        $faqs = Faq::paginate(10);
        return view('admin.faqs', compact('faqs'));
    }

    public function deleteFaq($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();
        return back()->with('success', 'FAQ deleted!');
    }

    public function createFaq(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.create-faq');
        }

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        Faq::create($data);

        return back()->with('success', 'FAQ created!');
    }

    public function communique(Request $request)
    {
        $request->validate(['communique' => 'required|file|mimetypes:application/pdf']);

        $data['communique'] = $request->file('communique')->store('requirements', 'public');

        $communique = Requirement::where('communique', '!=', null)->first();
        if ($communique) {
            Storage::disk('public')->delete($communique->communique);
            $communique->communique = $data['communique'];
            $communique->update();
        } else {
            Requirement::create($data);
        }

        return back()->with('success', 'Communique updated!');
    }

    public function createDeveloper(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('admin.create-developer');
        }

        $data = $request->validate([
            'name' => 'required|string|min:3|unique:developers',
            'description' => 'required|string',
            'slogan' => 'required|string',
            'github' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'whatsapp' => 'nullable|url',
            'email' => 'required|email',
            'phone' => 'required|string',
            'whatsapp_num' => 'required|string',
            'photo' => 'required|image',
        ]);

        $data['photo'] = $request->file('photo')->store('developers', 'public');
        Developer::create($data);

        return back()->with('success', 'Developer created!');
    }

    public function developers()
    {
        $developers = Developer::paginate(10);
        return view('admin.developers', compact('developers'));
    }

    public function deleteDeveloper($id)
    {
        $developer = Developer::findOrFail($id);
        Storage::disk('public')->delete($developer->photo);
        $developer->delete();
        return back()->with('success', 'Developer deleted!');
    }

}