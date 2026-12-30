<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Mail\InternshipApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicFormController extends Controller
{
    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
        ], [
            'name' => 'nom',
            'email' => 'e-mail',
            'phone' => 'téléphone',
            'subject' => 'objet',
            'message' => 'message',
        ]);

        Mail::to(config('mail.contact_address'))->send(new ContactMessage($validated));

        return back()->with('status', 'Votre message a bien été envoyé. Merci de nous avoir contactés.');
    }

    public function applyForInternship(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'study_program' => ['required', 'string', 'max:150'],
            'internship_domain' => ['required', 'string', 'max:150'],
            'availability' => ['required', 'string', 'max:100'],
            'motivation' => ['required', 'string', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Veuillez saisir une adresse e-mail valide.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'cv.mimes' => 'Le CV doit être au format PDF, DOC ou DOCX.',
            'cv.max' => 'Le CV ne peut pas dépasser 2 Mo.',
        ], [
            'name' => 'nom complet',
            'email' => 'e-mail',
            'phone' => 'téléphone',
            'study_program' => 'formation',
            'internship_domain' => 'domaine de stage',
            'availability' => 'période de disponibilité',
            'motivation' => 'message de motivation',
            'cv' => 'CV',
        ]);

        $cv = $validated['cv'];
        unset($validated['cv']);

        Mail::to(config('mail.contact_address'))->send(new InternshipApplication(
            $validated,
            $cv->getPathname(),
            $cv->hashName(),
            $cv->getMimeType() ?? 'application/octet-stream',
        ));

        return back()->with('status', 'Votre candidature a bien été envoyée. Merci pour votre intérêt.');
    }
}
