(() => {
  'use strict';
  // Drag-and-drop is an optional convenience. Every card also has a keyboard-accessible form.
  let dragged = null;
  document.querySelectorAll('[draggable="true"][data-lead]').forEach(card => {
    card.addEventListener('dragstart', e => { dragged = card; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain',card.dataset.lead); card.classList.add('dragging'); });
    card.addEventListener('dragend', () => { card.classList.remove('dragging'); dragged=null; document.querySelectorAll('.drop-target').forEach(el=>el.classList.remove('drop-target')); });
  });
  document.querySelectorAll('.kanban-column[data-stage]').forEach(col => {
    col.addEventListener('dragover', e=> { if(!dragged)return; e.preventDefault(); e.dataTransfer.dropEffect='move'; col.classList.add('drop-target'); });
    col.addEventListener('dragleave',e=>{if(!col.contains(e.relatedTarget))col.classList.remove('drop-target')});
    col.addEventListener('drop',e=>{e.preventDefault();col.classList.remove('drop-target');if(!dragged)return;const form=dragged.querySelector('form.stage-form');if(form){form.elements.status.value=col.dataset.stage;form.requestSubmit()}});
  });
  const volume=document.querySelector('#volume'), minutes=document.querySelector('#minutes');
  function estimate(){document.querySelector('#volumeOut').textContent=volume.value;document.querySelector('#minutesOut').textContent=minutes.value;let hours=Number(volume.value)*Number(minutes.value)*4/60;document.querySelector('#hoursOut').textContent=hours.toFixed(hours%1?1:0)+' hours'}
  [volume,minutes].forEach(el=>el?.addEventListener('input',estimate)); if(volume&&minutes)estimate();
  const question=document.querySelector('#insightQuestion'), answer=document.querySelector('#assistantAnswer');
  question?.addEventListener('change',()=>{answer.textContent=answer.dataset[question.value]||'Choose a question.'});
  const steps=[
    {id:'overview',title:'Understand business performance',description:'See pipeline value, current opportunities and follow-up workload. The figures update as you change records.'},
    {id:'pipeline',title:'Manage enquiries',description:'Move a fictional lead across the pipeline or create a new enquiry. Use the stage menu if you prefer not to drag cards.'},
    {id:'automation',title:'Experience workflow automation',description:'Run a sample website enquiry. The Laravel backend creates a lead and automatically adds a qualification task.'},
    {id:'quotations',title:'Preview project quotations',description:'Explore printable quotation previews using sample values.'},
    {id:'followups',title:'Resolve next actions',description:'Mark an open task complete and see the dashboard count update.'},
    {id:'integration',title:'Inspect the backend API',description:'View the current session’s sample JSON data. No external service or credential is required.'}
  ];
  let step=0;const dialog=document.querySelector('#tourDialog');
  function showStep(){const s=steps[step];document.querySelector('#tourTitle').textContent=s.title;document.querySelector('#tourDescription').textContent=s.description;document.querySelector('#tourCount').textContent=(step+1)+' of '+steps.length;document.querySelector('#prevTour').disabled=step===0;document.querySelector('#nextTour').textContent='Explore section →';document.querySelector('#tourButton').textContent=step===steps.length-1?'Complete guided tour':'Continue guided tour';}
  document.querySelector('#tourButton')?.addEventListener('click',()=>{showStep();dialog.showModal()});
  document.querySelector('#closeTour')?.addEventListener('click',()=>dialog.close());
  document.querySelector('#prevTour')?.addEventListener('click',()=>{step=Math.max(0,step-1);showStep()});
  document.querySelector('#nextTour')?.addEventListener('click',()=>{dialog.close();const current=steps[step];document.getElementById(current.id)?.scrollIntoView({behavior:'smooth',block:'start'});step=(step+1)%steps.length;document.querySelector('#tourButton').textContent=step?'Continue guided tour':'Start guided tour'});
  const links=[...document.querySelectorAll('nav a')]; links.forEach(a=>a.addEventListener('click',()=>{links.forEach(x=>x.classList.remove('active'));a.classList.add('active')}));
})();
