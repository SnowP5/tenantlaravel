<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.auth', ['title' => 'Registro'])] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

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
                                                <form wire:submit="register">
                                                    <!--  Name -->
                                                    <div class="form-group mb-20">
                                                        <label for="name">{{ __('Name') }}</label>
                                                        <input wire:model="name" id="name" class="form-control" type="text" name="name" required autofocus autocomplete="name" placeholder="Tu nombre">
                                                        @error('name')
                                                            <span class="text-danger fs-13">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Email Address -->
                                                    <div class="form-group mb-20">
                                                        <label for="email">{{ __('Email') }}</label>
                                                        <input wire:model="email" id="email" class="form-control" type="email" name="email" required autocomplete="username" placeholder="micorreo@gmail.com">
                                                        @error('email')
                                                            <span class="text-danger fs-13">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Password -->
                                                    <div class="form-group mb-20">
                                                        <label for="password">{{ __('Password') }}</label>
                                                        <div class="position-relative">
                                                            <input wire:model="password" id="password" class="form-control" type="password" name="password" required autocomplete="new-password" placeholder="***************">
                                                            <div class="fa fa-fw fa-eye-slash text-light fs-16 field-icon toggle-password2"></div>
                                                        </div>
                                                        @error('password')
                                                            <span class="text-danger fs-13">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Confirm Password -->
                                                    <div class="form-group mb-15">
                                                        <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                                                        <div class="position-relative">
                                                            <input wire:model="password_confirmation" id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="***************">
                                                            <div class="fa fa-fw fa-eye-slash text-light fs-16 field-icon toggle-password2"></div>
                                                        </div>
                                                        @error('password_confirmation')
                                                            <span class="text-danger fs-13">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <div class="signUp-condition mb-15">
                                                        <div class="checkbox-theme-default custom-checkbox">
                                                            <input class="checkbox" type="checkbox" id="check-terms" required>
                                                            <label for="check-terms">
                                                                <span class="checkbox-text fs-13">Acepto los <a href="#" class="color-primary">Términos de Servicio</a> y la <a href="#" class="color-primary">Política de Privacidad</a></span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="button-group d-flex pt-1 justify-content-md-start justify-content-center">
                                                        <button type="submit" class="btn btn-primary btn-default btn-squared me-15 text-capitalize lh-normal px-50 py-15 signUp-createBtn">
                                                            {{ __('Register') }}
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
