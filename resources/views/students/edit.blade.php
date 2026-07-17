@extends('layouts.app')
@section('title', __('Edit Student'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> {{ __('Edit Student') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('students.show',$student) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ route('students.update',$student) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">{{ __('Student Information') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Name') }}</label>
                            <input name="name" value="{{ old('name',$student->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Name (Bangla)') }}</label>
                            <input name="name_bn" value="{{ old('name_bn',$student->name_bn) }}" class="form-control @error('name_bn') is-invalid @enderror">
                            @error('name_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">{{ __('Class') }}</label>
                            <select name="academic_class_id" id="classSelect" class="form-select @error('academic_class_id') is-invalid @enderror" required>
                                <option value="">{{ __('Select Class') }}</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" data-batches='@json($batches->where("academic_class_id",$c->id)->map(fn($b)=>["id"=>$b->id,"name"=>$b->localizedName()])->values())' @selected(old('academic_class_id',$student->academic_class_id)==$c->id)>{{ $c->localizedName() }}</option>
                                @endforeach
                            </select>
                            @error('academic_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Batch') }}</label>
                            <select name="batch_id" id="batchSelect" class="form-select @error('batch_id') is-invalid @enderror" data-selected="{{ old('batch_id',$student->batch_id) }}">
                                <option value="">{{ __('Select Batch') }}</option>
                            </select>
                            @error('batch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Roll') }}</label>
                            <input name="roll" value="{{ old('roll',$student->roll) }}" class="form-control @error('roll') is-invalid @enderror">
                            @error('roll')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Gender') }}</label>
                            <select name="gender" class="form-select">
                                <option value="">--</option>
                                <option value="male" @selected(old('gender',$student->gender)=='male')>{{ __('Male') }}</option>
                                <option value="female" @selected(old('gender',$student->gender)=='female')>{{ __('Female') }}</option>
                                <option value="other" @selected(old('gender',$student->gender)=='other')>{{ __('Other') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Date of Birth') }}</label>
                            <input type="date" name="dob" value="{{ old('dob',$student->dob) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Blood Group') }}</label>
                            <input name="blood_group" value="{{ old('blood_group',$student->blood_group) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Student Phone') }}</label>
                            <input name="phone" value="{{ old('phone',$student->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Address') }}</label>
                            <input name="address" value="{{ old('address',$student->address) }}" class="form-control">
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
                            <input name="guardian_name" value="{{ old('guardian_name',$student->guardian_name) }}" class="form-control @error('guardian_name') is-invalid @enderror" required>
                            @error('guardian_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Guardian Name') }} ({{ __('Bangla') }})</label>
                            <input name="guardian_name_bn" value="{{ old('guardian_name_bn',$student->guardian_name_bn) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Guardian Relation') }}</label>
                            <input name="guardian_relation" value="{{ old('guardian_relation',$student->guardian_relation) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">{{ __('Guardian Phone') }}</label>
                            <input name="guardian_phone" value="{{ old('guardian_phone',$student->guardian_phone) }}" class="form-control @error('guardian_phone') is-invalid @enderror" placeholder="017XXXXXXXX" required>
                            @error('guardian_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">{{ __('SMS notifications are sent to this number.') }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Alternate Guardian Phone') }}</label>
                            <input name="guardian_phone_alt" value="{{ old('guardian_phone_alt',$student->guardian_phone_alt) }}" class="form-control">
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
                        <input class="form-control" value="{{ $student->student_id }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Admission Date') }}</label>
                        <input type="date" name="admission_date" value="{{ old('admission_date',$student->admission_date) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Monthly Fee') }}</label>
                        <input type="number" step="0.01" name="monthly_fee" value="{{ old('monthly_fee',$student->monthly_fee) }}" class="form-control" placeholder="{{ __('Class default if empty') }}">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">{{ __('Status') }}</label>
                        <select name="status" class="form-select">
                            <option value="active" @selected(old('status',$student->status)=='active')>{{ __('Active') }}</option>
                            <option value="inactive" @selected(old('status',$student->status)=='inactive')>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">{{ __('Photo') }}</div>
                <div class="card-body">
                    @if($student->photo)
                        <img src="{{ asset('storage/'.$student->photo) }}" alt="" class="img-fluid rounded mb-2" style="max-height:140px;">
                    @endif
                    <input type="file" name="photo" accept="image/*" class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-brand w-100 py-2"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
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
        const selected = batchSel.dataset.selected;
        batchSel.innerHTML = '<option value="">{{ __('Select Batch') }}</option>';
        batches.forEach(b => {
            const o = document.createElement('option'); o.value = b.id; o.textContent = b.name;
            if (String(b.id) === String(selected)) o.selected = true;
            batchSel.appendChild(o);
        });
    }
    classSel.addEventListener('change', loadBatches);
    loadBatches();
</script>
@endpush
