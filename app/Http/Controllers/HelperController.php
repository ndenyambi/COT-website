<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HelperController extends Controller
{
    public static function academicYears()
    {
        $max_year = explode('_', session('academic_year'))[1];
        $years = [];
        for ($i = $max_year; $i >= 2020; $i--) {
            $yr = $i - 1 . '_' . $i;
            array_push($years, $yr);
        }
        return $years;
    }

    public function changeYear(Request $request)
    {
        return redirect()->route('excos', [
            'academic_year' => $request->academic_year,
            'type' => $request->type,
        ]);
    }

    public static function isLiked(News $news)
    {
        $liked = false;
        if (Auth::check()) {
            $liked = Like::where('user_id', Auth::id())
                ->where('news_id', $news->id)
                ->exists();
        }
        return $liked;
    }

    public function like($id)
    {
        $user = Auth::user();
        $news = News::find($id);
        $like = Like::where('user_id', $user->id)
            ->where('news_id', $news->id);
        if ($like->exists()) {
            $like->delete();
        } else {
            Like::create([
                'user_id' => $user->id,
                'news_id' => $news->id,
            ]);
        }
        return response(200);
    }

    public function comment(Request $request, $id)
    {
        $request->validate(['comment' => 'required|string']);
        $news = News::findOrFail($id);
        $user = Auth::user();
        $comment = $news->comments()->create([
            'user_id' => $user->id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'photo' => $user->photo, //Don't prepend /storage as the image comes from google.
            'name' => $user->name,
            'comment' => $comment->comment,
            'time' => $comment->created_at->diffForHumans(),
        ], 201);
    }

    public function changeDepartment(Request $request)
    {
        return redirect()->route('requirements', [
            'department' => $request->department,
        ]);
    }

    public function addSkill(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'percentage' => 'required|integer',
        ]);

        $data = [$request->title => $request->percentage];

        $request->session()->push('skills', $data);
        return response(201, 201);
    }

    public function addBookOrPublication(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'link' => 'required|url',
        ]);

        $data = [$request->title => $request->link];

        $request->session()->push('books_publications', $data);
        return response(201, 201);
    }

    // The following below may be deleted

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string',
            'photo' => 'nullable|image',
        ]);

        $data['password'] = Hash::make($data['password']);

        if ($request->has('photo')) {
            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        User::create($data);
        return response("User created", 201);
    }

    public function login(Request $request)
    {
        $data = array(
            'name' => 'junior',
            'password' => '12345',
        );

        if (Auth::attempt($data)) {
            $request->session()->regenerate();

            $token = $request->user()->createToken(time());

            return response(['token' => $token->plainTextToken]);
        }

        return response("Invalid name or password.", 403);
    }

    public static function excoPosts()
    {
        $posts = [
            'president', //1
            'vice president', //2
            'secretary general', //3
            'vice secretary general', //4
            'financial secretary', //5
            'treasurer', //6
            'academic affairs officer', //7
            'public relation officer', //8
            'auditor 1', //9
            'auditor 2', //10
            'sports coordinator 1', //11
            'sports coordinator 2', //12
            'welfare officer', //13
            'general organizer', //14
        ];

        return $posts;
    }

    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image']);

        $imagePath = $request->file('image')->store('news', 'public');

        return response(['url' => "/storage/$imagePath"]);
    }

    public static function qualifications()
    {
        $qualifications = [
            'bachelor of technology',
            'master of technology',
            'HND (higher national diploma)',
        ];

        return $qualifications;
    }

    public static function departments()
    {
        $departments = [
            'computer',
            'electrical',
            'mechanical',
        ];

        return $departments;
    }

    public static function options()
    {
        $options = [
            /** Computer */
            'software',
            'network',

            /** Electrical */
            'telecommunication',
            'power electronics',
            'renewable energy',
            'biomedical equipments',

            /** Mechanical */
            'mechatronics',
            'manufacturing',
            'thermo fluid',
            'automobile',
            'coastal engineering',
        ];
        return $options;
    }

    public static function degrees()
    {
        $degrees = [
            'B-Tech Computer Engineering',
            'B-Tech Electrical Engineering',
            'B-Tech Mechanical Engineering',
            'M-Tech Computer Engineering',
            'M-Tech Electrical Engineering',
            'M-Tech Mechanical Engineering',
        ];
        return $degrees;
    }

    public static function creditValues()
    {
        $cv = [];
        for ($i = 1; $i < 16; $i++) {
            $cv[] = $i;
        }

        return $cv;
    }

    public static function levels()
    {
        $levels = [
            'level 200',
            'level 300',
            'level 400',
            'masters 1',
            'masters 2',
            'HND',
        ];

        return $levels;
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public static function spiltArrayIntoSubArrays($data, int $n)
    {
        $results = [];
        $subArray = [];

        foreach ($data as $d) {
            array_push($subArray, $d);
            if (count($subArray) == $n) {
                array_push($results, $subArray);
                $subArray = [];
            }
        }

        return $results;
    }
}
