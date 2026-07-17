@extends('layouts.app')
@section('title', __('New Admission'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-person-plus"></i> {{ __('New Admission') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('students.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ route('admissions.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">{{ __('Student Information') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Name') }}</label>
                            <input name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Name (Bangla)') }}</label>
                            <input name="name_bn" value="{{ old('name_bn') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">{{ __('Class') }}</label>
                            <select name="academic_class_id" id="classSelect" class="form-select" required>
                                <option value="">{{ __('Select Class') }}</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" data-batches='@json($batches->where("academic_class_id",$c->id)->map(fn($b)=>["id"=>$b->id,"name"=>$b->localizedName()])->values())' @selected(old('academic_class_id')==$c->id)>{{ $c->localizedName() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Batch') }}</label>
                            <select name="batch_id" id="batchSelect" class="form-select">
                                <option value="">{{ __('Select Batch') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Roll') }}</label>
                            <input name="roll" value="{{ old('roll') }}" class="form-control" placeholder="{{ __('Auto if empty') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Gender') }}</label>
                            <select name="gender" class="form-select">
                                <option value="">--</option>
                                <option value="male" @selected(old('gender')=='male')>{{ __('Male') }}</option>
                                <option value="female" @selected(old('gender')=='female')>{{ __('Female') }}</option>
                                <option value="other" @selected(old('gender')=='other')>{{ __('Other') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Date of Birth') }}</label>
                            <input type="date" name="dob" value="{{ old('dob') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Blood Group') }}</label>
                            <input name="blood_group" value="{{ old('blood_group') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Student Phone') }}</label>
                            <input name="phone" value="{{ old('phone') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Address') }}</label>
                            <input name="address" value="{{ old('address') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">{{ __('Guardian / Parent Information') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Guardian Name') }}</label>
                            <input name="guardian_name" value="{{ old('guardian_name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Guardian Name') }} ({{ __('Bangla') }})</label>
                            <input name="guardian_name_bn" value="{{ old('guardian_name_bn') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Guardian Relation') }}</label>
                            <input name="guardian_relation" value="{{ old('guardian_relation','Father') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">{{ __('Guardian Phone') }}</label>
                            <input name="guardian_phone" value="{{ old('guardian_phone') }}" class="form-control" placeholder="017XXXXXXXX" required>
                            <div class="form-text">{{ __('SMS notifications are sent to this number.') }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Alternate Guardian Phone') }}</label>
                            <input name="guardian_phone_alt" value="{{ old('guardian_phone_alt') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">{{ __('Admission') }}</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Student ID') }}</label>
                        <input class="form-control" value="{{ $nextId }}" disabled>
                        <div class="form-text">{{ __('Auto-generated') }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Admission Date') }}</label>
                        <input type="date" name="admission_date" value="{{ old('admission_date', now()->toDateString()) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Monthly Fee') }}</label>
                        <input type="number" step="0.01" name="monthly_fee" value="{{ old('monthly_fee') }}" class="form-control" placeholder="{{ __('Class default if empty') }}">
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="auto_roll" value="1" class="form-check-input" id="autoRoll" @checked(old('auto_roll'))>
                        <label class="form-check-label" for="autoRoll">{{ __('Auto-assign roll number') }}</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="create_admission_invoice" value="1" class="form-check-input" id="admInv" checked>
                        <label class="form-check-label" for="admInv">{{ __('Create admission-fee invoice') }}</label>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">{{ __('Photo') }}</div>
                <div class="card-body">
                    <input type="file" name="photo" accept="image/*" class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-brand w-100 py-2"><i class="bi bi-check-lg"></i> {{ __('Admit Student') }}</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const classSel = document.getElementById('classSelect');
    const batchSel = document.getElementById('batchSelect');
    function loadBatches() {
        const opt = classSel.options[classSel.selectedIndex];
        const batches = opt ? JSON.parse(opt.dataset.batches || '[]') : [];
        batchSel.innerHTML = '<option value="">{{ __('Select Batch') }}</option>';
        batches.forEach(b => {
            const o = document.createElement('option'); o.value = b.id; o.textContent = b.name;
            batchSel.appendChild(o);
        });
    }
    classSel.addEventListener('change', loadBatches);
    loadBatches();
</script>
@endpush
