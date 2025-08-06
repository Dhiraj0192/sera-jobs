<div class="form-block col-lg-12" data-index="{{ $index }}">
    @php
        if(isset($oldInputsObj->experience)){
            if(is_object($oldInputsObj->experience))
                $data = $oldInputsObj->experience->{$index};
            else
                $data = $oldInputsObj->experience[$index];
        }
    @endphp
    <div class="row remove-div" style="margin-bottom: 30px;">
        <div class="col-lg-12">
            <div class="border-title remove-link border-0 d-none" style="padding: 20px 0 0 0; margin: 0px;"><a href="javascript:void(0)" class="btn-remove" title=""><i class="la la-trash"></i> Remove</a></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <span class="pf-title">Organization <span class="text-danger">*</span></span>
            @php
                $oldExperience = isset($data->organization) ? $data->organization : '';
                $errorExperience = isset($errorsObj->{'experience.' . $index . '.organization'}[0]) ? $errorsObj->{'experience.' . $index . '.organization'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="text" name="experience[{{ $index }}][organization]" value="{{ $oldExperience }}" class="form-control @if(!empty($errorExperience)) is-invalid @endif" />
                @if(!empty($errorExperience))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorExperience }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <span class="pf-title">Location <span class="text-danger">*</span></span>
            @php
                $oldLocation = isset($data->location) ? $data->location : '';
                $errorLocation = isset($errorsObj->{'experience.' . $index . '.location'}[0]) ? $errorsObj->{'experience.' . $index . '.location'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="text" name="experience[{{ $index }}][location]" value="{{ $oldLocation }}" class="form-control @if(!empty($errorLocation)) is-invalid @endif" />
                @if(!empty($errorLocation))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorLocation }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <span class="pf-title">Designation <span class="text-danger">*</span></span>
            @php
                $oldDesignation = isset($data->designation) ? $data->designation : '';
                $errorDesignation = isset($errorsObj->{'experience.' . $index . '.designation'}[0]) ? $errorsObj->{'experience.' . $index . '.designation'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="text" name="experience[{{ $index }}][designation]" value="{{ $oldDesignation }}" class="form-control @if(!empty($errorDesignation)) is-invalid @endif" />
                @if(!empty($errorDesignation))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorDesignation }}
                    </div>
                @endif
            </div>
        </div>

        <div class="w-100"></div>

        <div class="col-lg-6">
            <span class="pf-title">From <span class="text-danger">*</span></span>
            @php
                $oldFrom = isset($data->from) ? $data->from : '';
                $errorFrom = isset($errorsObj->{'experience.' . $index . '.from'}[0]) ? $errorsObj->{'experience.' . $index . '.from'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="text" name="experience[{{ $index }}][from]" value="{{ $oldFrom }}" class="form-control datepicker @if(!empty($errorFrom)) is-invalid @endif" autocomplete="off" />
                @if(!empty($errorFrom))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorFrom }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-6 to-date">
            <span class="pf-title">To <span class="text-danger">*</span></span>
            @php
                $oldTo = isset($data->to) ? $data->to : '';
                $errorTo = isset($errorsObj->{'experience.' . $index . '.to'}[0]) ? $errorsObj->{'experience.' . $index . '.to'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="text" name="experience[{{ $index }}][to]" value="{{ $oldTo }}" class="form-control datepicker @if(!empty($errorTo)) is-invalid @endif" autocomplete="off" />
                @if(!empty($errorTo))
                    <div class="invalid-feedback font-weight-bold mb-4">
                        {{ $errorTo }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-12">
            <p class="pf-title">
                <input id="cb{{$index}}" class="cb" type="checkbox" name="experience[{{ $index }}][currently_working]" value="1" {{ isset($data->currently_working) && $data->currently_working == 1 ? 'checked' : '' }}>
                <label for="cb{{$index}}">I am currently working here.</label>
            </p>
        </div>

        <div class="col-lg-12">
            <span class="pf-title">Description</span>
            @php
                $oldDescription = isset($data->description) ? $data->description : '';
                $errorDescription = isset($errorsObj->{'experience.' . $index . '.description'}[0]) ? $errorsObj->{'experience.' . $index . '.description'}[0] : '';
            @endphp
            <div class="pf-field">
                <textarea name="experience[{{ $index }}][description]" class="form-control @if(!empty($errorDescription)) is-invalid @endif" cols="30" rows="10">{{ $oldDescription }}</textarea>
                @if(!empty($errorDescription))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorDescription }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>