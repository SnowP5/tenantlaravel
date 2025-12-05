<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.auth')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirect(route('dashboard'), navigate: false);
    }
}; ?>

<main class="main-content">
    <div class="signUP-admin">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-4 col-lg-5 col-md-5 p-0">
                    <div class="signUP-admin-left signIn-admin-left position-relative">
                        <div class="signUP-overlay">
                            <img class="svg signupTop" src="{{ asset('backend/img/svg/signuptop.svg') }}" alt="img" />
                            <img class="svg signupBottom" src="{{ asset('backend/img/svg/signupbottom.svg') }}" alt="img" />
                        </div>
                        <div class="signUP-admin-left__img">
                            <img class="img-fluid svg" src="{{ asset('backend/img/svg/signupIllustration.svg') }}" alt="img" />
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-7 col-md-7 col-sm-8">
                    <div class="signUp-admin-right signIn-admin-right p-md-40 p-10">
                        <div class="row justify-content-center">
                            <div class="col-xl-7 col-lg-8 col-md-12">
                                <div class="edit-profile mt-md-25 mt-0">
                                    <div class="card border-0">
                                        <div class="card-header border-0 pb-md-15 pb-10 pt-md-20 pt-10">
                                            <div class="edit-profile__title">
                                                <h6><span class="color-primary">ContaSoft</span></h6>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <!-- Session Status -->
                                            <x-auth-session-status class="mb-4" :status="session('status')" />

                                            <div class="edit-profile__body">
                                                <form wire:submit="login">
                                                    <!-- Email Address -->
                                                    <div class="form-group mb-20">
                                                        <label for="email">{{ __('Email') }}</label>
                                                        <x-text-input wire:model="form.email" id="email" class="form-control" type="email" name="email" required autofocus autocomplete="username" placeholder="micorreo@gmail.com" />
                                                        <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                                                    </div>

                                                    <!-- Password -->
                                                    <div class="form-group mb-15">
                                                        <label for="password">{{ __('Password') }}</label>
                                                        <div class="position-relative">
                                                            <x-text-input wire:model="form.password" id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="***************" />
                                                            <div class="fa fa-fw fa-eye-slash text-light fs-16 field-icon toggle-password2"></div>
                                                        </div>
                                                        <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                                                    </div>

                                                    <!-- Remember Me -->
                                                    <div class="signUp-condition signIn-condition">
                                                        <div class="checkbox-theme-default custom-checkbox">
                                                            <input wire:model="form.remember" id="remember" type="checkbox" class="checkbox" name="remember">
                                                            <label for="remember">
                                                                <span class="checkbox-text">Recuérdame</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="button-group d-flex pt-1 justify-content-md-start justify-content-center">
                                                        <button type="submit" class="btn btn-primary btn-default btn-squared me-15 text-capitalize lh-normal px-50 py-15 signIn-createBtn">
                                                            {{ __('Log in') }}
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
