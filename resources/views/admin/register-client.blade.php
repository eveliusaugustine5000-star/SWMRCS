<x-guest-layout>
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-800 text-center">Register New user</h2>
        <p class="text-gray-600 text-center text-sm mt-1">Fill all </p>
    </div>

    <!-- Success Message -->
    <div id="successMessage" class="hidden mb-4 p-3 rounded-lg bg-green-100 border-l-4 border-green-500 text-green-700">
        ✅ <span id="successText"></span>
    </div>

    <!-- Error Message -->
    <div id="errorMessage" class="hidden mb-4 p-3 rounded-lg bg-red-100 border-l-4 border-red-500 text-red-700">
        ❌ <span id="errorText"></span>
    </div>

    <form id="registerForm" method="POST">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Jina Kamili')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Barua pepe (Email)')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Nywila (Password)')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p class="text-xs text-gray-500 mt-1">Atleast 8</p>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Thibitisha Nywila')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-between mt-6">
            <!-- Back to Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
               class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                ← Back to dashboard
            </a>

            <!-- Submit Button -->
            <button type="submit" id="submitBtn"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                💾 Register
            </button>
        </div>
    </form>
</x-guest-layout>

<script>
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Hide any previous messages
        document.getElementById('successMessage').classList.add('hidden');
        document.getElementById('errorMessage').classList.add('hidden');
        
        // Get form data
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('password_confirmation').value,
            _token: '{{ csrf_token() }}'
        };
        
        // Validate name
        if (formData.name.trim() === '') {
            showError('Tafadhali ingiza jina kamili!');
            return;
        }
        
        // Validate password length
        if (formData.password.length < 8) {
            showError('Nywila lazima iwe na angalau herufi 8!');
            return;
        }
        
        // Validate password match
        if (formData.password !== formData.password_confirmation) {
            showError('Nywila na thibitisho la nywila hazifanani!');
            return;
        }
        
        // Validate email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(formData.email)) {
            showError('Tafadhali ingiza barua pepe (email) sahihi!');
            return;
        }
        
        // Disable button and show loading
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<svg class="animate-spin h-4 w-4 mr-2 inline" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Inasajili...';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('{{ route("admin.store-client") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (response.ok) {
                // Success - show success message
                showSuccess(result.message || '✅ Mteja amesajiliwa kikamilifu!');
                
                // Reset form
                document.getElementById('registerForm').reset();
                
                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = '{{ route("admin.clients") }}';
                }, 2000);
            } else {
                // Handle errors
                if (response.status === 422) {
                    // Validation error
                    if (result.errors) {
                        const errors = Object.values(result.errors).flat();
                        showError(errors.join(', '));
                    } else if (result.message && result.message.includes('email has already been taken')) {
                        showError('⚠️ Barua pepe (email) hii tayari ipo kwenye mfumo! Tafadhali tumia email nyingine.');
                    } else {
                        showError(result.message || 'Hitilafu imetokea. Tafadhali jaribu tena.');
                    }
                } else if (response.status === 403) {
                    showError('⚠️ Huna ruhusa ya kusajili wateja! Wasiliana na Administrator.');
                } else {
                    showError(result.message || 'Hitilafu imetokea. Tafadhali jaribu tena.');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showError('❌ Hitilafu ya server. Tafadhali hakikisha umeingia kama Administrator na ujaribu tena.');
        } finally {
            // Re-enable button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
    
    function showSuccess(message) {
        const successDiv = document.getElementById('successMessage');
        const successText = document.getElementById('successText');
        successText.innerHTML = message;
        successDiv.classList.remove('hidden');
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            successDiv.classList.add('hidden');
        }, 5000);
    }
    
    function showError(message) {
        const errorDiv = document.getElementById('errorMessage');
        const errorText = document.getElementById('errorText');
        errorText.innerHTML = message;
        errorDiv.classList.remove('hidden');
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            errorDiv.classList.add('hidden');
        }, 5000);
        
        // Scroll to error
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>

<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin {
        animation: spin 1s linear infinite;
    }
</style>