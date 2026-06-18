<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template Surat</title>

    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/template-surat.css') }}">
</head>
<body>

    <div class="main-layout">
    @include('layouts.sidebar')

    <main class="main-content">

        <div class="page-header">
            <div class="header-content">
                <h1>Template Surat</h1>
                <p>
                    Kelola format surat yang digunakan sistem untuk PDF dan DOCX.
                    Perubahan template akan langsung digunakan pada surat yang dibuat berikutnya.
                </p>
            </div>
        </div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

@foreach($templates as $template)

<section class="template-card">
    <div class="template-header">
        <h2>{{ strtoupper($template->document_type) }}</h2>
    </div>

<form method="POST"
      action="{{ route('template-surat.update', $template->id) }}">
    @csrf
    @method('PUT')

    <p>Opening</p>
    <textarea name="opening" rows="6">{{ $template->opening }}</textarea>

    <p>Body Template</p>
    <textarea name="body_template" rows="12">{{ $template->body_template }}</textarea>

    @if($template->document_type === 'undangan')
        <div class="placeholder-box">
            <strong>Placeholder tersedia:</strong>

            <code>{{ '{activity_date}' }}</code>
            <code>{{ '{activity_time}' }}</code>
            <code>{{ '{activity_place}' }}</code>
            <code>{{ '{agenda}' }}</code>
        </div>
    @endif

    @if($template->document_type === 'keterangan')
        <div class="placeholder-box">
            <strong>Placeholder yang tersedia:</strong>

            <code>{{ '{described_person}' }}</code>
            <code>{{ '{person_identifier}' }}</code>
            <code>{{ '{statement}' }}</code>
        </div>
    @endif

    @if($template->document_type === 'panggilan')
        <div class="placeholder-box">
            <strong>Placeholder yang tersedia:</strong>

            <code>{{ '{called_person}' }}</code>
            <code>{{ '{call_reason}' }}</code>
            <code>{{ '{call_date}' }}</code>
            <code>{{ '{call_time}' }}</code>
            <code>{{ '{call_place}' }}</code>
        </div>
    @endif

    @if($template->document_type === 'perjanjian')
        <div class="placeholder-box">
            <strong>Placeholder yang tersedia:</strong>

            <code>{{ '{first_party}' }}</code>
            <code>{{ '{second_party}' }}</code>
            <code>{{ '{agreement_subject}' }}</code>
            <code>{{ '{agreement_points}' }}</code>
        </div>
    @endif

    @if($template->document_type === 'izin')
        <div class="placeholder-box">
            <strong>Placeholder yang tersedia:</strong>

            <code>{{ '{permitted_person}' }}</code>
            <code>{{ '{permission_activity}' }}</code>
            <code>{{ '{permission_start_date}' }}</code>
            <code>{{ '{permission_end_date}' }}</code>
            <code>{{ '{permission_place}' }}</code>
        </div>
    @endif

    <p>Closing</p>
    <textarea name="closing" rows="6">{{ $template->closing }}</textarea>

    <br><br>

    <button type="submit" class="save-btn">
        Simpan Template
    </button>
</form>

</section>
@endforeach
    </main>
</div>

</body>
</html>