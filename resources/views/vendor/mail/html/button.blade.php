@props([
    'url',
    'color' => 'primary',
    'align' => 'center',
])
<table class="action" align="{{ $align }}" width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td align="{{ $align }}">
            <table border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tr>
                    <td>
                        <a href="{{ $url }}"
                           class="button"
                           target="_blank"
                           rel="noopener"
                           style="
                               background-color: #354f9e;
                               color: #ffffff;
                               text-decoration: none;
                               padding: 6px 16px;
                               border-radius: 4px;
                               font-size: 14px;
                               display: inline-block;
                               transition: background-color 0.3s ease;
                           "
                           onmouseover="this.style.backgroundColor='#2c437a'"
                           onmouseout="this.style.backgroundColor='#354f9e'">
                            {{ $slot }}
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
