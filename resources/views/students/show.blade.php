@extends('layouts.app')
@section('title', $student->localizedName())

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp
<div class="page-head">
    <h2><i class="bi bi-person-badge"></i> {{ $student->localizedName() }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('students.id_card',$student) }}" target="_blank" class="btn btn-outline-brand btn-sm"><i class="bi bi-person-vcard"></i> {{ __('ID Card') }}</a>
    <a href="{{ route('students.edit',$student) }}" class="btn btn-brand btn-sm"><i class="bi bi-pencil"></i> {{ __('Edit') }}</a>
    <a href="{{ route('students.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                @if($student->photo)
                    <img src="{{ asset('storage/'.$student->photo) }}" class="rounded-circle mb-2" style="width:96px;height:96px;object-fit:cover">
                @else
                    <i class="bi bi-person-circle text-brand" style="font-size:96px"></i>
                @endif
                <h5 class="mb-0">{{ $student->localizedName() }}</h5>
                <div class="text-muted">{{ $student->student_id }}</div>
                <span class="badge {{ $student->status=='active'?'bg-paid':'bg-secondary' }} mt-2">{{ __(ucfirst($student->status)) }}</span>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Class') }}</span><span>{{ $student->academicClass?->localizedName() }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Batch') }}</span><span>{{ $student->batch?->localizedName() ?? '-' }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Roll') }}</span><span>{{ $student->roll ?? '-' }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Guardian Name') }}</span><span>{{ $student->guardian_name }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Guardian Phone') }}</span><span>{{ $student->guardian_phone }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Phone') }}</span><span>{{ $student->phone ?? '-' }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Admission Date') }}</span><span>{{ optional($student->admission_date)->format('d M Y') ?? '-' }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Total Due') }}</span><span class="fw-semibold text-danger">{{ $cur }}{{ number_format($student->totalDue()) }}</span></li>
            </ul>
        </div>
    </div>

    <div class="col-lg-8">
        @if($performance->count() > 0)
        <div class="card mb-3">
            <div class="card-header">{{ __('Performance') }}</div>
            <div class="card-body"><canvas id="perfChart" height="90"></canvas></div>
        </div>
        @endif

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between"><span>{{ __('Invoices') }}</span></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ __('Invoice No') }}</th><th>{{ __('Title') }}</th><th class="text-end">{{ __('Net Amount') }}</th><th class="text-end">{{ __('Due') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
                    <tbody>
                    @forelse($student->invoices()->latest()->take(10)->get() as $inv)
                        <tr>
                            <td>{{ $inv->invoice_no }}</td>
                            <td>{{ $inv->title }}</td>
                            <td class="text-end">{{ $cur }}{{ number_format($inv->net_amount) }}</td>
                            <td class="text-end">{{ $cur }}{{ number_format($inv->balance()) }}</td>
                            <td><span class="badge bg-{{ $inv->status }}">{{ __(ucfirst($inv->status)) }}</span></td>
                            <td class="text-end">
                                @can('fees.manage')
                                    <a href="{{ route('fees.show',$inv) }}" class="btn btn-sm btn-outline-brand" title="{{ __('View') }}"><i class="bi bi-eye"></i></a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">{{ __('Recent Marks') }}</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ __('Exam') }}</th><th>{{ __('Subject') }}</th><th class="text-end">{{ __('Marks') }}</th><th>{{ __('Grade') }}</th></tr></thead>
                    <tbody>
                    @forelse($student->marks()->with('exam','examSubject.subject')->latest()->take(10)->get() as $m)
                        <tr>
                            <td>{{ $m->exam?->localizedName() }}</td>
                            <td>{{ $m->examSubject?->subject?->localizedName() }}</td>
                            <td class="text-end">{{ $m->is_absent ? __('Absent') : rtrim(rtrim(number_format($m->obtained_marks,2),'0'),'.').' / '.rtrim(rtrim(number_format($m->examSubject->full_marks,2),'0'),'.') }}</td>
                            <td>{{ $m->grade ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($performance->count() > 0)
<script>
    new Chart(document.getElementById('perfChart'), {
        type: 'line',
        data: {
            labels: @json($performance->pluck('label')),
            datasets: [{
                label: '%', data: @json($performance->pluck('percentage')),
                borderColor: '#0F3040', backgroundColor: 'rgba(15,48,64,.1)',
                fill: true, tension: .3, pointRadius: 4, pointBackgroundColor: '#0F3040'
            }]
        },
        options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,max:100}} }
    });
</script>
@endif
@endpush
