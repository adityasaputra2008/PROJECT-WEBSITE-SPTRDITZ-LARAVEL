<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $name = trim((string) $validated['name']);
        $email = trim((string) $validated['email']);
        $subject = trim((string) $validated['subject']);
        $body = trim((string) $validated['message']);

        Log::info('SPTRDITZ contact inquiry received', [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message_length' => mb_strlen($body),
            'ip' => $request->ip(),
        ]);

        $ownerPhone = preg_replace('/\D+/', '', (string) config('services.whatsapp.owner_number', '6281234567890')) ?: '6281234567890';
        $waText = implode("\n", [
            'Halo SPTRDITZ COLLECTION,',
            "Nama: {$name}",
            "Email: {$email}",
            "Subjek: {$subject}",
            '',
            $body,
        ]);
        $whatsappUrl = 'https://wa.me/'.$ownerPhone.'?text='.rawurlencode($waText);

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Pesan kamu berhasil diterima! Tim SPTRDITZ akan segera membalas via email atau WhatsApp.')
            ->with('contact_whatsapp_url', $whatsappUrl);
    }
}
