<x-guest-layout>
	<x-forms.auth-card>
		<form method="POST" action="{{ route('admin.login') }}">
			@csrf
			<!-- Email Address -->
			<div>
				<x-forms.field-wrapper label="Email" required>
					<x-forms.text-input id="email" class="mt-1 block w-full" type="text" name="email" :value="old('email')" required
						autofocus label="Email" />
				</x-forms.field-wrapper>

			</div>

			<!-- Password -->
			<div class="mt-4">
				<x-forms.field-wrapper label="Password" required>
					<x-forms.text-input id="password" class="mt-1 block w-full" type="password" name="password" required
						autocomplete="current-password"></x-forms.text-input>
				</x-forms.field-wrapper>

			</div>

			<!-- Remember Me -->
			<div class="mt-4 block">
				<label for="remember_me" class="inline-flex items-center">
					<input id="remember_me" type="checkbox"
						class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50"
						name="remember">
					<span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
				</label>
			</div>

			<div class="mt-4 flex items-center justify-end">
				@if (Route::has('password.request'))
					<a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('password.request') }}">
						{{ __('Forgot your password?') }}
					</a>
				@endif

				<x-button type="submit" class="ml-3">
					{{ __('Log in') }}
				</x-button>
			</div>
		</form>
	</x-forms.auth-card>
</x-guest-layout>
