@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">KYC Approvals</h1>
            <p class="text-gray-400 text-sm mt-1">Review and manage user identity verification requests</p>
        </div>
        
        <div class="flex items-center gap-2 bg-white/5 p-1 rounded-xl border border-white/10">
            <a href="{{ route('admin.kyc.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $status === 'pending' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:text-white' }}">Pending</a>
            <a href="{{ route('admin.kyc.index', ['status' => 'approved']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $status === 'approved' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:text-white' }}">Approved</a>
            <a href="{{ route('admin.kyc.index', ['status' => 'rejected']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $status === 'rejected' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:text-white' }}">Rejected</a>
            <a href="{{ route('admin.kyc.index', ['status' => 'all']) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $status === 'all' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-gray-400 hover:text-white' }}">All</a>
        </div>
    </div>

    @if($submissions->isEmpty())
        <div class="bg-[#0A0A0A] border border-white/10 rounded-2xl p-12 text-center">
            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <h3 class="text-white font-medium">No submissions found</h3>
            <p class="text-gray-500 text-sm mt-1">There are no verification requests matching the selected filter.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($submissions as $submission)
                <div class="bg-[#0A0A0A] border border-white/10 rounded-2xl overflow-hidden hover:border-white/20 transition-all flex flex-col">
                    <div class="p-5 border-b border-white/5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-600/10 flex items-center justify-center text-blue-500 font-bold">
                                {{ strtoupper(substr($submission->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-white font-medium text-sm leading-none">{{ $submission->name }}</h4>
                                <p class="text-gray-500 text-xs mt-1">{{ $submission->email }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $submission->kyc_status === 'approved' ? 'bg-green-500/10 text-green-400' : ($submission->kyc_status === 'rejected' ? 'bg-red-500/10 text-red-500' : 'bg-yellow-500/10 text-yellow-500') }}">
                            {{ $submission->kyc_status ?? 'pending' }}
                        </span>
                    </div>

                    <div class="aspect-video bg-black relative group overflow-hidden">
                        <img src="{{ Storage::url($submission->kyc_document_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="KYC Document">
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button onclick="viewImage('{{ Storage::url($submission->kyc_document_path) }}')" class="p-3 bg-white text-black rounded-full hover:bg-gray-200 transition-colors shadow-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            <span class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                Submitted {{ $submission->kyc_submitted_at->diffForHumans() }}
                            </span>
                        </div>

                        @if($submission->kyc_status === 'pending')
                            <div class="grid grid-cols-2 gap-3 mt-auto">
                                <button onclick="updateStatus({{ $submission->id }}, 'approved')" class="flex items-center justify-center gap-2 px-4 py-2.5 bg-green-600 hover:bg-green-500 text-white rounded-xl text-xs font-bold transition-all shadow-lg shadow-green-600/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                    Approve
                                </button>
                                <button onclick="openRejectModal({{ $submission->id }})" class="flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white border border-red-500/20 rounded-xl text-xs font-bold transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                    Reject
                                </button>
                            </div>
                        @elseif($submission->kyc_status === 'rejected')
                            <div class="p-3 rounded-lg bg-red-500/5 border border-red-500/10">
                                <p class="text-[10px] text-gray-500 uppercase font-bold mb-1">Reason for rejection:</p>
                                <p class="text-xs text-gray-400 leading-relaxed italic">"{{ $submission->kyc_notes }}"</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $submissions->links() }}
        </div>
    @endif
</div>

<!-- Image Viewer Modal -->
<div id="imageModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/95" onclick="closeImageViewer()"></div>
    <div class="absolute top-6 right-6 z-10">
        <button onclick="closeImageViewer()" class="p-3 bg-white/10 text-white hover:bg-white/20 rounded-full transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>
    <div class="absolute inset-0 flex items-center justify-center p-6" onclick="closeImageViewer()">
        <img id="viewerImage" src="" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl" onclick="event.stopPropagation()">
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeRejectModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-[#0A0A0A] border border-white/10 rounded-[2rem] p-8 w-full max-w-lg shadow-2xl animate-in zoom-in duration-300">
            <h3 class="text-2xl font-bold text-white mb-2">Reject Submission</h3>
            <p class="text-gray-400 text-sm mb-6">Please provide a reason for rejecting this document. This will be shown to the user.</p>
            
            <input type="hidden" id="rejectUserId">
            <textarea id="rejectNotes" rows="4" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-white text-sm focus:border-red-500/50 outline-none transition-all placeholder:text-gray-600 mb-6" placeholder="Example: The document is too blurry to read..."></textarea>
            
            <div class="grid grid-cols-2 gap-4">
                <button onclick="closeRejectModal()" class="h-12 border border-white/10 text-white rounded-xl hover:bg-white/5 transition-all font-medium">Cancel</button>
                <button onclick="submitRejection()" class="h-12 bg-red-600 hover:bg-red-500 text-white rounded-xl transition-all font-bold shadow-lg shadow-red-600/20">Confirm Rejection</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function viewImage(url) {
        document.getElementById('viewerImage').src = url;
        document.getElementById('imageModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeImageViewer() {
        document.getElementById('imageModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openRejectModal(id) {
        document.getElementById('rejectUserId').value = id;
        document.getElementById('rejectModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function updateStatus(userId, status, notes = '') {
        loading();
        
        fetch(`/admin/kyc/${userId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status, notes })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(data.message);
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showError(data.message);
            }
        })
        .catch(err => {
            showError('Something went wrong. Please try again.');
            console.error(err);
        });
    }

    function submitRejection() {
        const userId = document.getElementById('rejectUserId').value;
        const notes = document.getElementById('rejectNotes').value;
        
        if (!notes.trim()) {
            showError('Please provide a reason for rejection.');
            return;
        }
        
        closeRejectModal();
        updateStatus(userId, 'rejected', notes);
    }
    
    // Helper feedback functions
    function showSuccess(msg) {
        if (typeof toast !== 'undefined') {
            toast.success(msg);
        } else {
            alert(msg);
        }
    }
    
    function showError(msg) {
        if (typeof toast !== 'undefined') {
            toast.error(msg);
        } else {
            alert(msg);
        }
    }
    
    function loading() {
        // Implementation for loading state if needed
    }
</script>
@endpush
@endsection
