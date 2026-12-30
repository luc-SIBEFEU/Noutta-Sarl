<?php

use App\Mail\ContactMessage;
use App\Mail\InternshipApplication;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;

it('shows the internship application page', function () {
    $this->get('/stages')
        ->assertOk()
        ->assertSee('Transport & logistique')
        ->assertSee('Prestations en douanes et impôts')
        ->assertSee('Secrétariat bureautique')
        ->assertSee('Informatique')
        ->assertSee('Postuler pour un stage')
        ->assertSee('class="form-floating"', false)
        ->assertSee('name="cv"', false);
});

it('provides a working contact form on the contact page', function () {
    $this->get('/contact')
        ->assertOk()
        ->assertSee(route('contact.send'), false)
        ->assertSee('name="message"', false);
});

it('provides a working callback form on the home page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(route('contact.send'), false)
        ->assertSee('name="phone"', false);
});

it('sends the contact form to the company inbox', function () {
    Mail::fake();

    $this->from('/')->post('/contact/send', [
        'name' => 'Aline Nguema',
        'email' => 'aline@example.com',
        'phone' => '+237 600 000 000',
        'subject' => 'Demande de renseignements',
        'message' => 'Bonjour, je souhaite en savoir plus.',
    ])->assertRedirect('/')
        ->assertSessionHas('status');

    Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
        return $mail->hasTo('noutta.cm@gmail.com')
            && $mail->contactData['email'] === 'aline@example.com'
            && $mail->contactData['phone'] === '+237 600 000 000';
    });
});

it('does not send an invalid contact form', function () {
    Mail::fake();

    $this->from('/contact')->post('/contact/send', [
        'name' => 'Aline Nguema',
        'email' => 'adresse-invalide',
        'subject' => 'Demande',
        'message' => 'Bonjour.',
    ])->assertRedirect('/contact')
        ->assertSessionHasErrors([
            'email' => 'Veuillez saisir une adresse e-mail valide.',
        ]);

    Mail::assertNothingOutgoing();
});

it('sends an internship application with its CV attached', function () {
    Mail::fake();

    $cv = UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nCandidature");
    $expectedAttachmentName = $cv->hashName();

    $this->from('/stages')->post('/stages', [
        'name' => 'Aline Nguema',
        'email' => 'aline@example.com',
        'phone' => '+237 600 000 000',
        'study_program' => 'Comptabilité',
        'internship_domain' => 'Gestion',
        'availability' => 'Juin 2027',
        'motivation' => 'Je souhaite rejoindre votre équipe.',
        'cv' => $cv,
    ])->assertRedirect('/stages')
        ->assertSessionHas('status');

    Mail::assertSent(InternshipApplication::class, function (InternshipApplication $mail) use ($cv, $expectedAttachmentName): bool {
        $mail->assertHasAttachment($cv->getPathname(), [
            'as' => $expectedAttachmentName,
            'mime' => $cv->getMimeType(),
        ]);

        return $mail->hasTo('noutta.cm@gmail.com')
            && $mail->applicationData['name'] === 'Aline Nguema'
            && $mail->applicationData['internship_domain'] === 'Gestion';
    });
});

it('rejects an internship application without a valid CV', function () {
    Mail::fake();

    $this->from('/stages')->post('/stages', [
        'name' => 'Aline Nguema',
        'email' => 'aline@example.com',
        'phone' => '+237 600 000 000',
        'study_program' => 'Comptabilité',
        'internship_domain' => 'Gestion',
        'availability' => 'Juin 2027',
        'motivation' => 'Je souhaite rejoindre votre équipe.',
        'cv' => UploadedFile::fake()->createWithContent('notes.txt', 'Pas un CV'),
    ])->assertRedirect('/stages')
        ->assertSessionHasErrors([
            'cv' => 'Le CV doit être au format PDF, DOC ou DOCX.',
        ]);

    Mail::assertNothingOutgoing();
});
