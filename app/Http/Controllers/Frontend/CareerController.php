<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::active()
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('frontend.career.index', compact('careers'));
    }
    
    public function show($slug)
    {
        $career = Career::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
            
        if ($career->deadline && $career->deadline < now()) {
            return redirect()->route('career.index')
                ->with('error', 'Lowongan ini sudah ditutup.');
        }
        
        return view('frontend.career.show', compact('career'));
    }
    
    public function apply(Request $request, Career $career)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'cv' => 'required|file|mimes:pdf|max:2048',
            'cover_letter' => 'nullable|string'
        ]);
        
        // Store CV
        $cvPath = $request->file('cv')->store('applications', 'public');
        
        // Send email notification (implement as needed)
        // Mail::to('hr@karmand.com')->send(new ApplicationReceived($validated, $cvPath));
        
        return back()->with('success', 'Lamaran Anda telah terkirim. Kami akan menghubungi Anda segera.');
    }
}