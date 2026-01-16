@extends('layouts.dashboard')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-[#0A0A0A] border border-white/10 rounded-[2rem] overflow-hidden shadow-2xl">
        <div class="p-8 md:p-12">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white tracking-tight underline decoration-blue-500 decoration-4 underline-offset-8">Account Verification</h1>
                    <p class="text-gray-400 mt-4">Complete your identity verification to unlock full trading features.</p>
                </div>
                <div class="hidden md:block">
                    <div class="p-4 rounded-2xl bg-blue-500/10 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 text-sm flex gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle shrink-0">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-circle shrink-0">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" x2="12" y1="8" y2="12"></line>
                        <line x1="12" x2="12.01" y1="16" y2="16"></line>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @if($user->kyc_status === 'approved')
                <div class="text-center py-12">
                    <div class="w-20 h-20 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check text-green-400">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-2">Verification Approved</h2>
                    <p class="text-gray-400">Your account is fully verified. You can now trade and withdraw without limits.</p>
                    <a href="{{ route('dashboard') }}" class="mt-8 inline-flex items-center justify-center px-8 py-3 bg-white text-black font-bold rounded-xl hover:bg-gray-200 transition-colors">
                        Go to Dashboard
                    </a>
                </div>
            @elseif($user->kyc_status === 'pending')
                <div class="text-center py-12">
                    <div class="w-20 h-20 rounded-full bg-yellow-500/20 flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock text-yellow-400">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-2">Review in Progress</h2>
                    <p class="text-gray-400 lowercase italic">Submitted on {{ $user->kyc_submitted_at->format('M d, Y') }}</p>
                    <p class="text-gray-400 mt-4 max-w-md mx-auto">We are currently reviewing your documents. This process usually takes 24-48 hours. We'll notify you once complete.</p>
                    <a href="{{ route('dashboard') }}" class="mt-8 inline-flex items-center justify-center px-8 py-3 border border-white/10 text-white rounded-xl hover:bg-white/5 transition-colors">
                        Return to Dashboard
                    </a>
                </div>
            @else
                @if($user->kyc_status === 'rejected')
                    <div class="mb-10 p-6 rounded-2xl bg-red-500/5 border border-red-500/20">
                        <div class="flex gap-4">
                            <div class="p-2 rounded-lg bg-red-500/20 text-red-400 h-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" x2="9" y1="9" y2="15"></line>
                                    <line x1="9" x2="15" y1="9" y2="15"></line>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-red-400 font-bold mb-1">Verification Rejected</h4>
                                <p class="text-gray-400 text-sm">{{ $user->kyc_notes ?? 'Your submitted document was not clear or did not meet our requirements. Please upload a clear photo of your ID or Passport.' }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('kyc.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <div class="space-y-6">
                        <div class="relative group">
                            <label class="block text-sm font-medium text-gray-400 mb-4">Upload Identity Document (Passport / National ID / Driver's License)</label>
                            <div id="drop-area" class="border-2 border-dashed border-white/10 rounded-2xl p-10 text-center hover:border-blue-500/50 hover:bg-blue-500/5 transition-all cursor-pointer">
                                <input type="file" name="document" id="document-input" class="hidden" accept="image/*,.pdf" required onchange="handleFile(this)">
                                <div id="upload-icon" class="mb-4 text-gray-500 group-hover:text-blue-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload-cloud mx-auto">
                                        <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
                                        <path d="m12 13-3 3"></path>
                                        <path d="m12 13 3 3"></path>
                                        <path d="M12 21v-8"></path>
                                    </svg>
                                </div>
                                <p class="text-white font-medium mb-1">Click to upload or drag and drop</p>
                                <p class="text-gray-500 text-sm">PNG, JPG or PDF up to 5MB</p>
                                <div id="file-preview" class="hidden mt-4 p-3 bg-white/5 rounded-lg border border-white/10 text-blue-400 text-sm font-mono truncate"></div>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info text-amber-500 shrink-0">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 16v-4"></path>
                                <path d="M12 8h.01"></path>
                            </svg>
                            <div class="text-xs text-amber-200/80 leading-relaxed">
                                <p class="font-bold mb-1">Important Submission Guidelines:</p>
                                <ul class="list-disc ml-4 space-y-1">
                                    <li>Ensure all four corners of the document are visible.</li>
                                    <li>Text must be clearly legible with no glare or blur.</li>
                                    <li>Expired documents will not be accepted.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full h-14 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-500/20 active:scale-[0.98]">
                        Submit for Verification
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
    const dropArea = document.getElementById('drop-area');
    const fileInput = document.getElementById('document-input');
    const filePreview = document.getElementById('file-preview');
    const uploadIcon = document.getElementById('upload-icon');

    dropArea.addEventListener('click', () => fileInput.click());

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, () => dropArea.classList.add('border-blue-500/50', 'bg-blue-500/5'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, () => dropArea.classList.remove('border-blue-500/50', 'bg-blue-500/5'), false);
    });

    dropArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        handleFile(fileInput);
    }

    function handleFile(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            filePreview.textContent = `Selected: ${fileName}`;
            filePreview.classList.remove('hidden');
            uploadIcon.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-check mx-auto text-blue-400">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <path d="m9 15 2 2 4-4"></path>
                </svg>
            `;
        }
    }
</script>
@endsection
