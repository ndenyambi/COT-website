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
            'photo' => "/storage/$user->photo",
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
            'president',
            'vice president',
            'secretary general',
            'vice secretary general',
            'financial secretary',
            'treasurer',
            'academic affairs officer',
            'public relation officer',
            'auditor 1',
            'auditor 2',
            'sports coordinator 1',
            'sports coordinator 2',
            'welfare officer',
            'general organizer',
        ];

        return $posts;
    }

    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image']);

        $imagePath = $request->file('image')->store('news', 'public');

        return response(['url' => "/storage/$imagePath"]);
    }
}