@extends('layout.main')

@section('title', 'AI Book Assistant')

@section('content')
<div style="max-width: 960px; margin: 0 auto; background: rgba(255,255,255,.94); border-radius: 24px; padding: 28px; box-shadow: 0 24px 70px rgba(0,0,0,.28);">
    <h1 style="font-size: 32px; margin-bottom: 8px;">AI Book Assistant</h1>
    <p style="line-height: 1.7; color: rgba(43,27,18,.75); max-width: 760px;">
        Use the button at the top-left of the screen to open the side chat panel. Ask for book recommendations by topic, mood, author, category, ISBN, or order status if you are signed in.
    </p>
    <div style="margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap;">
        <button type="button" class="ai-assistant-open-inline" onclick="window.PageTurnerAIChat && window.PageTurnerAIChat.open()">Open AI Chat</button>
        <a href="{{ route('books.index') }}" style="padding: 12px 16px; border-radius: 14px; background: #f3eadf; color: #3b2619; font-weight: 900;">Browse Books</a>
    </div>
</div>
@endsection

@push('styles')
<style>
    .ai-assistant-open-inline{padding:12px 16px;border-radius:14px;border:none;background:#3b2619;color:white;font-weight:900;cursor:pointer;box-shadow:0 12px 30px rgba(59,38,25,.22)}
</style>
@endpush
