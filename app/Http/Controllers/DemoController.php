<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DemoController extends Controller
{
    private const STAGES = ['New', 'Qualified', 'Proposal', 'Won', 'Lost'];
    private const SERVICES = [
        'CRM automation', 'Website integration', 'Booking portal', 'Client dashboard', 'API integration',
        'Travel enquiry', 'Itinerary & quotation', 'Supplier coordination',
        'Appointment enquiry', 'Patient portal', 'Clinic workflow',
        'Inventory dashboard', 'Order management', 'Customer support',
    ];

    private function sectors(): array
    {
        return [
            'agency' => [
                'name' => 'Digital agency', 'description' => 'Manage client enquiries, integrations and project delivery.',
                'entries' => [
                    ['Northstar Studio','Website integration',2400,'New'],
                    ['Harbor Retail','CRM automation',4800,'Qualified'],
                    ['Willow Travel','Booking portal',6500,'Proposal'],
                    ['Atlas Training','Client dashboard',3200,'Won'],
                ],
                'simulation' => ['Brightline Studio','API integration',3500],
                'flow' => ['Website enquiry','Qualify lead','Prepare proposal','Client project'],
            ],
            'travel' => [
                'name' => 'Travel agency', 'description' => 'Track travel enquiries, quotations and booking workflows.',
                'entries' => [
                    ['Sunrise Holidays','Travel enquiry',1800,'New'],
                    ['Maple Tours','Itinerary & quotation',3400,'Qualified'],
                    ['Coastal Escapes','Supplier coordination',5200,'Proposal'],
                    ['Evergreen Trips','Booking portal',2800,'Won'],
                ],
                'simulation' => ['Blue Horizon Travel','Travel enquiry',2200],
                'flow' => ['Trip enquiry','Qualify request','Build itinerary','Confirm booking'],
            ],
            'healthcare' => [
                'name' => 'Healthcare', 'description' => 'Organize fictional clinic enquiries and appointment workflows. No patient data.',
                'entries' => [
                    ['Oakwood Clinic','Appointment enquiry',900,'New'],
                    ['Horizon Wellness','Clinic workflow',2600,'Qualified'],
                    ['Silverline Health','Patient portal',4900,'Proposal'],
                    ['Cedar Care','Website integration',1600,'Won'],
                ],
                'simulation' => ['Meadow Clinic','Appointment enquiry',1200],
                'flow' => ['Clinic enquiry','Review request','Plan appointment','Confirm workflow'],
            ],
            'retail' => [
                'name' => 'Retail & ecommerce', 'description' => 'Manage store enquiries, inventory and order-service workflows.',
                'entries' => [
                    ['Juniper Home','Order management',2100,'New'],
                    ['Sage Market','Inventory dashboard',3800,'Qualified'],
                    ['Cobalt Shop','API integration',4500,'Proposal'],
                    ['Linen House','Customer support',2400,'Won'],
                ],
                'simulation' => ['Crescent Store','Order management',3000],
                'flow' => ['Store enquiry','Qualify needs','Prepare solution','Confirm order'],
            ],
        ];
    }

    private function seed(string $industry='agency'): array
    {
        $sector = $this->sectors()[$industry];
        $leads = [];
        foreach ($sector['entries'] as $index => [$company, $service, $amount, $status]) {
            $leads[] = ['id'=>$index+1,'company'=>$company,'service'=>$service,'amount'=>$amount,'status'=>$status,'source'=>'Sample record'];
        }
        return [
            'industry'=>$industry, 'role'=>'manager', 'leads'=>$leads,
            'tasks'=>[
                ['id'=>1,'label'=>'Qualify '.$leads[0]['company'].' enquiry','done'=>false],
                ['id'=>2,'label'=>'Review '.$leads[1]['company'].' requirements','done'=>false],
                ['id'=>3,'label'=>'Prepare '.$leads[2]['company'].' proposal','done'=>true],
            ],
            'events'=>['Sample workspace initialized.'], 'simulation'=>null,
        ];
    }

    private function state(Request $request): array
    {
        $data=$request->session()->get('demo');
        if (!is_array($data)) return $this->seed();
        $industry=$data['industry']??'agency';
        if (!array_key_exists($industry,$this->sectors())) $industry='agency';
        return array_replace($this->seed($industry), $data, ['industry'=>$industry]);
    }

    private function store(Request $request,array $data,string $event): void
    {
        array_unshift($data['events'],$event);
        $data['events']=array_slice($data['events'],0,12);
        $request->session()->put('demo',$data);
    }

    private function manager(array $data): void { abort_unless($data['role']==='manager',403); }

    private function newLead(array &$data,string $company,string $service,int $amount,string $source): int
    {
        abort_if(count($data['leads'])>=25,422,'Demo limit reached. Reset the workspace.');
        $id=max(array_column($data['leads'],'id'))+1;
        $data['leads'][]=['id'=>$id,'company'=>$company,'service'=>$service,'amount'=>$amount,'status'=>'New','source'=>$source];
        $data['tasks'][]=['id'=>max(array_column($data['tasks'],'id'))+1,'label'=>'Qualify '.$company.' enquiry','done'=>false];
        return $id;
    }

    public function home(Request $request)
    {
        $data=$this->state($request);
        $request->session()->put('demo',$data);
        $sectors=$this->sectors();
        return response()->view('demo',[
            'data'=>$data,'sectors'=>$sectors,'sector'=>$sectors[$data['industry']],
            'services'=>self::SERVICES,'stages'=>self::STAGES,
        ])->header('Cache-Control','no-store');
    }

    public function industry(Request $request)
    {
        $v=$request->validate(['industry'=>['required',Rule::in(array_keys($this->sectors()))]]);
        $request->session()->put('demo',$this->seed($v['industry']));
        return redirect('/')->with('notice','Industry workspace loaded with fresh fictional sample data.');
    }

    public function role(Request $request)
    {
        $v=$request->validate(['role'=>'required|in:manager,viewer']);
        $data=$this->state($request); $data['role']=$v['role'];
        $this->store($request,$data,'Demo role switched to '.$v['role'].'.');
        return redirect('/');
    }

    public function lead(Request $request)
    {
        $data=$this->state($request); $this->manager($data);
        $v=$request->validate(['company'=>'required|string|max:60','service'=>['required',Rule::in(self::SERVICES)],'amount'=>'required|integer|min:0|max:100000']);
        $this->newLead($data,$v['company'],$v['service'],(int)$v['amount'],'Manual enquiry');
        $this->store($request,$data,'New enquiry captured; qualification task generated automatically.');
        return redirect('/#pipeline')->with('notice','New enquiry saved and follow-up task created.');
    }

    public function stage(Request $request,int $id)
    {
        $data=$this->state($request); $this->manager($data);
        $v=$request->validate(['status'=>['required',Rule::in(self::STAGES)]]);
        $found=false;
        foreach ($data['leads'] as &$lead) {
            if ($lead['id']===$id) { $lead['status']=$v['status']; $found=true; }
        }
        unset($lead);
        abort_unless($found,404);
        $this->store($request,$data,'Enquiry #'.$id.' moved to '.$v['status'].'.');
        return redirect('/#pipeline')->with('notice','Pipeline updated.');
    }

    public function task(Request $request,int $id)
    {
        $data=$this->state($request); $this->manager($data);
        $found=false;
        foreach($data['tasks'] as &$task) {
            if($task['id']===$id) { $task['done']=!$task['done']; $found=true; }
        }
        unset($task);
        abort_unless($found,404);
        $this->store($request,$data,'Follow-up task #'.$id.' updated.');
        return redirect('/#followups')->with('notice','Follow-up updated.');
    }

    public function simulate(Request $request)
    {
        $data=$this->state($request); $this->manager($data);
        [$company,$service,$amount]=$this->sectors()[$data['industry']]['simulation'];
        $source='Website form (simulated)';
        $id=$this->newLead($data,$company,$service,$amount,$source);
        $data['simulation']=[
            'lead_id'=>$id,'company'=>$company,
            'steps'=>['Sample form payload validated','CRM enquiry #'.$id.' created','Qualification task generated','Activity logged — no external calls'],
        ];
        $this->store($request,$data,'Workflow simulated: website enquiry → CRM → follow-up task.');
        return redirect('/#automation')->with('notice','Simulation complete. A sample enquiry and follow-up were created.');
    }

    public function reset(Request $request)
    {
        $data=$this->state($request);
        $request->session()->put('demo',$this->seed($data['industry']));
        return redirect('/')->with('notice','Sample workspace reset.');
    }

    public function api(Request $request)
    {
        $data=$this->state($request);
        return response()->json(['demo'=>true,'industry'=>$data['industry'],'data'=>$data['leads']])->header('Cache-Control','no-store');
    }

    public function quote(Request $request,int $id)
    {
        $data=$this->state($request);
        $lead=collect($data['leads'])->firstWhere('id',$id);
        abort_unless($lead,404);
        return response()->view('quote',['lead'=>$lead,'sector'=>$this->sectors()[$data['industry']]])->header('Cache-Control','no-store');
    }
}
