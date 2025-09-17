<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SupportRequest;
use Illuminate\Support\Facades\Storage;

class SupportController extends Controller
{
    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'attachments.*' => 'nullable|file|max:2048|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        // Traitement des pièces jointes
        $attachmentsPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('support_attachments');
                $attachmentsPaths[] = $path;
            }
        }

        // Enregistrement en base de données (si vous avez un modèle SupportRequest)
        $supportRequest = auth()->user()->supportRequests()->create([
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'attachments' => !empty($attachmentsPaths) ? json_encode($attachmentsPaths) : null,
            'status' => 'open'
        ]);

        // Envoi d'email (optionnel)
       // Mail::to('support@votreentreprise.com')
        //    ->send(new SupportRequest($supportRequest));

        return redirect()->route('support.create')
            ->with('success', 'Votre demande a été envoyée avec succès. Nous vous répondrons dans les plus brefs délais.');
    }
}