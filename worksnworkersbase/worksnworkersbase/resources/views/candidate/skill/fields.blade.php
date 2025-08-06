<div class="form-block col-lg-12" data-index="{{ $index }}">
    @php
        if(isset($oldInputsObj->skill)){
            if(is_object($oldInputsObj->skill))
                $data = $oldInputsObj->skill->{$index};
            else
                $data = $oldInputsObj->skill[$index];
        }
    @endphp
    <div class="row remove-div" style="margin-bottom: 30px;">
        <div class="col-lg-12">
            <div class="border-title remove-link border-0 d-none" style="padding: 20px 0 0 0; margin: 0px;"><a href="javascript:void(0)" class="btn-remove" title=""><i class="la la-trash"></i> Remove</a></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <span class="pf-title">Skill <span class="text-danger">*</span></span>
            @php
                $oldSkill = isset($data->skill) ? $data->skill : '';
                $errorSkill = isset($errorsObj->{'skill.' . $index . '.skill'}[0]) ? $errorsObj->{'skill.' . $index . '.skill'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="text" name="skill[{{ $index }}][skill]" value="{{ $oldSkill }}" class="form-control @if(!empty($errorSkill)) is-invalid @endif" />
                @if(!empty($errorSkill))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorSkill }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-12">
            <span class="pf-title">Level (<span class="level"></span>%) <span class="text-danger">*</span></span>
            @php
                $oldLevel = isset($data->level) ? $data->level : 1;
                $errorLevel = isset($errorsObj->{'skill.' . $index . '.level'}[0]) ? $errorsObj->{'skill.' . $index . '.level'}[0] : '';
            @endphp
            <div class="pf-field">
                <input type="range" name="skill[{{ $index }}][level]" id="level-input{{ $index }}" class="px-0 level-input" value="{{ $oldLevel }}" min="0" max="100">
                @if(!empty($errorLevel))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorLevel }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-12">
            <span class="pf-title">Description</span>
            @php
                $oldDescription = isset($data->description) ? $data->description : '';
                $errorDescription = isset($errorsObj->{'skill.' . $index . '.description'}[0]) ? $errorsObj->{'skill.' . $index . '.description'}[0] : '';
            @endphp
            <div class="pf-field">
                <textarea name="skill[{{ $index }}][description]" class="form-control @if(!empty($errorDescription)) is-invalid @endif" cols="30" rows="10">{{ $oldDescription }}</textarea>
                @if(!empty($errorDescription))
                    <div class="invalid-feedback font-weight-bold">
                        {{ $errorDescription }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>