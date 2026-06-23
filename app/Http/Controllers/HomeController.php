<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\CaseStudy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('category')->latest()->take(3)->get();
        $caseStudies = CaseStudy::where('status', 1)->take(3)->get();
        return view('frontend.index', compact('blogs', 'caseStudies'));
    }

    public function pages($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        // dd($page);

        return view('frontend.pages', compact('page'));
    }

    public function Gallery()
    {
        $galleries = Gallery::latest()->get();
        return view('frontend.gallery', compact('galleries'));
    }

    public function mediaInsights()
    {
        $blogs = Blog::with('category')->latest()->paginate(9);
        return view('frontend.media-insights', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::with('category')->where('slug', $slug)->firstOrFail();
        $recentBlogs = Blog::latest()->take(3)->get();
        $categories = Category::withCount('blogs')->get();

        return view('frontend.media-insights-details', compact('blog', 'recentBlogs', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $blogs = Blog::with('category')
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(6);
        $categories = Category::withCount('blogs')->get();
        return view('frontend.media-insights', compact('blogs', 'categories', 'category'));
    }


    public function caseStudies()
    {
        $caseStudies = CaseStudy::where('status', 1)->latest()->get();

        return view('frontend.case-studies', compact('caseStudies'));
    }

    public function caseStudyDetails($slug)
    {
        $caseStudy = CaseStudy::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('frontend.case-study-details', compact('caseStudy'));
    }


    public function contactSubmit(Request $request)
    {
        $request->validate([
            'fname' => ['required', 'regex:/^[A-Za-z ]+$/', 'max:255'],
            'lname' => ['required', 'regex:/^[A-Za-z ]+$/', 'max:255'],
            'phone' => ['required', 'digits:10'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'fname.regex' => 'First name should contain only letters.',
            'lname.regex' => 'Last name should contain only letters.',
        ]);

        $data = [
            'name' => strip_tags($request->fname . ' ' . $request->lname),
            'mobile' => strip_tags($request->phone),
            'email' => strip_tags($request->email),
            'message' => strip_tags($request->message),
        ];

        $html = '
        <div style="font-family:Arial;background:#f4f8f8;padding:20px">
            <div style="max-width:600px;margin:auto;background:#fff;border-radius:10px;border:1px solid #e5e5e5">
                <div style="background:#011D57;color:#fff;padding:18px;text-align:center">
                    <h2>Contact Enquiry</h2>
                </div>

                <div style="padding:25px">
                    <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;border:1px solid #eee">
                        <tr style="background:#e8f3f3">
                            <td><b>Name</b></td>
                            <td>' . $data['name'] . '</td>
                        </tr>
                        <tr>
                            <td><b>Mobile</b></td>
                            <td>' . $data['mobile'] . '</td>
                        </tr>
                        <tr style="background:#e8f3f3">
                            <td><b>Email</b></td>
                            <td>' . $data['email'] . '</td>
                        </tr>
                        <tr>
                            <td><b>Message</b></td>
                            <td>' . $data['message'] . '</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>';

        Mail::send([], [], function ($mail) use ($data, $html) {

            $mail->to('seeongreen@gmail.com')
                ->subject('New Contact Enquiry - ' . $data['name'])
                ->from(config('mail.from.address'), config('mail.from.name'))
                ->html($html);
        });

        return redirect()->route('thankyou')
            ->with('success', 'Your message has been sent successfully.');
    }

    public function appointmentSubmit(Request $request)
    {

        $request->validate([

            'name' => 'required|regex:/^[A-Za-z ]+$/',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'date_time' => 'required',
            'service' => 'required',

        ]);

        $data = [

            'name' => strip_tags($request->name),
            'email' => strip_tags($request->email),
            'phone' => strip_tags($request->phone),
            'date_time' => strip_tags($request->date_time),
            'service' => strip_tags($request->service),

        ];

        $html = '

                <div style="font-family:Arial;background:#f4f8f8;padding:20px">

                <div style="max-width:600px;margin:auto;background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #e5e5e5">


                <!-- header -->
                <div style="background:#0C6161;color:#ffffff;padding:18px;text-align:center">

                <h2 style="margin:0;font-weight:600">
                New Appointment Booking
                </h2>

                </div>



                <!-- content -->
                <div style="padding:25px">

                <p style="margin-bottom:20px;font-size:14px;color:#333">

                You have received a new appointment request from website.

                </p>



                <table width="100%"
                cellpadding="10"
                cellspacing="0"

                style="
                border-collapse:collapse;
                font-size:14px;
                border:1px solid #eee;
                ">


                <tr style="background:#e8f3f3">

                <td width="35%">
                <b>Patient Name</b>
                </td>

                <td>
                ' . $data['name'] . '
                </td>

                </tr>



                <tr>

                <td>
                <b>Email</b>
                </td>

                <td>
                ' . $data['email'] . '
                </td>

                </tr>



                <tr style="background:#e8f3f3">

                <td>
                <b>Mobile</b>
                </td>

                <td>
                ' . $data['phone'] . '
                </td>

                </tr>



                <tr>

                <td>
                <b>Appointment Date</b>
                </td>

                <td>
                ' . $data['date_time'] . '
                </td>

                </tr>



                <tr style="background:#e8f3f3">

                <td>
                <b>Service</b>
                </td>

                <td>
                ' . $data['service'] . '
                </td>

                </tr>



                </table>



                <p style="
                margin-top:20px;
                font-size:13px;
                color:#666">

                This appointment request was submitted from website form.

                </p>

                </div>



                <!-- footer -->
                <div style="
                background:#0C6161;
                color:#fff;
                padding:12px;
                text-align:center;
                font-size:12px">

                © ' . date('Y') . ' Dr Sanjeev Kalra.
                All rights reserved.

                </div>



                </div>

                </div>

                ';

        Mail::send([], [], function ($mail) use ($html, $data) {

            $mail->to("drsanjeevkalra11@icloud.com")
                ->subject("New Appointment - " . $data['name'])
                ->from("drsanjeevkalra11@icloud.com", "Appointment")
                ->html($html);
        });

        return redirect()->route('thankyou');
    }
}
