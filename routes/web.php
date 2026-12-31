<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

if (!function_exists('demoSeed')) {
function demoSeed(): array {
    return [
        'role' => 'manager',
        'leads' => [
            ['id'=>1,'company'=>'Northstar Studio','service'=>'Website integration','amount'=>2400,'status'=>'New'],
            ['id'=>2,'company'=>'Harbor Retail','service'=>'CRM automation','amount'=>4800,'status'=>'Qualified'],
            ['id'=>3,'company'=>'Willow Travel','service'=>'Booking portal','amount'=>6500,'status'=>'Proposal'],
            ['id'=>4,'company'=>'Atlas Training','service'=>'Client dashboard','amount'=>3200,'status'=>'Won'],
        ],
        'tasks' => [
            ['id'=>1,'label'=>'Qualify Northstar Studio enquiry','done'=>false],
            ['id'=>2,'label'=>'Review Harbor Retail integration requirements','done'=>false],
            ['id'=>3,'label'=>'Prepare Willow Travel proposal','done'=>true],
        ],
        'events'=>['Sample workspace initialized.']
    ];
}
function demoState(Request $request): array { return $request->session()->get('demo', demoSeed()); }
function demoWrite(Request $request, array $data, string $event): void {
    array_unshift($data['events'], $event);
    $data['events']=array_slice($data['events'],0,10);
    $request->session()->put('demo',$data);
}
}
Route::get('/', function(Request $request) {
    $data=demoState($request);
    $request->session()->put('demo',$data);
    return view('demo',['data'=>$data]);
})->name('demo.home');
Route::post('/demo/role', function(Request $request) {
    $v=$request->validate(['role'=>'required|in:manager,viewer']);
    $data=demoState($request); $data['role']=$v['role'];
    demoWrite($request,$data,'Demo role switched to '.$v['role'].'.');
    return back();
})->middleware('throttle:30,1');
Route::post('/demo/lead', function(Request $request) {
    $data=demoState($request); abort_unless($data['role']==='manager',403);
    abort_if(count($data['leads'])>=25,422,'Demo limit reached. Reset the workspace.');
    $v=$request->validate(['company'=>'required|string|max:60','service'=>'required|in:CRM automation,Website integration,Booking portal,Client dashboard,API integration','amount'=>'required|integer|min:0|max:100000']);
    $id=max(array_column($data['leads'],'id'))+1;
    $data['leads'][]=['id'=>$id,'company'=>$v['company'],'service'=>$v['service'],'amount'=>(int)$v['amount'],'status'=>'New'];
    $data['tasks'][]=['id'=>max(array_column($data['tasks'],'id'))+1,'label'=>'Qualify '.$v['company'].' enquiry','done'=>false];
    demoWrite($request,$data,'New enquiry captured; qualification task generated automatically.');
    return back()->with('notice','New enquiry saved and follow-up task created.');
})->middleware('throttle:30,1');
Route::post('/demo/lead/{id}', function(Request $request,int $id) {
    $data=demoState($request); abort_unless($data['role']==='manager',403);
    $v=$request->validate(['status'=>'required|in:New,Qualified,Proposal,Won,Lost']);
    $found=false;
    foreach($data['leads'] as &$lead) if($lead['id']===$id) { $lead['status']=$v['status']; $found=true; } unset($lead);
    abort_unless($found,404);
    demoWrite($request,$data,'Enquiry #'.$id.' moved to '.$v['status'].'.');
    return back()->with('notice','Pipeline updated.');
})->middleware('throttle:30,1');
Route::post('/demo/task/{id}', function(Request $request,int $id) {
    $data=demoState($request); abort_unless($data['role']==='manager',403);
    $found=false;
    foreach($data['tasks'] as &$task) if($task['id']===$id) { $task['done']=!$task['done']; $found=true; } unset($task);
    abort_unless($found,404);
    demoWrite($request,$data,'Follow-up task #'.$id.' updated.');
    return back();
})->middleware('throttle:30,1');
Route::post('/demo/reset',function(Request $request){
    $request->session()->put('demo',demoSeed());
    return back()->with('notice','Sample workspace reset.');
})->middleware('throttle:10,1');
Route::get('/demo/api/leads',function(Request $request){
    return response()->json(['demo'=>true,'data'=>demoState($request)['leads']])->header('Cache-Control','no-store');
})->middleware('throttle:60,1');

Route::get('/demo/quote/{id}',function(Request $request,int $id){
    $lead=collect(demoState($request)['leads'])->firstWhere('id',$id);
    abort_unless($lead,404);
    return view('quote',['lead'=>$lead]);
})->middleware('throttle:60,1');