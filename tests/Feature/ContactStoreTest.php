<?php

namespace Tests\Feature;

use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactStoreTest extends TestCase
{
    public function test_source_field_is_passed_to_the_mail(): void
    {
        Mail::fake();

        $this->post(route('pl.contact.store'), [
            'form_context' => 'home',
            'name' => 'Jan Kowalski',
            'email' => 'jan@example.com',
            'message' => 'Chcę wycenę.',
            'privacy_accept' => '1',
            'source' => 'google',
        ])->assertSessionHasNoErrors();

        Mail::assertSent(ContactFormMail::class, fn (ContactFormMail $mail) => $mail->source === 'google');
    }

    public function test_form_works_without_source(): void
    {
        Mail::fake();

        $this->post(route('pl.contact.store'), [
            'form_context' => 'home',
            'name' => 'Jan Kowalski',
            'email' => 'jan@example.com',
            'message' => 'Chcę wycenę.',
            'privacy_accept' => '1',
        ])->assertSessionHasNoErrors();

        Mail::assertSent(ContactFormMail::class, fn (ContactFormMail $mail) => $mail->source === null);
    }
}
