<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseStudy;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CaseStudyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $caseStudies = CaseStudy::latest()->paginate(12);
        return view('profile.case-studies.index', compact('caseStudies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('profile.case-studies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
        {
            $data = $request->validate([
                'title' => 'required',
                'location' => 'required',
                'project_type' => 'required',
                'image' => 'nullable|image',
                'overview' => 'nullable',

                // Optional SEO fields
                'meta_title' => 'nullable|string',
                'meta_description' => 'nullable|string',
                'meta_keywords' => 'nullable|string',
                'canonical_url' => 'nullable|string',
                'og_title' => 'nullable|string',
                'og_description' => 'nullable|string',
            ]);

            // Upload Image
            if ($request->hasFile('image')) {

                $file = $request->file('image');
                $filename = time() . '.' . $file->getClientOriginalExtension();

                $file->move(public_path('uploads/case-studies'), $filename);

                $data['image'] = 'uploads/case-studies/' . $filename;
            }

            // Basic Fields
            $data['slug'] = Str::slug($request->title);
            $data['features'] = $request->features;
            $data['capacity_kw'] = $request->capacity_kw;
            $data['industry'] = $request->industry;
            $data['completion_time'] = $request->completion_time;
            $data['status'] = $request->status;

            // SEO Fields
            $data['meta_title'] = $request->meta_title
                ?: $request->title . ' | Seeon Green Energy';

            $data['meta_description'] = $request->meta_description
                ?: Str::limit(strip_tags($request->overview), 160);

            $data['meta_keywords'] = $request->meta_keywords
                ?: implode(', ', [
                    $request->title,
                    $request->location,
                    $request->project_type,
                    'solar EPC',
                    'rooftop solar',
                    'renewable energy',
                    'Seeon Green'
                ]);

            $data['canonical_url'] = $request->canonical_url
                ?: url('/case-study/' . $data['slug']);

            $data['og_title'] = $request->og_title
                ?: $data['meta_title'];

            $data['og_description'] = $request->og_description
                ?: $data['meta_description'];

            CaseStudy::create($data);

            return redirect()
                ->route('admin.case-studies.index')
                ->with('success', 'Case study created successfully.');
        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(CaseStudy $caseStudy)
    {
        return view('profile.case-studies.create', compact('caseStudy'));
    }

    /**
     * Update the specified resource in storage.
     */


     public function update(Request $request, CaseStudy $caseStudy)
    {
        $data = $request->validate([
            'title' => 'required',
            'location' => 'required',
            'project_type' => 'required',
            'image' => 'nullable|image',
            'overview' => 'nullable',

            // Optional SEO fields
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string',
            'og_title' => 'nullable|string',
            'og_description' => 'nullable|string',
        ]);

        // Upload New Image
        if ($request->hasFile('image')) {

            // Delete old image
            if ($caseStudy->image && File::exists(public_path($caseStudy->image))) {
                File::delete(public_path($caseStudy->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/case-studies'), $filename);

            $data['image'] = 'uploads/case-studies/' . $filename;
        }

        // Basic Fields
        $data['slug'] = Str::slug($request->title);
        $data['features'] = $request->features;
        $data['capacity_kw'] = $request->capacity_kw;
        $data['industry'] = $request->industry;
        $data['completion_time'] = $request->completion_time;
        $data['status'] = $request->status;

        // SEO Fields
        $data['meta_title'] = $request->meta_title
            ?: $request->title . ' | Seeon Green Energy';

        $data['meta_description'] = $request->meta_description
            ?: Str::limit(strip_tags($request->overview), 160);

        $data['meta_keywords'] = $request->meta_keywords
            ?: implode(', ', [
                $request->title,
                $request->location,
                $request->project_type,
                'solar EPC',
                'rooftop solar',
                'renewable energy',
                'Seeon Green'
            ]);

        $data['canonical_url'] = $request->canonical_url
            ?: url('/case-study/' . $data['slug']);

        $data['og_title'] = $request->og_title
            ?: $data['meta_title'];

        $data['og_description'] = $request->og_description
            ?: $data['meta_description'];

        $caseStudy->update($data);

        return redirect()
            ->route('admin.case-studies.index')
            ->with('success', 'Case study updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CaseStudy $caseStudy)
    {
        if ($caseStudy->image && File::exists(public_path($caseStudy->image))) {
            File::delete(public_path($caseStudy->image));
        }

        $caseStudy->delete();

        return back()->with('success', 'Case study deleted successfully.');
    }
}
