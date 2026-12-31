<?php
namespace Tests\Feature;
use Tests\TestCase;
class DemoWorkflowTest extends TestCase {
    public function test_demo_workflow(): void {
        $this->get('/')->assertOk()->assertSee('Northstar Studio')->assertSee('Automation lab');
        $this->post('/demo/lead',['company'=>'Sample Test','service'=>'CRM automation','amount'=>1500])->assertRedirect();
        $this->get('/')->assertSee('Sample Test')->assertSee('Qualify Sample Test enquiry');
        $this->post('/demo/lead/5',['status'=>'Won'])->assertRedirect();
        $this->get('/demo/api/leads')->assertJsonFragment(['company'=>'Sample Test','status'=>'Won']);
        $this->get('/demo/quote/5')->assertOk()->assertSee('Sample Test');
        $this->post('/demo/task/4')->assertRedirect();
        $this->post('/demo/role',['role'=>'viewer'])->assertRedirect();
        $this->post('/demo/lead/5',['status'=>'New'])->assertForbidden();
        $this->post('/demo/simulate')->assertForbidden();
        $this->post('/demo/reset')->assertRedirect();
        $this->get('/demo/api/leads')->assertJsonMissing(['company'=>'Sample Test']);
    }
    public function test_industry_modes_and_automation(): void {
        $this->post('/demo/industry',['industry'=>'travel'])->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Sunrise Holidays')->assertDontSee('Northstar Studio');
        $this->post('/demo/simulate')->assertRedirect();
        $this->get('/')->assertSee('Blue Horizon Travel')->assertSee('Qualification task generated')->assertSee('Qualify Blue Horizon Travel enquiry');
        $this->get('/demo/api/leads')->assertJsonPath('industry','travel')->assertJsonFragment(['source'=>'Website form (simulated)']);
        $this->post('/demo/reset')->assertRedirect();
        $this->get('/demo/api/leads')->assertJsonMissing(['company'=>'Blue Horizon Travel'])->assertJsonPath('industry','travel');
        $this->post('/demo/industry',['industry'=>'healthcare'])->assertRedirect();
        $this->get('/')->assertSee('Oakwood Clinic')->assertSee('No patient data');
        $this->post('/demo/industry',['industry'=>'retail'])->assertRedirect();
        $this->get('/')->assertSee('Juniper Home');
        $this->post('/demo/industry',['industry'=>'invalid'])->assertSessionHasErrors('industry');
    }
    public function test_invalid_data_is_rejected(): void {
        $this->post('/demo/lead',['company'=>'','service'=>'Unknown','amount'=>-3])->assertSessionHasErrors(['company','service','amount']);
        $this->post('/demo/lead/1',['status'=>'Unknown'])->assertSessionHasErrors('status');
    }
    public function test_quote_and_api_are_session_scoped(): void {
        $this->get('/demo/quote/999')->assertNotFound();
        $this->get('/demo/api/leads')->assertJsonCount(4,'data')->assertHeader('Cache-Control','no-store, private');
    }
}
