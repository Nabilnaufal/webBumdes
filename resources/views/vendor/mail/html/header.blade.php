@props(['url'])
<tr>
<td class="header" align="center" style="padding: 12px 0 28px 0; text-align: center;">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
    <span style="font-family: 'Outfit', 'DM Sans', sans-serif; font-size: 20px; font-weight: 800; color: #1f2d1f; letter-spacing: -0.3px; line-height: 1.2;">
        {{ $slot->isEmpty() || trim($slot) === 'Laravel' ? 'BumDes Marindal 2' : $slot }}
    </span>
</a>
</td>
</tr>
