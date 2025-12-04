<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Log;
// use App\Models\Ad;


// class AdController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index()
//     {
//         $ads = Ad::latest()->paginate(10);
//     return view('ads.index', compact('ads'));
//     }

//     /**
//      * Show the form for creating a new resource.
//      */
//     public function create()
//     {
//         return view('ads.create');
//     }

//     /**
//      * Store a newly created resource in storage.
//      */


// public function store(Request $request)
// {
//     // try {
//         $validated = $request->validate([
//             'name' => 'required|string|max:255',
//             'email' => 'required|string',
//             'password' => 'required',
//         ]);

//         Ad::create($validated);
//         return redirect()->route('ads.index')->with('success', 'Ad created successfully!');

//     // } catch (\Throwable $e) {

//     //     fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
//     //     Log::error($e->getMessage());
//     //     // Retourne une réponse JSON ou redirection avec message d'erreur
//     //     return response()->view('errors.custom', ['message' => $e->getMessage()], 500);

//         // if (app()->runningInConsole()) {
//         //     fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
//         //     exit(84);
//         // }

//         // return back()->with('error', $e->getMessage());


//         Log::error($e->getMessage());

//         // Retourne une réponse JSON ou redirection avec message d'erreur
//         return response()->view('errors.custom', ['message' => $e->getMessage()], 500);
//     }


//     /**
//      * Display the specified resource.
//      */
//     public function show(string $id)
//     {
//         //
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit(Ad $ad)
//     {
//         return view('ads.edit', compact('ad'));
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update(Request $request, Ad $ad)
// {
//     $validated = $request->validate([
//         'title' => 'required|string|max:255',
//         'description' => 'required|string',
//         'price' => 'required|numeric',
//         'phone_number' => 'nullable|string|max:20',
//     ]);

//     $ad->update($validated);

//     return redirect()->route('ads.index')->with('success', 'Ad updated successfully!');
// }

// public function destroy(Ad $ad)
// {
//     $ad->delete();
//     return redirect()->route('ads.index')->with('success', 'Ad deleted successfully!');
// }
// }
