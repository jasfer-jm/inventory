@php
    $compact = $compact ?? false;
    $icon = $compact ? 30 : 40;
@endphp
<span style="display:inline-flex;align-items:center;gap:10px;">
    <x-application-logo width="{{ $icon }}" height="{{ $icon }}" />
    <span style="font-size:{{ $compact ? 19 : 26 }}px;font-weight:700;letter-spacing:-.02em;color:#fff;line-height:1;">Inventory</span>
</span>
