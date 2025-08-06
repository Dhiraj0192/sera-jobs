<div class="form-block col-lg-12" data-index="{{ $index }}">
    @php
        if(isset($oldInputsObj->education)){
            if(is_object($oldInputsObj->education))
                $data = $oldInputsObj->education->{$index};
            else
                $data = $oldInputsObj->education[$index];
        }
    @endphp
    <div class="row remove-div" style="margin-bottom: 30px;">
        <div class="col-lg-12">
            <div class="border-title remove-link border-0 d-none" style="padding: 20px 0 0 0; margin: 0px;"><a href="javascript:void(0)" class="btn-remove" title=""><i class="la la-trash"></i> Remove</a></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <span class="pf-title" style="margin-top: 0px;">Institution <span class="text-danger">*</span></span>
            <div class="pf-field">
                <input type="text" name="education[{{ $index }}][institution]" value="{{ isset($data->institution) ? $data->institution : '' }}" class="form-control @if(isset($errorsObj->{'education.' . $index . '.institution'}[0])) is-invalid @endif" />
                @if(isset($errorsObj->{'education.' . $index . '.institution'}[0]))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorsObj->{'education.' . $index . '.institution'}[0] }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <span class="pf-title">From <span class="text-danger">*</span></span>
            <div class="pf-field">
                <input type="text" name="education[{{ $index }}][from]" value="{{ isset($data->from) ? $data->from : '' }}" class="form-control datepicker @if(isset($errorsObj->{'education.' . $index . '.from'}[0])) is-invalid @endif" autocomplete="off" />
                @if(isset($errorsObj->{'education.' . $index . '.from'}[0]))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorsObj->{'education.' . $index . '.from'}[0] }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-6 to-date">
            <span class="pf-title">To <span class="text-danger">*</span></span>
            <div class="pf-field">
                <input type="text" name="education[{{ $index }}][to]" value="{{ isset($data->to) ? $data->to : '' }}" class="form-control datepicker @if(isset($errorsObj->{'education.' . $index . '.to'}[0])) is-invalid @endif" autocomplete="off" />
                @if(isset($errorsObj->{'education.' . $index . '.to'}[0]))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorsObj->{'education.' . $index . '.to'}[0] }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-12">
            <p class="pf-title">
                <input id="cb{{ $index }}" class="cb" type="checkbox" name="education[{{ $index }}][currently_studying]" value="1" {{ isset($data->currently_studying) && $data->currently_studying == 1 ? 'checked' : '' }}>
                <label for="cb{{ $index }}">I am currently studying here.</label>
            </p>
        </div>

        <div class="col-lg-6">
            <span class="pf-title">Degree <span class="text-danger">*</span></span>
            @php
                $old_degree = '';
                if(isset($data->degree))
                    $old_degree = $data->degree;

                $error_degree = '';
                if(isset($errorsObj->{'education.' . $index . '.degree'}[0]))
                    $error_degree = $errorsObj->{'education.' . $index . '.degree'}[0];
            @endphp
            <div class="pf-field">
                <select name="education[{{ $index }}][degree]" class="chosen @if(!empty($error_degree)) is-invalid @endif">
                    <option value="">--Select--</option>
                    <option value="SLC/SEE" {{ $old_degree == 'SLC/SEE' ? 'selected' : '' }}>SLC/SEE</option>
                    <option value="Intermediate" {{ $old_degree == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="Diploma" {{ $old_degree == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                    <option value="Bachelors" {{ $old_degree == 'Bachelors' ? 'selected' : '' }}>Bachelors</option>
                    <option value="Masters" {{ $old_degree == 'Masters' ? 'selected' : '' }}>Masters</option>
                    <option value="PhD" {{ $old_degree == 'PhD' ? 'selected' : '' }}>PhD</option>
                </select>
                @if(!empty($error_degree))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $error_degree }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <span class="pf-title">Subject <span class="text-danger">*</span></span>
            @php
                $old_subject = '';
                if(isset($data->subject))
                    $old_subject = $data->subject;

                $error_subject = '';
                if(isset($errorsObj->{'education.' . $index . '.subject'}[0]))
                    $error_subject = $errorsObj->{'education.' . $index . '.subject'}[0];
            @endphp
            <div class="pf-field">
                <input type="text" name="education[{{ $index }}][subject]" value="{{ $old_subject }}" class="form-control @if(!empty($error_subject)) is-invalid @endif" placeholder="Computer Science" />
                @if(!empty($error_subject))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $error_subject }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-12">
            <span class="pf-title">Description</span>
            @php
                $old_description = '';
                if(isset($data->description))
                    $old_description = $data->description;

                $error_description = '';
                if(isset($errorsObj->{'education.' . $index . '.description'}[0]))
                    $error_description = $errorsObj->{'education.' . $index . '.description'}[0];
            @endphp
            <div class="pf-field">
                <textarea name="education[{{ $index }}][description]" class="form-control @if(!empty($error_description)) is-invalid @endif" cols="30" rows="10">{{ $old_description }}</textarea>
                @if(!empty($error_description))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $error_description }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>