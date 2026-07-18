<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Merit List') }} — {{ $exam->localizedName() }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @php
        $brand = $branding['theme'] ?? '#0F3040';
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
        $appeared = $results->count();
        $passed = $results->where('passed', true)->count();
        $highest = $appeared ? $results->max('obtained') : 0;
        $average = $appeared ? round($results->avg('percentage'), 1) : 0;
    @endphp
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter','Noto Sans Bengali',sans-serif; background: #eef2f4; padding: 24px; color: #1b2830; }
        .sheet { max-width: 1100px; margin: 0 auto; background: #fff; border: 3px solid {{ $brand }}; border-radius: 6px; padding: 24px 26px; }

        .ml-head { text-align: center; border-bottom: 2px solid {{ $brand }}; padding-bottom: 12px; margin-bottom: 16px; }
        .ml-head img { height: 52px; margin-bottom: 6px; }
        .ml-head h1 { color: {{ $brand }}; font-size: 22px; }
        .ml-head .addr { font-size: 12px; color: #6b7a83; }
        .ml-title { display: inline-block; margin-top: 8px; background: {{ $brand }}; color: #fff; padding: 4px 20px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        .meta { display: flex; flex-wrap: wrap; gap: 6px 30px; margin: 14px 0; font-size: 12.5px; }
        .meta div span { color: #6b7a83; }
        .meta div b { color: {{ $brand }}; }

        .summary { display: flex; gap: 10px; margin: 14px 0 18px; flex-wrap: wrap; }
        .sbox { flex: 1; min-width: 104px; border: 1px solid #d6dee2; border-radius: 8px; padding: 9px; text-align: center; }
        .sbox .lbl { font-size: 10.5px; color: #6b7a83; text-transform: uppercase; letter-spacing: .04em; }
        .sbox .val { font-size: 18px; font-weight: 700; color: {{ $brand }}; }

        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #d6dee2; padding: 6px 8px; text-align: center; }
        th { background: {{ $brand }}; color: #fff; font-weight: 600; font-size: 11px; }
        td.name { text-align: left; }
        td.name .sid { color: #6b7a83; font-size: 10.5px; }
        tr.fail td { color: #c0271f; }
        tr.top1 { background: #fdf6e3; }
        tr.top2 { background: #f4f6f7; }
        tr.top3 { background: #fbf1ea; }
        .pos { font-weight: 700; }
        .medal { font-size: 13px; }
        .fail-mark { color: #c0271f; font-weight: 600; }

        .sign-row { display: flex; justify-content: space-between; margin-top: 42px; font-size: 12px; color: #6b7a83; }
        .sign-row .line { border-top: 1px solid #9aa7ae; width: 160px; padding-top: 4px; text-align: center; }
        .empty { text-align: center; color: #6b7a83; padding: 40px 0; }

        .toolbar { max-width: 1100px; margin: 0 auto 16px; display: flex; gap: 8px; }
        .btn { border: 0; border-radius: 8px; padding: 9px 18px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-print { background: {{ $brand }}; color: #fff; }
        .btn-back { background: #dfe6ea; color: #2a3a42; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .sheet { border-width: 2px; max-width: none; }
            thead { display: table-header-group; }
            tr { break-inside: avoid; }
            @page { size: landscape; margin: 12mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-print" onclick="window.print()">🖨 {{ __('Print') }}</button>
        <a class="btn btn-back" href="{{ route('exams.show',$exam) }}">← {{ __('Back') }}</a>
    </div>

    <div class="sheet">
        <div class="ml-head">
            @if($branding['logo'])<img src="{{ asset('storage/'.$branding['logo']) }}">@endif
            <h1>{{ app()->getLocale()==='bn' ? $branding['name_bn'] : $branding['name'] }}</h1>
            <div class="addr">{{ $branding['address'] }} @if($branding['phone']) · {{ $branding['phone'] }} @endif</div>
            <div class="ml-title">{{ __('Merit List') }} — {{ $exam->localizedName() }}</div>
        </div>

        <div class="meta">
            <div><span>{{ __('Class') }}:</span> <b>{{ $exam->academicClass?->localizedName() }}</b></div>
            @if($exam->batch)<div><span>{{ __('Batch') }}:</span> <b>{{ $exam->batch->localizedName() }}</b></div>@endif
            <div><span>{{ __('Type') }}:</span> <b>{{ __(ucwords(str_replace('_',' ',$exam->type))) }}</b></div>
            <div><span>{{ __('Exam Date') }}:</span> <b>{{ optional($exam->exam_date)->format('d M Y') ?? '-' }}</b></div>
        </div>

        @if($appeared)
            <div class="summary">
                <div class="sbox"><div class="lbl">{{ __('Appeared') }}</div><div class="val">{{ $appeared }}</div></div>
                <div class="sbox"><div class="lbl">{{ __('Passed') }}</div><div class="val">{{ $passed }}</div></div>
                <div class="sbox"><div class="lbl">{{ __('Failed') }}</div><div class="val">{{ $appeared - $passed }}</div></div>
                <div class="sbox"><div class="lbl">{{ __('Highest') }}</div><div class="val">{{ $fmt($highest) }}</div></div>
                <div class="sbox"><div class="lbl">{{ __('Class Average') }}</div><div class="val">{{ $average }}%</div></div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:52px">{{ __('Position') }}</th>
                        <th style="width:48px">{{ __('Roll') }}</th>
                        <th style="text-align:left">{{ __('Student') }}</th>
                        @foreach($exam->examSubjects as $es)
                            <th>{{ $es->subject?->localizedName() }}<br><span style="font-weight:400;opacity:.75">/{{ $fmt($es->full_marks) }}</span></th>
                        @endforeach
                        <th>{{ __('Total') }}</th>
                        <th>{{ __('Percentage') }}</th>
                        <th>{{ __('GPA') }}</th>
                        <th>{{ __('Grade') }}</th>
                        <th>{{ __('Result') }}</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($results as $r)
                    @php $medal = [1=>'🥇',2=>'🥈',3=>'🥉'][$r['position']] ?? null; @endphp
                    <tr class="{{ $r['passed'] ? '' : 'fail' }} {{ $r['position'] <= 3 ? 'top'.$r['position'] : '' }}">
                        <td class="pos">@if($medal)<span class="medal">{{ $medal }}</span> @endif{{ $r['position'] }}</td>
                        <td>{{ $r['student']->roll ?: '-' }}</td>
                        <td class="name">
                            {{ $r['student']->localizedName() }}
                            <div class="sid">{{ $r['student']->student_id }}</div>
                        </td>
                        @foreach($r['rows'] as $row)
                            <td class="{{ $row['is_fail'] ? 'fail-mark' : '' }}">
                                {{ $row['absent'] ? __('Abs') : $fmt($row['obtained']) }}
                            </td>
                        @endforeach
                        <td><b>{{ $fmt($r['obtained']) }}</b>/{{ $fmt($r['full_total']) }}</td>
                        <td>{{ $r['percentage'] }}%</td>
                        <td>{{ $r['gpa'] }}</td>
                        <td>{{ $r['grade'] }}</td>
                        <td>{{ $r['passed'] ? __('Pass') : __('Fail') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">{{ __('No marks entered yet.') }}</div>
        @endif

        <div class="sign-row">
            <div class="line">{{ __('Class Teacher') }}</div>
            <div class="line">{{ __('Principal') }}</div>
        </div>
    </div>
</body>
</html>
