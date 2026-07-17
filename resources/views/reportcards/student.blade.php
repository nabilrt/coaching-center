<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Report Card') }} - {{ $student->localizedName() }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @php $brand = $branding['theme'] ?? '#0F3040'; @endphp
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter','Noto Sans Bengali',sans-serif; background: #eef2f4; padding: 24px; color:#1b2830; }
        .sheet { max-width: 800px; margin: 0 auto; background: #fff; border: 3px solid {{ $brand }}; border-radius: 6px; padding: 26px 30px; }
        .rc-head { text-align: center; border-bottom: 2px solid {{ $brand }}; padding-bottom: 14px; margin-bottom: 18px; }
        .rc-head img { height: 56px; margin-bottom: 6px; }
        .rc-head h1 { color: {{ $brand }}; font-size: 24px; }
        .rc-head .addr { font-size: 12px; color: #6b7a83; }
        .rc-title { display: inline-block; margin-top: 8px; background: {{ $brand }}; color: #fff; padding: 4px 20px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .meta { display: flex; flex-wrap: wrap; gap: 6px 30px; margin: 16px 0; font-size: 13px; }
        .meta div span { color: #6b7a83; }
        .meta div b { color: {{ $brand }}; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 13px; }
        th, td { border: 1px solid #d6dee2; padding: 8px 10px; text-align: center; }
        th { background: {{ $brand }}; color: #fff; font-weight: 600; }
        td.subject { text-align: left; }
        tr.fail td { color: #c0271f; }
        .summary { display: flex; gap: 12px; margin-top: 16px; flex-wrap: wrap; }
        .sbox { flex: 1; min-width: 110px; border: 1px solid #d6dee2; border-radius: 8px; padding: 10px; text-align: center; }
        .sbox .lbl { font-size: 11px; color: #6b7a83; text-transform: uppercase; }
        .sbox .val { font-size: 20px; font-weight: 700; color: {{ $brand }}; }
        .result-pass { color: #1f9d55; } .result-fail { color: #c0271f; }
        .sign-row { display: flex; justify-content: space-between; margin-top: 46px; font-size: 12px; color: #6b7a83; }
        .sign-row .line { border-top: 1px solid #9aa7ae; width: 150px; padding-top: 4px; text-align: center; }
        .toolbar { max-width: 800px; margin: 0 auto 16px; display: flex; gap: 8px; }
        .btn { border: 0; border-radius: 8px; padding: 9px 18px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-print { background: {{ $brand }}; color: #fff; }
        .btn-back { background: #dfe6ea; color: #2a3a42; }
        @media print { body { background: #fff; padding: 0; } .toolbar { display: none; } .sheet { border-width: 2px; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-print" onclick="window.print()">🖨 {{ __('Print') }}</button>
        <a class="btn btn-back" href="{{ route('reportcards.exam',$exam) }}">← {{ __('Back') }}</a>
    </div>

    <div class="sheet">
        <div class="rc-head">
            @if($branding['logo'])<img src="{{ asset('storage/'.$branding['logo']) }}">@endif
            <h1>{{ app()->getLocale()==='bn' ? $branding['name_bn'] : $branding['name'] }}</h1>
            <div class="addr">{{ $branding['address'] }} @if($branding['phone']) · {{ $branding['phone'] }} @endif</div>
            <div class="rc-title">{{ __('Report Card') }} — {{ $exam->localizedName() }}</div>
        </div>

        <div class="meta">
            <div><span>{{ __('Name') }}:</span> <b>{{ $student->localizedName() }}</b></div>
            <div><span>{{ __('Student ID') }}:</span> <b>{{ $student->student_id }}</b></div>
            <div><span>{{ __('Class') }}:</span> <b>{{ $exam->academicClass?->localizedName() }}</b></div>
            <div><span>{{ __('Roll') }}:</span> <b>{{ $student->roll ?? '-' }}</b></div>
            <div><span>{{ __('Exam Date') }}:</span> <b>{{ optional($exam->exam_date)->format('d M Y') ?? '-' }}</b></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="text-align:left">{{ __('Subject') }}</th>
                    <th>{{ __('Full Marks') }}</th>
                    <th>{{ __('Pass Marks') }}</th>
                    <th>{{ __('Obtained Marks') }}</th>
                    <th>{{ __('Grade') }}</th>
                    <th>{{ __('Result') }}</th>
                </tr>
            </thead>
            <tbody>
            @foreach($result['rows'] as $row)
                <tr class="{{ $row['is_fail'] ? 'fail' : '' }}">
                    <td class="subject">{{ $row['subject'] }}</td>
                    <td>{{ rtrim(rtrim(number_format($row['full'],2),'0'),'.') }}</td>
                    <td>{{ rtrim(rtrim(number_format($row['pass'],2),'0'),'.') }}</td>
                    <td>{{ $row['absent'] ? __('Absent') : rtrim(rtrim(number_format($row['obtained'],2),'0'),'.') }}</td>
                    <td>{{ $row['grade'] }}</td>
                    <td>{{ $row['is_fail'] ? __('Fail') : __('Pass') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="sbox"><div class="lbl">{{ __('Total') }}</div><div class="val">{{ rtrim(rtrim(number_format($result['obtained'],2),'0'),'.') }}/{{ rtrim(rtrim(number_format($result['full_total'],2),'0'),'.') }}</div></div>
            <div class="sbox"><div class="lbl">{{ __('Percentage') }}</div><div class="val">{{ $result['percentage'] }}%</div></div>
            <div class="sbox"><div class="lbl">{{ __('GPA') }}</div><div class="val">{{ $result['gpa'] }}</div></div>
            <div class="sbox"><div class="lbl">{{ __('Grade') }}</div><div class="val">{{ $result['grade'] }}</div></div>
            <div class="sbox"><div class="lbl">{{ __('Position') }}</div><div class="val">{{ $result['position'] ?? '-' }}</div></div>
            <div class="sbox"><div class="lbl">{{ __('Result') }}</div><div class="val {{ $result['passed'] ? 'result-pass':'result-fail' }}">{{ $result['passed'] ? __('Pass') : __('Fail') }}</div></div>
        </div>

        <div class="sign-row">
            <div class="line">{{ __('Class Teacher') }}</div>
            <div class="line">{{ __('Guardian') }}</div>
            <div class="line">{{ __('Principal') }}</div>
        </div>
    </div>
</body>
</html>
