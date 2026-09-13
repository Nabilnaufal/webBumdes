@props(['url'])
<tr>
<td class="header" align="center" style="padding: 12px 0 28px 0; text-align: center;">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
    <table cellpadding="0" cellspacing="0" role="presentation" style="margin: 0 auto;">
        <tr>
            <td style="vertical-align: middle;">
                <div style="background-color: #236b38; color: #ffffff; font-weight: 800; font-size: 15px; width: 40px; height: 40px; border-radius: 10px; text-align: center; line-height: 40px; letter-spacing: -0.5px; display: inline-block; box-shadow: 0 4px 10px rgba(35, 107, 56, 0.25);">
                    DS
                </div>
            </td>
            <td style="vertical-align: middle; padding-left: 12px; text-align: left;">
                <span style="font-family: 'Outfit', 'DM Sans', sans-serif; font-size: 18px; font-weight: 800; color: #1f2d1f; letter-spacing: -0.3px; display: block; line-height: 1.2;">
                    {{ $slot->isEmpty() || trim($slot) === 'Laravel' ? config('app.name', 'Bumdes Desa Marindal') : $slot }}
                </span>
                <span style="font-family: 'DM Sans', sans-serif; font-size: 11px; font-weight: 700; color: #66735f; text-transform: uppercase; letter-spacing: 0.8px; display: block; margin-top: 2px;">
                    Portal Resmi Bumdes Desa Marindal
                </span>
            </td>
        </tr>
    </table>
</a>
</td>
</tr>
