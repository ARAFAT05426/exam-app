<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmailSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class EmailSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailSetting $EmailSetting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        try {
            $email = EmailSetting::firstOrCreate();
            return view('pages.admin.setting.email.edit', compact('email'));
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['failed' => 'Failed to load email settings. Please try again.']);
        }
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer'       => 'required|string',
            'mail_host'         => 'required|string',
            'mail_port'         => 'required|integer',
            'mail_username'     => 'required|string',
            'mail_password'     => 'required|string',
            'mail_encryption'   => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name'    => 'required|string',
        ]);

        try {
            $emailSetting = EmailSetting::firstOrFail();

            $emailSetting->update($validated);

            Cache::forget('email_settings');
            Cache::rememberForever('email_settings', function () {
                return EmailSetting::first();
            });

            return redirect()
                ->route('settings.email.edit', $emailSetting->id)
                ->with('success', 'Email settings updated successfully.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['update_failed' =>  $e->getMessage() || 'Something went wrong while updating the email settings. Please try again.'])
                ->withInput();
        }
    }

    public function test(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            Mail::raw('This is a test email from your Laravel app.', function ($message) use ($request) {
                $message->to($request->test_email)
                    ->subject('Test Email');
            });

            return back()->with('success', 'Test email sent to ' . $request->test_email);
        } catch (\Exception $e) {
            report($e);
            return back()->withErrors(['email_failed' => 'Failed to send test email: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailSetting $emailSetting)
    {
        //
    }
}
