<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactEnquiryMail;
use App\Models\ContactEnquiry;
use App\Models\Pages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index(){
        return view('frontend.index');
    }

    public function landing($slug){
        $page = Pages::where('url_slug', $slug)->first();
        if (!$page) {
            abort(404);
        }
        return view('frontend.landing', compact('page'));
    }
    public function siteMap()
    {
        $siteMap = [
            'Company' => [
                ['label' => 'Home', 'url' => route('index')],
                ['label' => 'About Us', 'url' => route('about.us')],
                ['label' => 'Contact Us', 'url' => route('contact')],
                ['label' => 'Careers', 'url' => route('careers')],
                ['label' => 'Open Positions', 'url' => route('careers.list')],
            ],
            'Solutions' => [
                ['label' => 'SZORZO AI', 'url' => route('szorzo.ai')],
                ['label' => 'Products', 'url' => route('products')],
                ['label' => 'Technology Services', 'url' => route('tech.services')],
                ['label' => 'Telecom Services', 'url' => route('telecom.services')],
            ],
            'Enterprise Services' => [
                ['label' => 'Enterprise Formation and GCC Services', 'url' => route('enterprice.formation')],
                ['label' => 'Enterprise Digitalization', 'url' => route('enterprise.digitalization')],
                ['label' => 'Enterprise Learning Solutions', 'url' => route('enterprise.learning.solution')],
                ['label' => 'Marketing as a Service', 'url' => route('marketing.service')],
                ['label' => 'Organization Capacity Assessment', 'url' => route('org.capacity.ass')],
                ['label' => 'Operations and HR Infrastructure', 'url' => route('opt.infra.off')],
                ['label' => 'Strategic Advisory', 'url' => route('strategic.advisory')],
            ],
            'IT Services' => [
                ['label' => 'IT Infrastructure Services', 'url' => route('it.infrastructure')],
                ['label' => 'Data Center Design', 'url' => route('data.center.design')],
                ['label' => 'Data Center Managed Services', 'url' => route('data.center.managed.service')],
                ['label' => 'Cyber Security Services', 'url' => route('cyber.security')],
                ['label' => 'Certification and Compliance', 'url' => route('certificate.compliance')],
                ['label' => 'Hardware and Software Integration', 'url' => route('hardware.software')],
            ],
        ];

        return view('frontend.site-map', compact('siteMap'));
    }

    public function aboutUs(){
        return view('frontend.about');
    }

    public function contact(){
        return view('frontend.contact');
    }
    public function szorzoAi(){
        return view('frontend.szorzo-ai');
    }
    public function products(){
        return view('frontend.products');
    }
    public function techServices(){
        return view('frontend.tech-services');
    }

    public function careers(){
        return view('frontend.careers');
    }
    public function careersList(){
        return view('frontend.careers-list');
    }
    public function enterpriceFormation(){
        return view('frontend.services.enterprice');
    }
    public function enterpriseDigitalization(){
        return view('frontend.services.enterprise-digitalization');
    }
    public function enterpriseLearningSolution(){
        return view('frontend.services.enterprise-learning-solution');
    }
    public function marketingService(){
        return view('frontend.services.marketing');
    }
    public function organizationCapacityAssessment(){
        return view('frontend.services.organization');
    }
    public function operationsInfrastructureOfferings(){
        return view('frontend.services.operations');
    }

    public function strategicAdvisory(){
        return view('frontend.services.merger.strategic');
    }
    public function targetIdentificationEvaluation(){
        return view('frontend.services.marketing');
    }
    public function dueDiligence(){
        return view('frontend.services.organization');
    }
    public function valuationDealStructuring(){
        return view('frontend.services.operations');
    }
    public function negotiationDealExecution(){
        return view('frontend.services.organization');
    }
    public function postMergerIntegration(){
        return view('frontend.services.operations');
    }

    public function dataCenterDesign(){
        return view('frontend.services.it.data-center-design');
    }
    public function dataCenterManagedService(){
        return view('frontend.services.it.data-center-managed-service');
    }
    public function itInfrastructure(){
        return view('frontend.services.it.it-infrastructure');
    }
    public function cyberSecurity(){
        return view('frontend.services.it.cyber-security');
    }
    public function certificateCompliance(){
        return view('frontend.services.it.certificate-compliance');
    }
    public function hardwareSoftware(){
        return view('frontend.services.it.hardware-software');
    }

    public function szorzoAiForm(){
        return redirect()->route('contact', ['service' => 'Szorzo AI Transformation'], 301);
    }
    public function enterpriseTransformationForm(){
        return redirect()->route('contact', ['service' => 'GCC Services & Enterprise Formation'], 301);
    }
    public function enterpriseDigitalizationForm(){
        return redirect()->route('contact', ['service' => 'Enterprise Digitalization'], 301);
    }
    public function enterpriseLearningSolutionForm(){
        return redirect()->route('contact', ['service' => 'Enterprise Learning Solutions'], 301);
    }
    public function organizationCapacityForm(){
        return redirect()->route('contact', ['service' => 'Organization Capacity Assessment'], 301);
    }
    public function operationHrOfferingForm(){
        return redirect()->route('contact', ['service' => 'Operation & Infrastructure Offerings'], 301);
    }
    public function itServicesForm(){
        return redirect()->route('contact', ['service' => 'IT Infrastructure Services'], 301);
    }
    public function mergerServicesForm(){
        return redirect()->route('contact', ['service' => 'Merger And Acquisition Services'], 301);
    }

    public function contactStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname'    => 'required|string|max:100',
            'lastname'     => 'required|string|max:100',
            'email'        => 'required|email',
            'company'      => 'required|string|max:150',
            'relationship' => 'required|string',
            'phone'        => 'required|regex:/^[0-9]{10}$/',
            'info'         => 'nullable|string',
        ], [
            'phone.regex' => 'Phone must be exactly 10 digits.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->only(
            'firstname','lastname','email','company','relationship','phone','info'
        );

        ContactEnquiry::create($data);

        // Send Email
        Mail::to('elangokrish310@gmail.com')->send(new ContactEnquiryMail($data));

        return response()->json([
            'success' => true,
            'message' => 'Your message has been submitted successfully!',
        ]);
    }

    public function telecomServices(){
        return view('frontend.telecom-services');
    }
    public function feedbackForm(){
        return view('frontend.feedback-form');
    }
}
