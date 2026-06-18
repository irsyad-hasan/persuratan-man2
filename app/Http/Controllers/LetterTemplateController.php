<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\LetterTemplate;
use Illuminate\Http\Request;

class LetterTemplateController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::orderBy('document_type')->get();

        return view('template-surat.index', compact('templates'));
    }

    public function update(Request $request, LetterTemplate $template)
    {
        $request->validate([
            'opening' => 'required',
            'body_template' => 'nullable',
            'closing' => 'required',
        ]);

        $template->update([
            'opening' => $request->opening,
            'body_template' => $request->body_template,
            'closing' => $request->closing,
        ]);

        ActivityLog::create([
            'user_id' => session('user.id'),
            'user_name' => session('user.name', 'Administrator'),

            'action' => 'update_template_surat',

            'subject_type' => 'LetterTemplate',
            'subject_id' => $template->id,

            'description' => 'Template surat '
                . strtoupper($template->document_type)
                . ' diperbarui.',

            'ip_address' => $request->ip(),

            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Template berhasil diperbarui');
    }
}