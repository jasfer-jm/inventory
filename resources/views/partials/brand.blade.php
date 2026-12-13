@php
    $compact = $compact ?? false;
    $icon = $compact ? 34 : 54;
@endphp
<span style="display:inline-flex;align-items:center;gap:{{ $compact ? 10 : 14 }}px;">
    <x-application-logo width="{{ $icon }}" height="{{ $icon }}" />
    <span style="display:flex;flex-direction:column;line-height:1.05;text-align:left;">
        <span style="font-size:{{ $compact ? 20 : 38 }}px;font-weight:700;letter-spacing:-.02em;color:#fff;">Inventory</span>
        <span style="font-size:{{ $compact ? 8.5 : 11 }}px;font-weight:600;letter-spacing:.28em;color:#4ade80;text-transform:uppercase;margin-top:3px;">Management System</span>
    </span>
</span>
