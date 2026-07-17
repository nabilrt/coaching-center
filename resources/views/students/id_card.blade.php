<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('ID Card') }} - {{ $student->localizedName() }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @php $brand = $branding['theme'] ?? '#0F3040'; @endphp
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter','Noto Sans Bengali',sans-serif; background: #eef2f4; padding: 30px; display: flex; flex-direction: column; align-items: center; gap: 20px; }
        .id-card {
            width: 340px; background: #fff; border-radius: 14px; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,.15); border: 1px solid #dfe6ea;
        }
        .id-head { background: {{ $brand }}; color: #fff; padding: 14px 16px; display: flex; align-items: center; gap: 10px; }
        .id-head img { height: 38px; width: 38px; object-fit: contain; background:#fff; border-radius:7px; padding:2px; }
        .id-head .inst { font-size: 14px; font-weight: 700; line-height: 1.2; }
        .id-head .sub { font-size: 10px; opacity: .85; }
        .id-body { padding: 16px; display: flex; gap: 14px; }
        .id-photo { width: 82px; height: 96px; border-radius: 8px; object-fit: cover; border: 2px solid {{ $brand }}; background:#f0f3f5; display:flex; align-items:center; justify-content:center; }
        .id-photo i { font-size: 54px; color: {{ $brand }}; }
        .id-info { flex: 1; font-size: 12px; }
        .id-info .name { font-size: 15px; font-weight: 700; color: {{ $brand }}; margin-bottom: 4px; }
        .id-info .row { display: flex; justify-content: space-between; padding: 2px 0; border-bottom: 1px dashed #eaeef0; }
        .id-info .row span:first-child { color: #7a8891; }
        .id-info .row span:last-child { font-weight: 600; }
        .id-foot { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; background: #f7f9fa; border-top: 1px solid #e8edf0; }
        .id-foot .qr svg { width: 68px; height: 68px; }
        .id-foot .sig { text-align: center; font-size: 10px; color: #7a8891; }
        .id-foot .sig .line { width: 90px; border-top: 1px solid #9aa7ae; margin-bottom: 3px; }
        .id-sid { font-size: 11px; letter-spacing: .5px; color:{{ $brand }}; font-weight:700; }
        .toolbar { display: flex; gap: 8px; }
        .btn { border: 0; border-radius: 8px; padding: 9px 18px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-print { background: {{ $brand }}; color: #fff; }
        .btn-back { background: #dfe6ea; color: #2a3a42; }
        @media print { body { background: #fff; padding: 0; } .toolbar { display: none; } .id-card { box-shadow: none; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-print" onclick="window.print()">🖨 {{ __('Print') }}</button>
        <a class="btn btn-back" href="{{ route('students.show',$student) }}">← {{ __('Back') }}</a>
    </div>

    <div class="id-card">
        <div class="id-head">
            @if($branding['logo'])
                <img src="{{ asset('storage/'.$branding['logo']) }}" alt="logo">
            @endif
            <div>
                <div class="inst">{{ app()->getLocale()==='bn' ? $branding['name_bn'] : $branding['name'] }}</div>
                <div class="sub">{{ __('Student ID Card') }}</div>
            </div>
        </div>
        <div class="id-body">
            <div class="id-photo">
                @if($student->photo)
                    <img src="{{ asset('storage/'.$student->photo) }}" style="width:100%;height:100%;object-fit:cover;border-radius:6px">
                @else
                    <i>&#128100;</i>
                @endif
            </div>
            <div class="id-info">
                <div class="name">{{ $student->localizedName() }}</div>
                <div class="row"><span>{{ __('Student ID') }}</span><span class="id-sid">{{ $student->student_id }}</span></div>
                <div class="row"><span>{{ __('Class') }}</span><span>{{ $student->academicClass?->localizedName() }}</span></div>
                <div class="row"><span>{{ __('Roll') }}</span><span>{{ $student->roll ?? '-' }}</span></div>
                <div class="row"><span>{{ __('Blood Group') }}</span><span>{{ $student->blood_group ?? '-' }}</span></div>
                <div class="row"><span>{{ __('Guardian Phone') }}</span><span>{{ $student->guardian_phone }}</span></div>
            </div>
        </div>
        <div class="id-foot">
            <div class="qr">{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(68)->margin(0)->generate($student->student_id) !!}</div>
            <div class="sig">
                <div class="line"></div>
                {{ __('Authority Signature') }}
            </div>
        </div>
    </div>
</body>
</html>
