<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function loginPage(){
        if(Auth::id()){
            return redirect()->route('books.index');
        }
        return view('login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials)){
            return redirect()->route('books.index');
        }
        return redirect()->back();
    }

    

    public function logout(){
        Auth::logout();
        return redirect()->route('home');
    }
}

//     public function dashboardPage(){

//          // 1
//             return view('dashboard');

//         // 3
//         // Gate::authorize('isAdmin');
//         // return view('dashboard');

//         // 2
//         // if(Gate::allows('isAdmin')){
//         //     return view('dashboard');
//         // }else{
//         //     return "Access Denied";
//         // }

       
//     }

//     public function viewProfile(int $userId){
//         // 1
//         // it works only when bith conditions would be true
//         // Gate::any(['view-profile','update-post'],$userId);
//         Gate::any('view-profile',$userId);
//         // it works only when bith conditions would not be true
//         // Gate::none(['view-profile','update-post'],$userId);
//         Gate::authorize('view-profile',$userId);
//         $user = User::findorfail($userId);
//         return view('profile', compact('user'));


//         // 2
//         // if(Gate::allows('view-profile', $userId)){
//         //     $user = User::findorfail($userId);
//         //   // return $user;
//         //    return view('profile', compact('user'));
//         // }else{
//         //     abort(403);
//         //     // return redirect()->route('dashboard');
//         // }

//     //  *****
//     //     $user = User::findorfail($userId);
//     //     // return $user;
//     //    return view('profile', compact('user'));
//     }

//     public function viewPost(){
//         $posts = Post::where('user_id', Auth::id())->get();
//         // return $posts;
//        return view('posts', compact('posts'));
//     }

//     public function updatePost(int $postId){
//         $post = Post::find($postId);
//         $targetUser = $post->user_id;
//         Gate::authorize('update-post', $targetUser);
//         return $post;
//     }

//     // public function deletePost(int $postId){
//     //     $post = Post::find($postId);
//     //     $targetUser = $post->user_id;
//     //     Gate::authorize('delete-post', $targetUser);
//     //     $post->delete();
//     // }
// }

// namespace App\Http\Controllers;

// use App\Models\User;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

// class UserController extends Controller
// {
//     public function register(Request $request){
//         $data = $request->validate([
//             'name' => 'required',
//             'email' => 'required|email',
//             'password' => 'required|confirmed',
//             'age' => 'required|numeric',
//             'role' => 'required',
//         ]);

//         $user = User::create($data);
//         // created user id will return in user variable
//         if($user){
//             return redirect()->route('login');
//         }
//     }
//      public function login(Request $request){
//         $credentials = $request->validate([
//             'email' => 'required|email',
//             'password' => 'required',
//         ]);

//         if(Auth::attempt($credentials)){
//            return redirect()->route('dashboard');
//         }
//      }

//      public function dashboardPage(){
//         if(Auth::check()){
//             return view('dashboard');
//         }else{
//             return redirect()->route('login');
//         }
//      }

//      public function loginPage(){
//         if(Auth::id()){
//             return view('dashboard');
//         }else{
//             return redirect()->route('login');
//         }
//      }

//      public function innerPage(){
//         // user can see inner page even if logout
//         // if(Auth::guest()){
//         // user can see inner page only if login
//         if(Auth::check()){
//             return view('inner-page');
//         }else{
//             return redirect()->route('login');
//         }
//      }

//      public function logout(){
//         Auth::logout();
//         return view('login');
//         // return redirect()->view('login');
//      }
// }
