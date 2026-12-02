<?php

namespace App\Http\Controllers;

use App\Models\WhatsappContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhatsappController extends Controller
{
    private function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62') && strlen($digits) >= 8) {
            $digits = '62' . $digits;
        }
        return $digits;
    }

    private function formatDisplay(string $digits): string
    {
        if (str_starts_with($digits, '62')) {
            $rest = substr($digits, 2);
            return '+62 ' . trim(chunk_split($rest, 4, ' '));
        }
        return '+' . $digits;
    }

    public function index()
    {
        $contacts = WhatsappContact::orderByDesc('is_active')->orderBy('id')->get();
        $activeContact = $contacts->firstWhere('is_active', true);

        return view('whatsapp.index', compact('contacts', 'activeContact'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'display_phone' => ['nullable', 'string', 'max:40'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $normalized = $this->normalizePhone($validated['phone']);
        $display = !empty(trim((string) ($validated['display_phone'] ?? '')))
            ? trim($validated['display_phone'])
            : $this->formatDisplay($normalized);

        DB::transaction(function () use ($request, $validated, $normalized, $display) {
            $shouldActivate = $request->boolean('is_active') || !WhatsappContact::where('is_active', true)->exists();
            if ($shouldActivate) {
                WhatsappContact::query()->update(['is_active' => false]);
            }

            WhatsappContact::create([
                'label' => $validated['label'],
                'phone' => $normalized,
                'display_phone' => $display,
                'is_active' => $shouldActivate,
            ]);
        });

        return redirect()->route('whatsapp.index')->with('success', 'Nomor WhatsApp berhasil ditambahkan.');
    }

    public function update(Request $request, WhatsappContact $whatsapp)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'display_phone' => ['nullable', 'string', 'max:40'],
        ]);

        $normalized = $this->normalizePhone($validated['phone']);
        $display = !empty(trim((string) ($validated['display_phone'] ?? '')))
            ? trim($validated['display_phone'])
            : $this->formatDisplay($normalized);

        $whatsapp->update([
            'label' => $validated['label'],
            'phone' => $normalized,
            'display_phone' => $display,
        ]);

        return redirect()->route('whatsapp.index')->with('success', 'Nomor WhatsApp "' . $whatsapp->label . '" berhasil diperbarui.');
    }

    public function activate(WhatsappContact $whatsapp)
    {
        DB::transaction(function () use ($whatsapp) {
            WhatsappContact::query()->update(['is_active' => false]);
            $whatsapp->update(['is_active' => true]);
        });

        return redirect()->route('whatsapp.index')->with('success', 'Nomor aktif di website customer kini: ' . $whatsapp->label . ' (' . ($whatsapp->display_phone ?? $whatsapp->phone) . ').');
    }

    public function destroy(WhatsappContact $whatsapp)
    {
        $wasActive = $whatsapp->is_active;
        $whatsapp->delete();

        if ($wasActive) {
            $next = WhatsappContact::orderBy('id')->first();
            if ($next) {
                $next->update(['is_active' => true]);
            }
        }

        return redirect()->route('whatsapp.index')->with('success', 'Nomor WhatsApp berhasil dihapus.');
    }
}
