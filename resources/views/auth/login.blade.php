<x-layout title="Вход">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-center">Вход в админ панела</h1>

                    <form method="POST" action="{{ route('login') }}">
                        <!-- @ csrf скрито поле с секретен токен, и ларавел го отбива всеки ПОСТ без това и хвърля грешка-->
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Имейл</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                required autofocus>
                            <!-- @ error и @ enderror приказва съдъжрина само ако полето има грешка-->
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Парола</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">Запомни ме</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Вход</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>
