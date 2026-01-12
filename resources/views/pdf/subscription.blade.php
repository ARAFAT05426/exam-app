<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <title>Factuur</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        td,
        th {
            border: 1px solid #ddd;
            padding: 10px;
            vertical-align: top;
        }

        .no-border td {
            border: none;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        /* HEADER FIX */
        .header-table {
            table-layout: fixed;
        }

        .logo-cell,
        .company-cell {
            width: 50%;
        }

        .logo-cell {
            text-align: center;
            vertical-align: middle;
        }

        .logo {
            max-width: 85%;
            max-height: 100px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="container">

        <!-- HEADER (50% / 50%) -->
        <table class="no-border header-table">
            <tr>
                <td class="logo-cell">
                    @if ($site_setting->logo_path && file_exists(base_path('public/storage/' .
                    ltrim($site_setting->logo_path, '/'))))
                    <img src="{{ base_path('public/storage/' . ltrim($site_setting->logo_path, '/')) }}" class="logo">
                    @endif
                </td>
                <td class="company-cell">
                    <strong>{{ $site_setting->site_name ?? 'MBO Rekenexamens' }}</strong><br>
                    {!! nl2br(e($site_setting->address ?? "Straatnaam + nr\nPlaatsnaam + postcode")) !!}<br>
                    {{ preg_replace('#^https?://#', '', config('app.url')) ?? 'www.mborekenexamens.nl' }}<br><br>

                </td>
            </tr>
        </table>

        <!-- CUSTOMER + ORDER INFO (ONE COLUMN) -->
        <table>
            <tr>
                <td class="title">Factuur</td>
            </tr>
            <tr>
                <td>
                    <strong>Naam:</strong> {{ $subscription->user->name }}<br>
                    <strong>E-mail:</strong> {{ $subscription->user->email }}<br><br>

                    <strong>Bestelnummer:</strong> {{ str_pad($subscription->id, 6, '0', STR_PAD_LEFT) }}<br>
                    <strong>Besteldatum:</strong> {{ $subscription->created_at->format('d-m-Y') }}<br>
                    <strong>Betaald met:</strong> {{ ucfirst($subscription->payment_method ?? 'Onbekend') }}
                </td>
            </tr>
        </table>

        <!-- ITEMS -->
        <table>
            <tr class="bold">
                <td>Omschrijving</td>
                <td class="text-center">Aantal</td>
                <td class="text-right">Prijs</td>
            </tr>

            <tr>
                <td>{{ $subscription->package->name }}</td>
                <td class="text-center">1</td>
                <td class="text-right">
                    {{ $site_setting->currency_symbol ?? '€' }}
                    {{ number_format($subtotal, 2, ',', '.') }}
                </td>
            </tr>

            <!-- Empty rows for spacing -->
            @for ($i = 0; $i < 5; $i++) <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                </tr>
                @endfor

                <tr>
                    <td class="text-right bold" colspan="2">BTW (21%)</td>
                    <td class="text-right">
                        {{ $site_setting->currency_symbol ?? '€' }}
                        {{ number_format($vat, 2, ',', '.') }}
                    </td>
                </tr>

                <tr class="bold">
                    <td class="text-right" colspan="2">Totaal (incl. BTW)</td>
                    <td class="text-right">
                        {{ $site_setting->currency_symbol ?? '€' }}
                        {{ number_format($total, 2, ',', '.') }}
                    </td>
                </tr>
        </table>

    </div>
</body>

</html>