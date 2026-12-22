<x-layout>
    <form method="POST" action="{{ route('auth.login.submit') }}">
        @csrf
        <div >
            <label> Email </label>
            <input type="email" value="{{ old('email') }}" name="email">
            @error('email')
                <div class="for_error">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div >
            <label> Password </label>
            <input type="password" value="{{ old('password') }}" name="password">
            @error('password')
                <div class="for_error">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="button-pannel">
            <input type="submit" value="Войти" />
        </div>
    </form>
    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif
</x-layout>
