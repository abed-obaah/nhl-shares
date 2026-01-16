@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 px-4 py-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
         <h1 class="text-3xl font-bold text-white tracking-tight">NOTIFICATIONS</h1>
         <p class="text-gray-400">Stay updated with your account activity</p>
      </div>
      <div class="flex gap-2">
         <button onclick="markAllAsRead()" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border bg-background hover:text-accent-foreground h-10 px-4 py-2 border-white/10 text-white hover:bg-white/5">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-4 h-4 mr-2">
               <path d="M20 6 9 17l-5-5"></path>
            </svg>
            Mark All Read
         </button>
         <button onclick="clearAll()" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border bg-background hover:text-accent-foreground h-10 px-4 py-2 border-white/10 text-white hover:bg-white/5">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2 w-4 h-4 mr-2">
               <path d="M3 6h18"></path>
               <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
               <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
               <line x1="10" x2="10" y1="11" y2="17"></line>
               <line x1="14" x2="14" y1="11" y2="17"></line>
            </svg>
            Clear All
         </button>
      </div>
   </div>

   <!-- Unread Count -->
   <div class="rounded-2xl bg-gradient-to-r from-blue-900/30 to-purple-900/30 border border-white/10 p-6">
      <div class="flex items-center justify-between">
         <div class="flex items-center gap-4">
            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500/20 to-blue-600/20 flex items-center justify-center">
               <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell text-blue-400">
                  <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                  <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
               </svg>
            </div>
            <div>
               <h3 class="text-xl font-bold text-white">Notifications</h3>
               <p class="text-gray-400">You have <span class="text-yellow-400 font-bold">{{ $unreadCount }}</span> unread notifications</p>
            </div>
         </div>
         <div class="text-right">
            <p class="text-gray-400 text-sm">Last updated</p>
            <p class="text-white font-medium">Just now</p>
         </div>
      </div>
   </div>

   <!-- Notifications List -->
   <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
      <div class="flex items-center justify-between mb-6">
         <h3 class="text-xl font-bold text-white">Recent Notifications</h3>
         <div class="flex gap-2">
            <button onclick="filterNotifications('all')" class="px-3 py-1.5 rounded-lg bg-purple-500/20 text-purple-300 border border-purple-500/30 text-sm">
               All
            </button>
            <button onclick="filterNotifications('unread')" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white text-sm">
               Unread
            </button>
         </div>
      </div>

      <div class="space-y-4" id="notificationsList">
         @foreach($notifications as $notification)
         <div class="notification-item p-4 rounded-xl {{ $notification['read'] ? 'bg-white/5' : 'bg-blue-500/5 border border-blue-500/20' }} hover:bg-white/10 transition-colors" data-type="{{ $notification['type'] }}" data-read="{{ $notification['read'] ? 'true' : 'false' }}">
            <div class="flex items-start gap-4">
               <!-- Notification Icon -->
               <div class="h-10 w-10 rounded-full {{ $notification['type'] == 'success' ? 'bg-green-500/20' : ($notification['type'] == 'warning' ? 'bg-yellow-500/20' : 'bg-blue-500/20') }} flex items-center justify-center flex-shrink-0">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-{{ $notification['icon'] }} {{ $notification['type'] == 'success' ? 'text-green-400' : ($notification['type'] == 'warning' ? 'text-yellow-400' : 'text-blue-400') }}">
                     <!-- Icon will be shown -->
                  </svg>
               </div>
               
               <!-- Notification Content -->
               <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between">
                     <div>
                        <h4 class="text-white font-medium">{{ $notification['title'] }}</h4>
                        <p class="text-gray-400 text-sm mt-1">{{ $notification['message'] }}</p>
                     </div>
                     @if(!$notification['read'])
                     <span class="inline-flex h-2 w-2 rounded-full bg-blue-400 flex-shrink-0 ml-2 mt-1"></span>
                     @endif
                  </div>
                  <div class="flex items-center justify-between mt-3">
                     <span class="text-gray-500 text-xs">{{ $notification['time'] }}</span>
                     @if(!$notification['read'])
                     <button onclick="markAsRead({{ $notification['id'] }})" class="text-blue-400 hover:text-blue-300 text-xs font-medium">
                        Mark as read
                     </button>
                     @endif
                  </div>
               </div>
            </div>
         </div>
         @endforeach
      </div>

      <!-- Empty State -->
      <div id="emptyNotifications" class="hidden py-12 text-center">
         <div class="text-gray-400 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell-off w-10 h-10 mx-auto">
               <path d="M8.7 3A6 6 0 0 1 18 8a21.3 21.3 0 0 0 .6 5"></path>
               <path d="M17 17H3s3-2 3-9a4.67 4.67 0 0 1 .3-1.7"></path>
               <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
               <path d="m2 2 20 20"></path>
            </svg>
         </div>
         <p class="text-gray-400">No notifications found</p>
         <p class="text-gray-500 text-sm mt-1">All caught up!</p>
      </div>
   </div>

   <!-- Notification Settings -->
   <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Notification Preferences -->
      <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
         <h3 class="text-xl font-bold text-white mb-6">Notification Preferences</h3>
         <div class="space-y-4">
            <div class="flex items-center justify-between">
               <div>
                  <p class="text-white font-medium">Email Notifications</p>
                  <p class="text-gray-400 text-sm">Receive notifications via email</p>
               </div>
               <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" name="email_notifications" {{ ($settings->email_notifications ?? true) ? 'checked' : '' }}>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
               </label>
            </div>
            
            <div class="flex items-center justify-between">
               <div>
                  <p class="text-white font-medium">Push Notifications</p>
                  <p class="text-gray-400 text-sm">Receive browser notifications</p>
               </div>
               <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" name="push_notifications" {{ ($settings->push_notifications ?? true) ? 'checked' : '' }}>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
               </label>
            </div>
            
            <div class="flex items-center justify-between">
               <div>
                  <p class="text-white font-medium">Market Alerts</p>
                  <p class="text-gray-400 text-sm">Price change notifications</p>
               </div>
               <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" name="market_alerts" {{ ($settings->market_alerts ?? true) ? 'checked' : '' }}>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
               </label>
            </div>
            
            <div class="flex items-center justify-between">
               <div>
                  <p class="text-white font-medium">Transaction Updates</p>
                  <p class="text-gray-400 text-sm">Deposit/withdrawal confirmations</p>
               </div>
               <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" name="transaction_updates" {{ ($settings->transaction_updates ?? true) ? 'checked' : '' }}>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
               </label>
            </div>
         </div>
      </div>

      <!-- Notification History -->
      <!-- <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
         <h3 class="text-xl font-bold text-white mb-6">Notification History</h3>
         <div class="space-y-4">
            <div class="flex items-center justify-between p-3 rounded-lg bg-white/5">
               <div>
                  <p class="text-white font-medium">Today</p>
                  <p class="text-gray-400 text-xs">2 notifications</p>
               </div>
               <span class="text-blue-400 text-sm">View</span>
            </div>
            
            <div class="flex items-center justify-between p-3 rounded-lg bg-white/5">
               <div>
                  <p class="text-white font-medium">Yesterday</p>
                  <p class="text-gray-400 text-xs">1 notification</p>
               </div>
               <span class="text-blue-400 text-sm">View</span>
            </div>
            
            <div class="flex items-center justify-between p-3 rounded-lg bg-white/5">
               <div>
                  <p class="text-white font-medium">This Week</p>
                  <p class="text-gray-400 text-xs">8 notifications</p>
               </div>
               <span class="text-blue-400 text-sm">View</span>
            </div>
            
            <div class="flex items-center justify-between p-3 rounded-lg bg-white/5">
               <div>
                  <p class="text-white font-medium">This Month</p>
                  <p class="text-gray-400 text-xs">24 notifications</p>
               </div>
               <span class="text-blue-400 text-sm">View</span>
            </div>
         </div>
      </div> -->
   </div>
</div>

<script>
// Filter notifications
function filterNotifications(filter) {
   const notifications = document.querySelectorAll('.notification-item');
   const emptyState = document.getElementById('emptyNotifications');
   let visibleCount = 0;
   
   notifications.forEach(notification => {
      const isRead = notification.getAttribute('data-read') === 'true';
      
      if (filter === 'all') {
         notification.classList.remove('hidden');
         visibleCount++;
      } else if (filter === 'unread') {
         if (!isRead) {
            notification.classList.remove('hidden');
            visibleCount++;
         } else {
            notification.classList.add('hidden');
         }
      }
   });
   
   // Show empty state if no notifications visible
   if (visibleCount === 0) {
      emptyState.classList.remove('hidden');
   } else {
      emptyState.classList.add('hidden');
   }
   
   // Update button states
   document.querySelectorAll('[onclick^="filterNotifications"]').forEach(btn => {
      btn.className = btn.className.replace('bg-purple-500/20 text-purple-300 border-purple-500/30', 'bg-white/5 hover:bg-white/10 border-white/10 text-white');
   });
   
   const activeBtn = document.querySelector(`[onclick="filterNotifications('${filter}')"]`);
   activeBtn.className = activeBtn.className.replace('bg-white/5 hover:bg-white/10 border-white/10 text-white', 'bg-purple-500/20 text-purple-300 border-purple-500/30');
}

// Mark notification as read
function markAsRead(id) {
   // In a real app, you would make an AJAX call here
   const notification = document.querySelector(`[onclick="markAsRead(${id})"]`)?.closest('.notification-item');
   if (notification) {
      notification.classList.remove('bg-blue-500/5', 'border-blue-500/20');
      notification.classList.add('bg-white/5');
      notification.setAttribute('data-read', 'true');
      
      // Remove the mark as read button
      const button = notification.querySelector('[onclick^="markAsRead"]');
      if (button) button.remove();
      
      // Remove the unread dot
      const dot = notification.querySelector('.bg-blue-400');
      if (dot) dot.remove();
      
      // Update unread count
      updateUnreadCount();
   }
}

// Mark all notifications as read
function markAllAsRead() {
   const notifications = document.querySelectorAll('.notification-item');
   notifications.forEach(notification => {
      notification.classList.remove('bg-blue-500/5', 'border-blue-500/20');
      notification.classList.add('bg-white/5');
      notification.setAttribute('data-read', 'true');
      
      const button = notification.querySelector('[onclick^="markAsRead"]');
      if (button) button.remove();
      
      const dot = notification.querySelector('.bg-blue-400');
      if (dot) dot.remove();
   });
   
   // Persist to backend
   fetch('/notifications/mark-all-read', {
      method: 'POST',
      headers: {
         'X-CSRF-TOKEN': '{{ csrf_token() }}',
         'Accept': 'application/json'
      }
   }).catch(err => console.error('Failed to mark all as read:', err));

   updateUnreadCount();
   
   // Show success message
   showToast('All notifications marked as read', 'success');
}

// Clear all notifications
function clearAll() {
   if (confirm('Are you sure you want to clear all notifications?')) {
      const notifications = document.querySelectorAll('.notification-item');
      notifications.forEach(notification => {
         notification.remove();
      });
      
      document.getElementById('emptyNotifications').classList.remove('hidden');
      updateUnreadCount();
      
      // Show success message
      showToast('All notifications cleared', 'success');
   }
}

// Update unread count
function updateUnreadCount() {
   const unreadNotifications = document.querySelectorAll('.notification-item[data-read="false"]');
   const unreadCount = unreadNotifications.length;
   
   // Update the count in the UI
   const countElement = document.querySelector('.text-yellow-400.font-bold');
   if (countElement) {
      countElement.textContent = unreadCount;
   }
}

// Show toast message
function showToast(message, type = 'info') {
   // Create toast element
   const toast = document.createElement('div');
   toast.className = `fixed top-4 right-4 p-4 rounded-lg ${type === 'success' ? 'bg-green-500/20 border-green-500/30 text-green-400' : 'bg-blue-500/20 border-blue-500/30 text-blue-400'} border z-50 animate-in fade-in slide-in-from-right-4 duration-300`;
   toast.innerHTML = `
      <div class="flex items-center gap-3">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
         </svg>
         <span class="font-medium">${message}</span>
      </div>
   `;
   
   document.body.appendChild(toast);
   
   // Remove toast after 3 seconds
   setTimeout(() => {
      toast.classList.add('animate-out', 'fade-out', 'duration-300');
      setTimeout(() => {
         document.body.removeChild(toast);
      }, 300);
   }, 3000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
   // Set up toggle switches
   document.querySelectorAll('input[type="checkbox"][name]').forEach(checkbox => {
      checkbox.addEventListener('change', function() {
         const setting = this.name;
         const enabled = this.checked;
         const label = this.closest('.flex').querySelector('.font-medium').textContent;
         
         // Send to backend
         fetch('{{ route('notifications.update-settings') }}', {
            method: 'POST',
            headers: {
               'Content-Type': 'application/json',
               'X-CSRF-TOKEN': '{{ csrf_token() }}',
               'Accept': 'application/json'
            },
            body: JSON.stringify({
               [setting]: enabled
            })
         })
         .then(response => response.json())
         .then(data => {
            if (data.success) {
               showToast(`${label} ${enabled ? 'enabled' : 'disabled'}`, 'success');
            } else {
               showToast('Failed to update setting', 'error');
               // Revert checkbox if failed
               this.checked = !enabled;
            }
         })
         .catch(error => {
            console.error('Error:', error);
            showToast('Failed to update setting', 'error');
            this.checked = !enabled;
         });
      });
   });
});
</script>

<style>
@keyframes fadeIn {
   from { opacity: 0; transform: translateY(-10px); }
   to { opacity: 1; transform: translateY(0); }
}

@keyframes slideInRight {
   from { transform: translateX(100%); opacity: 0; }
   to { transform: translateX(0); opacity: 1; }
}

.animate-in {
   animation: fadeIn 0.3s ease-out;
}

.slide-in-from-right-4 {
   animation: slideInRight 0.3s ease-out;
}

.animate-out {
   animation-direction: reverse;
}
</style>
@endsection