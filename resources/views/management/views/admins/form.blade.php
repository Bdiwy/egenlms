<div class="mb-7">
    <label class="fs-6 fw-bold mb-3">
        <span>Update Avatar</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Allowed file types: png, jpg, jpeg."></i>
    </label>
    <div class="mt-1">
        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{asset('storage/assets/admin/media/svg/avatars/blank.svg')}}')">
            <div class="image-input-wrapper w-100px h-100px" style="background-image: url('{{asset('storage/assets/admin/media/svg/avatars/blank.svg')}}')"></div>
            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                <i class="bi bi-pencil-fill fs-7"></i>
{{--                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />--}}
                {!!Form::file('image', array('id' => 'image', isset($item) ? '' : 'required'))!!}
                <input type="hidden" name="avatar_remove" />
            </label>
            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                      <i class="bi bi-x fs-2"></i>
                    </span>
            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                      <i class="bi bi-x fs-2"></i>
                    </span>
        </div>
    </div>
</div>

<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">{{__("dashboard.Name")}}</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the member's name."></i>
    </label>
    {!!Form::text('name', null, array('required', 'id' => 'name', 'placeholder'=>__('dashboard.Name'), 'class'=>'form-control form-control-solid'))!!}
</div>

<div class="row row-cols-1 row-cols-sm-2 rol-cols-md-1 row-cols-lg-2">
    <div class="col">
        <div class="fv-row mb-7">
            <label class="fs-6 fw-bold form-label mt-3">
                <span class="required">{{__("dashboard.Email")}}</span>
                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the contact's email."></i>
            </label>
            {!!Form::email('email', null, array('required', 'id' => 'email', 'placeholder'=>__('dashboard.Email'), 'class'=>'form-control form-control-solid'))!!}

        </div>
    </div>


    <div class="col">
        <div class="fv-row mb-7">
            <label class="fs-6 fw-bold form-label mt-3">
                <span class="required">{{__('dashboard.TimeZone')}}</span>
                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the member's timezone."></i>
            </label>
            {!!Form::text('timeZone', null, array('required', 'id' => 'timeZone', 'placeholder'=>__('dashboard.TimeZone'), 'class'=>'form-control form-control-solid'))!!}
        </div>
    </div>
</div>

<div class="row row-cols-1 row-cols-sm-2 rol-cols-md-1 row-cols-lg-2">
    <div class="col">
        <div class="fv-row mb-7">
            <label class="fs-6 fw-bold form-label mt-3">
                <span class="required">Country</span>
            </label>
            <div class="w-100">
                <div class="form-floating border rounded">
                    <select id="kt_ecommerce_select2_country" class="form-select form-select-solid lh-1 py-3" name="country" data-kt-ecommerce-settings-type="select2_flags" data-placeholder="Select a country">
                        <option value="USA">USA</option>
                        <option value="UK">UK</option>
                        <option value="Egypt">Egypt</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="fv-row mb-7">
            <label for="city" class="fs-6 fw-bold form-label mt-3">
                <span class="required"> {{__("dashboard.city")}}</span>
                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the contact's city of residence (optional)."></i>
            </label>
            {!!Form::text('city', null, array('required', 'id' => 'city', 'placeholder'=>__('dashboard.city'), 'class'=>'form-control form-control-solid'))!!}

        </div>
    </div>
</div>

<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">{{__("dashboard.Role")}}</span>
    </label>
    <div class="w-100">
        <div class="form-floating border rounded">

            <select id="kt_ecommerce_select2_country" class="form-select form-select-solid lh-1 py-3" name="role" data-kt-ecommerce-settings-type="select2_flags" data-placeholder="Select a country">
                <option value="SuperAdmin">SuperAdmin</option>
                <option value="Manager">Manager</option>
                <option value="Accountant">Accountant</option>
                <option value="Support">Support</option>
            </select>
        </div>
    </div>
</div>

<div class="fv-row mb-7">
    <label class="fs-6 fw-bold form-label mt-3">
        <span class="required">{{__("dashboard.Password")}}</span>
        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Enter the member's name."></i>
    </label>
    {!!Form::password('password', array(isset($item->password) ? '' : 'required', 'id' => 'password', 'placeholder'=>__('dashboard.Password'), 'class'=>'form-control form-control-solid'))!!}

</div>
