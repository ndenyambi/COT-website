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
}