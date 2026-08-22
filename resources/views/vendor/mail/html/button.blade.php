@props([
    'url',
    'color' => 'primary',
    'align' => 'center',
])
<table class="action" align="{{ $align }}" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 28px 0; padding: 0; text-align: {{ $align }}; width: 100%;">
<tr>
<td align="{{ $align }}">
<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="margin: 0 auto;">
<tr>
<td>
<a href="{{ $url }}" class="button button-{{ $color }}" target="_blank" rel="noopener" style="background-color: #236b38; border: 12px solid #236b38; border-left: 28px solid #236b38; border-right: 28px solid #236b38; border-radius: 10px; color: #ffffff !important; display: inline-block; font-family: 'DM Sans', -apple-system, sans-serif; font-size: 14px; font-weight: 700; text-decoration: none; text-align: center; box-shadow: 0 4px 14px rgba(35, 107, 56, 0.28); letter-spacing: 0.2px;">{!! $slot !!}</a>
</td>
</tr>
</table>
</td>
</tr>
</table>
