<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_enquiry_popup_stores_a_lead(): void
    {
        $this->from('/rsmart-intellect-engineering')
            ->post('/enquiry', [
                'name' => 'Asha Kumar',
                'email' => 'asha@example.com',
                'phone' => '9876543210',
                'programme' => 'R-Smart Intellect (Engineering)',
                'city' => 'Coimbatore',
                'page_url' => 'http://localhost/rsmart-intellect-engineering',
            ])
            ->assertRedirect('/rsmart-intellect-engineering')
            ->assertSessionHas('enquiry.status');

        $this->assertDatabaseHas('enquiries', [
            'source' => Enquiry::SOURCE_ENQUIRY,
            'email' => 'asha@example.com',
            'programme' => 'R-Smart Intellect (Engineering)',
        ]);
    }

    public function test_enquiry_popup_rejects_unknown_programme(): void
    {
        $this->from('/')
            ->post('/enquiry', [
                'name' => 'Asha Kumar',
                'email' => 'asha@example.com',
                'phone' => '9876543210',
                'programme' => 'Something else',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors('programme', null, 'enquiry');

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_contact_form_stores_a_message(): void
    {
        $this->post('/contact-us', ['wpforms' => ['fields' => [
            1 => ['first' => 'Ravi', 'last' => 'S'],
            5 => '9876543210',
            2 => 'ravi@example.com',
            3 => 'Please share the fee details.',
        ]]])
            ->assertRedirect(route('contact').'#wpforms-4178')
            ->assertSessionHas('contact.status');

        $this->assertDatabaseHas('enquiries', [
            'source' => Enquiry::SOURCE_CONTACT,
            'name' => 'Ravi S',
            'email' => 'ravi@example.com',
            'message' => 'Please share the fee details.',
        ]);
    }

    public function test_contact_form_requires_name_mobile_and_email(): void
    {
        $this->from('/contact-us')
            ->post('/contact-us', ['wpforms' => ['fields' => [3 => 'Hello']]])
            ->assertRedirect('/contact-us')
            ->assertSessionHasErrors(['wpforms.fields.1.first', 'wpforms.fields.5', 'wpforms.fields.2']);
    }

    public function test_contact_form_rejects_the_trap_field(): void
    {
        $this->from('/contact-us')
            ->post('/contact-us', ['wpforms' => ['fields' => [
                1 => ['first' => 'Bot', 'last' => 'Bot'],
                5 => '9876543210',
                2 => 'bot@example.com',
                4 => 'filled by a bot',
            ]]])
            ->assertSessionHasErrors('wpforms.fields.4');

        $this->assertDatabaseCount('enquiries', 0);
    }
}
