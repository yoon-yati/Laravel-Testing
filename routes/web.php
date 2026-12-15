<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\IdeaController;
use App\Models\Idea;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'placeholder for home page.';
});

Route::middleware('auth')->group(function () {
    Route::get('/ideas', [IdeaController::class, 'index']);
    Route::get('/ideas/create', [IdeaController::class, 'create']);
    Route::post('/ideas', [IdeaController::class, 'store']);
    Route::get('/ideas/{idea}', [IdeaController::class, 'show']);
    Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit']);
    Route::patch('/ideas/{idea}', [IdeaController::class, 'update']);
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy']);

    Route::delete('/logout', [SessionController::class, 'destroy']);

});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

// Route::get('/admin', function () {
//     Gate::authorize('view-admin');

//     return 'Private admin only area';
// })->can('view-admin');
// index
// Route::get('/ideas', function () {

// $ideas=Idea::all();

// $ideas=Idea::query()
// ->when(request('state'),function($query,$state){
//     $query->where('state',$state);
// })
// ->get()
// ;
// dd ($ideas);
// $ideas=DB::table('ideas')->get();
// dd($ideas);
// return $ideas[0]->descriptions;

// $ideas=session()->get('ideas',[]);
// // dd($idea);
// return view('ideas.index',[
//     'ideas' => $ideas,
// ]);
// });

// create
// Route::get('/ideas/create',function(Idea $idea){

//     return view('ideas.create');
// });

// show
// Route::get('/ideas/{idea}',function(Idea $idea){
//    // dd($id);
//     //$ideas=Idea::all();

//     //$idea=Idea::findorFail($id);

//     //     if(is_null($ideas)){
//     //     abort(404);
//     // }

//     //dd($idea);
//     return view('ideas.show',[
//         'idea' => $idea
//     ]);
// });

// edit
// Route::get('/ideas/{idea}/edit',function(Idea $idea){

//     return view('ideas.edit',[
//         'idea' => $idea
//     ]);
// });

// Update
// Route::patch('/ideas/{idea}',function(Idea $idea){
//     $idea->update([
//         'descriptions' => request('descriptions'),
//     ]);

//     return redirect("/ideas/{$idea->id}");

// });

// store
// Route::post('/ideas', function () {
//     // dd(request()->all());

//     //$idea=request('idea');
//     Idea::create([
//         'descriptions'=>request('descriptions'),
//         'state'=>'pending',
//     ]);

//     // session()->push('ideas',$idea);
//     return redirect('/ideas');

// });

// destory
// Route::delete('/ideas/{idea}',function(Idea $idea){

//     $idea->delete();

//     return redirect('/ideas');

// });

// Temporary
// Route::get('/delete-ideas', function () {
//     Idea::turncate();
//     // session()->forget('ideas');
//     return redirect('/');
// });

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/about', function () {
//     return view('about');
//     //return "About Us";
// });

// Route::get('/contact', function () {
//     return view('Contact');
//     //return "About Us";
// });

// Route::view('/', 'welcome', [
//     'greeting' => 'Hello',
//     'person' => request('person' ,'World!'),
// ]);
// Route:: view('/about','about');
// Route:: view('/contact','contact');

// Route:: view('/','welcome',[
//     'tasks' =>[
//         // 'Go to the market',
//         // 'Walk with the dog'
//     ]
// ]);
