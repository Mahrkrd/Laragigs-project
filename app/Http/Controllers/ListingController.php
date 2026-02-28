<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    // ListingController.php
        public function index() {
        // #region agent log
        $logPath = 'c:\\Users\\Mahir\\Herd\\course\\.cursor\\debug.log';
        $logEntry = [
            'sessionId' => 'debug-session',
            'runId' => 'initial',
            'hypothesisId' => 'H3',
            'location' => 'ListingController.php:index',
            'message' => 'Entered index method',
            'data' => ['route' => '/'],
            'timestamp' => round(microtime(true) * 1000),   
        ];
        @file_put_contents($logPath, json_encode($logEntry) . PHP_EOL, FILE_APPEND);
        // #endregion agent log

            $listings = Listing::Paginate(6);
            return view('listings.index', compact('listings'));
        }

    
    // show Single Listing
    public function show(Listing $listing){
         return view('listings.show', [
            'listing' => $listing
    ]);
    }

    // Show create form
    public function create(){
        return view('listings.create');
    } 

    // Store Listing Data
   public function store(Request $request){
    $formFields = $request->validate([
        'title' => 'required',
        'company' => ['required', Rule::unique('listings', 'company')],
        'location' => 'required',
        'phone' => 'required',
        'email' => ['required', 'email'],
        'description' => 'required',
    ]);

    if($request->hasFile('logo')) {
        $formFields['logo'] = $request->file('logo')->store('logos', 'public');
    }

    // This assigns the owner of the listing
    $formFields['user_id'] = auth()->id(); 

    Listing::create($formFields);

    return redirect('/')->with('message', 'Listing Created Successfully!');
}

    // Show Edit form
    public function edit(Listing $listing){
        return view('listings.edit' , ['listing' => $listing]);
    }

     // Update Listing Data
    public function update(Request $request, Listing $listing){
        $formFields = $request->validate([
        'title' => 'required',
        'company' => ['required', Rule::unique('listings',
        'company')],
        'location' => 'required',
        'phone' => 'required',
        'email' => ['required', 'email'],
        'description' => 'required'
    ]);

    if($request->hasFile('logo')) {
        $formFields['logo'] = $request->file('logo')
        ->store('logos', 'public');
    }
   

    $listing->update($formFields);

    

    return back()->with('message', 'Listing Updated Successfully!');
    }


    // Delete Listing
    public function destroy(Listing $listing){
        $listing->delete();
        return redirect('/')->with('message', 'Listing Deleted Successfuly!');
    }

    //Manage Listings
    public function manage(){
        // #region agent log
        $logPath = 'c:\\Users\\Mahir\\Herd\\course\\.cursor\\debug.log';
        $logEntryEnter = [
            'sessionId' => 'debug-session',
            'runId' => 'initial',
            'hypothesisId' => 'H1',
            'location' => 'ListingController.php:manage',
            'message' => 'Entered manage method',
            'data' => [
                'route' => '/listings/manage',
                'userId' => auth()->id(),
            ],
            'timestamp' => round(microtime(true) * 1000),
        ];
        @file_put_contents($logPath, json_encode($logEntryEnter) . PHP_EOL, FILE_APPEND);
        // #endregion agent log

        $response = view('listings.manage');

        // #region agent log
        $logEntryExit = [
            'sessionId' => 'debug-session',
            'runId' => 'initial',
            'hypothesisId' => 'H2',
            'location' => 'ListingController.php:manage',
            'message' => 'Returning manage view',
            'data' => [
                'view' => 'listings.manage',
            ],
            'timestamp' => round(microtime(true) * 1000),
        ];
        @file_put_contents($logPath, json_encode($logEntryExit) . PHP_EOL, FILE_APPEND);
        // #endregion agent log

        return $response;
    }
 
}   