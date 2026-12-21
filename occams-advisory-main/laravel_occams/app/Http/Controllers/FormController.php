<?php

namespace App\Http\Controllers;

use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Helpers\Utils;
use Illuminate\Support\Facades\Validator;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class FormController extends Controller
{
    public function postContactForm(Request $request)
    {
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . env('GOOGLE_RECAPTCHA_SECRET') . "&response=" . $request['g-recaptcha-response']);
        $response = json_decode($response, 1);
        if ($response['success'] == false) {
            $response['status'] = 422;
            $response['message'] = "ReCaptcha verification failed.";

            return response()->json($response);
        }

        if ($request['page_url'] == 'contact') {
            $mailTo = ['bipin.singh@occamsadvisory.com', 'mukarram.dhorajiwala@occamsadvisory.com', 'info@occamsadvisory.com', 'connect@occamsadvisory.com'];
        } else {
            $mailTo = ['connect@occamsadvisory.com'];
        }
        // $mailTo = ['ashfaq.akhtar@occamsadvisory.com'];
        $emailData = $request->all();

        $result = Mail::send('emails.contact', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('Enquiry from contact page');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function postErcForm(Request $request)
    {
        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        if ($request['page_url'] == 'erc') {
            $mailSubject = "New Entry: ERC - First Landing page";
        } else {
            $mailSubject = "New Entry: ERC-2- Second Landing page";
        }

        $emailData = $request->all();

        $result = Mail::send('emails.erc', $emailData, function ($mail) use ($request, $mailTo, $mailSubject) {
            $mail->to($mailTo);
            $mail->subject($mailSubject);
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function downloadErcBrochure(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email:filter',
        ]);

        if ($validator->fails()) {
            $response['status'] = 422;
            $response['message'] = $validator->errors()->first();

            return response()->json($response);
        }

        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        $emailData = $request->all();

        $result = Mail::send('emails.download_erc_enquiry', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry: ERC Download Brochure ');
        });

        $result = Mail::send('emails.download_erc_thank_you', $emailData, function ($mail) use ($request) {
            $mail->to($request['email']);
            $mail->subject('Email From ERC Download');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function ercQualilfy(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        $result = Mail::send('emails.erc_qualify', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry: Landing page 7c');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function newlyExtendedErc(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        $result = Mail::send('emails.newly_extended_erc', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry: newly-extended-employee-retention-credit- eight Landing page');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function ercPartnerProgram(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        $result = Mail::send('emails.erc_partner_program', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry: newly-extended-employee-retention-credit- eight Landing page');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function smallBusiness(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'mukarram.dhorajiwala@occamsadvisory.com',
            'brennan.hiegel@occamsadvisory.com'
        ];

        $result = Mail::send('emails.small_business', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry From Small Business');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function exitPopup(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'connect@occamsadvisory.com',
        ];

        $result = Mail::send('emails.exit_popup', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('Exit popup home page');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    // rnd Brochure download controller
    public function downloadRndBrochure(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email:filter',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $emailData = $request->all();
        $filePath = public_path('assets/documents/rnd-white-paper.pdf');

        $mailTo = [
            'david.king@occamsadvisory.com',
            'Steven.Miltonberg@occamsadvisory.com',
            'Bipin.Singh@occamsadvisory.com',
            'gaurav.singh@occamsadvisory.com',
            'zidane.zafar@occamsadvisory.com',
            'connect@occamsadvisory.com',
        ];

        if (!file_exists($filePath)) {
            \Log::error('R&D PDF NOT FOUND: ' . $filePath);
            return response()->json([
                'status' => 500,
                'message' => 'Brochure file is not available right now. Please try again later.',
            ], 500);
        }

        try {

            // ✅ ADMIN MAIL
            Mail::send('emails.download-rnd-enquiry', $emailData, function ($mail) use ($mailTo) {

                $mail->to($mailTo);
                $mail->subject('New Entry From RnD : Download Brochure');

            });

            // ✅ USER MAIL + PDF
            Mail::send('emails.download-rnd-thank-you', $emailData, function ($mail) use ($request, $filePath) {

                $mail->to($request['email']);
                $mail->subject('Your R&D White Paper');
                $mail->attach($filePath, [
                    'as' => 'RND-White-Paper.pdf',
                    'mime' => 'application/pdf',
                ]);
            });

            return response()->json([
                'status' => 200,
                'message' => "Thank you! Please check your email for more details.",
                'download_url' => asset('assets/documents/rnd-white-paper.pdf'),
            ]);

        } catch (\Exception $e) {

            \Log::error('R&D MAIL ERROR: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'Email sending failed. Please try again.'
            ]);
        }
    }


    // rnd step form

    public function researchAndDevelopment(Request $request, LeadService $leadService)
    {
        // ✅ Validation
        $validated = $request->validate([
            'field_1' => 'required|not_in:default',
            'field_2' => 'required|not_in:default',
            'field_3' => 'required|not_in:default',
            'field_4' => 'required|not_in:default',
            'full_name' => 'required|string|max:255',
            'ees_number' => 'required|numeric',
            'email_id' => 'required|email',
            'phone_number' => ['nullable', 'regex:/^(\+1[\s.-]?)?(\([2-9][0-9]{2}\)|[2-9][0-9]{2})[\s.-]?[0-9]{3}[\s.-]?[0-9]{4}$/'],
        ]);

        try {
            // DB write — non-fatal
            try {
                $leadService->saveLead($request, 'research-and-development', [
                    'name' => $request->input('full_name') ?: null,
                    'email' => $request->input('email_id'),
                    'phone' => $request->input('phone_number') ?: null,
                    'message' => implode(PHP_EOL, [
                        'Build or improve products/software/processes: ' . $request->field_1,
                        'Based on engineering/software/hard science: ' . $request->field_2,
                        'Tests different versions or prototypes: ' . $request->field_3,
                        'Asks development capability questions: ' . $request->field_4,
                        'Number of EEs: ' . $request->ees_number,
                    ]),
                ]);
            } catch (\Exception $e) {
                Log::error('R&D saveLead failed: ' . $e->getMessage());
            }

            // ✅ Mail Data
            $mailData = [
                'page_url' => url()->previous(),
                'field_1' => $request->field_1,
                'field_2' => $request->field_2,
                'field_3' => $request->field_3,
                'field_4' => $request->field_4,
                'full_name' => $request->full_name,
                'ees_number' => $request->ees_number,
                'email_id' => $request->email_id,
                'phone_number' => $request->phone_number,
            ];

            // ✅ Mail Send
            Mail::send('emails.research-and-development', $mailData, function ($message) {
                $message->to([
                    'david.king@occamsadvisory.com',
                    'Steven.Miltonberg@occamsadvisory.com',
                    // 'Bipin.Singh@occamsadvisory.com',
                    'harsh.golani@occamsadvisory.com',
                    'zidane.zafar@occamsadvisory.com',
                    'connect@occamsadvisory.com',
                    'gaurav.singh@occamsadvisory.com',
                    // 'ashfaq.akhtar@occamsadvisory.com',
                    // 'vijay.prajapati@occamsadvisory.com',
                ])
                    ->subject('New R&D Qualification Form Submission');
            });

            // External API call — non-fatal
            $apiDebug = ['status' => null, 'body' => null, 'error' => null];
            try {
                $apiResponse = Http::withHeaders([
                    'x-api-token' => 'Bearer 9f7b3c2a8e1d4f6a9c5b7e2d1a3f8c6e4b9d2a7f5c1e3b8a6d4f2c9e7a1b5c3d',
                ])->asJson()->post('https://portal.occamsadvisory.com/portal/wp-json/v1/occams_marketing_rdc_lead', [
                    'business_legal_name'        => $request->full_name,
                    'authorized_signatory_name'  => $request->full_name,
                    'authorized_signatory_email' => $request->email_id,
                    'authorized_signatory_phone' => $request->phone_number ?? '',
                    'campaign_name'              => 'R&D Tax Credit',
                    'street_address'             => 'N/A',
                    'city'                       => 'N/A',
                    'state_of_incorporation'     => 'N/A',
                    'zip'                        => 'N/A',
                    'country'                    => 'US',
                    'comments'                   => implode(' | ', [
                        'Builds/Improves products-software-processes: ' . $request->field_1,
                        'Engineering/software/hard science: ' . $request->field_2,
                        'Tests versions/prototypes: ' . $request->field_3,
                        'Development capability questions: ' . $request->field_4,
                        'Number of EEs: ' . $request->ees_number,
                    ]),
                    'website'                    => 'N/A',
                ]);
                $apiDebug['status'] = $apiResponse->status();
                $apiDebug['body']   = $apiResponse->json();
                Log::info('R&D API response: ' . $apiResponse->status() . ' ' . $apiResponse->body());
            } catch (\Exception $e) {
                $apiDebug['error'] = $e->getMessage();
                Log::error('R&D external API call failed: ' . $e->getMessage());
            }

            // ✅ AJAX Success Response
            return response()->json([
                'status'       => 'success',
                'message'      => 'Email sent successfully!',
                'redirect_url' => url('thank-you'),
                'api_debug'    => $apiDebug,
            ]);

        } catch (\Exception $e) {
            Log::error('R&D form failed: ' . $e->getMessage());

            // ❌ Error Handling
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong!'
            ], 500);
        }
    }

    // audit form validation


    public function auditTax(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com',
            'bipin.singh@occamsadvisory.com',
            'harsh.golani@occamsadvisory.com'
        ];


        $result = Mail::send('emails.audit-tax-enauiry', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry From Audit Advisory Landing page');
        });

        // $result = Mail::send('emails.download-rnd-thank-you', $emailData, function ($mail) use ($request) {
        //     $mail->to($request['email']);
        //     $mail->subject('Email From RND Download');
        // });

        $response['status'] = 200;
        $response['message'] = "Thank you! Please check your email for more details.";

        return response()->json($response);
    }

    public function ercTax(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        $result = Mail::send('emails.erc_tax', $emailData, function ($mail) use ($request, $mailTo) {
            $mail->to($mailTo);
            $mail->subject('New Entry: Anchors Landing page');
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function erc56(Request $request)
    {
        $emailData = $request->all();

        $mailTo = [
            'bipin.singh@occamsadvisory.com',
            'mukarram.dhorajiwala@occamsadvisory.com',
            'vardhman.shah@occamsadvisory.com'
        ];

        $result = Mail::send('emails.erc_5_6', $emailData, function ($mail) use ($request, $mailTo) {
            $mailSubject = 'New Entry: ERC- First Landing page';
            if ($request['page_url'] == 'erc-webinar') {
                $mailSubject = 'New Entry From webinar video';
            }

            $mail->to($mailTo);
            $mail->subject($mailSubject);
        });

        $response['status'] = 200;
        $response['message'] = "Email sent successfully!";

        return response()->json($response);
    }

    public function postEorForm(Request $request)
    {
        // Basic validation
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:150',
            'email' => 'required|email:filter',
            'phone_number' => 'required|string|max:30',
            'company_name' => 'required|string|max:150',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $emailData = $request->all();

        // Recipients for this form
        $mailTo = [
            'rajat.garg@occamsadvisory.com'
        ];

        // Subject can vary depending on the page (if needed)
        $subject = 'New Entry: EOR Form Submission';

        try {
            Mail::send('emails.eor', $emailData, function ($mail) use ($mailTo, $subject) {
                $mail->to($mailTo);
                $mail->subject($subject);
            });

            return response()->json([
                'status' => 200,
                'message' => 'Email sent successfully!',
            ]);
        } catch (\Throwable $e) {
            // optional: log error
            \Log::error('EOR form mail failed: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong, please try again later',
            ], 500);
        }
    }

    // tarrif-refund email
    public function tarrifRefund(Request $request, LeadService $leadService)
    {
        // Validation
        $validated = $request->validate([
            'business_legal_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'company_website' => 'required|string|max:255',
            'best_time_to_reach' => 'required|string|max:255',
            'importer_of_record' => 'required|not_in:default',
            'primary_industry' => 'required|not_in:default',
            'estimated_tariff_spend' => 'required|not_in:default',
        ]);

        try {
            // DB write — non-fatal, don't block emails if it fails
            try {
                $leadService->saveLead($request, 'tariff-refunds-program', [
                    'name' => $request->input('full_name') ?: null,
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone_number') ?: null,
                    'message' => implode(PHP_EOL, [
                        'Business Legal Name: ' . $request->business_legal_name,
                        'Company Website: ' . $request->company_website,
                        'Best Time To Reach: ' . $request->best_time_to_reach,
                        'Importer of Record: ' . $request->importer_of_record,
                        'Primary Industry: ' . $request->primary_industry,
                        'Estimated Tariff Spend: ' . $request->estimated_tariff_spend,
                    ]),
                ]);
            } catch (\Exception $e) {
                Log::error('Tariff refund saveLead failed: ' . $e->getMessage());
            }

            // Mail Data
            $mailData = [
                'page_url' => url()->previous(),
                'business_legal_name' => $request->business_legal_name,
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'company_website' => $request->company_website,
                'best_time_to_reach' => $request->best_time_to_reach,
                'importer_of_record' => $request->importer_of_record,
                'primary_industry' => $request->primary_industry,
                'estimated_tariff_spend' => $request->estimated_tariff_spend,
            ];

            // Mail Send
            Mail::send('emails.tarrif-refund-email', $mailData, function ($message) {
                $message->to([
                    'david.king@occamsadvisory.com',
                    'Steven.Miltonberg@occamsadvisory.com',
                    'Bipin.Singh@occamsadvisory.com',
                    'zidane.zafar@occamsadvisory.com',
                    'gaurav.singh@occamsadvisory.com',
                    'sumit.thakur@occamsadvisory.com',
                    'varun.kumar@occamsadvisory.com',
                    'paramdeep.singh@occamsadvisory.com',
                    // 'ashfaq.akhtar@occamsadvisory.com',
                    // 'vijay.prajapati@occamsadvisory.com',
                ])->subject('New Tariff Rebate Form Submission');
            });

            // Thank-you email to user
            Mail::send('emails.tarrif-refund-thank-you', $mailData, function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('Thank You for Your Tariff Rebate Inquiry');
            });

            // External API call — non-fatal, log failure but don't block success response
            $apiDebug = ['status' => null, 'body' => null, 'error' => null];
            try {
                $apiResponse = Http::withHeaders([
                    'x-api-token' => 'Bearer 9f7b3c2a8e1d4f6a9c5b7e2d1a3f8c6e4b9d2a7f5c1e3b8a6d4f2c9e7a1b5c3d',
                ])->asJson()->post('https://portal.occamsadvisory.com/portal/wp-json/v1/occams_marketing_trp_lead', [
                    'business_legal_name'        => $request->business_legal_name,
                    'authorized_signatory_name'  => $request->full_name,
                    'authorized_signatory_email' => $request->email,
                    'authorized_signatory_phone' => $request->phone_number,
                    'campaign_name'              => 'IEEPA Tariff Refund Program',
                    'street_address'             => '',
                    'city'                       => '',
                    'state_of_incorporation'     => '',
                    'zip'                        => '',
                    'country'                    => '',
                    'comments'                   => implode(' | ', [
                        'Importer of Record: ' . $request->importer_of_record,
                        'Primary Industry: ' . $request->primary_industry,
                        'Estimated Tariff Spend: ' . $request->estimated_tariff_spend,
                        'Best Time to Reach: ' . $request->best_time_to_reach,
                    ]),
                    'website'                    => $request->company_website,
                ]);
                $apiDebug['status'] = $apiResponse->status();
                $apiDebug['body']   = $apiResponse->json();
                Log::info('Tariff refund API response: ' . $apiResponse->status() . ' ' . $apiResponse->body());
            } catch (\Exception $e) {
                $apiDebug['error'] = $e->getMessage();
                Log::error('Tariff refund external API call failed: ' . $e->getMessage());
            }

            // AJAX Success Response
            return response()->json([
                'status'       => 'success',
                'message'      => 'Email sent successfully!',
                'redirect_url' => url('thank-you'),
                'api_debug'    => $apiDebug,
            ]);
        } catch (\Exception $e) {
            Log::error('Tariff refund form failed: ' . $e->getMessage());

            // Error Handling
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong!',
            ], 500);
        }
    }
}
