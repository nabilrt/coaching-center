<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Class Routine') }} — {{ $heading }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @php
        use App\Models\RoutineSlot;
        $brand = $branding['theme'] ?? '#0F3040';
    @endphp
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter','Noto Sans Bengali',sans-serif; background: #eef2f4; padding: 24px; color: #1b2830; }
        .sheet { max-width: 1100px; margin: 0 auto; background: #fff; border: 3px solid {{ $brand }}; border-radius: 6px; padding: 24px 26px; }
        .rt-head { text-align: center; border-bottom: 2px solid {{ $brand }}; padding-bottom: 12px; margin-bottom: 16px; }
        .rt-head img { height: 52px; margin-bottom: 6px; }
        .rt-head h1 { color: {{ $brand }}; font-size: 22px; }
        .rt-head .addr { font-size: 12px; color: #6b7a83; }
        .rt-title { display: inline-block; margin-top: 8px; background: {{ $brand }}; color: #fff; padding: 4px 20px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; font-size: 11.5px; table-layout: fixed; }
        th, td { border: 1px solid #cdd7dc; padding: 6px 7px; vertical-align: top; }
        thead th { background: {{ $brand }}; color: #fff; font-weight: 600; text-align: center; font-size: 11px; }
        .period { width: 96px; background: #f3f6f8; font-weight: 600; color: {{ $brand }}; text-align: center; font-size: 10.5px; }

        .slot { border-left: 3px solid {{ $brand }}; padding-left: 6px; margin-bottom: 6px; }
        .slot:last-child { margin-bottom: 0; }
        .slot .sub { font-weight: 650; }
        .slot .meta { color: #6b7a83; font-size: 10.5px; line-height: 1.45; }

        .empty { text-align: center; color: #6b7a83; padding: 40px 0; }
        .sign-row { display: flex; justify-content: space-between; margin-top: 40px; font-size: 12px; color: #6b7a83; }
        .sign-row .line { border-top: 1px solid #9aa7ae; width: 160px; padding-top: 4px; text-align: center; }

        .toolbar { max-width: 1100px; margin: 0 auto 16px; display: flex; gap: 8px; }
        .btn { border: 0; border-radius: 8px; padding: 9px 18px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-print { background: {{ $brand }}; color: #fff; }
        .btn-back { background: #dfe6ea; color: #2a3a42; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .sheet { border-width: 2px; max-width: none; }
            @page { size: landscape; margin: 12mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-print" onclick="window.print()">🖨 {{ __('Print') }}</button>
        <a class="btn btn-back" href="{{ route('routines.index') }}">← {{ __('Back') }}</a>
    </div>

    <div class="sheet">
        <div class="rt-head">
            @if($branding['logo'])<img src="{{ asset('storage/'.$branding['logo']) }}">@endif
            <h1>{{ app()->getLocale()==='bn' ? $branding['name_bn'] : $branding['name'] }}</h1>
            <div class="addr">{{ $branding['address'] }} @if($branding['phone']) · {{ $branding['phone'] }} @endif</div>
            <div class="rt-title">{{ __('Class Routine') }} — {{ $heading }}</div>
        </div>

        @if(count($grid['periods']))
            <table>
                <thead>
                    <tr>
                        <th class="period">{{ __('Time') }}</th>
                        @foreach(RoutineSlot::WEEK_ORDER as $day)
                            <th>{{ __(RoutineSlot::DAYS[$day]) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($grid['periods'] as $p)
                    <tr>
                        <td class="period">{{ $p['label'] }}</td>
                        @foreach(RoutineSlot::WEEK_ORDER as $day)
                            <td>
                                @foreach($grid['cells'][$p['key']][$day] as $slot)
                                    <div class="slot">
                                        <div class="sub">{{ $slot->subject?->localizedName() ?? $slot->academicClass?->localizedName() }}</div>
                                        <div class="meta">
                                            {{ $slot->academicClass?->localizedName() }}@if($slot->batch) / {{ $slot->batch->localizedName() }}@endif
                                            @if($slot->teacher)<br>{{ $slot->teacher->name }}@endif
                                            @if($slot->room)<br>{{ __('Room') }} {{ $slot->room }}@endif
                                        </div>
                                    </div>
                                @endforeach
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">{{ __('No routine slots yet.') }}</div>
        @endif

        <div class="sign-row">
            <div class="line">{{ __('Class Teacher') }}</div>
            <div class="line">{{ __('Principal') }}</div>
        </div>
    </div>
</body>
</html>
