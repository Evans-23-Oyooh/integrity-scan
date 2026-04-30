@extends('layouts.app')
@section('title', 'Plagiarism Check - IntegrityScan')
@section('content')

<div style="padding: 40px; max-width: 1200px; margin: 0 auto;">
    <h1>Plagiarism Checker</h1>
    <p>Check your content for plagiarism</p>
    
    <form method="POST" action="{{ route('plagiarism.check') }}">
        @csrf
        <textarea name="text" rows="10" style="width: 100%; padding: 10px;" placeholder="Enter text to check..."></textarea>
        <button type="submit" style="margin-top: 10px; padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 5px;">Check Plagiarism</button>
    </form>
</div>

@endsection
