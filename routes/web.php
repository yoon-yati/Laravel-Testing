<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ideas=session()->get('ideas',[]);
    // dd($idea);
    return view('ideas',[
        'ideas' => $ideas
    ]);
});

Route::post('/ideas', function () {
    // dd(request()->all());

    $idea=request('idea');
    session()->push('ideas',$idea);
    return redirect('/');

});

//Temporary
Route::get('/delete-ideas', function () {
    session()->forget('ideas');
    return redirect('/');
});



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
