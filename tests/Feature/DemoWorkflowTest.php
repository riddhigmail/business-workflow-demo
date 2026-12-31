<?php
namespace Tests\Feature;
use Tests\TestCase;
class DemoWorkflowTest extends TestCase {
    public function test_demo_workflow(): void {
        $this->get('/')->assertOk()->assertSee('Northstar Studio');
        $this->post('/demo/lead',['company'=>'Sample Test','service'=>'CRM automation','amount'=>1500])->assertRedirect();
        $this->get('/')->assertSee('Sample Test')->assertSee('Qualify Sample Test enquiry');
        $this->post('/demo/lead/5',['status'=>'Won'])->assertRedirect();
        $this->get('/demo/api/leads')->assertJsonFragment(['company'=>'Sample Test','status'=>'Won']);
        $this->get('/demo/quote/5')->assertOk()->assertSee('Sample Test');
        $this->post('/demo/task/4')->assertRedirect();
        $this->post('/demo/role',['role'=>'viewer'])->assertRedirect();
        $this->post('/demo/lead/5',['status'=>'New'])->assertForbidden();
        $this->post('/demo/reset')->assertRedirect();
        $this->get('/demo/api/leads')->assertJsonMissing(['company'=>'Sample Test']);
    }
    public function test_invalid_data_is_rejected(): void {
        $this->post('/demo/lead',['company'=>'','service'=>'Unknown','amount'=>-3])->assertSessionHasErrors(['company','service','amount']);
    }
}
