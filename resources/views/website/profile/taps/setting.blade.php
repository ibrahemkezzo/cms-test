@extends('website.profile.index')

@section('body')
<div class="lg:w-3/4 md:w-2/3 md:px-3 mt-[30px] md:mt-0">
    <div class="p-6 rounded-md shadow-sm dark:shadow-gray-800 bg-white dark:bg-slate-900">
        <h5 class="text-lg font-semibold mb-4 text-slate-900 dark:text-white">{{ __('Personal Detail :') }}</h5>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('patch')

            <div class="grid lg:grid-cols-2 grid-cols-1 gap-5">
                <x-form.input
                    wrapperClass="form-group"
                    label="{{ __('Name') }}"
                    labelClass="form-label font-medium"
                    type="text"
                    name="name"
                    inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                    :value="old('name', $user->name)"
                    validation-bag="updateProfileInformation"
                    required
                />

                <x-form.input
                    wrapperClass="form-group"
                    label="{{ __('Email Address') }}"
                    labelClass="form-label font-medium"
                    type="email"
                    name="email"
                    inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                    :value="old('email', $user->email)"
                    validation-bag="updateProfileInformation"
                    required
                />

                <x-form.input
                    wrapperClass="form-group"
                    label="{{ __('Occupation') }}"
                    labelClass="form-label font-medium"
                    type="text"
                    name="occupation"
                    inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                    :value="old('occupation', $user->occupation)"
                />

                <x-form.input
                    wrapperClass="form-group"
                    label="{{ __('Profile Image') }}"
                    labelClass="form-label font-medium"
                    type="file"
                    name="photo"
                    inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                    validation-bag="updateProfileInformation"
                />
            </div>

            <div class="grid grid-cols-1 mt-5">
                <label class="form-label font-medium">{{ __('Description :') }}</label>
                <textarea name="description" class="form-input ps-4 w-full py-2 px-3 h-28 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0 mt-2">{{ old('description', $user->description) }}</textarea>
            </div>

            <x-form.action-button
                type="submit"
                divClass="mt-5"
                label="{{ __('Save Changes') }}"
                buttonClass="py-2 px-5 inline-block font-semibold tracking-wide border align-middle duration-500 text-base text-center bg-indigo-600 hover:bg-indigo-700 border-primary hover:border-indigo-700 text-white rounded-md"
            />
        </form>
    </div>

    <div class="p-6 rounded-md shadow-sm dark:shadow-gray-800 bg-white dark:bg-slate-900 mt-[30px]">
        <h5 class="text-lg font-semibold mb-4 text-slate-900 dark:text-white">{{ __('Update Password :') }}</h5>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            @method('put')

            <div class="grid grid-cols-1 gap-5">
                <x-form.input
                    wrapperClass="form-group"
                    label="{{ __('Current Password') }}"
                    labelClass="form-label font-medium"
                    type="password"
                    name="current_password"
                    inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                    validation-bag="updatePassword"
                    required
                />

                <div class="grid lg:grid-cols-2 grid-cols-1 gap-5">
                    <x-form.input
                        wrapperClass="form-group"
                        label="{{ __('New Password') }}"
                        labelClass="form-label font-medium"
                        type="password"
                        name="password"
                        inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                        validation-bag="updatePassword"
                        required
                    />

                    <x-form.input
                        wrapperClass="form-group"
                        label="{{ __('Confirm Password') }}"
                        labelClass="form-label font-medium"
                        type="password"
                        name="password_confirmation"
                        inputClass="form-input ps-4 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-primary dark:border-gray-800 dark:focus:border-primary focus:ring-0"
                        required
                    />
                </div>
            </div>

            <x-form.action-button
                type="submit"
                divClass="mt-5"
                label="{{ __('Update Password') }}"
                buttonClass="py-2 px-5 inline-block font-semibold tracking-wide border align-middle duration-500 text-base text-center bg-indigo-600 hover:bg-indigo-600 border-primary hover:border-indigo-600 text-white rounded-md"
            />
        </form>
    </div>
</div>
@endsection
