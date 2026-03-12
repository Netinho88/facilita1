@extends('emails.layout')

@section('email-content')
    <h1 style="margin:0 0 12px 0;font-size:22px;color:#c2410c;">{{ $title ?? 'Notificacao de Seguranca' }}</h1>
    <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#7c4a2c;">{{ $bodyText ?? '' }}</p>

    @if(!empty($code))
        <div style="margin:0 0 16px 0;padding:14px;border-radius:10px;background:#fff1e6;border:1px solid #ffd9bf;text-align:center;">
            <div style="font-size:12px;color:#9a5e39;">Codigo</div>
            <div style="font-size:30px;letter-spacing:5px;font-weight:700;color:#f97316;">{{ $code }}</div>
        </div>
    @endif

    @if(!empty($buttonText) && !empty($buttonUrl))
        <div style="margin:18px 0;">
            <a href="{{ $buttonUrl }}" style="display:inline-block;padding:12px 20px;border-radius:10px;background:#f97316;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;">
                {{ $buttonText }}
            </a>
        </div>
    @endif
@endsection
