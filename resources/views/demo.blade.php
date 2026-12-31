@php
$leads=$data['leads']; $manager=$data['role']==='manager';
$open=array_values(array_filter($leads,fn($l)=>!in_array($l['status'],['Won','Lost'])));
$won=array_values(array_filter($leads,fn($l)=>$l['status']==='Won'));
$lost=array_values(array_filter($leads,fn($l)=>$l['status']==='Lost'));
$tasks=array_values(array_filter($data['tasks'],fn($t)=>!$t['done']));
$total=array_sum(array_column($leads,'amount')); $openValue=array_sum(array_column($open,'amount'));
$wonValue=array_sum(array_column($won,'amount')); $conversion=count($leads)?round(count($won)/count($leads)*100):0;
$money=fn($n)=>'$'.number_format($n);
$groups=collect($leads)->groupBy('status');
$maxStage=max(1,...array_map(fn($s)=>array_sum(array_column($groups->get($s,collect())->all(),'amount')),$stages));
$proposals=$groups->get('Proposal',collect());
$top=collect($open)->sortByDesc('amount')->first();
$sim=$data['simulation']??null;
@endphp
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#152638"><title>Business Workflow Demo | Interactive Business Suite</title><link rel="stylesheet" href="{{asset('demo-v2.css')}}"><script defer src="{{asset('demo-v2.js')}}"></script></head>
<body>
<a class="skip" href="#main">Skip to workspace</a>
<aside class="sidebar">
  <div class="brand"><div class="brand-icon"><i></i><i></i><i></i><i></i></div><div><strong>Business Suite</strong><small>Interactive demo</small></div></div>
  <div class="side-workspace"><span class="side-dot"></span><div><b>{{$sector['name']}}</b><small>Fictional workspace</small></div></div>
  <nav aria-label="Workspace navigation">
    <a class="active" href="#overview"><span>01</span>Overview</a>
    <a href="#pipeline"><span>02</span>Lead pipeline</a>
    <a href="#automation"><span>03</span>Automation lab</a>
    <a href="#quotations"><span>04</span>Quotations</a>
    <a href="#followups"><span>05</span>Follow-ups</a>
    <a href="#integration"><span>06</span>API explorer</a>
  </nav>
  <div class="sidebar-end"><span class="secure-dot"></span><div><b>Isolated demo session</b><small>No client data or passwords</small></div></div>
</aside>
<main id="main">
  <header class="topbar"><span class="breadcrumb">Workspace <b>/</b> Overview</span><div class="top-actions"><button class="button secondary" type="button" id="tourButton">Start guided tour</button><form method="post" action="/demo/reset">@csrf<button class="button secondary" type="submit">Reset demo</button></form></div></header>
  <div class="hero">
    <div class="hero-copy"><div class="eyebrow"><i></i> LIVE INTERACTIVE DEMO</div><h1>Turn enquiries into<br class="desktop-only"> business outcomes.</h1><p>Explore how an integrated workspace manages leads, workflows, follow-ups and quotations for your industry.</p></div>
    <div class="hero-controls">
      <form method="post" action="/demo/industry" class="industry-form">@csrf<label for="industry">Explore an industry</label><div class="control-row"><select id="industry" name="industry">@foreach($sectors as $key=>$info)<option value="{{$key}}" @selected($key===$data['industry'])>{{$info['name']}}</option>@endforeach</select><button class="button primary">Load</button></div><small>Switching industry loads fresh sample records.</small></form>
      <form method="post" action="/demo/role" class="role-form">@csrf<label for="role">Demo access role</label><div class="control-row"><select id="role" name="role"><option value="manager" @selected($manager)>Manager</option><option value="viewer" @selected(!$manager)>Viewer (read only)</option></select><button class="button secondary">Apply</button></div></form>
    </div>
  </div>
  <div class="demo-notice"><span class="info-circle">i</span><p><b>Safe sample environment.</b> All companies and amounts are fictional. Data stays in your demo session; no live messages, payments, AI service or integrations are triggered. Do not enter personal data.</p></div>
  @if(session('notice'))<div class="notice success" role="status">{{session('notice')}}</div>@endif
  @if($errors->any())<div class="notice error" role="alert"><b>Please correct the following:</b><ul>@foreach($errors->all() as $error)<li>{{$error}}</li>@endforeach</ul></div>@endif
  <section id="overview" class="section">
    <div class="section-title"><div><h2>Business overview</h2><p>{{$sector['description']}}</p></div><span class="tag">Sample session · USD</span></div>
    <div class="metrics">
      <article class="metric"><div class="metric-head"><span>Open opportunities</span><span class="metric-icon blue">↗</span></div><strong>{{count($open)}}</strong><small>{{count($leads)}} total enquiries</small></article>
      <article class="metric"><div class="metric-head"><span>Pipeline value</span><span class="metric-icon teal">$</span></div><strong>{{$money($openValue)}}</strong><small>Estimated active opportunities</small></article>
      <article class="metric"><div class="metric-head"><span>Won value</span><span class="metric-icon green">✓</span></div><strong>{{$money($wonValue)}}</strong><small>{{count($won)}} won project{{count($won)==1?'':'s'}}</small></article>
      <article class="metric"><div class="metric-head"><span>Follow-ups due</span><span class="metric-icon amber">!</span></div><strong>{{count($tasks)}}</strong><small>{{$conversion}}% of sample enquiries won</small></article>
    </div>
    <div class="overview-grid">
      <article class="panel chart-panel"><div class="section-title"><div><h3>Opportunity value by stage</h3><p>Calculated from current sample records</p></div><span class="tag">USD</span></div><div class="bar-chart">@foreach($stages as $stage)@php $value=array_sum(array_column($groups->get($stage,collect())->all(),'amount')); @endphp<div class="bar-row"><span>{{$stage}}</span><div class="track"><div class="bar {{strtolower($stage)}}" style="width:{{round($value/$maxStage*100)}}%"></div></div><b>{{$money($value)}}</b></div>@endforeach</div><div class="chart-total"><span>Total sample value</span><b>{{$money($total)}}</b></div></article>
      <article class="panel insight-panel"><div class="section-title"><div><h3>Business insights</h3><p>Rules-based simulation, not a live AI model</p></div><span class="tag">Simulated</span></div>
      <div class="insight"><span class="insight-icon">↗</span><div><b>Prioritize your next opportunity</b><p>@if($top){{$top['company']}} is the largest open opportunity at {{$money($top['amount'])}}. Review the next action.@else No open opportunities in this sample workspace.@endif</p></div></div>
      <div class="insight"><span class="insight-icon">✓</span><div><b>Keep follow-ups on track</b><p>{{count($tasks)}} open follow-up task{{count($tasks)==1?'':'s'}}. Review them before the next client conversation.</p></div></div>
      <div class="insight"><span class="insight-icon">◇</span><div><b>Review proposed work</b><p>{{count($proposals)}} proposal-stage {{count($proposals)==1?'opportunity':'opportunities'}} worth {{$money(array_sum(array_column($proposals->all(),'amount')))}}.</p></div></div>
      <div class="ask-demo"><label for="insightQuestion">Ask the demo assistant</label><select id="insightQuestion"><option value="next">What should I prioritize?</option><option value="value">What is my pipeline worth?</option><option value="tasks">How many follow-ups are due?</option><option value="wins">How many enquiries have we won?</option></select><div class="assistant-answer" id="assistantAnswer" role="status" data-next="@if($top)Review {{$top['company']}} — the largest open opportunity at {{$money($top['amount'])}}.@else No open opportunities in this workspace.@endif" data-value="Your active sample pipeline is {{$money($openValue)}} across {{count($open)}} opportunities." data-tasks="There are {{count($tasks)}} pending follow-up tasks. Open the action center to review them." data-wins="{{count($won)}} of {{count($leads)}} sample enquiries are won ({{$conversion}}%).">@if($top)Review {{$top['company']}} — the largest open opportunity at {{$money($top['amount'])}}.@else No open opportunities in this workspace.@endif</div><small>Predefined questions · rules-based simulation</small></div>
<a class="text-link" href="#followups">Review next actions →</a>
      </article>
    </div>
  </section>
  <section class="panel section" id="pipeline">
    <div class="section-title"><div><h2>Lead pipeline</h2><p>Move a card between stages or use its stage selector. Metrics refresh after each update.</p></div><span class="tag">{{count($leads)}} leads</span></div>
    <div class="kanban" aria-label="Lead pipeline board">
    @foreach($stages as $stage)
      <div class="kanban-column" data-stage="{{$stage}}">
        <div class="column-title"><span class="stage-dot {{strtolower($stage)}}"></span><b>{{$stage}}</b><span class="count">{{$groups->get($stage,collect())->count()}}</span></div>
        <div class="column-value">{{$money(array_sum(array_column($groups->get($stage,collect())->all(),'amount')))}}</div>
        <div class="drop-zone" aria-label="{{$stage}} stage">
        @forelse($groups->get($stage,collect()) as $lead)
          <article class="lead-card" @if($manager)draggable="true" data-lead="{{$lead['id']}}"@endif>
            <div class="lead-id">LEAD-{{str_pad($lead['id'],3,'0',STR_PAD_LEFT)}} <span>{{$lead['source']??'Sample record'}}</span></div>
            <h4>{{$lead['company']}}</h4><p>{{$lead['service']}}</p><div class="lead-value">{{$money($lead['amount'])}}</div>
            @if($manager)<form method="post" action="/demo/lead/{{$lead['id']}}" class="stage-form">@csrf<select name="status" aria-label="Stage for {{$lead['company']}}">@foreach($stages as $s)<option @selected($s===$stage)>{{$s}}</option>@endforeach</select><button class="button small" aria-label="Save stage for {{$lead['company']}}">Save</button></form>@else<span class="muted">Read only</span>@endif
            <a class="text-link" href="/demo/quote/{{$lead['id']}}">View quote →</a>
          </article>
        @empty<div class="empty-stage">No sample leads</div>@endforelse
        </div>
      </div>
    @endforeach
    </div>
    @if($manager)<div class="capture"><div><h3>Capture a new enquiry</h3><p>A qualification task is created automatically.</p></div><form method="post" action="/demo/lead" class="lead-form">@csrf<label>Fictional company<input name="company" required maxlength="60" placeholder="e.g. Evergreen Studio"></label><label>Service<select name="service">@foreach($services as $service)<option>{{$service}}</option>@endforeach</select></label><label>Estimated value (USD)<input type="number" name="amount" required min="0" max="100000" placeholder="2500"></label><button class="button primary">Add enquiry</button></form></div>@else<div class="capture">Viewer role: all creation and updates are blocked on the server.</div>@endif
  </section>
  <section class="section" id="automation">
    <div class="section-title"><div><h2>Automation lab</h2><p>See an example of how a business enquiry becomes an actionable sales workflow.</p></div><span class="tag">Interactive simulation</span></div>
    <div class="automation-grid"><article class="panel"><div class="section-title"><div><h3>Website enquiry → CRM</h3><p>Run a test using predefined fictional data for {{$sector['name']}}.</p></div></div>
      <div class="workflow">@foreach($sector['flow'] as $idx=>$step)<div class="flow-step"><span>{{$idx+1}}</span><b>{{$step}}</b></div>@if(!$loop->last)<span class="flow-arrow">→</span>@endif @endforeach</div>
      <div class="sim-result">@if($sim)<b>Latest simulation: {{$sim['company']}}</b><ul>@foreach($sim['steps'] as $step)<li>{{$step}}</li>@endforeach</ul>@else<b>Ready to run</b><p>The sample payload will be validated, saved as a new lead and assigned a follow-up task.</p>@endif</div>
      @if($manager)<form method="post" action="/demo/simulate">@csrf<button class="button primary">Run sample automation →</button></form>@else<span class="muted">Switch to Manager to run the simulation.</span>@endif
    </article><article class="panel calculator"><h3>Manual work vs automation</h3><p>Illustrative estimate, based on your inputs. Not a measured client result.</p><label for="volume">Enquiries per week <output id="volumeOut">30</output></label><input type="range" id="volume" min="5" max="100" step="5" value="30"><label for="minutes">Minutes saved per enquiry <output id="minutesOut">10</output></label><input type="range" id="minutes" min="2" max="30" step="1" value="10"><div class="savings"><span>Estimated time saved per month</span><strong id="hoursOut">20 hours</strong><small>Volume × minutes × 4 weeks</small></div></article></div>
  </section>
  <section class="panel section" id="quotations"><div class="section-title"><div><h2>Quotation workspace</h2><p>Preview a printable, sample-only quotation for any opportunity.</p></div><span class="tag">Illustrative quotes</span></div><div class="table-wrap"><table><thead><tr><th>Opportunity</th><th>Service</th><th>Stage</th><th>Amount</th><th>Action</th></tr></thead><tbody>@foreach($leads as $lead)<tr><td><b>{{$lead['company']}}</b><small>Q-{{str_pad($lead['id'],3,'0',STR_PAD_LEFT)}}</small></td><td>{{$lead['service']}}</td><td><span class="status {{strtolower($lead['status'])}}">{{$lead['status']}}</span></td><td><b>{{$money($lead['amount'])}}</b></td><td><a class="text-link" href="/demo/quote/{{$lead['id']}}">Preview →</a></td></tr>@endforeach</tbody></table></div></section>
  <div class="two-panel">
    <section id="followups" class="panel section"><div class="section-title"><div><h2>Follow-up action center</h2><p>Generated automatically or completed by the demo manager.</p></div><span class="tag">{{count($tasks)}} open</span></div>@foreach($data['tasks'] as $task)<div class="task"><span class="check {{$task['done']?'done':''}}">{{$task['done']?'✓':''}}</span><span class="{{$task['done']?'strike':''}}">{{$task['label']}}</span>@if($manager)<form method="post" action="/demo/task/{{$task['id']}}">@csrf<button class="button secondary small">{{$task['done']?'Reopen':'Complete'}}</button></form>@endif</div>@endforeach</section>
    <section id="integration" class="panel section"><div class="section-title"><div><h2>API explorer</h2><p>A real session-specific Laravel JSON response. External systems are simulated.</p></div></div><a class="api" href="/demo/api/leads" target="_blank" rel="noopener"><span>GET</span> /demo/api/leads <b>View JSON ↗</b></a><div class="code-preview"><pre>{{json_encode(['demo'=>true,'industry'=>$data['industry'],'records'=>count($leads),'sample'=>$leads[0]??null],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)}}</pre></div><h3>Recent activity</h3>@foreach(array_slice($data['events'],0,5) as $event)<div class="event"><span></span>{{$event}}</div>@endforeach</section>
  </div>
  <footer>Business Suite · Laravel backend · Fictional data · No live third-party integrations</footer>
</main>
<dialog id="tourDialog" class="tour-dialog"><div class="tour-head"><div><span class="eyebrow">GUIDED TOUR</span><h2 id="tourTitle"></h2></div><button type="button" class="button secondary" id="closeTour" aria-label="Close guided tour">×</button></div><p id="tourDescription"></p><div class="tour-progress"><span id="tourCount"></span><div class="tour-actions"><button class="button secondary" type="button" id="prevTour">Back</button><button class="button primary" type="button" id="nextTour">Explore section</button></div></div></dialog>
</body></html>
