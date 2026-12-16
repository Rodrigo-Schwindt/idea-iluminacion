<?php

namespace App\Http\Controllers\Admin\Newsletter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Content;
use App\Mail\NewsletterMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterCrud extends Controller
{
    public function index(Request $request)
    {
        $searchTerm = $request->input('searchTerm');

        $subscribers = Cliente::whereNotNull('email')
            ->where('email', '<>', '')
            ->when($searchTerm, function ($q) use ($searchTerm) {
                $q->where(function ($query) use ($searchTerm) {
                    $query->where('usuario', 'like', "%$searchTerm%")
                          ->orWhere('email', 'like', "%$searchTerm%")
                          ->orWhere('nombre', 'like', "%$searchTerm%")
                          ->orWhere('apellido', 'like', "%$searchTerm%");
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();

        $activeSubscribersCount = Cliente::where('novedades', 1)
            ->whereNotNull('email')
            ->where('email', '<>', '')
            ->count();
        $registeredClientsCount = Cliente::whereNotNull('email')
            ->where('email', '<>', '')
            ->count();

        $adminEmail = Content::where('section_id', 29)->value('title2');

        return view('admin.newsletter.index', [
            'subscribers' => $subscribers,
            'activeSubscribersCount' => $activeSubscribersCount,
            'registeredClientsCount' => $registeredClientsCount,
            'searchTerm' => $searchTerm,
            'adminEmail' => $adminEmail,
        ]);
    }

    public function toggleActive($id)
    {
        $cliente = Cliente::find($id);

        if ($cliente) {
            $cliente->novedades = !$cliente->novedades;
            $cliente->save();
        }

        return redirect()->back()->with('toast', [
            'message' => 'Estado actualizado',
            'type' => 'success'
        ]);
    }

    public function deleteSubscriber($id)
    {
        $cliente = Cliente::find($id);

        if ($cliente) {
            $cliente->novedades = 0;
            $cliente->save();
        }

        return redirect()->back()->with('toast', [
            'message' => 'Suscriptor eliminado del newsletter',
            'type' => 'success'
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:5',
            'attachments.*' => 'mimes:pdf|max:10240',
        ]);

        $subject = $validated['subject'];
        $message = $validated['message'];

        $prepared = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('newsletter_temp', 'local');
                $prepared[] = [
                    'path' => storage_path('app/' . $path),
                    'name' => $file->getClientOriginalName(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $adminEmail = Content::where('section_id', 29)->value('title2');

        $emails = Cliente::where('novedades', 1)
            ->whereNotNull('email')
            ->where('email', '<>', '')
            ->pluck('email');
        $sent = 0;
        $fallidos = [];

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new NewsletterMail($subject, $message, $prepared, $adminEmail));
                $sent++;
            } catch (\Throwable $e) {
                $fallidos[] = $email;
                Log::warning('Newsletter: no se pudo enviar', ['email' => $email, 'error' => $e->getMessage()]);
            }
        }

        foreach ($prepared as $a) {
            if (file_exists($a['path'])) unlink($a['path']);
        }

        $mensaje = "Newsletter enviado a $sent suscriptores";

        if ($fallidos) {
            $mensaje .= '. No se pudo enviar a '.count($fallidos).': '.implode(', ', array_slice($fallidos, 0, 5)).(count($fallidos) > 5 ? '…' : '');
        }

        return redirect()->route('admin.newsletter')->with('toast', [
            'message' => $mensaje,
            'type' => $fallidos ? ($sent ? 'warning' : 'error') : 'success'
        ]);
    }
}
