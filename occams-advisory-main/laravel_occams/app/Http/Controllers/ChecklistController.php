<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChecklistLead;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;      // <--- ADD THIS
use Illuminate\Support\Facades\Log;       // <--- ADD THIS

class ChecklistController extends Controller
{
    // 1. Handle the Form Submission
    public function store(Request $request)
    {
        // --- A. VALIDATION ---
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->errors()->first()
            ]);
        }

        // --- B. SAVE TO DATABASE ---
        try {
            ChecklistLead::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'page_url' => $request->page_url,
                'ip_address' => $request->ip(),
            ]);
        } catch (\Exception $e) {
            Log::error("DB Save Failed: " . $e->getMessage());
            // We continue execution so we can still try to send the email
        }

        // --- C. SEND EMAILS (This was missing!) ---
        try {
            $emailData = $request->all();
            // $adminEmail = 'ashfaq.akhtar@occamsadvisory.com';
             $adminEmail = 'rajat.garg@occamsadvisory.com';
            $filePath = public_path('assets/documents/eor-checkout.pdf'); // Check this path!

            // 1. Send to Admin
            Mail::send('emails.checklist', $emailData, function ($mail) use ($adminEmail) {
                $mail->from('eor@occamsadvisory.com', 'Occams Advisory');
                $mail->to($adminEmail);
                $mail->subject('New Entry: EOR Checklist Download');
            });

            // 2. Send to User (with PDF)
            Mail::send('emails.eor-thank-you', $emailData, function ($mail) use ($request, $filePath) {
                $mail->from('eor@occamsadvisory.com', 'Occams Advisory');
                $mail->to($request['email']);
                $mail->subject('Your Occams EOR Checklist');

                if (file_exists($filePath)) {
                    $mail->attach($filePath, [
                        'as' => 'Occams-EOR-Checklist.pdf',
                        'mime' => 'application/pdf',
                    ]);
                }
            });

            return response()->json([
                'status' => 200,
                'message' => 'Success! Please check your email.',
                'download_url' => asset('assets/documents/eor-checkout.pdf')
            ]);

        } catch (\Exception $e) {
            // Log the specific error if email fails
            Log::error("Email Error: " . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'Saved to database, but email failed. Error: ' . $e->getMessage()
            ]);
        }
    }

    // 2. View the List (The "Admin" Page)
    public function index()
    {
        $leads = ChecklistLead::orderBy('created_at', 'desc')->paginate(10);
        return view('checklist-admin', compact('leads'));
    }

    // 3. Export to Excel (Add this back so your Export button works)
    public function exportData()
    {
        $leads = ChecklistLead::orderBy('created_at', 'desc')->get();
        $fileName = 'checklist-leads-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Page URL', 'IP Address', 'Date']);
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id, $lead->name, $lead->email, $lead->phone,
                    $lead->page_url, $lead->ip_address, $lead->created_at
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
